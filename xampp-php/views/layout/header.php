<?php
declare(strict_types=1);
$navigation = [
    ['home', 'Home', url()],
    ['products', 'Shop', url('products')],
    ['about', 'Our Story', url('about')],
    ['blog', 'Journal', url('blog')],
    ['contact', 'Contact', url('contact')],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription ?? '') ?>">
    <meta name="theme-color" content="#173a2b">
    <title><?= e($pageTitle ?? 'Ngurdam Pure Honey') ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset('assets/images/favicon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <script defer src="<?= e(asset('assets/js/storefront.js')) ?>"></script>
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="announcement"><span><?= e($siteBusiness['tagline'] ?? 'Pure. Natural. Goodness.') ?></span><span class="announcement-separator">·</span><span>Harvested in Gembu, Taraba</span></div>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url()) ?>" aria-label="Ngurdam Pure Honey home">
            <img class="brand-logo" src="<?= e(asset('assets/images/ngurdam-logo.png')) ?>" alt="Ngurdam Honey logo" width="58" height="58">
            <span class="brand-copy"><strong><?= e($siteBusiness['productName'] ?? 'NGURDAM HONEY') ?></strong><small><?= e($siteBusiness['tagline'] ?? 'Pure. Natural. Goodness.') ?></small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-navigation" aria-label="Open menu"><span></span><span></span><span></span></button>
        <nav class="main-navigation" id="main-navigation" aria-label="Main navigation">
            <?php foreach ($navigation as [$key, $label, $href]): ?>
                <a class="nav-link<?= $activePage === $key ? ' is-active' : '' ?>" href="<?= e($href) ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="nav-cta" href="<?= e(url('products')) ?>">Shop honey <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
<main id="main" class="site-main">