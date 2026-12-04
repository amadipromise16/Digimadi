<?php
/**
 * DIGIMADI MEDIA — Hardened Studio Brief / Newsletter Signup Endpoint
 */

declare(strict_types=1);

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'site.php';
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

if (!check_rate_limit('newsletter', 15, 60)) {
    json_response(['ok' => false, 'message' => 'Too many requests. Please wait a minute before trying again.'], 429);
}

$raw = file_get_contents('php://input');
$payload = json_decode((string) $raw, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

if (!verify_csrf($payload['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Security session expired. Refresh and retry.'], 403);
}

$email = mb_substr(trim((string) ($payload['email'] ?? '')), 0, 160);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['ok' => false, 'message' => 'Please enter a valid email address.'], 422);
}

save_subscriber($email);

json_response([
    'ok'      => true,
    'message' => 'You are subscribed to DIGIMADI MEDIA studio releases and updates.',
]);
