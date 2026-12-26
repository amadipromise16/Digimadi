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

<!-- Persistent Floating WhatsApp Button (Clean Circle + Hover Tooltip) -->
<a class="floating-whatsapp"
   href="<?= e(SITE_WHATSAPP) ?>"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat with DIGIMADI on WhatsApp (<?= e(SITE_PHONE_RAW) ?>)"
   title="Chat on WhatsApp • <?= e(SITE_PHONE_RAW) ?>">
    <span class="floating-wa-tooltip">Chat on WhatsApp &bull; <?= e(SITE_PHONE_RAW) ?></span>
    <span class="floating-wa-circle">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42zM12.07 21.8h-.01a9.89 9.89 0 0 1-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.87 9.87 0 0 1-1.52-5.26c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7c0 5.46-4.45 9.88-9.91 9.88zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
        </svg>
    </span>
</a>

<script src="assets/js/main.js?v=2.2.0"></script>
</body>
</html>
