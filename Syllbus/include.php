<?php

// Require the config file (must exist)
$config = include 'config.php';

echo "Site Name: " . $config['site_name'] . "\n";
echo "Admin Email: " . $config['admin_email'] . "\n";

// Include optional file (if exists)
if (file_exists('optional.php')) {
    include 'optional.php';
} else {
    echo "Optional file not found, continuing...\n";
}
?>