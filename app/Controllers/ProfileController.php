<?php
// app/Controllers/ProfileController.php

// Load all necessary models for the profile page
require_once '../app/Models/User.php';
require_once '../app/Models/Rating.php';
require_once '../app/Models/Wishlist.php';
require_once '../app/Models/Review.php';

class ProfileController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * A private helper method to ensure a user is logged in.
     * If not, it redirects them to the login page.
     */
    private function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Displays the main user profile page with all their related data.
     * This method replaces the logic from the old profile.php.
     */
    public function show() {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        
        // Instantiate all the models we'll need
        $userModel = new User($this->pdo);
        $ratingModel = new Rating($this->pdo);
        $wishlistModel = new Wishlist($this->pdo);
        $reviewModel = new Review($this->pdo);

        // Fetch the main user details
        $user = $userModel->findById($userId);
        if (!$user) {
            // This case is unlikely if a user is logged in, but it's a good
            // safeguard. We log them out as their user ID is invalid.
            header('Location: /logout');
            exit;
        }

        // Fetch all data related to the user's activity
        $ratedBooks = $ratingModel->findForUser($userId);
        $wishlistBooks = $wishlistModel->findForUser($userId);
        $reviews = $reviewModel->findForUserWithBookDetails($userId);
        
        // Pass all the fetched data to the view template
        require '../app/Views/profile/show.php';
    }

    /**
     * Displays the form for a user to edit their own profile.
     * This method replaces the GET request part of edit_user.php.
     */
    public function showEditForm() {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];
        
        $userModel = new User($this->pdo);
        $user = $userModel->findById($userId);

        require '../app/Views/profile/edit.php';
    }

    /**
     * Handles the submission of the user's own edit profile form.
     * This method replaces the POST request part of edit_user.php.
     */
    public function handleEditForm() {
        $this->requireAuth();
        $userId = $_SESSION['user_id'];

        // --- Server-side Validation ---
        if (empty($_POST['name']) || empty($_POST['email'])) {
            // In a real app, you'd redirect back with an error message
            // For now, we'll just stop execution.
            die("Name and email fields cannot be empty.");
        }
        
        // The User model's update method securely handles all the database logic
        $userModel = new User($this->pdo);
        $userModel->update($userId, $_POST);
        
        // Update the session with the new name to reflect it immediately in the header
        $_SESSION['user_name'] = trim($_POST['name']);

        // Redirect back to the main profile page upon success
        header('Location: /profile');
        exit;
    }
}