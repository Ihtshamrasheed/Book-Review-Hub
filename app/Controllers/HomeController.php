<?php

class HomeController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        echo "<h1>Welcome to Book-Review-Hub!</h1>";
        echo "<p>The application is under construction.</p>";
    }
}