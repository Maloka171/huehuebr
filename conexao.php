<?php
// Get these from your Neon Connection String
$host = 'ep-your-project-id.us-east-2.aws.neon.tech'; // Change this
$db   = 'neondb';
$user = 'neondb_owner';
$pass = 'npg_LYZnW0NfqOi2'; // Click "Show password" in Neon
$port = '5432';

// Neon requires SSL, so we add it to the DSN
$dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // In production, don't echo the full error for security
     die("Connection failed: " . $e->getMessage());
}

// Fetching site config
$site = $pdo->query("SELECT nome_site, logo, deposito_min, saque_min, cpa_padrao, revshare_padrao FROM config LIMIT 1")->fetch();

$nomeSite = $site['nome_site'] ?? ''; 
$logoSite = $site['logo'] ?? '';
$depositoMin = $site['deposito_min'] ?? 10;
$saqueMin = $site['saque_min'] ?? 50;
$cpaPadrao = $site['cpa_padrao'] ?? 10;
$revshare_padrao = $site['revshare_padrao'] ?? 10;
?>