<?php
// config.php
// Basic configuration and constants

// Hardcoded admin credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'password123'); // <-- change this in production

// Paths
define('DATA_DIR', __DIR__ . '/data');
define('MESSAGES_FILE', DATA_DIR . '/messages.json');
define('PROJECTS_FILE', DATA_DIR . '/projects.json');

// Ensure data directory exists
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0775, true);
}

// Initialize JSON files if they don't exist
foreach ([MESSAGES_FILE => [], PROJECTS_FILE => []] as $file => $seed) {
    if (!file_exists($file)) {
        file_put_contents($file, json_encode($seed, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

session_start();
?>
