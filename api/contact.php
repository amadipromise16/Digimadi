<?php
/**
 * DIGIMADI MEDIA — Hardened Project Inquiry & Brief Submission Endpoint (PHP POST)
 */

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

if (!check_rate_limit('contact', 10, 60)) {
    json_response(['ok' => false, 'message' => 'Too many inquiry attempts. Please wait a minute before trying again.'], 429);
}

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

if (!verify_csrf($payload['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Security session expired. Please refresh the page and try again.'], 403);
}

// Hidden honeypot trap for automated spam bots
if (!empty($payload['website_url'])) {
    json_response(['ok' => false, 'message' => 'Invalid submission detected.'], 400);
}

$fullName    = mb_substr(trim((string) ($payload['full_name'] ?? '')), 0, 120);
$email       = mb_substr(trim((string) ($payload['email'] ?? '')), 0, 160);
$phone       = mb_substr(trim((string) ($payload['phone'] ?? '')), 0, 40);
$company     = mb_substr(trim((string) ($payload['company'] ?? '')), 0, 140);
$serviceType = mb_substr(trim((string) ($payload['service_type'] ?? '')), 0, 120);
$budgetTier  = mb_substr(trim((string) ($payload['budget_tier'] ?? '')), 0, 140);
$message     = mb_substr(trim((string) ($payload['message'] ?? '')), 0, 3000);

$errors = [];
if (mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Please enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($serviceType === '') {
    $errors['service_type'] = 'Please select what you would like us to build.';
}
if (mb_strlen($message) < 10) {
    $errors['message'] = 'Please share a brief overview of your project goals (at least 10 characters).';
}

if ($errors !== []) {
    json_response([
        'ok'      => false,
        'message' => 'Please review the highlighted fields.',
        'errors'  => $errors,
    ], 422);
}

$reference = save_inquiry([
    'full_name'    => $fullName,
    'email'        => $email,
    'phone'        => $phone,
    'company'      => $company,
    'service_type' => $serviceType,
    'budget_tier'  => $budgetTier,
    'message'      => $message,
]);

json_response([
    'ok'        => true,
    'reference' => $reference,
    'message'   => "Thank you, {$fullName}. Your brief ({$reference}) has been logged with DIGIMADI MEDIA. We respond within 24 hours.",
]);
