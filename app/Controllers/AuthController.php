<?php
// app/Controllers/AuthController.php

require_once '../app/Models/User.php';

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Displays the login page view
    public function showLogin() {
        require '../app/Views/auth/login.php';
    }

    // Processes the login form submission
    public function handleLogin() {
        $userModel = new User($this->pdo);
        $user = $userModel->findByEmail($_POST['email']);

        // 🛡️ CRITICAL SECURITY FIX: Verify the hashed password.
        if ($user && password_verify($_POST['password'], $user['Password'])) {
            // Regenerate session ID on login to prevent session fixation attacks
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['Person_ID'];
            $_SESSION['user_name'] = $user['Username'];
            $_SESSION['role'] = $user['Role'];
            
            header("Location: " . ($user['Role'] == 1 ? '/admin/dashboard' : '/home'));
            exit;
        } else {
            $error = "Invalid credentials.";
            require '../app/Views/auth/login.php';
        }
    }

    // Displays the registration page view
    public function showRegister() {
        require '../app/Views/auth/register.php';
    }

    // Processes the registration form submission
    public function handleRegister() {
        // Note: You should add validation here (e.g., check if email already exists)
        $userModel = new User($this->pdo);
        $userId = $userModel->create($_POST['username'], $_POST['email'], $_POST['password']);
        
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $_POST['username'];
        $_SESSION['role'] = 0; // Default role for new users
        
        header("Location: /home");
        exit;
    }

    // Logs the user out
    public function logout() {
        session_destroy();
        header("Location: /login");
        exit;
    }
}