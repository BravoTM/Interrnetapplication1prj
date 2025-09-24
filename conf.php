<?php
// Site Information
$conf['site_name'] = 'Trial App';
$conf['site_url'] = 'http://localhost';
$conf['admin_email'] = 'admin@trialapp.com';

// Database Configuration
$conf['db_type'] = 'pdo';
$conf['db_host'] = 'localhost';
$conf['db_port'] = 3306;   
$conf['db_user'] = 'root';
$conf['db_pass'] = '';
$conf['db_name'] = 'trial_app_db';

// Site Language
$conf['site_lang'] = 'en';

// Email Configuration
$conf['mail_type'] = 'smtp';
$conf['smtp_host'] = 'smtp.gmail.com';
$conf['smtp_user'] = 'bra81730@gmail.com';
$conf['smtp_pass'] = 'lpphksztbhksufxt'; // Use App Password if 2FA is enabled
$conf['smtp_port'] = 465; // or 587
$conf['smtp_secure'] = 'ssl'; // or 'tls'

// Database Connection
try {
    $dsn = "mysql:host={$conf['db_host']};port={$conf['db_port']};dbname={$conf['db_name']};charset=utf8mb4";
    $conn = new PDO($dsn, $conf['db_user'], $conf['db_pass']);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

