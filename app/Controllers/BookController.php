<?php
// app/Controllers/BookController.php

// Load all necessary models
require_once '../app/Models/Book.php';
require_once '../app/Models/Review.php';
require_once '../app/Models/Rating.php';
require_once '../app/Models/Wishlist.php';

class BookController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Handles the main book listing page (replaces user_home.php).
     */
    public function listBooks() {
        // (This method was provided in the previous batch)
        $bookModel = new Book($this->pdo);
        $searchTerm = $_GET['search'] ?? '';
        $sortKey = $_GET['sort'] ?? 'Title_asc';
        $books = $bookModel->findAllWithFilters($searchTerm, $sortKey);
        
        // In a full implementation, you'd also fetch wishlist/rating data here
        $userWishlist = [];
        $userRatings = [];

        require '../app/Views/books/index.php';
    }

    /**
     * Handles displaying the details for a single book (replaces book_details.php).
     */
    public function showBook() {
        $bookId = (int)($_GET['id'] ?? 0);
        if ($bookId <= 0) {
            header('Location: /home');
            exit;
        }

        // Instantiate all the models we'll need
        $bookModel = new Book($this->pdo);
        $reviewModel = new Review($this->pdo);
        $ratingModel = new Rating($this->pdo);
        $wishlistModel = new Wishlist($this->pdo);

        // Fetch the main book details
        $book = $bookModel->findById($bookId);
        if (!$book) {
            // Book not found, redirect or show a 404 page
            http_response_code(404);
            echo "404 - Book Not Found";
            exit;
        }

        // Fetch all reviews for this book
        $reviews = $reviewModel->findForBook($bookId);

        // Fetch user-specific data ONLY if the user is logged in
        $userId = $_SESSION['user_id'] ?? null;
        $inWishlist = false;
        $userRating = null;
        $userHasReviewed = false;

        if ($userId) {
            $inWishlist = $wishlistModel->exists($userId, $bookId);
            $userRating = $ratingModel->findRatingByUserForBook($userId, $bookId);
            $userHasReviewed = $reviewModel->findByUserForBook($userId, $bookId) !== false;
        }
        
        // Pass all the fetched data to the view
        require '../app/Views/books/show.php';
    }
}