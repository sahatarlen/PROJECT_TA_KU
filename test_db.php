<?php
// Quick database test
require __DIR__ . '/vendor/autoload.php';

$env = parse_ini_file(__DIR__ . '/.env');

$host = $env['DB_HOST'];
$username = $env['DB_USERNAME'];
$password = $env['DB_PASSWORD'];
$database = $env['DB_DATABASE'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    echo "✓ Database connected successfully\n";
    
    // Check if aktivitas table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'aktivitas'");
    $table_exists = $stmt->fetch();
    
    if ($table_exists) {
        echo "✓ Table 'aktivitas' exists\n";
        
        // Check table schema
        $stmt = $pdo->query("DESCRIBE aktivitas");
        echo "Table Schema:\n";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "  - " . $row['Field'] . " (" . $row['Type'] . ")\n";
        }
        
        // Count records
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM aktivitas");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Total records in aktivitas: " . $result['count'] . "\n";
        
        // Try inserting test data
        $insert = $pdo->prepare("INSERT INTO aktivitas (finger_id, status) VALUES (?, ?)");
        if ($insert->execute([999, 'TEST'])) {
            echo "✓ Test insert successful\n";
            
            // Verify it was inserted
            $stmt = $pdo->query("SELECT * FROM aktivitas WHERE finger_id = 999 ORDER BY id DESC LIMIT 1");
            $last_record = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "Last record inserted:\n";
            print_r($last_record);
        } else {
            echo "✗ Test insert failed\n";
            print_r($insert->errorInfo());
        }
    } else {
        echo "✗ Table 'aktivitas' does NOT exist\n";
        echo "Available tables:\n";
        $stmt = $pdo->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            echo "  - " . $row[0] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}
