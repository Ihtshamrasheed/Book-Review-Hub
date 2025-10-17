<?php

class BaseController {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Renders a view file with the given data.
     *
     * @param string $view The name of the view file (without .php extension).
     * @param array $data The data to be extracted and made available to the view.
     */
    protected function view($view, $data = []) {
        // Extract the data array into individual variables
        extract($data);

        // Construct the path to the view file
        $view_file = "../app/Views/{$view}.php";

        // Check if the view file exists
        if (file_exists($view_file)) {
            // Include the view file
            require_once $view_file;
        } else {
            // Handle view not found error
            echo "Error: View '{$view}' not found.";
        }
    }

    /**
     * Redirects to a specified URL.
     *
     * @param string $url The URL to redirect to.
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
}
?>