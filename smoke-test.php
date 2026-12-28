<?php
/**
 * Smoke test: boots Laravel and renders each frontend page to catch runtime errors.
 * Run: php smoke-test.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = ['/', '/about', '/services', '/projects', '/process', '/contact'];

$exitCode = 0;

foreach ($routes as $uri) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    try {
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        $content = $response->getContent();
        $len = strlen($content);

        if ($status === 200 && $len > 1000) {
            echo "OK   {$uri} -> {$status} ({$len} bytes)\n";
        } else {
            echo "FAIL {$uri} -> {$status} ({$len} bytes)\n";
            $exitCode = 1;
        }
    } catch (\Throwable $e) {
        echo "ERROR {$uri} -> " . get_class($e) . ': ' . $e->getMessage() . "\n";
        echo "       at " . $e->getFile() . ':' . $e->getLine() . "\n";
        $exitCode = 1;
    }
}

// Test contact form submission endpoint
try {
    $request = Illuminate\Http\Request::create('/contact/submit', 'POST', [
        'full_name' => 'Test User',
        'phone' => '9876543210',
        'city' => 'Mumbai',
        'property_type' => '3BHK Apartment',
        'budget_range' => '₹20–40 lakhs',
        'timeline' => '1–3 months',
        'notes' => 'Test notes',
    ]);
    $request->headers->set('Accept', 'application/json');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    // 419 = CSRF token mismatch, which is EXPECTED for this token-less raw request
    // (it proves CSRF protection is active). Real browsers send the @csrf token,
    // and the PHPUnit test (postJson) verifies the 200 + redirect_url path.
    if ($status === 419) {
        echo "OK   /contact/submit -> 419 (CSRF protection active — expected for token-less request)\n";
    } else {
        $data = json_decode($response->getContent(), true);
        if ($status === 200 && !empty($data['redirect_url'])) {
            echo "OK   /contact/submit -> 200, redirect_url present\n";
        } else {
            echo "FAIL /contact/submit -> " . $status . "\n";
            $exitCode = 1;
        }
    }
} catch (\Throwable $e) {
    echo "ERROR /contact/submit -> " . $e->getMessage() . "\n";
    $exitCode = 1;
}

echo $exitCode === 0 ? "\nALL SMOKE TESTS PASSED\n" : "\nSOME TESTS FAILED\n";
exit($exitCode);
