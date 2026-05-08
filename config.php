<?php
if (function_exists('opcache_reset')) {
    opcache_reset();
}
$env = file_exists(__DIR__ . '/env.php') ? require __DIR__ . '/env.php' : [];

$db_host = $env['DB_HOST'] ?? '127.0.0.1';
$db_port = $env['DB_PORT'] ?? '3306';     
$db_user = $env['DB_USER'] ?? 'root';     
$db_pass = $env['DB_PASS'] ?? ''; 
$db_name = $env['DB_NAME'] ?? 'POLL_';

try {
    // First connect without DB name to create the database if it doesn't exist
    $pdo_setup = new PDO("mysql:host=$db_host;port=$db_port;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Now connect with DB name
    $pdo = new PDO("mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Create table if not exists
    $table_sql = "
    CREATE TABLE IF NOT EXISTS survey_responses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        q1_path VARCHAR(255),
        q1_other VARCHAR(255),
        q2_info TEXT,
        q3_impression VARCHAR(255),
        q4_find VARCHAR(255),
        q5_content TEXT,
        q6_feature TEXT,
        q6_other VARCHAR(255),
        q7_score INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($table_sql);

} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}
?>
