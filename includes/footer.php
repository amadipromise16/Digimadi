<?php
/**
 * DIGIMADI MEDIA — Global Footer & Interactive Cinema / Case-Study Modals
 */

declare(strict_types=1);
?>
<footer class="dm-footer">
    <div class="dm-container">
        <div class="dm-footer-top">
            <div class="dm-footer-brand-col">
                <a href="index.php#top" class="dm-footer-logo-wrap" aria-label="DIGIMADI MEDIA">
                    <img src="assets/images/digimadi-logo-dark.png" alt="DIGIMADI MEDIA" class="dm-footer-logo">
                </a>
                <p class="dm-footer-desc">
                    Digital engineering, product design, and media systems built to give ambitious organizations unmistakable authority online.
                </p>
                <form class="dm-newsletter-form" id="dmNewsletterForm" novalidate>
                    <label for="dmNewsletterEmail" class="dm-sr-only">Email address for studio updates</label>
                    <div class="dm-newsletter-group">
                        <input type="email" id="dmNewsletterEmail" name="email" placeholder="Get studio insights & launch notes" required>
                        <button type="submit">Subscribe</button>
                    </div>
                    <p class="dm-form-note" id="dmNewsletterStatus" aria-live="polite"></p>
                </form>
            </div>

            <div class="dm-footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php#top">Home</a></li>
                    <li><a href="index.php#capabilities">Capabilities</a></li>
                    <li><a href="index.php#portfolio">Selected Work</a></li>
                    <li><a href="index.php#packages">Engagement Tiers</a></li>
                    <li><a href="page.php?slug=about">About Studio</a></li>
                    <li><a href="index.php#contact">Start a Project</a></li>
                </ul>
            </div>

            <div class="dm-footer-col">
                <h4>Core Disciplines</h4>
                <ul>
                    <li><a href="index.php#capabilities">Website Architecture</a></li>
                    <li><a href="index.php#capabilities">Custom Web Applications</a></li>
                    <li><a href="index.php#device-lab">Mobile App Engineering</a></li>
                    <li><a href="index.php#capabilities">E-Commerce Storefronts</a></li>
                    <li><a href="index.php#capabilities">Brand &amp; Digital Media</a></li>
                    <li><a href="index.php#estimator">Scope Estimator</a></li>
                </ul>
            </div>

            <div class="dm-footer-col">
                <h4>Connect</h4>
                <ul class="dm-footer-contact">
                    <li><span>Email:</span> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                    <li><span>Direct:</span> <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></li>
                    <li><span>Footprint:</span> <?= e(SITE_LOCATION) ?></li>
                </ul>
                <div class="dm-social-row" aria-label="Social Channels">
                    <a href="#contact" class="dm-social-pill" aria-label="X / Twitter">X</a>
                    <a href="#contact" class="dm-social-pill" aria-label="Instagram">IG</a>
                    <a href="#contact" class="dm-social-pill" aria-label="LinkedIn">IN</a>
                    <a href="#contact" class="dm-social-pill" aria-label="YouTube">YT</a>
                </div>
            </div>
        </div>

        <div class="dm-footer-sectors">
            <span class="dm-sector-label">Industries Served</span>
            <div class="dm-sector-tags">
                <span>Fintech &amp; Capital</span>
                <span>E-Commerce &amp; Retail</span>
                <span>Hospitality &amp; Travel</span>
                <span>Healthcare Systems</span>
                <span>Real Estate &amp; Architecture</span>
                <span>Media &amp; Entertainment</span>
                <span>SaaS &amp; Enterprise</span>
            </div>
        </div>

        <div class="dm-footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
            <p class="dm-footer-mono">BUILT ON MODULAR PHP ARCHITECTURE &bull; READY FOR EXPANSION</p>
        </div>
    </div>
</footer>

<!-- Case Study Detail Modal -->
<div class="dm-modal" id="dmCaseModal" role="dialog" aria-modal="true" aria-labelledby="dmCaseTitle" hidden>
    <div class="dm-modal-backdrop" data-modal-close></div>
    <div class="dm-modal-card">
        <button type="button" class="dm-modal-close" data-modal-close aria-label="Close modal">
            <svg viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <div class="dm-case-media">
            <img id="dmCaseImg" src="" alt="">
        </div>
        <div class="dm-case-body">
            <div class="dm-case-meta">
                <span class="dm-pill-tag" id="dmCaseCat"></span>
                <span class="dm-case-client" id="dmCaseClient"></span>
            </div>
            <h3 id="dmCaseTitle"></h3>
            <p id="dmCaseSummary"></p>
            <div class="dm-case-impact">
                <strong>Measured Outcome</strong>
                <span id="dmCaseImpact"></span>
            </div>
            <div class="dm-case-stack" id="dmCaseStack"></div>
            <div class="dm-case-actions">
                <a href="index.php#contact" class="dm-btn dm-btn-primary" data-modal-close>Request Similar Build</a>
                <button type="button" class="dm-btn dm-btn-outline-dark" data-modal-close>Close Preview</button>
            </div>
        </div>
    </div>
</div>

<!-- Interactive Studio Showreel Cinema Modal -->
<div class="dm-modal dm-modal-reel" id="dmReelModal" role="dialog" aria-modal="true" aria-labelledby="dmReelTitle" hidden>
    <div class="dm-modal-backdrop" data-modal-close></div>
    <div class="dm-modal-card dm-reel-card">
        <button type="button" class="dm-modal-close" data-modal-close aria-label="Close showreel">
            <svg viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <div class="dm-reel-stage">
            <div class="dm-reel-viewport">
                <img id="dmReelImage" src="assets/images/hero-laptop-scene.jpg" alt="DIGIMADI Studio Showreel">
                <div class="dm-reel-hud">
                    <span class="dm-reel-code" id="dmReelCode">SCENE 01 / 03</span>
                    <h3 id="dmReelTitle">Custom Interactive Web Platforms</h3>
                    <p id="dmReelCaption">Clean codebases, crisp motion, and tailored backend logic.</p>
                </div>
            </div>
            <div class="dm-reel-controls">
                <div class="dm-reel-progress" id="dmReelProgress">
                    <span></span>
                </div>
                <div class="dm-reel-nav">
                    <button type="button" id="dmReelPrev" class="dm-btn dm-btn-ghost dm-btn-sm">Prev Scene</button>
                    <button type="button" id="dmReelToggle" class="dm-btn dm-btn-primary dm-btn-sm">Pause Reel</button>
                    <button type="button" id="dmReelNext" class="dm-btn dm-btn-ghost dm-btn-sm">Next Scene</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/main.js?v=1.0.0"></script>
</body>
</html>
