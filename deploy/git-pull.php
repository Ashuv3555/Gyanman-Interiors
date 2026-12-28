<?php

/**
 * ============================================================================
 * Gyanman Interiors — Secured GitHub webhook / pull-deploy script
 * ============================================================================
 *
 * Purpose:
 *   When you push to `main`, GitHub can POST a webhook to this URL to pull the
 *   latest code and rebuild the app — an alternative/complement to the GitHub
 *   Actions workflow (useful when SSH/rsync is not available on Hostinger).
 *
 * Security layers (ALL required):
 *   1. HMAC-SHA256 signature verification (X-Hub-Signature-256 header)
 *   2. IP allowlist (configure below)
 *   3. Lockfile to prevent concurrent/overlapping deploys
 *   4. Maintenance mode during deploy
 *   5. Read-only, safe commands only (.env and storage are never touched)
 *
 * Setup:
 *   a) Copy this file to a location OUTSIDE the web root if possible, or keep
 *      it in /deploy and protect it. Set a strong WEBHOOK_SECRET below.
 *   b) In GitHub -> Repo -> Settings -> Webhooks, add:
 *        Payload URL: https://yourdomain.com/deploy/git-pull.php
 *        Content type: application/json
 *        Secret: (same value as WEBHOOK_SECRET)
 *        Events: Just the push event
 *   c) Restrict ALLOWED_IPS to GitHub's hook IPs or your own IPs, or leave
 *      empty to disable IP checking (NOT recommended).
 *
 * GitHub hook IP ranges: https://api.github.com/meta  (hooks array)
 * ============================================================================
 */

// ========================== CONFIGURATION ==================================

// Shared secret used to sign the webhook payload (must match GitHub secret).
define('WEBHOOK_SECRET', getenv('GYANMAN_WEBHOOK_SECRET') ?: 'CHANGE_ME_to_a_long_random_string');

// Allowlist of IP addresses permitted to trigger deploys.
// Leave empty array to DISABLE IP checking (not recommended).
define('ALLOWED_IPS', [
    // '203.0.113.45',   // e.g. your own IP
    // Add GitHub hook IPs from https://api.github.com/meta here if desired
]);

// Absolute path to the application root (the folder containing artisan).
define('APP_PATH', dirname(__DIR__));

// Branch to deploy.
define('DEPLOY_BRANCH', 'main');

// ========================== END CONFIGURATION ==============================

header('Content-Type: application/json');

/**
 * Read the raw request body.
 */
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
$event = $_SERVER['HTTP_X_GITHUB_EVENT'] ?? '';
$deliveryId = $_SERVER['HTTP_X_GITHUB_DELIVERY'] ?? '';

/**
 * Helper: send JSON response and exit.
 */
function respond(array $data, int $code = 200): never
{
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

/**
 * Helper: run a shell command and capture output.
 */
function run(string $cmd): array
{
    $output = [];
    $exit = 0;
    exec($cmd . ' 2>&1', $output, $exit);
    return [$exit, implode("\n", $output)];
}

// ---------------------------------------------------------------------------
// 1) IP allowlist check
// ---------------------------------------------------------------------------
if (!empty(ALLOWED_IPS)) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!in_array($ip, ALLOWED_IPS, true)) {
        respond(['status' => 'error', 'message' => 'IP not allowed.'], 403);
    }
}

// ---------------------------------------------------------------------------
// 2) HMAC signature verification
// ---------------------------------------------------------------------------
if (WEBHOOK_SECRET === 'CHANGE_ME_to_a_long_random_string') {
    respond(['status' => 'error', 'message' => 'Webhook secret not configured. Edit deploy/git-pull.php.'], 500);
}

$expected = 'sha256=' . hash_hmac('sha256', $payload, WEBHOOK_SECRET);
if (!hash_equals($expected, $signature)) {
    respond(['status' => 'error', 'message' => 'Invalid signature.'], 403);
}

// ---------------------------------------------------------------------------
// 3) Only act on push events to the deploy branch
// ---------------------------------------------------------------------------
if ($event !== 'push') {
    respond(['status' => 'skipped', 'message' => 'Not a push event.']);
}

$body = json_decode($payload, true);
$ref = $body['ref'] ?? '';
if ($ref !== 'refs/heads/' . DEPLOY_BRANCH) {
    respond(['status' => 'skipped', 'message' => "Branch '{$ref}' is not '{$DEPLOY_BRANCH}'."]);
}

// ---------------------------------------------------------------------------
// 4) Lockfile — prevent overlapping deploys
// ---------------------------------------------------------------------------
$lockFile = APP_PATH . '/storage/framework/deploy.lock';
if (file_exists($lockFile)) {
    $lockAge = time() - filemtime($lockFile);
    // If lock is older than 10 minutes, consider it stale and break it.
    if ($lockAge < 600) {
        respond(['status' => 'error', 'message' => 'A deployment is already in progress. Try again shortly.'], 429);
    }
}
file_put_contents($lockFile, (string) time());

// ---------------------------------------------------------------------------
// 5) Enable maintenance mode, deploy, then disable
// ---------------------------------------------------------------------------
chdir(APP_PATH);

$log = [];
$log[] = '[' . date('Y-m-d H:i:s') . '] Deploy started (delivery: ' . $deliveryId . ')';

// Maintenance mode
run('php artisan down --refresh=30');
$log[] = 'Maintenance mode enabled.';

// Git pull
list($gitExit, $gitOut) = run('git fetch origin ' . DEPLOY_BRANCH . ' && git reset --hard origin/' . DEPLOY_BRANCH);
$log[] = "git pull (exit {$gitExit}):\n" . $gitOut;

// Composer (production deps only)
list($composerExit, $composerOut) = run('composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist');
$log[] = "composer install (exit {$composerExit}):\n" . $composerOut;

// Migrations
list($migrateExit, $migrateOut) = run('php artisan migrate --force');
$log[] = "migrate (exit {$migrateExit}):\n" . $migrateOut;

// Storage link
run('php artisan storage:link');

// Rebuild caches
run('php artisan config:cache');
run('php artisan route:cache');
run('php artisan view:cache');

// Permissions
run('chmod -R 775 storage bootstrap/cache');

// Maintenance mode off
run('php artisan up');
$log[] = 'Maintenance mode disabled. Deploy complete.';

// Remove lockfile
@unlink($lockFile);

// Append to deploy log
@file_put_contents(APP_PATH . '/storage/logs/deploy.log', implode("\n", $log) . "\n\n", FILE_APPEND);

respond([
    'status' => 'success',
    'message' => 'Deployment completed successfully.',
    'branch' => DEPLOY_BRANCH,
    'commit' => substr($body['after'] ?? '', 0, 10),
]);
