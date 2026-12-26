<?php
/**
 * DIGIMADI — Flagship Home Experience (digimadi.media)
 */

declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';
$siteData = require __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'site_data.php';

$pageTitle  = SITE_NAME . ' (' . SITE_DOMAIN . ') — ' . SITE_TAGLINE;
$activeSlug = 'home';

$hero         = $siteData['hero'];
$platforms    = $siteData['platforms'];
$overview     = $siteData['overview'];
$capabilities = $siteData['capabilities'];
$portfolio    = $siteData['portfolio'];
$deviceLab    = $siteData['device_lab'];
$guides       = $siteData['guides'];
$packages     = $siteData['packages'];
$testimonials = $siteData['testimonials'];
$faqs         = $siteData['faqs'];

require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';
?>

<main id="top">

    <!-- =======================================================================
         BAND 1: HERO WITH 3D PARTICLE SCULPTURE + 3-SECOND UI SHOWCASE (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-hero">
        <div class="dm-hero-backdrop" aria-hidden="true">
            <?php foreach ($hero['reel_scenes'] as $idx => $scene): ?>
                <div class="dm-backdrop-slide <?= $idx === 0 ? 'is-active' : '' ?>"
                     style="background-image: url('<?= e($scene['image']) ?>');"></div>
            <?php endforeach; ?>
            <canvas id="dmHeroParticleCanvas" class="dm-hero-canvas" aria-hidden="true"></canvas>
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
                        <span><?= e($hero['cta_secondary']['label']) ?> &rarr;</span>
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
                        <span>WEB</span>
                        <span>APP</span>
                        <span>UI</span>
                        <span>SEO</span>
                    </div>
                    <div class="dm-trust-copy">
                        <div class="dm-trust-stars">
                            <strong><?= e(SITE_SLOGAN) ?></strong>
                        </div>
                        <small><?= e($hero['trust_note']) ?></small>
                    </div>
                </div>
            </div>

            <!-- Instant Studio Showcase Stage (Auto-Cycles Cleanly Every 3 Seconds) -->
            <div class="dm-hero-stage" id="dmHeroStage">
                <div class="dm-stage-glow" aria-hidden="true"></div>

                <div class="dm-showcase-frame">
                    <div class="dm-screen-topbar">
                        <span class="dm-dots"><i></i><i></i><i></i></span>
                        <span class="dm-url-pill"><?= e(SITE_DOMAIN) ?></span>
                        <span class="dm-live-pill">3S STUDIO REEL</span>
                    </div>

                    <div class="dm-screen-viewport">
                        <?php foreach ($hero['reel_scenes'] as $idx => $scene): ?>
                            <figure class="dm-reel-frame <?= $idx === 0 ? 'is-active' : '' ?>"
                                    data-scene-index="<?= $idx ?>">
                                <img src="<?= e($scene['image']) ?>" alt="<?= e($scene['title']) ?>">
                                <figcaption class="dm-frame-overlay">
                                    <span class="dm-frame-badge"><?= e($scene['code']) ?> &bull; <?= e($scene['tag']) ?></span>
                                    <strong><?= e($scene['title']) ?></strong>
                                    <small><?= e($scene['caption']) ?></small>
                                </figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="dm-stage-phone" aria-hidden="true">
                    <div class="dm-phone-notch"></div>
                    <div class="dm-phone-body">
                        <img src="assets/images/digimadi-mark.png" alt="" class="dm-phone-logo">
                        <span class="dm-phone-label"><?= e(SITE_DOMAIN) ?></span>
                        <div class="dm-phone-bars">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <strong id="dmStageMetric"><?= e($hero['reel_scenes'][0]['metric']) ?></strong>
                    </div>
                </div>

                <div class="dm-reel-switcher dm-reel-switcher-6" role="tablist" aria-label="Hero showcase scenes">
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
         BAND 2: WE BUILD MORE THAN WEBSITES / WHY DIGIMADI + GROWTH GUIDES (WHITE)
    ======================================================================== -->
    <section class="dm-section dm-section-light" id="overview">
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
                        Read Full Story &amp; Engineering Process
                        <svg viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <div class="dm-metric-grid">
                <?php foreach ($overview['metrics'] as $m): ?>
                    <article class="dm-metric-card accent-<?= e($m['accent']) ?>">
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

            <!-- Why Websites, Apps & Google Business Profile Matter -->
            <div class="dm-guides-wrap">
                <div class="dm-guides-head">
                    <span class="dm-eyebrow-dark">Digital Advantage</span>
                    <h3>Built to Rank on Google, Convert Buyers &amp; Stay Secure</h3>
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

    <!-- =======================================================================
         BAND 3: WHAT WE DO — ALL 9 INTERACTIVE SERVICES (CHARCOAL)
    ======================================================================== -->
    <section class="dm-section dm-section-dark" id="capabilities">
        <div class="dm-container">
            <div class="dm-section-head-split">
                <div>
                    <span class="dm-eyebrow-light"><?= e($capabilities['eyebrow']) ?></span>
                    <h2 class="dm-heading-light"><?= e($capabilities['heading']) ?></h2>
                    <p class="dm-sub-light"><?= e($capabilities['subtitle']) ?></p>
                </div>
                <a href="page.php?slug=services" class="dm-btn dm-btn-glass">Explore All 9 Services &rarr;</a>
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
                        <div class="dm-cap-why" id="dmCapWhy">
                            <strong>Why Your Business Needs This:</strong>
                            <span><?= e($firstCap['why_needed']) ?></span>
                        </div>
                        <div class="dm-cap-chips" id="dmCapChips">
                            <?php foreach ($firstCap['deliverables'] as $del): ?>
                                <span><?= e($del) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="dm-cap-actions">
                            <a href="#contact" class="dm-btn dm-btn-primary">Get Started</a>
                            <a href="page.php?slug=services" class="dm-btn dm-btn-ghost">Full Service Breakdown</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interactive Expanding Strip (Showcasing UI/UX, Healthcare, Real Estate, Beauty & Marketing) -->
            <div class="dm-expand-strip" aria-label="Interactive discipline showcase">
                <?php
                $stripIndices = [4, 0, 1, 5, 6]; // UI/UX, Web, Mobile, Branding, Marketing
                foreach ($stripIndices as $loopIdx => $capIdx):
                    $panel = $capabilities['items'][$capIdx];
                ?>
                    <div class="dm-expand-panel <?= $loopIdx === 0 ? 'is-expanded' : '' ?>"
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
         BAND 4: LIVE CLIENT SITES, PORTFOLIO & CONTINUOUS SHOWCASE REEL (ALABASTER)
    ======================================================================== -->
    <section class="dm-section dm-section-alabaster" id="portfolio">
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

            <div class="dm-portfolio-more-bar">
                <a href="page.php?slug=portfolio" class="dm-btn dm-btn-outline-dark dm-btn-lg">
                    View Full Portfolio &amp; Client Case Studies &rarr;
                </a>
                <a href="index.php#contact" class="dm-btn dm-btn-primary dm-btn-lg">Start Your Project</a>
            </div>
        </div>

        <!-- Continuous Rotating Visual Showcase & Platforms/Integrations Ribbon -->
        <div class="dm-orbit-band">
            <div class="dm-container dm-orbit-head">
                <div>
                    <span class="dm-eyebrow-dark"><?= e($platforms['badge']) ?></span>
                    <h3><?= e($platforms['heading']) ?></h3>
                    <p><?= e($platforms['subtitle']) ?></p>
                </div>
                <div class="dm-orbit-ctas">
                    <a href="#contact" class="dm-btn dm-btn-primary">Start Project</a>
                    <a href="page.php?slug=portfolio" class="dm-btn dm-btn-outline-dark">Explore Work</a>
                </div>
            </div>

            <!-- Moving UI Screenshot Cards Track (Continuously Gliding Showcase) -->
            <div class="dm-screen-ribbon" aria-label="Moving project preview gallery">
                <div class="dm-screen-track">
                    <?php for ($r = 0; $r < 2; $r++): ?>
                        <?php foreach ($portfolio['projects'] as $proj): ?>
                            <?php $u = safe_url($proj['live_url'] ?? ''); ?>
                            <div class="dm-ribbon-card">
                                <img src="<?= e($proj['image']) ?>" alt="<?= e($proj['domain']) ?>" loading="lazy">
                                <div class="dm-ribbon-meta">
                                    <span><?= e($proj['domain']) ?></span>
                                    <?php if ($u !== ''): ?>
                                        <a href="<?= e($u) ?>" target="_blank" rel="noopener">Live &nearr;</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Dual Opposing Platform Integration Pills -->
            <div class="dm-platform-marquees" aria-label="Supported platforms and integrations">
                <div class="dm-plat-row dm-plat-forward">
                    <div class="dm-plat-track">
                        <?php for ($loop = 0; $loop < 2; $loop++): ?>
                            <?php foreach ($platforms['row_a'] as $tool): ?>
                                <span class="dm-plat-pill"><i></i><?= e($tool) ?></span>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="dm-plat-row dm-plat-reverse">
                    <div class="dm-plat-track">
                        <?php for ($loop = 0; $loop < 2; $loop++): ?>
                            <?php foreach ($platforms['row_b'] as $tool): ?>
                                <span class="dm-plat-pill"><i></i><?= e($tool) ?></span>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 5: INTERACTIVE DEVICE LAB & KINETIC PARTICLE CTA (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-lab-section" id="device-lab">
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
                    <a href="#packages" class="dm-btn dm-btn-glass dm-btn-lg">View Our Packages</a>
                </div>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 6: DIGIMADI PRICING & PACKAGES + LIVE ESTIMATOR (CRISP WHITE)
    ======================================================================== -->
    <section class="dm-section dm-section-light dm-packages-section" id="packages">
        <div class="dm-container">
            <div class="dm-section-head dm-center">
                <span class="dm-eyebrow-dark"><?= e($packages['eyebrow']) ?></span>
                <h2 class="dm-heading-dark"><?= e($packages['heading']) ?></h2>
                <p class="dm-sub-dark"><?= e($packages['subtitle']) ?></p>
            </div>

            <?php require __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'pricing_section.php'; ?>

            <!-- Interactive Scope & Cost Estimator (+50% Updated & Timeline Selector) -->
            <div class="dm-estimator-box" id="estimator">
                <div class="dm-estimator-head">
                    <div>
                        <span class="dm-eyebrow-teal">Live Scope &amp; Price Calculator</span>
                        <h3>Estimate Your DIGIMADI Project</h3>
                        <p>Select your package, optional add-ons, and preferred delivery schedule to calculate your total and 60% initial deposit.</p>
                    </div>
                    <div class="dm-currency-switch" role="group" aria-label="Estimate Currency">
                        <button type="button" class="dm-curr-btn is-active" data-currency="NGN">NGN ₦</button>
                        <button type="button" class="dm-curr-btn" data-currency="USD">USD $</button>
                    </div>
                </div>

                <form class="dm-estimator-grid" id="dmEstimatorForm">
                    <div class="dm-est-controls">
                        <div class="dm-est-field">
                            <label>1. Base Package or Solution</label>
                            <div class="dm-chip-group" data-est-group="project_type">
                                <button type="button" class="dm-chip" data-value="basic-website">01. Basic (₦300k)</button>
                                <button type="button" class="dm-chip is-active" data-value="business-website">02. Business (₦450k)</button>
                                <button type="button" class="dm-chip" data-value="professional-website">03. Professional (₦675k)</button>
                                <button type="button" class="dm-chip" data-value="enterprise-website">04. Premium Ent. (₦1.125M)</button>
                                <button type="button" class="dm-chip" data-value="custom-solution">05. Custom (₦1.8M+)</button>
                                <button type="button" class="dm-chip" data-value="android-app">Android App (₦750k)</button>
                                <button type="button" class="dm-chip" data-value="mobile-app-pro">Pro Mobile App (₦1.35M)</button>
                                <button type="button" class="dm-chip" data-value="custom-software">Software System (₦1.05M+)</button>
                            </div>
                        </div>

                        <div class="dm-est-field">
                            <label>2. Preferred Delivery Speed / Schedule</label>
                            <div class="dm-chip-group" data-est-group="timeline">
                                <button type="button" class="dm-chip" data-value="asap">Fast-Track / ASAP</button>
                                <button type="button" class="dm-chip is-active" data-value="standard">Standard (2–4 Weeks)</button>
                                <button type="button" class="dm-chip" data-value="extended">Long-Term (1–3 Months)</button>
                                <button type="button" class="dm-chip" data-value="flexible">Anytime / Flexible</button>
                            </div>
                        </div>

                        <div class="dm-est-field">
                            <label>3. Additional Website Services (Optional)</label>
                            <div class="dm-addon-grid">
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="extra_page"><span>Extra Page (+₦30,000 / $20)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="logo_design"><span>Logo Design (+₦52,500 / $35)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="speed_opt"><span>Speed Opt. (+₦60,000 / $40)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="content_copy"><span>Content Writing (+₦60,000+ / $40+)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="seo_services"><span>SEO Services (+₦90,000+ / $60+)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="redesign"><span>Website Redesign (+₦150,000+ / $100+)</span></label>
                                <label class="dm-addon-check"><input type="checkbox" name="features" value="maintenance"><span>Maintenance 1st Mo (+₦45,000 / $30)</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="dm-est-summary">
                        <span class="dm-est-kicker">Estimated Package Total</span>
                        <div class="dm-est-price" id="dmEstPrice">₦450,000</div>
                        <div class="dm-est-secondary" id="dmEstSecondary">$300 USD</div>
                        <div class="dm-est-meta">
                            <div>
                                <small>Selected Solution</small>
                                <strong id="dmEstLabel">02. Business Website (5–7 Pages)</strong>
                            </div>
                            <div>
                                <small>Support &amp; Speed</small>
                                <strong id="dmEstTimeline">30 days support &bull; 2–4 Weeks</strong>
                            </div>
                        </div>
                        <div class="dm-est-deposit" id="dmEstDeposit">60% deposit: ₦270,000</div>
                        <button type="button" class="dm-btn dm-btn-primary dm-w-full" id="dmSaveEstimateBtn">
                            Attach Estimate to Brief
                        </button>
                        <p class="dm-est-feedback" id="dmEstFeedback" aria-live="polite"></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- =======================================================================
         BAND 7: PERSPECTIVES, EXPANDABLE FAQ, STUDIO CTA & PHP INQUIRY BRIEF (OBSIDIAN)
    ======================================================================== -->
    <section class="dm-section dm-section-dark dm-commit-section" id="perspectives">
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

            <!-- Interactive Accordion Q&A (Tap Any Question to Expand Answer) -->
            <div class="dm-faq-block" id="faq">
                <div class="dm-faq-intro">
                    <span class="dm-eyebrow-light">Common Questions</span>
                    <h3>Everything businesses ask before choosing DIGIMADI.</h3>
                    <p>Tap any item to expand transparent answers on payment plans, payment gateways, timelines, Google Business Profiles, security, and ownership.</p>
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
                        <span class="dm-eyebrow-teal">DIGIMADI &ndash; Building Tomorrow's Digital Possibilities Today</span>
                        <h2>Ready to Build Something Amazing?</h2>
                        <p>Your next big idea could be the beginning of something extraordinary. Let's work together at <?= e(SITE_DOMAIN) ?> to create something powerful and lasting.</p>
                    </div>
                    <a href="#contact" class="dm-btn dm-btn-primary dm-btn-lg">Get Started</a>
                </div>
            </div>

            <div class="dm-contact-grid" id="contact">
                <div class="dm-contact-info">
                    <span class="dm-eyebrow-light">Contact DIGIMADI</span>
                    <h2>Let's discuss your idea.</h2>
                    <p>Share your project requirements below to receive a custom quotation tailored to your goals, delivery schedule, and budget.</p>

                    <div class="dm-process-steps">
                        <div class="dm-step-row">
                            <span>01</span>
                            <div>
                                <strong>Tell Us About Your Idea</strong>
                                <small>Website, mobile app, e-commerce store, Google Business Profile, or custom management system.</small>
                            </div>
                        </div>
                        <div class="dm-step-row">
                            <span>02</span>
                            <div>
                                <strong>Custom Scope, Timing &amp; Quote</strong>
                                <small>DIGIMADI confirms deliverables, delivery speed (Fast-Track, 2–4 weeks, or 1–3 months), and milestone pricing.</small>
                            </div>
                        </div>
                        <div class="dm-step-row">
                            <span>03</span>
                            <div>
                                <strong>Build, Security Hardening &amp; Launch</strong>
                                <small>We engineer cleanly, test across desktop &amp; mobile, harden security, and support your growth.</small>
                            </div>
                        </div>
                    </div>

                    <div class="dm-contact-whatsapp-box">
                        <a href="<?= e(SITE_WHATSAPP) ?>" target="_blank" rel="noopener" class="dm-btn dm-btn-whatsapp dm-btn-lg">
                            <span>Chat on WhatsApp &bull; <?= e(SITE_PHONE_RAW) ?></span>
                        </a>
                        <small>Instant direct response on WhatsApp (<?= e(SITE_PHONE) ?>) or submit your brief on the right.</small>
                    </div>
                </div>

                <form class="dm-contact-form" id="dmContactForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                    <!-- Hidden anti-bot honeypot field -->
                    <div class="dm-sr-only" aria-hidden="true">
                        <label for="dmWebsiteTrap">Leave this field empty</label>
                        <input type="text" id="dmWebsiteTrap" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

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
                            <label for="dmPhone">Phone / WhatsApp Number</label>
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
                                <option value="">Select package...</option>
                                <?php foreach ($packages['tiers'] as $tier): ?>
                                    <option value="<?= e($tier['num'] . '. ' . $tier['name'] . ' (' . $tier['price_ngn'] . ')') ?>">
                                        <?= e($tier['num'] . '. ' . $tier['name'] . ' — ' . $tier['price_ngn'] . ' (' . $tier['price_usd'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="Mobile App Package (from ₦750,000)">Mobile App Package (from ₦750,000 / $500)</option>
                                <option value="Custom Software / Management System (from ₦675,000)">Custom Software / System (from ₦675,000 / $450)</option>
                                <option value="Custom Estimate Attached">Custom Quotation / Estimate</option>
                            </select>
                        </div>
                    </div>

                    <div class="dm-field">
                        <label for="dmMessage">Project Goals, Timeline &amp; Details *</label>
                        <textarea id="dmMessage" name="message" rows="4" placeholder="Tell us about your business, ideas, required features, preferred timeline, or questions..." required></textarea>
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
