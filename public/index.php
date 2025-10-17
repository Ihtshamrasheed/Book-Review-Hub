<?php
// Include the database configuration file
// This file also handles session initialization
require_once '../config/database.php';

// --- URL Parsing and Routing ---

// Get the requested URL path from the server variable
$request_uri = $_SERVER['REQUEST_URI'];

// Remove query string from the URL, if any
$request_path = strtok($request_uri, '?');

// Trim leading/trailing slashes and sanitize the URL
$request_path = trim($request_path, '/');

// Split the path into segments
$url_segments = explode('/', $request_path);

// --- Controller and Method Determination ---

// Set the default controller and method
$controller_name = 'HomeController';
$method_name = 'index';
$params = [];

// Determine the controller from the URL
if (!empty($url_segments[0])) {
    // Capitalize the first letter to match the class name convention
    $controller_name = ucfirst($url_segments[0]) . 'Controller';
}

// Determine the method from the URL
if (!empty($url_segments[1])) {
    $method_name = $url_segments[1];
}

// Get any additional parameters from the URL
if (count($url_segments) > 2) {
    $params = array_slice($url_segments, 2);
}

// --- Controller Loading and Execution ---

// Construct the full path to the controller file
$controller_file = '../app/Controllers/' . $controller_name . '.php';

// Check if the controller file exists
if (file_exists($controller_file)) {
    // Include the controller file
    require_once $controller_file;

    // Check if the class and method exist
    if (class_exists($controller_name) && method_exists($controller_name, $method_name)) {
        // Create a new instance of the controller
        $controller = new $controller_name($pdo);

        // Call the specified method, passing any parameters
        call_user_func_array([$controller, $method_name], $params);
    } else {
        // Handle 404 - Method or class not found
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "The page you are looking for could not be found.";
    }
} else {
    // Handle 404 - Controller file not found
    http_response_code(404);
    echo "<h1>404 Not Found</h1>";
    echo "The page you are looking for could not be found.";
}
?>