<?php
/**
 * DIGIMADI — Shared Pricing, Timelines & Packages Block (Home & Packages Page)
 * Expects: $packages (array from data/site_data.php)
 */

declare(strict_types=1);
?>
<div class="dm-pricing-top-controls">
    <div class="dm-pricing-flex-note">
        <strong><?= e($packages['flexible_title']) ?>:</strong>
        <span><?= e($packages['flexible_copy'][0]) ?></span>
    </div>
    <div class="dm-currency-switch" role="group" aria-label="Toggle package display currency">
        <button type="button" class="dm-pkg-curr-btn is-active" data-pkg-curr="NGN">NGN ₦</button>
        <button type="button" class="dm-pkg-curr-btn" data-pkg-curr="USD">USD $</button>
    </div>
</div>

<!-- 5 Website Development Packages -->
<div class="dm-pricing-grid-5">
    <?php foreach ($packages['tiers'] as $tier): ?>
        <article class="dm-price-card <?= $tier['featured'] ? 'is-featured' : '' ?>">
            <div class="dm-price-head">
                <div class="dm-price-top-row">
                    <span class="dm-price-num"><?= e($tier['num']) ?></span>
                    <span class="dm-price-tag"><?= e($tier['tag']) ?></span>
                </div>
                <h3><?= e($tier['name']) ?></h3>
                <div class="dm-price-figure"
                     data-ngn="<?= e($tier['price_ngn']) ?>"
                     data-usd="<?= e($tier['price_usd']) ?>">
                    <strong class="dm-price-main"><?= e($tier['price_ngn']) ?></strong>
                    <span class="dm-price-alt"><?= e($tier['price_usd']) ?></span>
                </div>
                <p><?= e($tier['summary']) ?></p>
            </div>

            <ul class="dm-price-features">
                <?php foreach ($tier['features'] as $feat): ?>
                    <li><?= e($feat) ?></li>
                <?php endforeach; ?>
            </ul>

            <a href="index.php#contact"
               class="dm-btn <?= $tier['featured'] ? 'dm-btn-primary' : 'dm-btn-outline-dark' ?> dm-w-full dm-select-tier"
               data-tier="<?= e($tier['num'] . '. ' . $tier['name']) ?>">
                Choose <?= e($tier['name']) ?>
            </a>
        </article>
    <?php endforeach; ?>
</div>

<!-- Delivery Timelines & Package Scheduling -->
<?php if (!empty($packages['timelines'])): ?>
<div class="dm-timelines-block" id="timelines">
    <div class="dm-timelines-head">
        <span class="dm-eyebrow-dark">Delivery Speed &amp; Scheduling</span>
        <h3>Flexible Timelines Tailored to Your Launch Schedule</h3>
        <p><?= e($packages['flexible_copy'][1] ?? '') ?></p>
    </div>
    <div class="dm-timelines-grid">
        <?php foreach ($packages['timelines'] as $tl): ?>
            <article class="dm-timeline-card">
                <div class="dm-timeline-top">
                    <span class="dm-timeline-code"><?= e($tl['code']) ?></span>
                    <strong><?= e($tl['window']) ?></strong>
                </div>
                <h4><?= e($tl['name']) ?></h4>
                <p><?= e($tl['desc']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Two Structured Add-On & Development Pricing Tables -->
<div class="dm-tables-grid">
    <div class="dm-table-card">
        <div class="dm-table-head">
            <span class="dm-eyebrow-dark">Add-Ons &amp; Upgrades</span>
            <h3>Additional Website Services</h3>
        </div>
        <table class="dm-price-table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Naira</th>
                    <th>USD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages['additional_services'] as $row): ?>
                    <tr>
                        <td><?= e($row['service']) ?></td>
                        <td><strong><?= e($row['ngn']) ?></strong></td>
                        <td><?= e($row['usd']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="dm-table-card">
        <div class="dm-table-head">
            <span class="dm-eyebrow-dark">Mobile Apps &amp; Business Systems</span>
            <h3>Other Digital Development Packages</h3>
        </div>
        <table class="dm-price-table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Starting Price (NGN)</th>
                    <th>USD</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages['other_packages'] as $row): ?>
                    <tr>
                        <td><?= e($row['service']) ?></td>
                        <td><strong><?= e($row['ngn']) ?></strong></td>
                        <td><?= e($row['usd']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Payment Terms & Custom Package Callout -->
<div class="dm-terms-custom-grid">
    <div class="dm-terms-card">
        <span class="dm-eyebrow-teal">Transparent Terms</span>
        <h3>Payment Terms</h3>
        <ul class="dm-terms-list">
            <?php foreach ($packages['payment_terms'] as $term): ?>
                <li><?= e($term) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="dm-custom-card">
        <span class="dm-eyebrow-light">Tailored Solutions</span>
        <h3><?= e($packages['custom_title']) ?></h3>
        <p><?= e($packages['custom_copy']) ?></p>
        <p class="dm-custom-tagline"><?= e($packages['custom_cta']) ?></p>
        <a href="index.php#contact" class="dm-btn dm-btn-primary">Request Custom Quote</a>
    </div>
</div>
