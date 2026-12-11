<?php
declare(strict_types=1);

function storefront_db(): ?PDO
{
    static $connection = false;
    if ($connection instanceof PDO) {
        return $connection;
    }
    if ($connection === null || !is_array($GLOBALS['config'] ?? null)) {
        return null;
    }
    try {
        $connection = Database::connect($GLOBALS['config']);
        return $connection;
    } catch (Throwable) {
        $connection = null;
        return null;
    }
}

function storefront_rows(string $sql, array $parameters = []): array
{
    $pdo = storefront_db();
    if (!$pdo instanceof PDO) {
        return [];
    }
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

function storefront_row(string $sql, array $parameters = []): ?array
{
    $pdo = storefront_db();
    if (!$pdo instanceof PDO) {
        return null;
    }
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($parameters);
        $row = $statement->fetch();
        return is_array($row) ? $row : null;
    } catch (Throwable) {
        return null;
    }
}

function storefront_setting(string $key, array $fallback = []): array
{
    $row = storefront_row('SELECT setting_value FROM site_settings WHERE setting_key = ? AND visibility = \'public\' LIMIT 1', [$key]);
    return json_setting(is_array($row) ? (string) ($row['setting_value'] ?? '') : null, $fallback);
}

function storefront_business(): array
{
    $fallback = [
        'productName' => 'NGURDAM HONEY',
        'legalName' => 'AB SARDAUNA NGURDAM VENTURES',
        'tagline' => 'Pure. Natural. Goodness.',
        'nafdacNumber' => 'A8-121062L',
        'origin' => 'Gembu, Sardauna Local Government Area, Taraba State, Nigeria',
        'originShort' => 'Gembu, Taraba State',
        'addressLine1' => 'Arkilla Area, Behind Alkanci Plaza',
        'addressLine2' => 'Wamakko Local Government Area',
        'addressLine3' => 'Sokoto State, Nigeria',
        'phones' => ['07019253574', '08035890705'],
        'whatsappNumber' => '234701925354',
        'email' => 'ngurdamhoney@gmail.com',
        'hours' => [
            ['day' => 'Monday – Friday', 'hours' => '9:00 AM – 6:00 PM'],
            ['day' => 'Saturday', 'hours' => '10:00 AM – 4:00 PM'],
            ['day' => 'Sunday', 'hours' => 'Closed'],
        ],
    ];
    $stored = storefront_setting('business', $fallback);
    return array_replace($fallback, $stored);
}

function storefront_social(): array
{
    return array_replace(
        ['facebook' => 'https://www.facebook.com/profile.php?id=61584423414429', 'instagram' => '#', 'twitter' => '#', 'tiktok' => '#'],
        storefront_setting('social', [])
    );
}

function storefront_footer(): array
{
    return array_replace(
        ['note' => 'Pure Nigerian honey, harvested by hand in Gembu and carefully packaged in Sokoto.', 'copyright' => 'AB Sardauna Ngurdam Ventures'],
        storefront_setting('footer', [])
    );
}

function storefront_home_settings(): array
{
    $fallback = [
        'heroTitle' => 'The taste of pure Nigerian honey, delivered.',
        'heroSubtitle' => 'Hand-harvested in the highlands of Gembu. Carefully packaged in Sokoto for families across Nigeria.',
        'heroSlides' => [
            ['image' => 'assets/images/photos/hero-pour.jpg', 'title' => 'The taste of pure Nigerian honey', 'subtitle' => 'Hand-poured, unfiltered.'],
            ['image' => 'assets/images/photos/jars-lineup.jpg', 'title' => 'For every household', 'subtitle' => 'Carefully packaged in Sokoto.'],
            ['image' => 'assets/images/photos/beekeeper.jpg', 'title' => 'Harvested by hand in Gembu', 'subtitle' => 'Taraba highlands.'],
        ],
    ];
    return array_replace($fallback, storefront_setting('home', $fallback));
}

function storefront_products(): array
{
    $products = storefront_rows('SELECT id, slug, name, description, price_kobo, stock_quantity, low_stock_threshold, image_path, category, size, container_type, package_size FROM products WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC');
    if ($products !== []) {
        return $products;
    }
    return [
        [
            'id' => 'a024022a-aa54-4061-a002-2859feffae99',
            'slug' => 'ngurdam-square-handle-1l',
            'name' => 'Ngurdam Honey — Square Handle Bottle',
            'description' => '100% pure, raw honey harvested in Gembu, Sardauna Local Government Area, Taraba State. Professionally packaged in Sokoto in a sturdy 1-litre Square Handle Bottle.',
            'price_kobo' => 600000,
            'stock_quantity' => 0,
            'low_stock_threshold' => 5,
            'image_path' => 'assets/images/photos/jars-lineup.jpg',
            'category' => null,
            'size' => '1 Litre',
            'container_type' => 'Square Handle Bottle',
            'package_size' => '1 Litre',
        ],
        [
            'id' => 'fb311745-7f4f-4298-ab5f-ca9eb8c33e2a',
            'slug' => 'ngurdam-classic-round-1l',
            'name' => 'Ngurdam Honey — Classic Round Bottle',
            'description' => '100% pure, raw honey harvested in Gembu, Sardauna Local Government Area, Taraba State. Professionally packaged in Sokoto in a sleek 1-litre Classic Round Bottle.',
            'price_kobo' => 600000,
            'stock_quantity' => 0,
            'low_stock_threshold' => 5,
            'image_path' => 'assets/images/photos/hero-pour.jpg',
            'category' => null,
            'size' => '1 Litre',
            'container_type' => 'Classic Round Bottle',
            'package_size' => '1 Litre',
        ],
    ];
}

function storefront_product(string $handle): ?array
{
    if ($handle === '') {
        return null;
    }
    $product = storefront_row('SELECT id, slug, name, description, price_kobo, stock_quantity, low_stock_threshold, image_path, category, size, container_type, package_size FROM products WHERE is_active = 1 AND (slug = ? OR id = ?) LIMIT 1', [$handle, $handle]);
    if ($product !== null) {
        return $product;
    }
    foreach (storefront_products() as $candidate) {
        if (hash_equals((string) $candidate['slug'], $handle) || hash_equals((string) $candidate['id'], $handle)) {
            return $candidate;
        }
    }
    return null;
}

function storefront_faqs(): array
{
    $items = storefront_rows('SELECT id, question, answer FROM faq_items WHERE is_active = 1 ORDER BY sort_order ASC, created_at ASC');
    return $items !== [] ? $items : [
        ['id' => 'faq-1', 'question' => 'Is Ngurdam Honey 100% pure?', 'answer' => 'Yes. Ngurdam Honey is raw, unprocessed honey, with no additives or preservatives.'],
        ['id' => 'faq-2', 'question' => 'Where is the honey sourced?', 'answer' => 'Our honey is harvested in Gembu, Sardauna Local Government Area, Taraba State, Nigeria.'],
        ['id' => 'faq-3', 'question' => 'Where is it packaged?', 'answer' => 'Ngurdam Honey is carefully packaged in Sokoto State.'],
        ['id' => 'faq-4', 'question' => 'Does natural honey crystallize?', 'answer' => 'Yes. Crystallization is natural. Place the closed container in warm water to restore a softer flow; do not microwave it.'],
        ['id' => 'faq-5', 'question' => 'How do I place an order?', 'answer' => 'Choose a product, add it to your basket, and continue to WhatsApp to confirm delivery and payment details.'],
        ['id' => 'faq-6', 'question' => 'How do I check delivery charges?', 'answer' => 'Delivery fees depend on your location and order size. Our team confirms the fee with you on WhatsApp before dispatch.'],
    ];
}

function storefront_blog_posts(): array
{
    $items = storefront_rows("SELECT id, slug, title, excerpt, body, image_path, published_at FROM blog_posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) ORDER BY published_at DESC, created_at DESC");
    if ($items !== []) {
        return $items;
    }
    return [
        ['id' => 'journal-1', 'slug' => 'raw-honey-and-the-gembu-highlands', 'title' => 'The taste of the Gembu highlands', 'excerpt' => 'A closer look at the landscape and careful harvest behind Ngurdam Pure Honey.', 'body' => 'Our honey begins in the highlands of Gembu, where local beekeepers work with the seasons and the surrounding landscape. Each harvest is handled with care before being packaged in Sokoto for households across Nigeria.', 'image_path' => 'assets/images/photos/beekeeper.jpg', 'published_at' => '2025-01-12 09:00:00'],
        ['id' => 'journal-2', 'slug' => 'how-to-store-natural-honey', 'title' => 'How to store natural honey', 'excerpt' => 'Simple ways to protect the flavour and texture of your honey at home.', 'body' => 'Keep honey tightly closed in a cool, dry place away from direct sunlight. Natural honey may crystallize over time. That is normal; warm the closed container gently in a bowl of warm water to soften it.', 'image_path' => 'assets/images/photos/jars-lineup.jpg', 'published_at' => '2025-01-05 09:00:00'],
        ['id' => 'journal-3', 'slug' => 'honey-in-your-everyday-kitchen', 'title' => 'A little honey in the everyday kitchen', 'excerpt' => 'Ideas for enjoying pure honey with breakfast, tea, and family recipes.', 'body' => 'A spoonful of honey can sweeten tea, finish a bowl of porridge, or bring a gentle floral note to a simple dressing. Start with a little and adjust to taste.', 'image_path' => 'assets/images/photos/lifestyle.jpg', 'published_at' => '2024-12-18 09:00:00'],
        ['id' => 'journal-4', 'slug' => 'what-honey-crystallization-means', 'title' => 'What honey crystallization means', 'excerpt' => 'Why natural honey can change texture and how to gently soften it.', 'body' => 'Crystallization is a natural change in texture that can happen over time. It does not mean the honey has spoiled. Place the sealed container in warm water and allow it to soften slowly.', 'image_path' => 'assets/images/photos/honeycomb.jpg', 'published_at' => '2024-12-08 09:00:00'],
        ['id' => 'journal-5', 'slug' => 'from-hive-to-sokoto', 'title' => 'From hive to Sokoto', 'excerpt' => 'The people and steps involved in bringing honey from Gembu to your home.', 'body' => 'The journey connects beekeepers in Gembu with careful packaging in Sokoto. Each container is checked and prepared before it begins its trip to a customer.', 'image_path' => 'assets/images/photos/drip.jpg', 'published_at' => '2024-11-24 09:00:00'],
        ['id' => 'journal-6', 'slug' => 'a-moment-for-honey-and-tea', 'title' => 'A moment for honey and tea', 'excerpt' => 'A simple, comforting way to enjoy a cup with Ngurdam Pure Honey.', 'body' => 'Stir honey into warm tea once it has cooled slightly, or drizzle it over a slice of fruit. Keep the honey container dry and clean between uses.', 'image_path' => 'assets/images/photos/wellness.jpg', 'published_at' => '2024-11-12 09:00:00'],
    ];
}

function storefront_blog_post(string $slug): ?array
{
    if ($slug === '') {
        return null;
    }
    $post = storefront_row("SELECT id, slug, title, excerpt, body, image_path, published_at FROM blog_posts WHERE slug = ? AND status = 'published' AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1", [$slug]);
    if ($post !== null) {
        return $post;
    }
    foreach (storefront_blog_posts() as $candidate) {
        if (hash_equals((string) $candidate['slug'], $slug)) {
            return $candidate;
        }
    }
    return null;
}

function storefront_testimonials(): array
{
    $items = storefront_rows('SELECT customer_name, quote, rating FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6');
    return $items !== [] ? $items : [
        ['customer_name' => 'Amina Ibrahim', 'quote' => 'The best honey I have tasted. Rich, pure, and lovely with breakfast.', 'rating' => 5],
        ['customer_name' => 'Chidi Okonkwo', 'quote' => 'The honey arrived well packed and the team kept me updated on WhatsApp.', 'rating' => 5],
        ['customer_name' => 'Fatima Yusuf', 'quote' => 'A trusted part of our kitchen. The natural flavour is wonderful.', 'rating' => 5],
    ];
}

function storefront_currency(int|string $kobo): string
{
    return money($kobo);
}

function storefront_product_url(array $product): string
{
    return url('product/' . rawurlencode((string) ($product['slug'] ?? $product['id'] ?? '')));
}

function storefront_whatsapp_url(string $message = ''): string
{
    $business = storefront_business();
    $number = preg_replace('/\D+/', '', (string) ($business['whatsappNumber'] ?? '')) ?? '';
    if ($number === '') {
        $phones = is_array($business['phones'] ?? null) ? $business['phones'] : [];
        $number = preg_replace('/\D+/', '', (string) ($phones[0] ?? '')) ?? '';
        if (str_starts_with($number, '0')) {
            $number = '234' . substr($number, 1);
        }
    }
    return 'https://wa.me/' . rawurlencode($number) . ($message === '' ? '' : '?text=' . rawurlencode($message));
}

function storefront_phone_href(string $phone): string
{
    $number = preg_replace('/[^0-9+]/', '', $phone) ?? '';
    return 'tel:' . $number;
}

function storefront_date(?string $date): string
{
    if ($date === null || $date === '') {
        return '';
    }
    $timestamp = strtotime($date);
    return $timestamp === false ? '' : date('F j, Y', $timestamp);
}

function storefront_text(string $text): string
{
    return nl2br(e($text), false);
}