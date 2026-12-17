<?php
/**
 * Simple ESP32 Fingerprint Diagnostics - No External Dependencies
 */

echo "\n╔════════════════════════════════════════╗\n";
echo "║   ESP32 FINGERPRINT DIAGNOSTICS       ║\n";
echo "╚════════════════════════════════════════╝\n\n";

// Read .env file manually
$env_file = __DIR__ . '/.env';
if (!file_exists($env_file)) {
    echo "✗ .env file not found!\n";
    exit(1);
}

$env_vars = [];
foreach (file($env_file) as $line) {
    $line = trim($line);
    if (empty($line) || strpos($line, '#') === 0) continue;
    if (strpos($line, '=') === false) continue;
    list($key, $value) = explode('=', $line, 2);
    $env_vars[trim($key)] = trim($value);
}

$host = $env_vars['DB_HOST'] ?? '127.0.0.1';
$port = $env_vars['DB_PORT'] ?? 3306;
$database = $env_vars['DB_DATABASE'] ?? 'log_pintu';
$username = $env_vars['DB_USERNAME'] ?? 'root';
$password = $env_vars['DB_PASSWORD'] ?? '';

echo "[1/3] DATABASE CONNECTION\n";
echo "─────────────────────────────────────────\n";
echo "Host: $host:$port\n";
echo "Database: $database\n";
echo "Username: $username\n";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$database",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✓ Connection successful!\n\n";
    
    // Check table
    echo "[2/3] TABLE STATUS\n";
    echo "─────────────────────────────────────────\n";
    
    $result = $pdo->query("SHOW TABLES LIKE 'aktivitas'")->fetch();
    if ($result) {
        echo "✓ Table 'aktivitas' exists\n";
        
        // Table info
        $count = $pdo->query("SELECT COUNT(*) FROM aktivitas")->fetchColumn();
        echo "  Records: $count\n";
        
        // Schema
        $cols = $pdo->query("DESCRIBE aktivitas")->fetchAll(PDO::FETCH_ASSOC);
        echo "  Columns:\n";
        foreach ($cols as $col) {
            echo "    • {$col['Field']} ({$col['Type']})\n";
        }
        echo "\n";
        
        // Recent records
        if ($count > 0) {
            echo "  Recent records:\n";
            $records = $pdo->query("SELECT * FROM aktivitas ORDER BY id DESC LIMIT 5")
                            ->fetchAll(PDO::FETCH_ASSOC);
            foreach ($records as $rec) {
                echo "    • ID {$rec['id']}: finger_id={$rec['finger_id']}, status={$rec['status']}\n";
            }
        }
        echo "\n";
        
    } else {
        echo "✗ Table 'aktivitas' NOT found\n";
        echo "  Run migrations: php artisan migrate\n\n";
    }
    
    // API Test
    echo "[3/3] API ENDPOINT TEST\n";
    echo "─────────────────────────────────────────\n";
    
    $api_url = 'http://127.0.0.1/git_laptop_saya/project_pintu/public/api/log-fingerprint';
    
    $payload = json_encode([
        'finger_id' => 999,
        'status' => 'DIAGNOSTIC'
    ]);
    
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    echo "POST $api_url\n";
    echo "Payload: $payload\n";
    
    if ($error) {
        echo "✗ cURL Error: $error\n";
    } elseif ($http_code >= 200 && $http_code < 300) {
        echo "✓ Success (HTTP $http_code)\n";
        $resp_data = json_decode($response, true);
        echo "Response: " . json_encode($resp_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
        
        // Check if saved
        $record = $pdo->query("SELECT * FROM aktivitas WHERE finger_id = 999 LIMIT 1")->fetch();
        if ($record) {
            echo "✓ Data saved to database!\n";
        } else {
            echo "✗ API returned success but data NOT in database!\n";
        }
    } else {
        echo "✗ HTTP $http_code\n";
        echo "Response: $response\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n╔════════════════════════════════════════╗\n";
echo "║          DIAGNOSTICS COMPLETE         ║\n";
echo "╚════════════════════════════════════════╝\n\n";
