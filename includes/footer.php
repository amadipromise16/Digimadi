<?php
/**
 * DIGIMADI — Global Footer & Interactive Cinema / Case-Study Modals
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
                    <?= e(SITE_SLOGAN) ?> Digital technology and creative solutions built to help businesses grow, innovate, and stand out online.
                </p>
                <form class="dm-newsletter-form" id="dmNewsletterForm" novalidate>
                    <label for="dmNewsletterEmail" class="dm-sr-only">Email address for studio updates</label>
                    <div class="dm-newsletter-group">
                        <input type="email" id="dmNewsletterEmail" name="email" placeholder="Get DIGIMADI updates & insights" required>
                        <button type="submit">Subscribe</button>
                    </div>
                    <p class="dm-form-note" id="dmNewsletterStatus" aria-live="polite"></p>
                </form>
            </div>

            <div class="dm-footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="index.php#top">Home</a></li>
                    <li><a href="page.php?slug=about">About DIGIMADI</a></li>
                    <li><a href="page.php?slug=services">Our Services</a></li>
                    <li><a href="page.php?slug=packages">Our Packages</a></li>
                    <li><a href="index.php#portfolio">Solutions Showcase</a></li>
                    <li><a href="index.php#contact">Contact DIGIMADI</a></li>
                </ul>
            </div>

            <div class="dm-footer-col">
                <h4>What We Do</h4>
                <ul>
                    <li><a href="page.php?slug=services#svc-web">Website Design &amp; Dev</a></li>
                    <li><a href="page.php?slug=services#svc-mobile">Mobile App Development</a></li>
                    <li><a href="page.php?slug=services#svc-software">Custom Software</a></li>
                    <li><a href="page.php?slug=services#svc-ecommerce">E-Commerce Solutions</a></li>
                    <li><a href="page.php?slug=services#svc-uiux">UI/UX &amp; Branding</a></li>
                    <li><a href="page.php?slug=services#svc-automation">Business Automation</a></li>
                </ul>
            </div>

            <div class="dm-footer-col">
                <h4>Connect</h4>
                <ul class="dm-footer-contact">
                    <li><span>Email:</span> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                    <li><span>Direct:</span> <a href="tel:<?= e(preg_replace('/[^+\d]/', '', SITE_PHONE)) ?>"><?= e(SITE_PHONE) ?></a></li>
                    <li><span>Focus:</span> <?= e(SITE_LOCATION) ?></li>
                </ul>
                <div class="dm-social-row" aria-label="Social Channels">
                    <a href="index.php#contact" class="dm-social-pill" aria-label="X / Twitter">X</a>
                    <a href="index.php#contact" class="dm-social-pill" aria-label="Instagram">IG</a>
                    <a href="index.php#contact" class="dm-social-pill" aria-label="LinkedIn">IN</a>
                    <a href="index.php#contact" class="dm-social-pill" aria-label="YouTube">YT</a>
                </div>
            </div>
        </div>

        <div class="dm-footer-sectors">
            <span class="dm-sector-label">Solutions For</span>
            <div class="dm-sector-tags">
                <span>Business &amp; Corporate</span>
                <span>Education &amp; Schools</span>
                <span>Hospitals &amp; Healthcare</span>
                <span>E-Commerce &amp; Retail</span>
                <span>Real Estate</span>
                <span>Restaurants &amp; Hospitality</span>
                <span>Startups &amp; Individuals</span>
            </div>
        </div>

        <div class="dm-footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_FULL_NAME) ?>. All rights reserved.</p>
            <p class="dm-footer-mono">DIGIMADI &ndash; BUILDING TOMORROW'S DIGITAL POSSIBILITIES TODAY</p>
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
                <strong>Key Focus</strong>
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
                    <h3 id="dmReelTitle">Professional Websites &amp; Custom Software</h3>
                    <p id="dmReelCaption">Modern responsive platforms, dashboards, and business systems built around your goals.</p>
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

<script src="assets/js/main.js?v=1.1.0"></script>
</body>
</html>
