<?php
/**
 * DIGIMADI — Dedicated PHP Subpages (About, Services, Portfolio, Packages)
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';
$siteData = require __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'site_data.php';

$slug = preg_replace('/[^a-z0-9_-]/i', '', (string) ($_GET['slug'] ?? 'about'));
if (!in_array($slug, ['about', 'services', 'portfolio', 'packages'], true)) {
    $slug = 'about';
}

$activeSlug   = $slug;
$about        = $siteData['about'];
$capabilities = $siteData['capabilities'];
$portfolio    = $siteData['portfolio'];
$packages     = $siteData['packages'];
$guides       = $siteData['guides'];
$faqs         = $siteData['faqs'];

$titles = [
    'about'     => 'About ' . SITE_NAME . ' (' . SITE_DOMAIN . ') — ' . $about['headline'],
    'services'  => 'Our Services — ' . SITE_NAME . ' (' . SITE_DOMAIN . ')',
    'portfolio' => 'Portfolio & Live Client Builds — ' . SITE_NAME . ' (' . SITE_DOMAIN . ')',
    'packages'  => 'Our Packages & Pricing — ' . SITE_NAME . ' (' . SITE_DOMAIN . ')',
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
                <a href="page.php?slug=portfolio" class="dm-btn dm-btn-ghost dm-btn-lg">See Live Client Builds</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light">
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
                    <img src="assets/images/showcase-uiux.jpg" alt="DIGIMADI UI/UX and Engineering Studio">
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

    <section class="dm-section dm-section-dark">
        <div class="dm-container">
            <div class="dm-section-head dm-center">
                <span class="dm-eyebrow-light">Our Core Values</span>
                <h2 class="dm-heading-light">Principles That Guide Every Build</h2>
            </div>

            <div class="dm-values-grid">
                <?php foreach ($about['values'] as $idx => $val): ?>
                    <article class="dm-value-card">
                        <span class="dm-value-num">0<?= $idx + 1 ?></span>
                        <h3><?= e($val['title']) ?></h3>
                        <p><?= e($val['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light" id="growth-guides">
        <div class="dm-container">
            <div class="dm-diff-grid">
                <div class="dm-diff-box">
                    <span class="dm-eyebrow-dark">Why We Are Different</span>
                    <h2>Tailored to Your Vision &mdash; Never One-Size-Fits-All.</h2>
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

            <div class="dm-guides-wrap">
                <div class="dm-guides-head">
                    <span class="dm-eyebrow-dark">Why Digital Presence &amp; Security Matter</span>
                    <h3>Practical Insights Before You Build</h3>
                </div>
                <div class="dm-guides-grid">
                    <?php foreach ($guides as $guide): ?>
                        <article class="dm-guide-card">
                            <span class="dm-pill-tag"><?= e($guide['tag']) ?></span>
                            <h4><?= e($guide['title']) ?></h4>
                            <p><?= e($guide['summary']) ?></p>
                            <ul class="dm-guide-points">
                                <?php foreach ($guide['points'] as $pt): ?>
                                    <li><?= e($pt) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($slug === 'services'): ?>

    <!-- =======================================================================
         OUR SERVICES — ALL 9 DETAILED OFFERINGS + QUICK JUMP
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light">Our Services</span>
            <h1 class="dm-hero-title"><?= e($capabilities['heading']) ?></h1>
            <p class="dm-hero-subtitle"><?= e($capabilities['subtitle']) ?></p>
            <p class="dm-hero-sub-note">Select any service below to explore deliverables, why businesses depend on it, and how DIGIMADI builds it cleanly for desktop and mobile.</p>
            <div class="dm-hero-cta-row">
                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Request a Consultation</a>
                <a href="page.php?slug=packages" class="dm-btn dm-btn-glass dm-btn-lg">View Our Packages</a>
                <a href="index.php#estimator" class="dm-btn dm-btn-ghost dm-btn-lg">Estimate Project Cost</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-alabaster">
        <div class="dm-container">
            <div class="dm-svc-jump-bar" aria-label="Jump to service">
                <?php foreach ($capabilities['items'] as $svc): ?>
                    <a href="#<?= e($svc['id']) ?>" class="dm-svc-jump-pill">
                        <span><?= e($svc['num']) ?></span>
                        <?= e($svc['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="dm-services-stack">
                <?php foreach ($capabilities['items'] as $svc): ?>
                    <article class="dm-service-detail-card" id="<?= e($svc['id']) ?>">
                        <div class="dm-svc-media">
                            <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" loading="lazy">
                            <span class="dm-svc-num"><?= e($svc['num']) ?></span>
                        </div>
                        <div class="dm-svc-body">
                            <h2><?= e($svc['num']) ?>. <?= e($svc['title']) ?></h2>
                            <p><?= e($svc['description']) ?></p>
                            <?php if (!empty($svc['why_needed'])): ?>
                                <div class="dm-svc-why">
                                    <strong>Why Businesses Invest In This:</strong>
                                    <?= e($svc['why_needed']) ?>
                                </div>
                            <?php endif; ?>
                            <div class="dm-svc-list-title">What This Includes:</div>
                            <ul class="dm-svc-bullets">
                                <?php foreach ($svc['deliverables'] as $bullet): ?>
                                    <li><?= e($bullet) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="dm-svc-card-actions">
                                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-sm">Request <?= e($svc['title']) ?></a>
                                <a href="index.php#estimator" class="dm-btn dm-btn-outline-dark dm-btn-sm">Calculate Price</a>
                            </div>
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
                        <p>If you have a custom workflow, unique portal concept, or multi-service scope, contact DIGIMADI for a tailored proposal.</p>
                    </div>
                    <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Contact DIGIMADI</a>
                </div>
            </div>
        </div>
    </section>

<?php elseif ($slug === 'portfolio'): ?>

    <!-- =======================================================================
         OUR PORTFOLIO — LIVE CLIENT WEBSITES & INDUSTRY SOLUTIONS
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero" id="live-clients">
        <div class="dm-container">
            <span class="dm-eyebrow-light">DIGIMADI Portfolio &amp; Client Launches</span>
            <h1 class="dm-hero-title">Live Websites, UI/UX Systems &amp; Industry Platforms.</h1>
            <p class="dm-hero-subtitle">Explore verified production websites launched by DIGIMADI alongside full architectural showcases across real estate, healthcare, beauty, e-commerce, banking dashboards, and community portals.</p>
            <div class="dm-hero-cta-row">
                <a href="https://zubbyteck.com" target="_blank" rel="noopener" class="dm-btn dm-btn-primary dm-btn-lg">Visit zubbyteck.com &rarr;</a>
                <a href="https://skygadgetshub.com" target="_blank" rel="noopener" class="dm-btn dm-btn-primary dm-btn-lg">Visit skygadgetshub.com &rarr;</a>
                <a href="https://mirabeautytouch.com" target="_blank" rel="noopener" class="dm-btn dm-btn-glass dm-btn-lg">mirabeautytouch.com &rarr;</a>
                <a href="https://imolites.org" target="_blank" rel="noopener" class="dm-btn dm-btn-glass dm-btn-lg">imolites.org &rarr;</a>
                <a href="index.php#contact" class="dm-btn dm-btn-ghost dm-btn-lg">Request Your Build</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-alabaster" id="industry-showcase">
        <div class="dm-container">
            <div class="dm-portfolio-head">
                <div>
                    <span class="dm-eyebrow-dark"><?= e($portfolio['eyebrow']) ?></span>
                    <h2 class="dm-heading-dark">Browse Projects by Category</h2>
                    <p class="dm-sub-dark"><?= e($portfolio['subtitle']) ?></p>
                </div>

                <div class="dm-filter-bar" role="group" aria-label="Filter solutions by category">
                    <?php foreach ($portfolio['filters'] as $idx => $filter): ?>
                        <button type="button"
                                class="dm-filter-btn <?= $idx === 0 ? 'is-active' : '' ?>"
                                data-filter="<?= e($filter) ?>">
                            <?= e($filter) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="dm-portfolio-grid" id="dmPortfolioGrid">
                <?php foreach ($portfolio['projects'] as $project): ?>
                    <?php $liveUrl = safe_url($project['live_url'] ?? ''); ?>
                    <article class="dm-project-card"
                             data-category="<?= e($project['category']) ?>">
                        <div class="dm-project-media">
                            <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                            <span class="dm-project-year <?= $project['year'] === 'LIVE' ? 'is-live' : '' ?>"><?= e($project['year']) ?></span>
                        </div>
                        <div class="dm-project-body">
                            <div class="dm-project-meta">
                                <span class="dm-pill-tag"><?= e($project['category']) ?></span>
                                <span class="dm-project-client"><?= e($project['client']) ?></span>
                            </div>
                            <h3><?= e($project['title']) ?></h3>
                            <p><?= e($project['summary']) ?></p>

                            <div class="dm-project-foot">
                                <div class="dm-project-impact">
                                    <strong><?= e($project['impact']) ?></strong>
                                </div>
                                <div class="dm-project-btns">
                                    <?php if ($liveUrl !== ''): ?>
                                        <a href="<?= e($liveUrl) ?>" target="_blank" rel="noopener" class="dm-btn dm-btn-primary dm-btn-sm">
                                            Visit Live &rarr;
                                        </a>
                                    <?php endif; ?>
                                    <button type="button"
                                            class="dm-btn dm-btn-outline-dark dm-btn-sm dm-inspect-case"
                                            data-case='<?= e(json_encode($project, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'>
                                        Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php elseif ($slug === 'packages'): ?>

    <!-- =======================================================================
         OUR PACKAGES — +50% UPDATED PRICING, TIMELINES & TERMS
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-subpage-hero">
        <div class="dm-container">
            <span class="dm-eyebrow-light"><?= e($packages['eyebrow']) ?></span>
            <h1 class="dm-hero-title"><?= e($packages['heading']) ?></h1>
            <p class="dm-hero-subtitle">At DIGIMADI, we offer premium digital solutions designed for businesses, entrepreneurs, startups, and institutions — starting from ₦300,000 ($200 USD).</p>
            <p class="dm-hero-sub-note">Choose a transparent package, match it with Fast-Track, Standard (2–4 weeks), or Long-Term (1–3 months) scheduling, or calculate your exact custom estimate live.</p>
            <div class="dm-hero-cta-row">
                <a href="index.php#estimator" class="dm-btn dm-btn-primary dm-btn-lg">Open Scope &amp; Price Calculator</a>
                <a href="index.php#contact" class="dm-btn dm-btn-glass dm-btn-lg">Start Your Project</a>
            </div>
        </div>
    </section>

    <section class="dm-section dm-section-light">
        <div class="dm-container">
            <?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'pricing_section.php'; ?>
        </div>
    </section>

<?php endif; ?>
</main>

<?php
require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php';
