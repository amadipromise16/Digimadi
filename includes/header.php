<?php
/**
 * DIGIMADI MEDIA — Global HTML Head, Preloader & Sticky Header Template
 *
 * Expected variables:
 *   $pageTitle (string)
 *   $activeSlug (string)
 */

declare(strict_types=1);

$pageTitle  = $pageTitle ?? (SITE_NAME . ' — ' . SITE_TAGLINE);
$activeSlug = $activeSlug ?? 'home';
$csrf       = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DIGIMADI MEDIA (digimadi.media) engineers high-converting websites, Android & iOS mobile apps, Google Business Profiles, UI/UX design, e-commerce platforms, and custom business software.">
    <meta name="theme-color" content="#070B10">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="assets/images/digimadi-mark.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css?v=2.1.0">
</head>
<body class="dm-body" data-csrf="<?= e($csrf) ?>">

<!-- Sticky Navigation Bar -->
<header class="dm-header" id="dmHeader">
    <div class="dm-container dm-header-inner">
        <a href="index.php#top" class="dm-brand" aria-label="DIGIMADI MEDIA Home">
            <img src="assets/images/digimadi-mark.png" alt="DIGIMADI MEDIA Emblem" class="dm-brand-mark">
            <span class="dm-brand-text">
                <strong>DIGIMADI</strong>
                <small>DIGIMADI.MEDIA</small>
            </span>
        </a>

        <nav class="dm-nav" aria-label="Primary Navigation">
            <?php foreach (NAV_ITEMS as $item): ?>
                <?php $hasChildren = !empty($item['children']); ?>
                <div class="dm-nav-item <?= $hasChildren ? 'has-dropdown' : '' ?>">
                    <a href="<?= e($item['href']) ?>"
                       class="dm-nav-link <?= $activeSlug === $item['slug'] ? 'is-active' : '' ?>">
                        <?= e($item['label']) ?>
                        <?php if ($hasChildren): ?>
                            <svg class="dm-chevron" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        <?php endif; ?>
                    </a>

                    <?php if ($hasChildren): ?>
                        <div class="dm-dropdown" role="menu">
                            <?php foreach ($item['children'] as $child): ?>
                                <a href="<?= e($child['href']) ?>" class="dm-dropdown-item" role="menuitem">
                                    <strong><?= e($child['label']) ?></strong>
                                    <span><?= e($child['desc']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="dm-header-actions">
            <a href="index.php#estimator" class="dm-btn dm-btn-ghost dm-btn-sm dm-hide-sm">Estimate Scope</a>
            <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-sm">
                <span>Start a Project</span>
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <button type="button" class="dm-menu-toggle" id="dmMenuToggle" aria-label="Open navigation menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<!-- Full-Height Mobile Drawer with Interactive Accordions -->
<aside class="dm-drawer" id="dmDrawer" aria-hidden="true">
    <div class="dm-drawer-head">
        <a href="index.php#top" class="dm-brand" data-drawer-close>
            <img src="assets/images/digimadi-mark.png" alt="DIGIMADI MEDIA" class="dm-brand-mark">
            <span class="dm-brand-text">
                <strong>DIGIMADI</strong>
                <small>DIGIMADI.MEDIA</small>
            </span>
        </a>
        <button type="button" class="dm-drawer-close" id="dmDrawerClose" aria-label="Close navigation menu">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    <div class="dm-drawer-links">
        <?php foreach (NAV_ITEMS as $item): ?>
            <?php $hasChildren = !empty($item['children']); ?>
            <?php if ($hasChildren): ?>
                <div class="dm-drawer-group">
                    <div class="dm-drawer-row">
                        <a href="<?= e($item['href']) ?>" class="dm-drawer-link <?= $activeSlug === $item['slug'] ? 'is-active' : '' ?>" data-drawer-close>
                            <span><?= e($item['label']) ?></span>
                        </a>
                        <button type="button" class="dm-drawer-acc-btn" aria-expanded="false" aria-label="Expand <?= e($item['label']) ?> submenu">
                            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    <div class="dm-drawer-sublinks">
                        <?php foreach ($item['children'] as $child): ?>
                            <a href="<?= e($child['href']) ?>" class="dm-drawer-sublink" data-drawer-close>
                                <strong><?= e($child['label']) ?></strong>
                                <small><?= e($child['desc']) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= e($item['href']) ?>" class="dm-drawer-link dm-drawer-single <?= $activeSlug === $item['slug'] ? 'is-active' : '' ?>" data-drawer-close>
                    <span><?= e($item['label']) ?></span>
                    <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M6 3l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="dm-drawer-foot">
        <a href="<?= e(SITE_WHATSAPP) ?>" target="_blank" rel="noopener" class="dm-btn dm-btn-whatsapp dm-w-full" data-drawer-close>WhatsApp <?= e(SITE_PHONE_RAW) ?></a>
        <a href="index.php#estimator" class="dm-btn dm-btn-outline dm-w-full" data-drawer-close>Build Scope Estimate</a>
        <a href="index.php#contact" class="dm-btn dm-btn-primary dm-w-full" data-drawer-close>Start Your Project</a>
        <p class="dm-drawer-meta"><?= e(SITE_EMAIL) ?> &bull; <?= e(SITE_PHONE) ?></p>
    </div>
</aside>
<div class="dm-drawer-backdrop" id="dmDrawerBackdrop"></div>
