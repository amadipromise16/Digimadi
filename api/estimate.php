<?php
/**
 * DIGIMADI MEDIA — Interactive Project Scope & Cost Estimator Endpoint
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

$projectBases = [
    'brand-website' => ['label' => 'Corporate / Brand Website', 'min' => 1100, 'max' => 1700, 'weeks' => '2–3 weeks'],
    'web-platform'  => ['label' => 'Custom Web App / Portal', 'min' => 2600, 'max' => 4200, 'weeks' => '4–6 weeks'],
    'ecommerce'     => ['label' => 'E-Commerce Flagship', 'min' => 2200, 'max' => 3600, 'weeks' => '3–5 weeks'],
    'mobile-suite'  => ['label' => 'Web + Mobile App Suite', 'min' => 4500, 'max' => 7500, 'weeks' => '6–10 weeks'],
];

$scopeMultipliers = [
    'compact'    => 1.0,
    'standard'   => 1.25,
    'enterprise' => 1.6,
];

$addonPrices = [
    'motion_reel'  => 350,
    'payments'     => 450,
    'seo_pack'     => 400,
    'brand_media'  => 550,
    'client_cms'   => 500,
];

$timelineFactors = [
    'standard' => 1.0,
    'priority' => 1.2,
];

$currencyRates = [
    'USD' => ['symbol' => '$', 'rate' => 1],
    'NGN' => ['symbol' => '₦', 'rate' => 1550],
    'GBP' => ['symbol' => '£', 'rate' => 0.79],
];

$projectType = (string) ($payload['project_type'] ?? 'brand-website');
$pagesTier   = (string) ($payload['pages_tier'] ?? 'standard');
$timeline    = (string) ($payload['timeline'] ?? 'standard');
$currency    = strtoupper((string) ($payload['currency'] ?? 'USD'));
$features    = is_array($payload['features'] ?? null) ? $payload['features'] : [];
$persist     = !empty($payload['save_estimate']);

if (!isset($projectBases[$projectType])) {
    $projectType = 'brand-website';
}
if (!isset($scopeMultipliers[$pagesTier])) {
    $pagesTier = 'standard';
}
if (!isset($timelineFactors[$timeline])) {
    $timeline = 'standard';
}
if (!isset($currencyRates[$currency])) {
    $currency = 'USD';
}

$base = $projectBases[$projectType];
$mult = $scopeMultipliers[$pagesTier] * $timelineFactors[$timeline];

$addonsTotal = 0;
$cleanFeatures = [];
foreach ($features as $feat) {
    $key = (string) $feat;
    if (isset($addonPrices[$key])) {
        $addonsTotal += $addonPrices[$key];
        $cleanFeatures[] = $key;
    }
}

$usdMin = (int) round(($base['min'] * $mult + $addonsTotal) / 50) * 50;
$usdMax = (int) round(($base['max'] * $mult + $addonsTotal * 1.15) / 50) * 50;

$rateInfo = $currencyRates[$currency];
$convertedMin = (int) round(($usdMin * $rateInfo['rate']) / ($currency === 'NGN' ? 10000 : 50)) * ($currency === 'NGN' ? 10000 : 50);
$convertedMax = (int) round(($usdMax * $rateInfo['rate']) / ($currency === 'NGN' ? 10000 : 50)) * ($currency === 'NGN' ? 10000 : 50);

$reference = null;
if ($persist) {
    $reference = save_estimate([
        'project_type'  => $projectType,
        'pages_tier'    => $pagesTier,
        'features'      => $cleanFeatures,
        'timeline'      => $timeline,
        'estimated_min' => $convertedMin,
        'estimated_max' => $convertedMax,
        'currency'      => $currency,
    ]);
}

json_response([
    'ok'            => true,
    'project_label' => $base['label'],
    'timeline_est'  => $timeline === 'priority' ? 'Accelerated Track (' . $base['weeks'] . ')' : $base['weeks'],
    'currency'      => $currency,
    'symbol'        => $rateInfo['symbol'],
    'min'           => $convertedMin,
    'max'           => $convertedMax,
    'formatted'     => $rateInfo['symbol'] . number_format($convertedMin) . ' – ' . $rateInfo['symbol'] . number_format($convertedMax),
    'reference'     => $reference,
]);
