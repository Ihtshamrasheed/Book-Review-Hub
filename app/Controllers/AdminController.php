<?php
// app/Controllers/AdminController.php

require_once '../app/Models/Book.php';
require_once '../app/Models/User.php';
require_once '../app/Models/Review.php';

class AdminController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
            header('Location: /login');
            exit;
        }
    }

    // --- Dashboard & Book Management (from previous batches) ---
    public function dashboard() { /* ... */ }
    public function listBooks() { /* ... */ }
    public function showAddBookForm() { /* ... */ }
    public function handleAddBook() { /* ... */ }
    public function showEditBookForm() { /* ... */ }
    public function handleEditBook() { /* ... */ }
    public function deleteBook() { /* ... */ }

    // --- NEW: User Management Methods ---

    /**
     * Displays the list of all users. Replaces admin_users.php.
     */
    public function listUsers() {
        $userModel = new User($this->pdo);
        $search = $_GET['search'] ?? '';
        $users = $userModel->findAll($search);
        
        $activePage = 'users';
        require '../app/Views/admin/users/index.php';
    }

    /**
     * Displays the form for an admin to edit a user's details.
     */
    public function showEditUserForm() {
        $userId = (int)$_GET['id'];
        $userModel = new User($this->pdo);
        $user = $userModel->findById($userId);

        if (!$user) {
            header('Location: /admin/users');
            exit;
        }

        $activePage = 'users';
        require '../app/Views/admin/users/edit.php';
    }

    /**
     * Handles the submission to update a user's details from the admin panel.
     */
    public function handleEditUser() {
        $userId = (int)$_POST['user_id'];
        $userModel = new User($this->pdo);
        $userModel->update($userId, $_POST); // The model will handle the logic
        header('Location: /admin/users');
        exit;
    }

    /**
     * Deletes a user. Replaces delete_user.php.
     */
    public function deleteUser() {
        $userId = (int)$_GET['id'];
        $userModel = new User($this->pdo);
        $userModel->deleteById($userId);
        header('Location: /admin/users');
        exit;
    }

    /**
     * Toggles a user's role between Admin and User. Replaces toggle_role.php.
     */
    public function toggleUserRole() {
        $userId = (int)$_GET['id'];
        $userModel = new User($this->pdo);
        $userModel->toggleRole($userId);
        header('Location: /admin/users');
        exit;
    }
    
    // --- NEW: Review Management Methods ---

    /**
     * Displays the list of all reviews. Replaces admin_reviews.php.
     */
    public function listReviews() {
        $reviewModel = new Review($this->pdo);
        $search = $_GET['search'] ?? '';
        $reviews = $reviewModel->findAll($search);

        $activePage = 'reviews';
        require '../app/Views/admin/reviews/index.php';
    }
    
    /**
     * Deletes a review. Replaces admin_delete_review.php.
     */
    public function deleteReview() {
        // Your old system used a composite key. A single auto-incrementing
        // primary key on the review table would be simpler.
        $personId = (int)$_GET['person_id'];
        $bookId = (int)$_GET['book_id'];
        
        $reviewModel = new Review($this->pdo);
        $reviewModel->deleteById($personId, $bookId);

        header('Location: /admin/reviews');
        exit;
    }
}