<?php
/**
 * DIGIMADI — Flagship Home Experience
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';
$siteData = require __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'site_data.php';

$pageTitle  = SITE_NAME . ' — ' . SITE_TAGLINE;
$activeSlug = 'home';

$hero         = $siteData['hero'];
$overview     = $siteData['overview'];
$capabilities = $siteData['capabilities'];
$portfolio    = $siteData['portfolio'];
$deviceLab    = $siteData['device_lab'];
$packages     = $siteData['packages'];
$testimonials = $siteData['testimonials'];
$faqs         = $siteData['faqs'];

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main id="top">

    <!-- =======================================================================
         BAND 1: HERO WITH 3-SECOND LAPTOP OPENING & CYCLING REEL (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-hero">
        <div class="dm-hero-backdrop" aria-hidden="true">
            <?php foreach ($hero['reel_scenes'] as $idx => $scene): ?>
                <div class="dm-backdrop-slide <?= $idx === 0 ? 'is-active' : '' ?>"
                     style="background-image: url('<?= e($scene['image']) ?>');"></div>
            <?php endforeach; ?>
            <div class="dm-hero-scrim"></div>
            <div class="dm-hero-grid"></div>
        </div>

        <div class="dm-container dm-hero-grid-layout">
            <div class="dm-hero-copy">
                <div class="dm-eyebrow-pill">
                    <span class="dm-pulse-dot" aria-hidden="true"></span>
                    <span><?= e($hero['badge']) ?></span>
                </div>

                <h1 class="dm-hero-title">
                    <?= e($hero['headline_a']) ?>
                    <span class="dm-gradient-text"><?= e($hero['headline_b']) ?></span>
                    <?= e($hero['headline_c']) ?>
                </h1>

                <p class="dm-hero-subtitle"><?= e($hero['subheadline']) ?></p>

                <div class="dm-hero-cta-row">
                    <a href="<?= e($hero['cta_primary']['href']) ?>" class="dm-btn dm-btn-primary dm-btn-lg">
                        <span><?= e($hero['cta_primary']['label']) ?></span>
                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <a href="<?= e($hero['cta_secondary']['href']) ?>" class="dm-btn dm-btn-glass dm-btn-lg">
                        <span><?= e($hero['cta_secondary']['label']) ?></span>
                    </a>
                    <button type="button" class="dm-btn dm-btn-ghost dm-btn-lg" id="dmOpenReelBtn">
                        <span class="dm-play-circle" aria-hidden="true">
                            <svg viewBox="0 0 12 12" fill="currentColor"><path d="M3 2.2v7.6L9.5 6 3 2.2z"/></svg>
                        </span>
                        <span><?= e($hero['reel_button']) ?></span>
                    </button>
                </div>

                <div class="dm-hero-trust">
                    <div class="dm-avatar-stack" aria-hidden="true">
                        <span>DM</span>
                        <span>UI</span>
                        <span>APP</span>
                        <span>DEV</span>
                    </div>
                    <div class="dm-trust-copy">
                        <div class="dm-trust-stars">
                            <strong><?= e(SITE_SLOGAN) ?></strong>
                        </div>
                        <small><?= e($hero['trust_note']) ?></small>
                    </div>
                </div>
            </div>

            <!-- 3-Second 3D Animated Laptop Opening + Device Showcase Stage -->
            <div class="dm-hero-stage" id="dmHeroStage">
                <div class="dm-stage-glow" aria-hidden="true"></div>

                <div class="dm-laptop-wrap" id="dmLaptopStage">
                    <div class="dm-laptop-lid">
                        <div class="dm-laptop-cover">
                            <img src="assets/images/digimadi-mark.png" alt="" class="dm-lid-crest">
                            <span>DIGIMADI MEDIA</span>
                        </div>
                        <div class="dm-laptop-screen">
                            <div class="dm-screen-topbar">
                                <span class="dm-dots"><i></i><i></i><i></i></span>
                                <span class="dm-url-pill">digimadimedia.com</span>
                                <span class="dm-live-pill">LIVE REEL</span>
                            </div>

                            <div class="dm-screen-viewport">
                                <?php foreach ($hero['reel_scenes'] as $idx => $scene): ?>
                                    <figure class="dm-reel-frame <?= $idx === 0 ? 'is-active' : '' ?>"
                                            data-scene-index="<?= $idx ?>">
                                        <img src="<?= e($scene['image']) ?>" alt="<?= e($scene['title']) ?>">
                                        <figcaption class="dm-frame-overlay">
                                            <span class="dm-frame-badge"><?= e($scene['code']) ?> &bull; <?= e($scene['tag']) ?></span>
                                            <strong><?= e($scene['title']) ?></strong>
                                            <small><?= e($scene['metric']) ?></small>
                                        </figcaption>
                                    </figure>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="dm-laptop-base">
                        <div class="dm-laptop-notch"></div>
                    </div>
                </div>

                <div class="dm-stage-phone" aria-hidden="true">
                    <div class="dm-phone-notch"></div>
                    <div class="dm-phone-body">
                        <img src="assets/images/digimadi-mark.png" alt="" class="dm-phone-logo">
                        <span class="dm-phone-label">DIGIMADI Studio</span>
                        <div class="dm-phone-bars">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <strong id="dmStageMetric"><?= e($hero['reel_scenes'][0]['metric']) ?></strong>
                    </div>
                </div>

                <div class="dm-reel-switcher" role="tablist" aria-label="Hero showcase scenes">
                    <?php foreach ($hero['reel_scenes'] as $idx => $scene): ?>
                        <button type="button"
                                class="dm-scene-tab <?= $idx === 0 ? 'is-active' : '' ?>"
                                data-scene-target="<?= $idx ?>"
                                role="tab"
                                aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>">
                            <span class="dm-scene-code"><?= e($scene['code']) ?></span>
                            <span class="dm-scene-name"><?= e($scene['tag']) ?></span>
                            <span class="dm-scene-line"><i></i></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="dm-marquee" aria-label="Core studio capabilities">
            <div class="dm-marquee-track">
                <?php for ($loop = 0; $loop < 2; $loop++): ?>
                    <?php foreach ($hero['marquee_items'] as $mItem): ?>
                        <span class="dm-marquee-item">
                            <i></i>
                            <?= e($mItem) ?>
                        </span>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 2: WE BUILD MORE THAN WEBSITES / WHY DIGIMADI (WHITE)
    ======================================================================== -->
    <section class="dm-section dm-section-light dm-reveal" id="overview">
        <div class="dm-container">
            <div class="dm-split-intro">
                <div>
                    <span class="dm-eyebrow-dark"><?= e($overview['eyebrow']) ?></span>
                    <h2 class="dm-heading-dark"><?= e($overview['heading']) ?></h2>
                    <p class="dm-intro-lead"><?= e($overview['lead']) ?></p>
                </div>
                <div class="dm-intro-aside">
                    <p><?= e($overview['description']) ?></p>
                    <a href="page.php?slug=about" class="dm-link-arrow">
                        Read About DIGIMADI
                        <svg viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <div class="dm-metric-grid">
                <?php foreach ($overview['metrics'] as $m): ?>
                    <article class="dm-metric-card accent-<?= e($m['accent']) ?> dm-reveal-child">
                        <div class="dm-metric-top">
                            <span class="dm-metric-val"><?= e($m['value']) ?></span>
                            <span class="dm-metric-label"><?= e($m['label']) ?></span>
                        </div>
                        <p class="dm-metric-detail"><?= e($m['detail']) ?></p>
                        <div class="dm-metric-thumb">
                            <img src="<?= e($m['preview']) ?>" alt="<?= e($m['label']) ?>" loading="lazy">
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 3: WHAT WE DO — ALL 9 INTERACTIVE SERVICES (CHARCOAL)
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-reveal" id="capabilities">
        <div class="dm-container">
            <div class="dm-section-head-split">
                <div>
                    <span class="dm-eyebrow-light"><?= e($capabilities['eyebrow']) ?></span>
                    <h2 class="dm-heading-light"><?= e($capabilities['heading']) ?></h2>
                    <p class="dm-sub-light"><?= e($capabilities['subtitle']) ?></p>
                </div>
                <a href="page.php?slug=services" class="dm-btn dm-btn-glass">View All 9 Services</a>
            </div>

            <div class="dm-cap-layout">
                <div class="dm-cap-list dm-cap-list-scroll" role="tablist" aria-label="DIGIMADI Services">
                    <?php foreach ($capabilities['items'] as $idx => $cap): ?>
                        <button type="button"
                                class="dm-cap-item <?= $idx === 0 ? 'is-active' : '' ?>"
                                data-cap-index="<?= $idx ?>"
                                role="tab"
                                aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>">
                            <span class="dm-cap-num"><?= e($cap['num']) ?></span>
                            <span class="dm-cap-meta">
                                <strong><?= e($cap['title']) ?></strong>
                                <small><?= e($cap['short']) ?></small>
                            </span>
                            <svg class="dm-cap-arrow" viewBox="0 0 16 16" fill="none">
                                <path d="M5 3l6 5-6 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="dm-cap-stage">
                    <?php $firstCap = $capabilities['items'][0]; ?>
                    <div class="dm-cap-visual">
                        <img id="dmCapImg" src="<?= e($firstCap['image']) ?>" alt="<?= e($firstCap['title']) ?>">
                        <span class="dm-cap-badge" id="dmCapNum"><?= e($firstCap['num']) ?> / SERVICE</span>
                    </div>
                    <div class="dm-cap-content">
                        <h3 id="dmCapTitle"><?= e($firstCap['title']) ?></h3>
                        <p id="dmCapDesc"><?= e($firstCap['description']) ?></p>
                        <div class="dm-cap-chips" id="dmCapChips">
                            <?php foreach ($firstCap['deliverables'] as $del): ?>
                                <span><?= e($del) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="dm-cap-actions">
                            <a href="#contact" class="dm-btn dm-btn-primary">Get Started</a>
                            <a href="page.php?slug=services" class="dm-btn dm-btn-ghost">Full Service Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dm-expand-strip" aria-label="Interactive discipline showcase">
                <?php foreach (array_slice($capabilities['items'], 0, 5) as $idx => $panel): ?>
                    <div class="dm-expand-panel <?= $idx === 0 ? 'is-expanded' : '' ?>"
                         data-expand-panel
                         style="background-image: url('<?= e($panel['image']) ?>');">
                        <div class="dm-expand-overlay"></div>
                        <div class="dm-expand-label">
                            <span><?= e($panel['num']) ?></span>
                            <strong><?= e($panel['title']) ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 4: SHOWCASE & SOLUTIONS GALLERY (CRISP ALABASTER)
    ======================================================================== -->
    <section class="dm-section dm-section-alabaster dm-reveal" id="portfolio">
        <div class="dm-container">
            <div class="dm-portfolio-head">
                <div>
                    <span class="dm-eyebrow-dark"><?= e($portfolio['eyebrow']) ?></span>
                    <h2 class="dm-heading-dark"><?= e($portfolio['heading']) ?></h2>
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
                    <article class="dm-project-card dm-reveal-child"
                             data-category="<?= e($project['category']) ?>">
                        <div class="dm-project-media">
                            <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                            <span class="dm-project-year"><?= e($project['year']) ?></span>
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
                                <button type="button"
                                        class="dm-btn dm-btn-outline-dark dm-btn-sm dm-inspect-case"
                                        data-case='<?= e(json_encode($project, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>'>
                                    Inspect Solution
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 5: INTERACTIVE DEVICE LAB & PARTICLE MESH CTA (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-lab-section dm-reveal" id="device-lab">
        <div class="dm-container">
            <div class="dm-section-head dm-center">
                <span class="dm-eyebrow-light"><?= e($deviceLab['eyebrow']) ?></span>
                <h2 class="dm-heading-light"><?= e($deviceLab['heading']) ?></h2>
                <p class="dm-sub-light"><?= e($deviceLab['subtitle']) ?></p>
            </div>

            <div class="dm-lab-tabs" role="tablist" aria-label="Device lab showcase modes">
                <?php foreach ($deviceLab['modes'] as $idx => $mode): ?>
                    <button type="button"
                            class="dm-lab-tab <?= $idx === 0 ? 'is-active' : '' ?>"
                            data-lab-index="<?= $idx ?>">
                        <?= e($mode['tab']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php $firstMode = $deviceLab['modes'][0]; ?>
            <div class="dm-lab-card">
                <div class="dm-lab-visual">
                    <img id="dmLabImg" src="<?= e($firstMode['image']) ?>" alt="<?= e($firstMode['title']) ?>">
                </div>
                <div class="dm-lab-copy">
                    <span class="dm-eyebrow-teal">DIGIMADI Engineering</span>
                    <h3 id="dmLabTitle"><?= e($firstMode['title']) ?></h3>
                    <p id="dmLabDesc"><?= e($firstMode['desc']) ?></p>
                    <ul class="dm-check-list" id="dmLabBullets">
                        <?php foreach ($firstMode['bullets'] as $bullet): ?>
                            <li><?= e($bullet) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#contact" class="dm-btn dm-btn-primary">Discuss Your Idea</a>
                </div>
            </div>
        </div>

        <div class="dm-particle-band">
            <canvas id="dmParticleCanvas" aria-hidden="true"></canvas>
            <div class="dm-container dm-particle-content">
                <span class="dm-eyebrow-light"><?= e($deviceLab['particle_eyebrow']) ?></span>
                <h2><?= e($deviceLab['particle_heading']) ?></h2>
                <p><?= e($deviceLab['particle_desc']) ?></p>
                <div class="dm-particle-actions">
                    <a href="#contact" class="dm-btn dm-btn-primary dm-btn-lg">Get Started</a>
                    <a href="page.php?slug=packages" class="dm-btn dm-btn-glass dm-btn-lg">View Our Packages</a>
                </div>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 6: ALL 6 PACKAGES & PLANNING ESTIMATOR (CRISP WHITE)
    ======================================================================== -->
    <section class="dm-section dm-section-light dm-reveal" id="packages">
        <div class="dm-container">
            <div class="dm-section-head dm-center">
                <span class="dm-eyebrow-dark"><?= e($packages['eyebrow']) ?></span>
                <h2 class="dm-heading-dark"><?= e($packages['heading']) ?></h2>
                <p class="dm-sub-dark"><?= e($packages['subtitle']) ?></p>
            </div>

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

                        <a href="#contact"
                           class="dm-btn <?= $tier['featured'] ? 'dm-btn-primary' : 'dm-btn-outline-dark' ?> dm-w-full dm-select-tier"
                           data-tier="<?= e($tier['name']) ?>">
                            Request <?= e($tier['name']) ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="dm-package-custom-callout">
                <div>
                    <span class="dm-eyebrow-teal">Need Something Different?</span>
                    <h3>Let's Find the Right Package for You.</h3>
                    <p>Not every project fits into a package. If you need a unique website, mobile application, business management system, or a combination of digital services, we can create a customized package based on your requirements. <strong>Your budget. Your goals. Our digital solutions.</strong></p>
                    <p class="dm-package-disclaimer"><?= e($packages['disclaimer']) ?></p>
                </div>
                <div class="dm-package-callout-actions">
                    <a href="#contact" class="dm-btn dm-btn-primary">Contact DIGIMADI Today</a>
                    <a href="page.php?slug=packages" class="dm-btn dm-btn-outline-dark">Packages Overview</a>
                </div>
            </div>

            <!-- Interactive Scope & Planning Estimator -->
            <div class="dm-estimator-box" id="estimator">
                <div class="dm-estimator-head">
                    <div>
                        <span class="dm-eyebrow-teal">Illustrative Scope Planner</span>
                        <h3>Interactive Project Scope Estimator</h3>
                        <p>Select your desired modules to outline your brief (final quotation, timelines, and features are confirmed directly by DIGIMADI).</p>
                    </div>
                    <div class="dm-currency-switch" role="group" aria-label="Estimate Currency">
                        <button type="button" class="dm-curr-btn is-active" data-currency="USD">USD $</button>
                        <button type="button" class="dm-curr-btn" data-currency="NGN">NGN ₦</button>
                        <button type="button" class="dm-curr-btn" data-currency="GBP">GBP £</button>
                    </div>
                </div>

                <form class="dm-estimator-grid" id="dmEstimatorForm">
                    <div class="dm-est-controls">
                        <div class="dm-est-field">
                            <label>1. Solution Category</label>
                            <div class="dm-chip-group" data-est-group="project_type">
                                <button type="button" class="dm-chip is-active" data-value="brand-website">Business / Corporate Website</button>
                                <button type="button" class="dm-chip" data-value="web-platform">Custom Software / Portal</button>
                                <button type="button" class="dm-chip" data-value="ecommerce">E-Commerce Store</button>
                                <button type="button" class="dm-chip" data-value="mobile-suite">Mobile App / Full Suite</button>
                            </div>
                        </div>

                        <div class="dm-est-field">
                            <label>2. Estimated Scale</label>
                            <div class="dm-chip-group" data-est-group="pages_tier">
                                <button type="button" class="dm-chip" data-value="compact">Starter (Up to 3 Pages)</button>
                                <button type="button" class="dm-chip is-active" data-value="standard">Professional / Premium</button>
                                <button type="button" class="dm-chip" data-value="enterprise">Custom Enterprise</button>
                            </div>
                        </div>

                        <div class="dm-est-field">
                            <label>3. Additional Services</label>
                            <div class="dm-addon-grid">
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="motion_reel"><span>UI/UX &amp; Animations</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="payments"><span>Payment Integration</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="seo_pack"><span>Digital Marketing &amp; SEO</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="brand_media"><span>Branding &amp; Graphic Design</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="client_cms"><span>Database &amp; Automation</span></label>
                            </div>
                        </div>

                        <div class="dm-est-field">
                            <label>4. Preferred Pace</label>
                            <div class="dm-chip-group" data-est-group="timeline">
                                <button type="button" class="dm-chip is-active" data-value="standard">Standard Studio Pace</button>
                                <button type="button" class="dm-chip" data-value="priority">Priority Fast-Track</button>
                            </div>
                        </div>
                    </div>

                    <div class="dm-est-summary">
                        <span class="dm-est-kicker">Planning Estimate Range</span>
                        <div class="dm-est-price" id="dmEstPrice">$1,400 – $2,150</div>
                        <div class="dm-est-meta">
                            <div>
                                <small>Solution Type</small>
                                <strong id="dmEstLabel">Business / Corporate Website</strong>
                            </div>
                            <div>
                                <small>Indicative Timeline</small>
                                <strong id="dmEstTimeline">Confirmed on review</strong>
                            </div>
                        </div>
                        <button type="button" class="dm-btn dm-btn-primary dm-w-full" id="dmSaveEstimateBtn">
                            Attach Scope to Brief
                        </button>
                        <p class="dm-est-feedback" id="dmEstFeedback" aria-live="polite"></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 7: PERSPECTIVES, FAQ, STUDIO CTA & PHP INQUIRY BRIEF (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-reveal" id="perspectives">
        <div class="dm-container">
            <div class="dm-testimonial-block">
                <div class="dm-test-head">
                    <div>
                        <span class="dm-eyebrow-light">Our Commitment</span>
                        <h2 class="dm-heading-light">Built with creativity, integrity, and lasting impact.</h2>
                    </div>
                    <div class="dm-test-controls">
                        <span class="dm-test-counter" id="dmTestCounter">01 / 03</span>
                        <button type="button" class="dm-circle-btn" id="dmTestPrev" aria-label="Previous perspective">&larr;</button>
                        <button type="button" class="dm-circle-btn" id="dmTestNext" aria-label="Next perspective">&rarr;</button>
                    </div>
                </div>

                <div class="dm-test-stage" id="dmTestStage">
                    <?php foreach ($testimonials as $idx => $item): ?>
                        <blockquote class="dm-test-slide <?= $idx === 0 ? 'is-active' : '' ?>">
                            <span class="dm-quote-mark" aria-hidden="true">&ldquo;</span>
                            <p><?= e($item['quote']) ?></p>
                            <footer>
                                <strong><?= e($item['author']) ?></strong>
                                <span><?= e($item['role']) ?> &bull; <em><?= e($item['project']) ?></em></span>
                            </footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="dm-faq-block" id="faq">
                <div class="dm-faq-intro">
                    <span class="dm-eyebrow-light">Common Questions</span>
                    <h3>How we work with you.</h3>
                    <p>We take time to understand what you need before crafting digital solutions tailored to your goals.</p>
                </div>
                <div class="dm-faq-list">
                    <?php foreach ($faqs as $idx => $faq): ?>
                        <div class="dm-faq-item <?= $idx === 0 ? 'is-open' : '' ?>">
                            <button type="button" class="dm-faq-trigger" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                                <span><?= e($faq['q']) ?></span>
                                <i>+</i>
                            </button>
                            <div class="dm-faq-panel">
                                <p><?= e($faq['a']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="dm-cta-banner" style="background-image: url('assets/images/cta-agency-hub.jpg');">
                <div class="dm-cta-scrim"></div>
                <div class="dm-cta-inner">
                    <div>
                        <span class="dm-eyebrow-teal">DIGIMADI – Building Tomorrow's Digital Possibilities Today</span>
                        <h2>Ready to Build Something Amazing?</h2>
                        <p>Your next big idea could be the beginning of something extraordinary. Let's work together to create something powerful, modern, and meaningful.</p>
                    </div>
                    <a href="#contact" class="dm-btn dm-btn-primary dm-btn-lg">Get Started</a>
                </div>
            </div>

            <div class="dm-contact-grid" id="contact">
                <div class="dm-contact-info">
                    <span class="dm-eyebrow-light">Contact DIGIMADI</span>
                    <h2>Let's discuss your idea.</h2>
                    <p>Share your project requirements below to receive a suitable quotation tailored to your goals and budget.</p>

                    <div class="dm-process-steps">
                        <div class="dm-step-row">
                            <span>01</span>
                            <div>
                                <strong>Tell Us About Your Idea</strong>
                                <small>Whether it is a website, mobile app, e-commerce store, or custom system.</small>
                            </div>
                        </div>
                        <div class="dm-step-row">
                            <span>02</span>
                            <div>
                                <strong>Custom Scope &amp; Quotation</strong>
                                <small>DIGIMADI confirms deliverables, timeline, and a tailored quote for your budget.</small>
                            </div>
                        </div>
                        <div class="dm-step-row">
                            <span>03</span>
                            <div>
                                <strong>Design, Development &amp; Support</strong>
                                <small>We bring creativity and technology together and support your growth after launch.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <form class="dm-contact-form" id="dmContactForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                    <div class="dm-form-row-2">
                        <div class="dm-field">
                            <label for="dmFullName">Full Name *</label>
                            <input type="text" id="dmFullName" name="full_name" placeholder="Your full name" required>
                        </div>
                        <div class="dm-field">
                            <label for="dmEmail">Email Address *</label>
                            <input type="email" id="dmEmail" name="email" placeholder="you@company.com" required>
                        </div>
                    </div>

                    <div class="dm-form-row-2">
                        <div class="dm-field">
                            <label for="dmPhone">Phone Number</label>
                            <input type="tel" id="dmPhone" name="phone" placeholder="+234 ...">
                        </div>
                        <div class="dm-field">
                            <label for="dmCompany">Brand / Organization</label>
                            <input type="text" id="dmCompany" name="company" placeholder="Business or organization name">
                        </div>
                    </div>

                    <div class="dm-form-row-2">
                        <div class="dm-field">
                            <label for="dmServiceType">Service Needed *</label>
                            <select id="dmServiceType" name="service_type" required>
                                <option value="">Select service...</option>
                                <?php foreach ($capabilities['items'] as $cap): ?>
                                    <option value="<?= e($cap['title']) ?>"><?= e($cap['title']) ?></option>
                                <?php endforeach; ?>
                                <option value="Custom / Multiple Services">Custom / Multiple Services</option>
                            </select>
                        </div>
                        <div class="dm-field">
                            <label for="dmBudgetTier">Preferred Package</label>
                            <select id="dmBudgetTier" name="budget_tier">
                                <option value="">Select package or quotation...</option>
                                <?php foreach ($packages['tiers'] as $tier): ?>
                                    <option value="<?= e($tier['name']) ?>"><?= e($tier['name']) ?></option>
                                <?php endforeach; ?>
                                <option value="Custom Estimate Attached">Custom Quotation / Estimate</option>
                            </select>
                        </div>
                    </div>

                    <div class="dm-field">
                        <label for="dmMessage">Project Goals &amp; Details *</label>
                        <textarea id="dmMessage" name="message" rows="4" placeholder="Tell us about your business, ideas, required features, or questions..." required></textarea>
                    </div>

                    <button type="submit" class="dm-btn dm-btn-primary dm-btn-lg dm-w-full" id="dmContactSubmit">
                        Submit Project Brief
                    </button>
                    <div class="dm-form-feedback" id="dmContactFeedback" aria-live="polite"></div>
                </form>
            </div>
        </div>
    </section>

</main>

<script id="dmCapabilitiesPayload" type="application/json"><?= json_encode($capabilities['items'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script id="dmDeviceLabPayload" type="application/json"><?= json_encode($deviceLab['modes'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script id="dmReelPayload" type="application/json"><?= json_encode($hero['reel_scenes'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<?php
require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php';
