<?php
/**
 * DIGIMADI — Interactive Scope & Price Estimator Endpoint (NGN / USD)
 */

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

if (!verify_csrf($payload['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Invalid security token. Please reload the page.'], 403);
}

// Official DIGIMADI base packages in NGN & USD
$projectBases = [
    'basic-website'        => ['label' => '01. Basic Website (1–4 Pages)', 'ngn' => 200000, 'usd' => 133, 'support' => '14 days support', 'plus' => false],
    'business-website'     => ['label' => '02. Business Website (5–7 Pages)', 'ngn' => 300000, 'usd' => 200, 'support' => '30 days support', 'plus' => false],
    'professional-website' => ['label' => '03. Professional Website (8–12 Pages)', 'ngn' => 450000, 'usd' => 300, 'support' => '45 days support', 'plus' => false],
    'enterprise-website'   => ['label' => '04. Premium Enterprise Website (13–20 Pages)', 'ngn' => 750000, 'usd' => 500, 'support' => '60 days support', 'plus' => false],
    'custom-solution'      => ['label' => '05. Enterprise Custom Solution (20+ / Custom)', 'ngn' => 1200000, 'usd' => 800, 'support' => 'Dedicated agreement', 'plus' => true],
    'android-app'          => ['label' => 'Android Application', 'ngn' => 500000, 'usd' => 333, 'support' => 'Testing & deployment', 'plus' => false],
    'mobile-app-pro'       => ['label' => 'Professional Mobile App', 'ngn' => 900000, 'usd' => 600, 'support' => 'Cross-platform & auth', 'plus' => false],
    'custom-software'      => ['label' => 'Custom Business Software / Management System', 'ngn' => 700000, 'usd' => 467, 'support' => 'Custom scoped delivery', 'plus' => true],
];

// Official Additional Website Services in NGN & USD
$addonPrices = [
    'extra_page'   => ['ngn' => 20000,  'usd' => 13],
    'logo_design'  => ['ngn' => 35000,  'usd' => 23],
    'speed_opt'    => ['ngn' => 40000,  'usd' => 27],
    'content_copy' => ['ngn' => 40000,  'usd' => 27],
    'seo_services' => ['ngn' => 60000,  'usd' => 40],
    'redesign'     => ['ngn' => 100000, 'usd' => 67],
    'maintenance'  => ['ngn' => 30000,  'usd' => 20],
];

$projectType = (string) ($payload['project_type'] ?? 'business-website');
$currency    = strtoupper((string) ($payload['currency'] ?? 'NGN'));
$features    = is_array($payload['features'] ?? null) ? $payload['features'] : [];
$persist     = !empty($payload['save_estimate']);

if (!isset($projectBases[$projectType])) {
    $projectType = 'business-website';
}
if (!in_array($currency, ['NGN', 'USD'], true)) {
    $currency = 'NGN';
}

$base = $projectBases[$projectType];
$totalNgn = $base['ngn'];
$totalUsd = $base['usd'];
$cleanFeatures = [];

foreach ($features as $feat) {
    $key = (string) $feat;
    if (isset($addonPrices[$key])) {
        $totalNgn += $addonPrices[$key]['ngn'];
        $totalUsd += $addonPrices[$key]['usd'];
        $cleanFeatures[] = $key;
    }
}

$plusSuffix = $base['plus'] ? '+' : '';
$formattedNgn = '₦' . number_format($totalNgn) . $plusSuffix;
$formattedUsd = '$' . number_format($totalUsd) . $plusSuffix . ' USD';

$primaryFormatted   = $currency === 'USD' ? $formattedUsd : $formattedNgn;
$secondaryFormatted = $currency === 'USD' ? $formattedNgn : $formattedUsd;

$reference = null;
if ($persist) {
    $reference = save_estimate([
        'project_type'  => $projectType,
        'pages_tier'    => $base['support'],
        'features'      => $cleanFeatures,
        'timeline'      => '60% deposit / 40% balance',
        'estimated_min' => $currency === 'USD' ? $totalUsd : $totalNgn,
        'estimated_max' => $currency === 'USD' ? $totalUsd : $totalNgn,
        'currency'      => $currency,
    ]);
}

json_response([
    'ok'            => true,
    'project_label' => $base['label'],
    'timeline_est'  => $base['support'],
    'currency'      => $currency,
    'formatted'     => $primaryFormatted,
    'secondary'     => $secondaryFormatted,
    'deposit_note'  => '60% deposit: ' . ($currency === 'USD' ? '$' . number_format((int) round($totalUsd * 0.6)) : '₦' . number_format((int) round($totalNgn * 0.6))),
    'reference'     => $reference,
]);
