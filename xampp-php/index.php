<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

if (!is_array($config)) {
    header('Location: ' . base_path() . '/install.php', true, 302);
    exit;
}

http_response_code(503);
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Ngurdam Pure Honey</title><link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>"></head>
<body class="installer-body"><main class="installer-shell"><a class="wordmark installer-wordmark" href="<?= e(url()) ?>"><span class="wordmark-mark">N</span><span>NGURDAM <small>PURE HONEY</small></span></a><section class="installer-panel"><p class="eyebrow">Building your local shop</p><h1>The XAMPP foundation is installed.</h1><p>The storefront and management pages are being added in the next implementation phase.</p></section></main></body>
</html>