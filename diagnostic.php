<?php
/**
 * Comprehensive ESP32 Fingerprint System Diagnostics
 */

echo "\n========================================\n";
echo "ESP32 FINGERPRINT SYSTEM DIAGNOSTICS\n";
echo "========================================\n\n";

// 1. Database Connection Check
echo "[1/4] Checking Database Connection...\n";
echo str_repeat("-", 50) . "\n";

try {
    require __DIR__ . '/vendor/autoload.php';
    
    // Load Laravel config using Dotenv
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $username = $_ENV['DB_USERNAME'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? '';
    $database = $_ENV['DB_DATABASE'] ?? 'log_pintu';
    
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connected to: $database\n";
    
    // Check aktivitas table
    $stmt = $pdo->query("SHOW TABLES LIKE 'aktivitas'");
    $table_exists = $stmt->fetch();
    
    if ($table_exists) {
        echo "✓ Table 'aktivitas' exists\n";
        
        // Get record count
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM aktivitas");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        echo "  Current records: $count\n";
        
        // Show recent records if any
        if ($count > 0) {
            $stmt = $pdo->query("SELECT * FROM aktivitas ORDER BY created_at DESC LIMIT 3");
            echo "  Last 3 records:\n";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "    - finger_id={$row['finger_id']}, status={$row['status']}, created={$row['created_at']}\n";
            }
        }
    } else {
        echo "✗ Table 'aktivitas' does NOT exist\n";
        echo "  Run: php artisan migrate\n";
        exit(1);
    }
    
    echo "\n";
    
} catch (Exception $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n";
    echo "  Please verify .env DB_HOST, DB_USERNAME, DB_PASSWORD\n";
    exit(1);
}

// 2. Test API Health Check
echo "[2/4] Testing API Health Endpoint...\n";
echo str_repeat("-", 50) . "\n";

$base_url = 'http://127.0.0.1/git_laptop_saya/project_pintu/public/api';

$ch = curl_init($base_url . '/health');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if (!$curl_error && $http_code == 200) {
    echo "✓ Health check passed (HTTP $http_code)\n";
    $data = json_decode($response, true);
    echo "  Response: " . json_encode($data) . "\n";
} else {
    echo "✗ Health check failed\n";
    if ($curl_error) {
        echo "  cURL Error: $curl_error\n";
    } else {
        echo "  HTTP Code: $http_code\n";
        echo "  Response: $response\n";
    }
}
echo "\n";

// 3. Test Fingerprint Endpoint (Test Data)
echo "[3/4] Testing Fingerprint Log Endpoint...\n";
echo str_repeat("-", 50) . "\n";

$test_data = [
    'finger_id' => 888,
    'status' => 'DIAGNOSTIC_TEST'
];

$ch = curl_init($base_url . '/log-fingerprint');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($test_data));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

echo "Sending: " . json_encode($test_data) . "\n";

if (!$curl_error && $http_code >= 200 && $http_code < 300) {
    echo "✓ Request succeeded (HTTP $http_code)\n";
    $data = json_decode($response, true);
    echo "  Response: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";
    
    // Verify it was saved
    $stmt = $pdo->query("SELECT * FROM aktivitas WHERE finger_id = 888 ORDER BY id DESC LIMIT 1");
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($record) {
        echo "  ✓ Record found in database: ID={$record['id']}, created_at={$record['created_at']}\n";
    } else {
        echo "  ✗ Record NOT found in database (API returned success but data not saved!)\n";
    }
} else {
    echo "✗ Request failed\n";
    if ($curl_error) {
        echo "  cURL Error: $curl_error\n";
    } else {
        echo "  HTTP Code: $http_code\n";
        echo "  Response: $response\n";
    }
}
echo "\n";

// 4. Check Laravel Logs
echo "[4/4] Checking Laravel Logs...\n";
echo str_repeat("-", 50) . "\n";

$log_file = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($log_file)) {
    $log_size = filesize($log_file);
    echo "✓ Log file exists (size: " . number_format($log_size / 1024, 2) . " KB)\n";
    
    // Show last few lines
    $lines = file($log_file);
    $recent = array_slice($lines, -5);
    echo "  Last 5 log entries:\n";
    foreach ($recent as $line) {
        $line = trim($line);
        if ($line) {
            echo "    " . substr($line, 0, 100) . (strlen($line) > 100 ? "..." : "") . "\n";
        }
    }
} else {
    echo "✗ Log file not found at: $log_file\n";
}

echo "\n========================================\n";
echo "DIAGNOSTIC COMPLETE\n";
echo "========================================\n\n";

// Summary & Recommendations
echo "NEXT STEPS:\n";
echo "1. If Health Check failed: Check if Laravel server is running\n";
echo "2. If Fingerprint Log failed: Check endpoint URL is correct\n";
echo "3. If record not saved: Check FingerprintController logic\n";
echo "4. Review storage/logs/laravel.log for detailed error messages\n";
echo "\n";

echo "To test with actual ESP32 URL:\n";
echo "  POST http://192.168.1.9/git_laptop_saya/project_pintu/public/api/log-fingerprint\n";
echo "  Headers: Content-Type: application/json\n";
echo "  Body: {\"finger_id\": 123, \"status\": \"GRANTED\"}\n\n";
