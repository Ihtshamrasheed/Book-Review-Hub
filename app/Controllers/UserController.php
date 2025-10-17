<?php

require_once 'BaseController.php';
require_once '../app/Models/Person.php';

class UserController extends BaseController {

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->person_model = new Person($pdo);
    }

    // --- Registration ---
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process the registration form
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->person_model->register($username, $email, $password)) {
                // Redirect to login page on successful registration
                $this->redirect('/user/login');
            } else {
                // Show an error message
                $this->view('user/register', ['error' => 'Registration failed. Please try again.']);
            }
        } else {
            // Display the registration form
            $this->view('user/register');
        }
    }

    // --- Login ---
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process the login form
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->person_model->login($email, $password);

            if ($user) {
                // Store user data in the session
                $_SESSION['user_id'] = $user['Person_ID'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['is_admin'] = (bool)$user['Role'];

                // Redirect to the home page
                $this->redirect('/');
            } else {
                // Show an error message
                $this->view('user/login', ['error' => 'Invalid email or password.']);
            }
        } else {
            // Display the login form
            $this->view('user/login');
        }
    }

    // --- Logout ---
    public function logout() {
        // Unset all session variables
        $_SESSION = [];

        // Destroy the session
        session_destroy();

        // Redirect to the home page
        $this->redirect('/');
    }
}
?>