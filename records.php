<?php
// Check when records were created

$env_file = __DIR__ . '/.env';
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

$pdo = new PDO(
    "mysql:host=$host;port=$port;dbname=$database",
    $username,
    $password
);

echo "\nACTIVITAS TABLE - ALL RECORDS:\n";
echo "════════════════════════════════════════════════\n";

$records = $pdo->query("
    SELECT id, finger_id, status, created_at, updated_at 
    FROM aktivitas 
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($records as $rec) {
    echo "ID {$rec['id']}: finger_id={$rec['finger_id']}, status={$rec['status']}, created={$rec['created_at']}\n";
}

echo "\nTOTAL: " . count($records) . " records\n";

// Statistics
$today = date('Y-m-d');
$today_count = $pdo->query("
    SELECT COUNT(*) as count FROM aktivitas 
    WHERE DATE(created_at) = '$today'
")->fetch()['count'];

echo "Today's records: $today_count\n";

$granted = $pdo->query("SELECT COUNT(*) FROM aktivitas WHERE status LIKE '%GRANTED%'")->fetchColumn();
$denied = $pdo->query("SELECT COUNT(*) FROM aktivitas WHERE status LIKE '%DENIED%'")->fetchColumn();
$diag = $pdo->query("SELECT COUNT(*) FROM aktivitas WHERE status LIKE '%DIAGNOSTIC%'")->fetchColumn();

echo "\nStatus breakdown:\n";
echo "  GRANTED: $granted\n";
echo "  DENIED: $denied\n";
echo "  DIAGNOSTIC: $diag\n";
