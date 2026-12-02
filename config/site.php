<?php
/**
 * DIGIMADI MEDIA — Core Site Configuration & Runtime Bootstrap
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'DIGIMADI MEDIA');
define('SITE_TAGLINE', 'Digital Engineering, Brand & Media Systems');
define('SITE_DOMAIN', 'digimadimedia.com');
define('SITE_EMAIL', 'hello@digimadimedia.com');
define('SITE_PHONE', '+234 800 000 0000');
define('SITE_LOCATION', 'Lagos • Abuja • Remote Worldwide');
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
 * Subpages can be swapped from anchor routes to dedicated PHP templates via page.php
 */
define('NAV_ITEMS', [
    ['label' => 'Home', 'href' => 'index.php#top', 'slug' => 'home'],
    [
        'label'    => 'Services',
        'href'     => 'index.php#capabilities',
        'slug'     => 'services',
        'children' => [
            ['label' => 'Web Platforms & Architecture', 'href' => 'index.php#capabilities', 'desc' => 'High-speed custom websites & enterprise portals'],
            ['label' => 'Mobile App Engineering', 'href' => 'index.php#device-lab', 'desc' => 'Native-feel iOS & Android digital products'],
            ['label' => 'Digital Media & Brand Identity', 'href' => 'index.php#capabilities', 'desc' => 'Visual systems, UI/UX & motion direction'],
            ['label' => 'E-Commerce & Growth', 'href' => 'index.php#packages', 'desc' => 'Conversion-engineered storefronts & SEO'],
        ],
    ],
    ['label' => 'Portfolio', 'href' => 'index.php#portfolio', 'slug' => 'portfolio'],
    ['label' => 'Packages', 'href' => 'index.php#packages', 'slug' => 'packages'],
    ['label' => 'About', 'href' => 'page.php?slug=about', 'slug' => 'about'],
    ['label' => 'Contact', 'href' => 'index.php#contact', 'slug' => 'contact'],
]);
