<?php
declare(strict_types=1);

session_name('ngurdam_installer');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Strict']);
session_start();

$root = __DIR__;
$localConfig = $root . '/config/config.local.php';
$installed = is_file($localConfig) || is_file($root . '/storage/install.lock');
$remoteAddress = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
$isLocal = in_array($remoteAddress, ['127.0.0.1', '::1'], true)
    || preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.)/', $remoteAddress) === 1;
$errors = [];
$success = false;

if (!$isLocal && !$installed) {
    http_response_code(403);
    exit('Run the first-time setup from this computer or a private local network.');
}

if (!isset($_SESSION['installer_csrf'])) {
    $_SESSION['installer_csrf'] = bin2hex(random_bytes(32));
}

function installer_statements(string $path): array
{
    $sql = file_get_contents($path);
    if (!is_string($sql)) {
        throw new RuntimeException('Could not read the installation SQL file.');
    }
    return array_values(array_filter(array_map('trim', explode(';', $sql)), static fn (string $statement): bool => $statement !== ''));
}

function installer_uuid(): string
{
    $bytes = random_bytes(16);
    $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
    $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
    $hex = bin2hex($bytes);
    return substr($hex, 0, 8) . '-' . substr($hex, 8, 4) . '-' . substr($hex, 12, 4) . '-' . substr($hex, 16, 4) . '-' . substr($hex, 20);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !$installed) {
    if (!hash_equals((string) $_SESSION['installer_csrf'], (string) ($_POST['_csrf'] ?? ''))) {
        $errors[] = 'The setup form expired. Reload this page and try again.';
    } elseif (trim((string) ($_POST['website'] ?? '')) !== '') {
        $errors[] = 'The request could not be accepted.';
    } else {
        $host = trim((string) ($_POST['db_host'] ?? '127.0.0.1'));
        $port = filter_var($_POST['db_port'] ?? 3306, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $dbName = trim((string) ($_POST['db_name'] ?? 'ngurdam_honey'));
        $dbUser = trim((string) ($_POST['db_user'] ?? 'root'));
        $dbPassword = (string) ($_POST['db_password'] ?? '');
        $adminName = trim((string) ($_POST['admin_name'] ?? ''));
        $adminEmail = strtolower(trim((string) ($_POST['admin_email'] ?? '')));
        $adminPassword = (string) ($_POST['admin_password'] ?? '');

        if ($host === '' || !is_int($port) || !preg_match('/^[A-Za-z0-9_]{1,64}$/', $dbName)) {
            $errors[] = 'Enter a valid local MySQL host, port, and database name.';
        }
        if ($adminName === '' || mb_strlen($adminName) > 120 || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter the first administrator’s name and a valid email address.';
        }
        if (strlen($adminPassword) < 12 || !hash_equals($adminPassword, (string) ($_POST['admin_password_confirm'] ?? ''))) {
            $errors[] = 'Use a matching administrator password with at least 12 characters.';
        }
        if (!is_dir($root . '/storage') || !is_writable($root . '/storage') || !is_writable($root . '/config')) {
            $errors[] = 'Allow the local Apache process to write to the config and storage folders, then reload.';
        }

        if ($errors === []) {
            try {
                if (!extension_loaded('pdo_mysql')) {
                    throw new RuntimeException('PHP needs the PDO MySQL extension enabled in XAMPP.');
                }
                $server = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $dbUser, $dbPassword, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $server->exec('CREATE DATABASE IF NOT EXISTS `' . $dbName . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
                $pdo = new PDO("mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPassword, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
                if ($tables !== []) {
                    throw new RuntimeException('The selected database already contains tables. Choose a new empty database so no existing information is changed.');
                }
                foreach (installer_statements($root . '/database/schema.sql') as $statement) {
                    $pdo->exec($statement);
                }
                foreach (installer_statements($root . '/database/seed.sql') as $statement) {
                    $pdo->exec($statement);
                }

                $adminId = installer_uuid();
                $createAdmin = $pdo->prepare('INSERT INTO users (id, name, email, password_hash, role, is_active) VALUES (?, ?, ?, ?, \'admin\', 1)');
                $createAdmin->execute([$adminId, $adminName, $adminEmail, password_hash($adminPassword, PASSWORD_DEFAULT)]);

                $configuration = [
                    'db' => ['host' => $host, 'port' => $port, 'name' => $dbName, 'user' => $dbUser, 'password' => $dbPassword, 'charset' => 'utf8mb4'],
                    'app' => ['name' => 'Ngurdam Pure Honey', 'timezone' => 'Africa/Lagos', 'environment' => 'local'],
                ];
                $php = "<?php\ndeclare(strict_types=1);\n\nreturn " . var_export($configuration, true) . ";\n";
                if (file_put_contents($localConfig, $php, LOCK_EX) === false) {
                    throw new RuntimeException('The database is set up, but the local configuration could not be saved. Check folder permissions before retrying.');
                }
                @chmod($localConfig, 0640);
                file_put_contents($root . '/storage/install.lock', gmdate('c'), LOCK_EX);
                $success = true;
                $installed = true;
            } catch (Throwable $exception) {
                $errors[] = $exception instanceof PDOException
                    ? 'MySQL could not complete setup. Check that Apache and MySQL are running and the database login is correct.'
                    : $exception->getMessage();
            }
        }
    }
}

function install_h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ngurdam Honey | XAMPP Setup</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="installer-body">
<main class="installer-shell">
    <a class="wordmark installer-wordmark" href="index.php"><span class="wordmark-mark">N</span><span>NGURDAM <small>PURE HONEY</small></span></a>
    <?php if ($installed): ?>
        <section class="installer-panel">
            <p class="eyebrow">Setup complete</p>
            <h1>Your local honey shop is ready.</h1>
            <p>The standalone website has been installed. For safety, setup is now locked.</p>
            <a class="button button-primary" href="index.php">Open Ngurdam Honey</a>
        </section>
    <?php else: ?>
        <section class="installer-panel">
            <p class="eyebrow">Local XAMPP setup</p>
            <h1>Set up your honey shop.</h1>
            <p>Connect this local copy to MySQL and create its first administrator. This will not connect to or change the live website.</p>
            <?php foreach ($errors as $error): ?><div class="notice notice-error"><?= install_h($error) ?></div><?php endforeach; ?>
            <?php if ($success): ?>
                <div class="notice notice-success">Database and first administrator created.</div>
                <a class="button button-primary" href="index.php">Open Ngurdam Honey</a>
            <?php else: ?>
                <form method="post" class="installer-form" autocomplete="off">
                    <input type="hidden" name="_csrf" value="<?= install_h((string) $_SESSION['installer_csrf']) ?>">
                    <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                    <h2>MySQL connection</h2>
                    <div class="form-grid">
                        <label>Host<input name="db_host" value="<?= install_h((string) ($_POST['db_host'] ?? '127.0.0.1')) ?>" required></label>
                        <label>Port<input type="number" name="db_port" value="<?= install_h((string) ($_POST['db_port'] ?? '3306')) ?>" min="1" max="65535" required></label>
                        <label>Database name<input name="db_name" value="<?= install_h((string) ($_POST['db_name'] ?? 'ngurdam_honey')) ?>" required></label>
                        <label>MySQL username<input name="db_user" value="<?= install_h((string) ($_POST['db_user'] ?? 'root')) ?>" required></label>
                        <label class="span-two">MySQL password<input type="password" name="db_password" autocomplete="new-password"></label>
                    </div>
                    <h2>First administrator</h2>
                    <div class="form-grid">
                        <label class="span-two">Name<input name="admin_name" value="<?= install_h((string) ($_POST['admin_name'] ?? '')) ?>" required maxlength="120"></label>
                        <label class="span-two">Email address<input type="email" name="admin_email" value="<?= install_h((string) ($_POST['admin_email'] ?? '')) ?>" required autocomplete="email"></label>
                        <label>Password<input type="password" name="admin_password" minlength="12" required autocomplete="new-password"></label>
                        <label>Confirm password<input type="password" name="admin_password_confirm" minlength="12" required autocomplete="new-password"></label>
                    </div>
                    <button class="button button-primary button-wide" type="submit">Create local site</button>
                </form>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <p class="installer-footnote">This installation starts with public product information only. Customer accounts, orders, newsletter records, and audit history are not copied.</p>
</main>
</body>
</html>