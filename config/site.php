<?php
/**
 * DIGIMADI — Core Site Configuration & Runtime Bootstrap
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Security response headers (PHP fallback alongside .htaccess)
if (!headers_sent() && PHP_SAPI !== 'cli') {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

define('SITE_NAME', 'DIGIMADI');
define('SITE_FULL_NAME', 'DIGIMADI MEDIA');
define('SITE_TAGLINE', 'Transforming Ideas Into Powerful Digital Experiences');
define('SITE_SLOGAN', 'Your Ideas. Our Technology. Endless Possibilities.');
define('SITE_DOMAIN', 'digimadi.media');
define('SITE_EMAIL', 'hello@digimadi.media');
define('SITE_PHONE', '+234 902 209 0681');
define('SITE_PHONE_RAW', '09022090681');
define('SITE_WHATSAPP', 'https://wa.me/2349022090681?text=Hello%20DIGIMADI%2C%20I%20would%20like%20to%20discuss%20a%20digital%20project.');
define('SITE_LOCATION', 'Nigeria & Diaspora Digital Solutions');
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
 * Navigation Configuration (Shared Across Header Hover Menus & Mobile Drawer)
 */
define('NAV_ITEMS', [
    ['label' => 'Home', 'href' => 'index.php#top', 'slug' => 'home'],
    [
        'label'    => 'Services',
        'href'     => 'page.php?slug=services',
        'slug'     => 'services',
        'children' => [
            ['label' => 'Website Design & Development', 'href' => 'page.php?slug=services#svc-web', 'desc' => 'Business, real estate, hospital, diaspora & corporate web platforms'],
            ['label' => 'Mobile App Development', 'href' => 'page.php?slug=services#svc-mobile', 'desc' => 'Android, iOS, healthcare booking & shopping apps'],
            ['label' => 'Custom Software & Dashboards', 'href' => 'page.php?slug=services#svc-software', 'desc' => 'School, hospital, inventory, POS & admin software'],
            ['label' => 'UI/UX Design & Branding', 'href' => 'page.php?slug=services#svc-uiux', 'desc' => 'Interface systems, logos, brochures & brand identity'],
            ['label' => 'Digital Marketing & Google Profile', 'href' => 'page.php?slug=services#svc-marketing', 'desc' => 'SEO, Google Business Profile & local search growth'],
            ['label' => 'All 9 Digital Services', 'href' => 'page.php?slug=services', 'desc' => 'Complete overview, deliverables & why each matters'],
        ],
    ],
    [
        'label'    => 'Portfolio',
        'href'     => 'page.php?slug=portfolio',
        'slug'     => 'portfolio',
        'children' => [
            ['label' => 'Live Client Launches', 'href' => 'page.php?slug=portfolio#live-clients', 'desc' => 'zubbyteck.com, skygadgetshub.com, mirabeautytouch.com & imolites.org'],
            ['label' => 'Industry Solutions Built', 'href' => 'page.php?slug=portfolio#industry-showcase', 'desc' => 'Real estate, hospital systems, hair brands, fintech & stores'],
            ['label' => 'Featured Home Showcase', 'href' => 'index.php#portfolio', 'desc' => 'Interactive showcase & solution previews on homepage'],
        ],
    ],
    [
        'label'    => 'Packages',
        'href'     => 'page.php?slug=packages',
        'slug'     => 'packages',
        'children' => [
            ['label' => 'Website & App Packages', 'href' => 'page.php?slug=packages', 'desc' => 'Full pricing tables from ₦300,000 ($200 USD) & add-ons'],
            ['label' => 'How Packages & Timing Work', 'href' => 'page.php?slug=packages#timelines', 'desc' => 'Fast-track, Standard 2–4 weeks & 1–3 month custom delivery'],
            ['label' => 'Interactive Price Calculator', 'href' => 'index.php#estimator', 'desc' => 'Calculate exact NGN / USD total & 60% deposit instantly'],
        ],
    ],
    [
        'label'    => 'About',
        'href'     => 'page.php?slug=about',
        'slug'     => 'about',
        'children' => [
            ['label' => 'Our Story, Mission & Vision', 'href' => 'page.php?slug=about', 'desc' => 'Who DIGIMADI is, our 6 core values & why we build different'],
            ['label' => 'Why Websites & Google Matter', 'href' => 'page.php?slug=about#growth-guides', 'desc' => 'Guides on Google Business Profile, security & ownership'],
        ],
    ],
    ['label' => 'Contact', 'href' => 'index.php#contact', 'slug' => 'contact'],
]);
