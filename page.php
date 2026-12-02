<?php
/**
 * DIGIMADI MEDIA — Modular Subpage Template Shell
 * Ready for upcoming custom pages (About, Services, Blog, Case Studies, etc.)
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';
$siteData = require __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'site_data.php';

$slug = preg_replace('/[^a-z0-9_-]/i', '', (string) ($_GET['slug'] ?? 'about'));
$pages = $siteData['pages'] ?? [];
$page = $pages[$slug] ?? reset($pages);

$pageTitle  = ($page['title'] ?? SITE_NAME);
$activeSlug = $slug;

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main class="dm-subpage-main">
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light"><?= e($page['eyebrow'] ?? 'DIGIMADI MEDIA') ?></span>
            <h1 class="dm-hero-title"><?= e($page['headline'] ?? 'Modular Subpage') ?></h1>
            <p class="dm-hero-subtitle"><?= e($page['description'] ?? '') ?></p>
            <div class="dm-hero-cta-row">
                <a href="index.php#top" class="dm-btn dm-btn-primary">Return to Home Experience</a>
                <a href="index.php#contact" class="dm-btn dm-btn-glass">Send Custom Brief</a>
            </div>
        </div>
    </section>
</main>

<?php
require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php';
