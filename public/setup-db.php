<?php

// 1. Read .env configuration manually first to connect and create the database
$env = [];
$envPath = __DIR__ . '/../.env';

if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        // Check for key=value
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $env[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
        }
    }
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$database = $env['DB_DATABASE'] ?? 'alyona_books_store';
$username = $env['DB_USERNAME'] ?? 'root';
$password = $env['DB_PASSWORD'] ?? '';

echo "<h3>Database Setup Utility</h3>";
echo "Attempting to connect to MySQL database server...<br>";
echo "Host: <strong>{$host}</strong>, Port: <strong>{$port}</strong>, User: <strong>{$username}</strong><br><br>";

try {
    // Connect to MySQL server (without database)
    $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<span style='color: green;'>✔ Database `{$database}` successfully created (or already exists).</span><br><br>";
} catch (PDOException $e) {
    echo "<span style='color: red;'>✘ Connection failed: " . htmlspecialchars($e->getMessage()) . "</span><br>";
    echo "Please make sure your MySQL/MariaDB service is running in XAMPP.<br>";
    exit;
}

// 2. Bootstrap Laravel and run the migrations
echo "Bootstrapping Laravel application and running migrations...<br>";

try {
    // Register the Composer autoloader...
    require __DIR__.'/../vendor/autoload.php';

    // Bootstrap Laravel...
    /** @var \Illuminate\Foundation\Application $app */
    $app = require_once __DIR__.'/../bootstrap/app.php';

    // Get the Console Kernel
    $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

    // Run migrations
    $status = $kernel->call('migrate', ['--force' => true]);
    
    echo "<span style='color: green;'>✔ Migrations completed with status: {$status}</span><br><br>";
    echo "<strong>Migration Output:</strong><br>";
    echo "<pre style='background: #f4f4f4; padding: 10px; border: 1px solid #ccc;'>" . htmlspecialchars($kernel->output()) . "</pre>";
    
    echo "<h4 style='color: green;'>✔ Setup completed successfully!</h4>";
    echo "Please delete this file (<code>public/setup-db.php</code>) now for security reasons.";
} catch (\Exception $e) {
    echo "<span style='color: red;'>✘ Migration failed: " . htmlspecialchars($e->getMessage()) . "</span><br>";
}
