<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

if (!is_array($config)) {
    header('Location: ' . base_path() . '/install.php', true, 302);
    exit;
}

$storefront = __DIR__ . '/app/storefront.php';
require_once $storefront;

$path = current_path();
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
$page = $segments[0] ?? 'home';
$slug = $segments[1] ?? '';
$routes = [
    'home' => ['view' => 'home.php', 'title' => 'Pure Raw Nigerian Honey from Gembu, Taraba', 'description' => 'Hand-harvested Ngurdam Pure Honey from Gembu, carefully packaged in Sokoto for families across Nigeria.'],
    'products' => ['view' => 'products.php', 'title' => 'Shop Ngurdam Pure Honey', 'description' => 'Browse the Square Handle and Classic Round 1 Litre bottles of Ngurdam Pure Honey.'],
    'product' => ['view' => 'product.php', 'title' => 'Ngurdam Pure Honey', 'description' => 'Learn about Ngurdam Pure Honey, harvested in Gembu and carefully packaged in Sokoto.'],
    'about' => ['view' => 'about.php', 'title' => 'Our Story', 'description' => 'Meet the people and process behind Ngurdam Pure Honey from Gembu, Taraba.'],
    'blog' => ['view' => 'blog.php', 'title' => 'Stories from the Apiary', 'description' => 'Journal stories, recipes, and dispatches from the home of Ngurdam Honey.'],
    'contact' => ['view' => 'contact.php', 'title' => 'Contact Ngurdam Honey', 'description' => 'Talk to the Ngurdam Honey team on WhatsApp or by phone.'],
    'faq' => ['view' => 'faq.php', 'title' => 'Frequently Asked Questions', 'description' => 'Answers about Ngurdam Honey, orders, care, and delivery.'],
    'shipping' => ['view' => 'shipping.php', 'title' => 'Shipping and Delivery', 'description' => 'Nationwide delivery details for Ngurdam Pure Honey.'],
    'returns' => ['view' => 'returns.php', 'title' => 'Returns and Refunds', 'description' => 'Our quality guarantee and return policy.'],
    'privacy' => ['view' => 'privacy.php', 'title' => 'Privacy Policy', 'description' => 'How this local Ngurdam Honey website handles customer information.'],
    'terms' => ['view' => 'terms.php', 'title' => 'Terms and Conditions', 'description' => 'Terms for using the Ngurdam Honey website and placing an order.'],
];

if ($page === 'product') {
    $currentProduct = storefront_product($slug);
    if ($currentProduct === null) {
        http_response_code(404);
        $page = 'not-found';
        $route = ['view' => 'not-found.php', 'title' => 'Product not found', 'description' => 'This honey product could not be found.'];
    } else {
        $route = $routes['product'];
        $route['title'] = (string) $currentProduct['name'];
    }
} elseif (!isset($routes[$page])) {
    http_response_code(404);
    $page = 'not-found';
    $route = ['view' => 'not-found.php', 'title' => 'Page not found', 'description' => 'The page you are looking for could not be found.'];
} else {
    $route = $routes[$page];
}

if ($page === 'blog' && $slug !== '') {
    $blogArticle = storefront_blog_post($slug);
    if ($blogArticle === null) {
        http_response_code(404);
        $page = 'not-found';
        $route = ['view' => 'not-found.php', 'title' => 'Story not found', 'description' => 'This journal story could not be found.'];
    } else {
        $route['title'] = (string) $blogArticle['title'];
    }
}

$siteBusiness = storefront_business();
$siteSocial = storefront_social();
$siteFooter = storefront_footer();
$homeSettings = storefront_home_settings();
$pageTitle = $route['title'] . ' | ' . ($siteBusiness['productName'] ?? 'Ngurdam Pure Honey');
$pageDescription = $route['description'];
$activePage = $page === 'home' ? 'home' : $page;
$viewFile = __DIR__ . '/views/pages/' . $route['view'];

require __DIR__ . '/views/layout/header.php';
require $viewFile;
require __DIR__ . '/views/layout/footer.php';