<?php
/**
 * DIGIMADI — Core Site Configuration & Runtime Bootstrap
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'DIGIMADI');
define('SITE_FULL_NAME', 'DIGIMADI MEDIA');
define('SITE_TAGLINE', 'Transforming Ideas Into Powerful Digital Experiences');
define('SITE_SLOGAN', 'Your Ideas. Our Technology. Endless Possibilities.');
define('SITE_DOMAIN', 'digimadimedia.com');
define('SITE_EMAIL', 'hello@digimadimedia.com');
define('SITE_PHONE', '+234 800 000 0000');
define('SITE_LOCATION', 'Digital Innovation & Creative Solutions');
define('ROOT_PATH', dirname(__DIR__));
define('STORAGE_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'storage');

/**
 * Brand Color Tokens (Derived from the DIGIMADI MEDIA identity)
 */
define('BRAND_COLORS', [
    'obsidian'     => '#070B10',
    'charcoal'     => '#0D131B',
    'surface_dark' => '#121A24',
    'white'        => '#FFFFFF',
    'alabaster'    => '#F5F7FA',
    'teal'         => '#00D4B4',
    'teal_deep'    => '#0EA5A4',
    'cobalt'       => '#0066FF',
    'slate_muted'  => '#94A3B8',
]);

/**
 * Navigation Configuration
 */
define('NAV_ITEMS', [
    ['label' => 'Home', 'href' => 'index.php#top', 'slug' => 'home'],
    [
        'label'    => 'Services',
        'href'     => 'page.php?slug=services',
        'slug'     => 'services',
        'children' => [
            ['label' => 'Website Design & Development', 'href' => 'page.php?slug=services#svc-web', 'desc' => 'Business, corporate, portfolio & custom web platforms'],
            ['label' => 'Mobile App Development', 'href' => 'page.php?slug=services#svc-mobile', 'desc' => 'Android, iOS, booking & shopping mobile apps'],
            ['label' => 'Custom Software & Automation', 'href' => 'page.php?slug=services#svc-software', 'desc' => 'Management systems, POS & workflow automation'],
            ['label' => 'All 9 Digital Services', 'href' => 'page.php?slug=services', 'desc' => 'UI/UX, branding, e-commerce, marketing & support'],
        ],
    ],
    ['label' => 'Portfolio', 'href' => 'index.php#portfolio', 'slug' => 'portfolio'],
    ['label' => 'Packages', 'href' => 'page.php?slug=packages', 'slug' => 'packages'],
    ['label' => 'About', 'href' => 'page.php?slug=about', 'slug' => 'about'],
    ['label' => 'Contact', 'href' => 'index.php#contact', 'slug' => 'contact'],
]);
