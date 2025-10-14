<?php
// app/Controllers/AjaxController.php

// You will need to require all the models this controller uses
require_once '../app/Models/Wishlist.php';
require_once '../app/Models/Rating.php';
require_once '../app/Models/Review.php';

class AjaxController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // A helper method to send a JSON response and exit
    private function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // A helper method to ensure the user is logged in for an AJAX request
    private function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Authentication required.']);
        }
    }

    /**
     * Toggles a book in the user's wishlist. Replaces wishlist.php.
     */
    public function toggleWishlist() {
        $this->requireAuth();
        $bookId = (int)($_POST['book_id'] ?? 0);
        $userId = $_SESSION['user_id'];
        
        $wishlistModel = new Wishlist($this->pdo);

        if ($wishlistModel->exists($userId, $bookId)) {
            $wishlistModel->remove($userId, $bookId);
            $this->jsonResponse(['status' => 'removed']);
        } else {
            $wishlistModel->add($userId, $bookId);
            $this->jsonResponse(['status' => 'added']);
        }
    }

    /**
     * Submits a user's rating for a book. Replaces submit_rating.php.
     */
    public function submitRating() {
        $this->requireAuth();
        $bookId = (int)($_POST['book_id'] ?? 0);
        $ratingValue = (int)($_POST['rating'] ?? 0);
        $userId = $_SESSION['user_id'];

        if ($bookId <= 0 || $ratingValue < 1 || $ratingValue > 10) {
            $this->jsonResponse(['status' => 'error', 'message' => 'Invalid data provided.']);
        }

        $ratingModel = new Rating($this->pdo);
        $ratingModel->save($userId, $bookId, $ratingValue);
        $ratingModel->updateBookAverageRating($bookId); // Recalculate the average

        $this->jsonResponse(['status' => 'success']);
    }

    /**
     * Submits a user's review for a book. Replaces post_review.php.
     */
    public function postReview() {
        $this->requireAuth();
        $bookId = (int)($_POST['book_id'] ?? 0);
        $userId = $_SESSION['user_id'];
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $spoilers = isset($_POST['spoilers']) ? 1 : 0;

        if ($bookId <= 0 || empty($title) || empty($content)) {
            $this->jsonResponse(['status' => 'error', 'message' => 'All fields are required.']);
        }

        $reviewModel = new Review($this->pdo);
        $reviewModel->save($userId, $bookId, $title, $content, $spoilers);

        $this->jsonResponse(['status' => 'success']);
    }
}