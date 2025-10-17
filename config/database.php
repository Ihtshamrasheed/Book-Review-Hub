<?php
// Start a new session or resume the existing one
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- Database Configuration ---
// Define database connection parameters as constants
define('DB_HOST', '127.0.0.1'); // The hostname of the database server
define('DB_NAME', 'book_review_hub'); // The name of the database
define('DB_USER', 'root'); // The username for the database connection
define('DB_PASS', ''); // The password for the database user (leave empty for no password)
define('DB_CHARSET', 'utf8mb4'); // The character set for the database connection

// --- PDO Connection Setup ---
// Set PDO options for a more secure and robust connection
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch associative arrays by default
    PDO::ATTR_EMULATE_PREPARES   => false, // Disable emulated prepared statements for security
];

// --- DSN (Data Source Name) ---
// The DSN string for connecting to the MySQL database
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

// --- Create PDO Instance ---
try {
    // Attempt to create a new PDO instance
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // If the connection fails, terminate the script and display an error message
    // In a production environment, you would log this error instead of showing it to the user
    die("Database connection failed: " . $e->getMessage());
}

// The $pdo variable is now available for use in other parts of the application
?>