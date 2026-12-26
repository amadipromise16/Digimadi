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
                    <?= e(SITE_SLOGAN) ?> Digital engineering, UI/UX design, mobile apps, and growth systems built by <?= e(SITE_DOMAIN) ?>.
                </p>
                <form class="dm-newsletter-form" id="dmNewsletterForm" novalidate>
                    <label for="dmNewsletterEmail" class="dm-sr-only">Email address for studio updates</label>
                    <div class="dm-newsletter-group">
                        <input type="email" id="dmNewsletterEmail" name="email" placeholder="Get DIGIMADI updates &amp; insights" required>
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
                    <li><a href="page.php?slug=portfolio">Client Portfolio</a></li>
                    <li><a href="page.php?slug=packages">Our Packages</a></li>
                    <li><a href="index.php#estimator">Scope Estimator</a></li>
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
                    <li><a href="page.php?slug=services#svc-marketing">Google Profile &amp; SEO</a></li>
                    <li><a href="page.php?slug=services#svc-automation">Business Automation</a></li>
                </ul>
            </div>

            <div class="dm-footer-col">
                <h4>Connect</h4>
                <ul class="dm-footer-contact">
                    <li><span>Website:</span> <a href="https://<?= e(SITE_DOMAIN) ?>" target="_blank" rel="noopener"><?= e(SITE_DOMAIN) ?></a></li>
                    <li><span>Email:</span> <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a></li>
                    <li><span>WhatsApp:</span> <a href="<?= e(SITE_WHATSAPP) ?>" target="_blank" rel="noopener"><?= e(SITE_PHONE) ?> (<?= e(SITE_PHONE_RAW) ?>)</a></li>
                    <li><span>Live Clients:</span> <a href="https://mirabeautytouch.com" target="_blank" rel="noopener">mirabeautytouch.com</a> &bull; <a href="https://imolites.org" target="_blank" rel="noopener">imolites.org</a></li>
                    <li><span>More Builds:</span> <a href="https://zubbyteck.com" target="_blank" rel="noopener">zubbyteck.com</a> &bull; <a href="https://skygadgetshub.com" target="_blank" rel="noopener">skygadgetshub.com</a></li>
                </ul>
                <div class="dm-social-row" aria-label="Quick Actions">
                    <a href="index.php#contact" class="dm-social-pill" aria-label="Start a Project">DM</a>
                    <a href="page.php?slug=portfolio" class="dm-social-pill" aria-label="Portfolio">UI</a>
                    <a href="page.php?slug=services" class="dm-social-pill" aria-label="Services">DEV</a>
                    <a href="index.php#estimator" class="dm-social-pill" aria-label="Estimator">EST</a>
                </div>
            </div>
        </div>

        <div class="dm-footer-sectors">
            <span class="dm-sector-label">Industries Served</span>
            <div class="dm-sector-tags">
                <span>Real Estate &amp; Property</span>
                <span>Hospitals &amp; Healthcare</span>
                <span>Beauty, Hair &amp; Salons</span>
                <span>Boutique &amp; Fashion</span>
                <span>Diaspora &amp; Nonprofits</span>
                <span>Education &amp; Schools</span>
                <span>Fintech &amp; Banking UI</span>
                <span>Startups &amp; Enterprise</span>
            </div>
        </div>

        <div class="dm-footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_FULL_NAME) ?> (<?= e(SITE_DOMAIN) ?>). All rights reserved.</p>
            <p class="dm-footer-mono">DIGIMADI &ndash; YOUR IDEAS. OUR TECHNOLOGY. ENDLESS POSSIBILITIES.</p>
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
                <a href="#" id="dmCaseLiveBtn" class="dm-btn dm-btn-primary" target="_blank" rel="noopener" hidden>Visit Live Website &rarr;</a>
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
                <img id="dmReelImage" src="assets/images/showcase-uiux.jpg" alt="DIGIMADI Studio Showreel">
                <div class="dm-reel-hud">
                    <span class="dm-reel-code" id="dmReelCode">SCENE 01 / 06</span>
                    <h3 id="dmReelTitle">Interface &amp; Product Design Architecture</h3>
                    <p id="dmReelCaption">Multi-screen SaaS dashboards, mobile flows, and conversion-focused component systems engineered for clarity.</p>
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

<!-- Persistent Floating WhatsApp Chat Button (Follows Everywhere on Desktop & Mobile) -->
<a href="<?= e(SITE_WHATSAPP) ?>"
   class="dm-wa-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with DIGIMADI on WhatsApp (<?= e(SITE_PHONE_RAW) ?>)"
   title="Chat on WhatsApp: <?= e(SITE_PHONE_RAW) ?>">
    <span class="dm-wa-pulse" aria-hidden="true"></span>
    <span class="dm-wa-icon" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="currentColor">
            <path d="M16.01 3.2C8.94 3.2 3.2 8.94 3.2 16.01c0 2.26.59 4.46 1.71 6.4L3.1 28.9l6.65-1.74a12.76 12.76 0 0 0 6.26 1.63h.01c7.07 0 12.81-5.74 12.81-12.8S23.08 3.2 16.01 3.2Zm7.46 18.2c-.31.88-1.82 1.68-2.51 1.78-.65.1-1.48.14-2.39-.15-.55-.17-1.26-.41-2.16-.8-3.8-1.64-6.28-5.48-6.47-5.74-.19-.25-1.55-2.06-1.55-3.93s.98-2.79 1.33-3.17c.35-.38.76-.48 1.01-.48.25 0 .51 0 .73.01.24.01.56-.09.87.66.31.76 1.07 2.61 1.16 2.8.1.19.16.41.03.66-.13.25-.19.41-.38.63-.19.22-.4.49-.57.66-.19.19-.39.39-.17.77.22.38.99 1.63 2.12 2.64 1.46 1.3 2.69 1.7 3.07 1.89.38.19.6.16.82-.1.22-.25.95-1.11 1.2-1.49.25-.38.51-.32.85-.19.35.13 2.22 1.05 2.6 1.24.38.19.63.29.73.45.09.16.09.92-.22 1.8Z"/>
        </svg>
    </span>
    <span class="dm-wa-label">
        <strong>WhatsApp</strong>
        <small><?= e(SITE_PHONE_RAW) ?></small>
    </span>
</a>

<script src="assets/js/main.js?v=2.1.0"></script>
</body>
</html>
