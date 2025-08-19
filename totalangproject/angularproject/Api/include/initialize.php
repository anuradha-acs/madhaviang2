
<?php
session_start();

// Include all necessary files
require_once('config.php');
require_once('database.php');
require_once('member.php');

// Initialize database connection
$mydb = new Database();

// Set default timezone
date_default_timezone_set('UTC');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
