<?php
/**
 * DIGIMADI — Dedicated PHP Subpages (About, Services, Packages)
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';
$siteData = require __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'site_data.php';

$slug = preg_replace('/[^a-z0-9_-]/i', '', (string) ($_GET['slug'] ?? 'about'));
if (!in_array($slug, ['about', 'services', 'packages'], true)) {
    $slug = 'about';
}

$activeSlug   = $slug;
$about        = $siteData['about'];
$capabilities = $siteData['capabilities'];
$packages     = $siteData['packages'];

$titles = [
    'about'    => 'About ' . SITE_NAME . ' — ' . $about['headline'],
    'services' => 'Our Services — ' . SITE_NAME,
    'packages' => 'Our Packages — ' . SITE_NAME,
];
$pageTitle = $titles[$slug];

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main id="top">
<?php if ($slug === 'about'): ?>

    <!-- =======================================================================
         ABOUT DIGIMADI
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light"><?= e($about['eyebrow']) ?></span>
            <h1 class="dm-hero-title"><?= e($about['headline']) ?></h1>
            <div class="dm-subpage-lead-grid">
                <?php foreach ($about['intro'] as $para): ?>
                    <p class="dm-subpage-para"><?= e($para) ?></p>
                <?php endforeach; ?>
            </div>
            <div class="dm-hero-cta-row">
                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Work With DIGIMADI</a>
                <a href="page.php?slug=services" class="dm-btn dm-btn-glass dm-btn-lg">Explore Our Services</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light dm-reveal">
        <div class="dm-container">
            <div class="dm-story-layout">
                <div>
                    <span class="dm-eyebrow-dark">Our Story</span>
                    <h2 class="dm-heading-dark">Technology should make life easier, businesses stronger, and possibilities greater.</h2>
                    <?php foreach ($about['story'] as $para): ?>
                        <p class="dm-body-dark"><?= e($para) ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="dm-story-media">
                    <img src="assets/images/hero-studio-reel.jpg" alt="DIGIMADI Creative and Technology Studio">
                </div>
            </div>

            <div class="dm-mv-grid">
                <article class="dm-mv-card is-dark">
                    <span class="dm-eyebrow-light">Our Mission</span>
                    <h3>Empowering Through Accessible Technology</h3>
                    <p><?= e($about['mission']) ?></p>
                </article>
                <article class="dm-mv-card">
                    <span class="dm-eyebrow-dark">Our Vision</span>
                    <h3>Excellence Across Web, Software &amp; Media</h3>
                    <p><?= e($about['vision']) ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-dark dm-reveal">
        <div class="dm-container">
            <div class="dm-section-head dm-center">
                <span class="dm-eyebrow-light">Our Core Values</span>
                <h2 class="dm-heading-light">Principles That Guide Every Build</h2>
            </div>

            <div class="dm-values-grid">
                <?php foreach ($about['values'] as $idx => $val): ?>
                    <article class="dm-value-card dm-reveal-child">
                        <span class="dm-value-num">0<?= $idx + 1 ?></span>
                        <h3><?= e($val['title']) ?></h3>
                        <p><?= e($val['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light dm-reveal">
        <div class="dm-container">
            <div class="dm-diff-grid">
                <div class="dm-diff-box">
                    <span class="dm-eyebrow-dark">Why We Are Different</span>
                    <h2>Tailored to Your Vision — Never One-Size-Fits-All.</h2>
                    <?php foreach ($about['different'] as $para): ?>
                        <p class="dm-body-dark"><?= e($para) ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="dm-promise-box">
                    <span class="dm-eyebrow-teal">Our Promise</span>
                    <h2>Digital Solutions That Make a Lasting Difference.</h2>
                    <p><?= e($about['promise']) ?></p>
                    <p class="dm-promise-closing"><?= e($about['closing']) ?></p>
                    <a href="index.php#contact" class="dm-btn dm-btn-primary">Start a Project</a>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($slug === 'services'): ?>

    <!-- =======================================================================
         OUR SERVICES — ALL 9 DETAILED OFFERINGS
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light">Our Services</span>
            <h1 class="dm-hero-title"><?= e($capabilities['heading']) ?></h1>
            <p class="dm-hero-subtitle"><?= e($capabilities['subtitle']) ?></p>
            <p class="dm-hero-sub-note">We combine modern technology, creativity, and professional development to deliver solutions that match your business needs.</p>
            <div class="dm-hero-cta-row">
                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Request a Consultation</a>
                <a href="page.php?slug=packages" class="dm-btn dm-btn-glass dm-btn-lg">View Our Packages</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-alabaster dm-reveal">
        <div class="dm-container">
            <div class="dm-services-stack">
                <?php foreach ($capabilities['items'] as $idx => $svc): ?>
                    <article class="dm-service-detail-card dm-reveal-child" id="<?= e($svc['id']) ?>">
                        <div class="dm-svc-media">
                            <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" loading="lazy">
                            <span class="dm-svc-num"><?= e($svc['num']) ?></span>
                        </div>
                        <div class="dm-svc-body">
                            <h2><?= e($svc['num']) ?>. <?= e($svc['title']) ?></h2>
                            <p><?= e($svc['description']) ?></p>
                            <div class="dm-svc-list-title">What This Includes:</div>
                            <ul class="dm-svc-bullets">
                                <?php foreach ($svc['deliverables'] as $bullet): ?>
                                    <li><?= e($bullet) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="index.php#contact" class="dm-btn dm-btn-outline-dark dm-btn-sm">Inquire About <?= e($svc['title']) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="dm-cta-banner dm-sub-cta" style="background-image: url('assets/images/cta-agency-hub.jpg');">
                <div class="dm-cta-scrim"></div>
                <div class="dm-cta-inner">
                    <div>
                        <span class="dm-eyebrow-teal">Need a Service That Is Not Listed?</span>
                        <h2>Let's discuss your idea and find the right digital solution for you.</h2>
                        <p>We understand that not every project fits into a standard category. If you have a unique idea, a special business requirement, or a project that requires a customized solution, contact DIGIMADI.</p>
                    </div>
                    <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Contact DIGIMADI</a>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($slug === 'packages'): ?>

    <!-- =======================================================================
         OUR PACKAGES — ALL 6 PACKAGES + CUSTOM QUOTATION CALLOUT
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light"><?= e($packages['eyebrow']) ?></span>
            <h1 class="dm-hero-title"><?= e($packages['heading']) ?></h1>
            <p class="dm-hero-subtitle"><?= e($packages['subtitle']) ?></p>
            <p class="dm-hero-sub-note">Whether you are an individual looking to create a personal website, a startup building its first online presence, or an established business looking for advanced digital solutions, we have options to help you get started.</p>
            <div class="dm-hero-cta-row">
                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Request Quotation</a>
                <a href="index.php#estimator" class="dm-btn dm-btn-glass dm-btn-lg">Open Scope Estimator</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light dm-reveal">
        <div class="dm-container">
            <div class="dm-pricing-grid">
                <?php foreach ($packages['tiers'] as $tier): ?>
                    <article class="dm-price-card <?= $tier['featured'] ? 'is-featured' : '' ?> dm-reveal-child">
                        <div class="dm-price-head">
                            <span class="dm-price-tag"><?= e($tier['tag']) ?></span>
                            <h3><?= e($tier['name']) ?></h3>
                            <div class="dm-price-figure">
                                <strong><?= e($tier['price']) ?></strong>
                                <span>&bull; <?= e($tier['unit']) ?></span>
                            </div>
                            <p><?= e($tier['summary']) ?></p>
                            <div class="dm-possible-label"><?= e($tier['badge']) ?>:</div>
                        </div>

                        <ul class="dm-price-features">
                            <?php foreach ($tier['features'] as $feat): ?>
                                <li><?= e($feat) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="index.php#contact"
                           class="dm-btn <?= $tier['featured'] ? 'dm-btn-primary' : 'dm-btn-outline-dark' ?> dm-w-full">
                            Request <?= e($tier['name']) ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="dm-package-custom-callout">
                <div>
                    <span class="dm-eyebrow-teal">Need Something Different?</span>
                    <h3>Let's Find the Right Package for You.</h3>
                    <p>Contact DIGIMADI today to discuss your project, understand your requirements, and receive a suitable quotation. <strong>Your budget. Your goals. Our digital solutions.</strong></p>
                    <p class="dm-package-disclaimer"><?= e($packages['disclaimer']) ?></p>
                </div>
                <div class="dm-package-callout-actions">
                    <a href="index.php#contact" class="dm-btn dm-btn-primary">Contact DIGIMADI</a>
                    <a href="index.php#estimator" class="dm-btn dm-btn-outline-dark">Scope Planner</a>
                </div>
            </div>
        </div>
    </section>

<?php endif; ?>
</main>

<?php
require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php';
