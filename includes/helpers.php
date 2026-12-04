<?php
/**
 * DIGIMADI MEDIA — Shared PHP Helpers, Security, Rate Limiting & Storage Layer
 */

declare(strict_types=1);

/**
 * Escape output for safe HTML rendering.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Validate safe external HTTP/HTTPS URL before rendering into href.
 */
function safe_url(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $url : '';
}

/**
 * Retrieve or generate a per-session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['digimadi_csrf'])) {
        $_SESSION['digimadi_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['digimadi_csrf'];
}

/**
 * Validate a submitted CSRF token using timing-safe comparison.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['digimadi_csrf']) || empty($token)) {
        return false;
    }

    return hash_equals($_SESSION['digimadi_csrf'], $token);
}

/**
 * Simple file-backed per-IP & session sliding-window rate limiter to protect API routes.
 */
function check_rate_limit(string $bucket, int $maxRequests = 25, int $windowSeconds = 60): bool
{
    ensure_storage_ready();
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'cli');
    $key = hash('sha256', $bucket . '|' . $ip);
    $rateFile = STORAGE_PATH . DIRECTORY_SEPARATOR . 'ratelimit_' . substr($key, 0, 16) . '.json';

    $now = time();
    $hits = [];
    if (file_exists($rateFile)) {
        $raw = json_decode((string) @file_get_contents($rateFile), true);
        if (is_array($raw)) {
            $hits = array_values(array_filter($raw, static fn ($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds));
        }
    }

    if (count($hits) >= $maxRequests) {
        return false;
    }

    $hits[] = $now;
    @file_put_contents($rateFile, json_encode($hits), LOCK_EX);
    return true;
}

/**
 * Emit a JSON HTTP response and exit cleanly.
 */
function json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Ensure storage directory exists with protective .htaccess.
 */
function ensure_storage_ready(): string
{
    if (!is_dir(STORAGE_PATH)) {
        mkdir(STORAGE_PATH, 0755, true);
    }

    $htaccess = STORAGE_PATH . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        file_put_contents(
            $htaccess,
            "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order deny,allow\n    Deny from all\n</IfModule>\n"
        );
    }

    return STORAGE_PATH;
}

/**
 * Obtain a SQLite PDO handle if available, otherwise return null for JSON storage fallback.
 */
function get_db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }

    ensure_storage_ready();

    if (!extension_loaded('pdo_sqlite')) {
        $pdo = null;
        return null;
    }

    try {
        $dbPath = STORAGE_PATH . DIRECTORY_SEPARATOR . 'digimadi.sqlite';
        $pdo = new PDO('sqlite:' . $dbPath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec('
            CREATE TABLE IF NOT EXISTS inquiries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                reference TEXT NOT NULL,
                full_name TEXT NOT NULL,
                email TEXT NOT NULL,
                phone TEXT,
                company TEXT,
                service_type TEXT NOT NULL,
                budget_tier TEXT,
                message TEXT NOT NULL,
                ip_address TEXT,
                created_at TEXT NOT NULL
            );
            CREATE TABLE IF NOT EXISTS estimates (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                reference TEXT NOT NULL,
                project_type TEXT NOT NULL,
                pages_tier TEXT NOT NULL,
                features_json TEXT NOT NULL,
                timeline TEXT NOT NULL,
                estimated_min INTEGER NOT NULL,
                estimated_max INTEGER NOT NULL,
                currency TEXT NOT NULL,
                created_at TEXT NOT NULL
            );
            CREATE TABLE IF NOT EXISTS subscribers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT UNIQUE NOT NULL,
                created_at TEXT NOT NULL
            );
        ');

        return $pdo;
    } catch (Throwable) {
        $pdo = null;
        return null;
    }
}

/**
 * Save a client inquiry to SQLite or JSON log fallback.
 */
function save_inquiry(array $record): string
{
    $reference = 'DGM-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
    $createdAt = gmdate('Y-m-d\TH:i:s\Z');
    $ip        = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $pdo = get_db();
    if ($pdo !== null) {
        $stmt = $pdo->prepare('
            INSERT INTO inquiries (
                reference, full_name, email, phone, company,
                service_type, budget_tier, message, ip_address, created_at
            ) VALUES (
                :reference, :full_name, :email, :phone, :company,
                :service_type, :budget_tier, :message, :ip_address, :created_at
            )
        ');
        $stmt->execute([
            ':reference'    => $reference,
            ':full_name'    => $record['full_name'],
            ':email'        => $record['email'],
            ':phone'        => $record['phone'] ?? '',
            ':company'      => $record['company'] ?? '',
            ':service_type' => $record['service_type'],
            ':budget_tier'  => $record['budget_tier'] ?? '',
            ':message'      => $record['message'],
            ':ip_address'   => $ip,
            ':created_at'   => $createdAt,
        ]);
        return $reference;
    }

    ensure_storage_ready();
    $filePath = STORAGE_PATH . DIRECTORY_SEPARATOR . 'inquiries.json';
    $existing = file_exists($filePath) ? json_decode((string) file_get_contents($filePath), true) : [];
    if (!is_array($existing)) {
        $existing = [];
    }

    $existing[] = array_merge($record, [
        'reference'  => $reference,
        'ip_address' => $ip,
        'created_at' => $createdAt,
    ]);

    file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

    return $reference;
}

/**
 * Save a generated scope estimate to SQLite or JSON fallback.
 */
function save_estimate(array $record): string
{
    $reference = 'EST-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
    $createdAt = gmdate('Y-m-d\TH:i:s\Z');

    $pdo = get_db();
    if ($pdo !== null) {
        $stmt = $pdo->prepare('
            INSERT INTO estimates (
                reference, project_type, pages_tier, features_json,
                timeline, estimated_min, estimated_max, currency, created_at
            ) VALUES (
                :reference, :project_type, :pages_tier, :features_json,
                :timeline, :estimated_min, :estimated_max, :currency, :created_at
            )
        ');
        $stmt->execute([
            ':reference'     => $reference,
            ':project_type'  => $record['project_type'],
            ':pages_tier'    => $record['pages_tier'],
            ':features_json' => json_encode($record['features']),
            ':timeline'      => $record['timeline'],
            ':estimated_min' => $record['estimated_min'],
            ':estimated_max' => $record['estimated_max'],
            ':currency'      => $record['currency'],
            ':created_at'    => $createdAt,
        ]);
        return $reference;
    }

    ensure_storage_ready();
    $filePath = STORAGE_PATH . DIRECTORY_SEPARATOR . 'estimates.json';
    $existing = file_exists($filePath) ? json_decode((string) file_get_contents($filePath), true) : [];
    if (!is_array($existing)) {
        $existing = [];
    }

    $existing[] = array_merge($record, [
        'reference'  => $reference,
        'created_at' => $createdAt,
    ]);

    file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

    return $reference;
}

/**
 * Save a newsletter / studio brief subscriber cleanly.
 */
function save_subscriber(string $email): bool
{
    $createdAt = gmdate('Y-m-d\TH:i:s\Z');
    $pdo = get_db();

    if ($pdo !== null) {
        $stmt = $pdo->prepare('INSERT OR IGNORE INTO subscribers (email, created_at) VALUES (:email, :created_at)');
        $stmt->execute([
            ':email'      => $email,
            ':created_at' => $createdAt,
        ]);
        return true;
    }

    ensure_storage_ready();
    $filePath = STORAGE_PATH . DIRECTORY_SEPARATOR . 'subscribers.json';
    $existing = file_exists($filePath) ? json_decode((string) file_get_contents($filePath), true) : [];
    if (!is_array($existing)) {
        $existing = [];
    }

    foreach ($existing as $entry) {
        if (isset($entry['email']) && strcasecmp((string) $entry['email'], $email) === 0) {
            return true;
        }
    }

    $existing[] = ['email' => $email, 'created_at' => $createdAt];
    file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

    return true;
}
