<?php

require_once 'BaseController.php';
require_once '../app/Models/Book.php';
require_once '../app/Models/Review.php';
require_once '../app/Models/Rating.php';
require_once '../app/Models/Wishlist.php';

class BookController extends BaseController {
    private $book_model;
    private $review_model;
    private $rating_model;
    private $wishlist_model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->book_model = new Book($pdo);
        $this->review_model = new Review($pdo);
        $this->rating_model = new Rating($pdo);
        $this->wishlist_model = new Wishlist($pdo);
    }

    // --- List all books ---
    public function index() {
        $searchTerm = $_GET['search'] ?? '';
        $sortBy = $_GET['sort'] ?? 'Title';
        $books = $this->book_model->findAll($searchTerm, $sortBy);
        $this->view('book/index', ['books' => $books, 'searchTerm' => $searchTerm, 'sortBy' => $sortBy]);
    }

    // --- Show a single book's details ---
    public function show($id) {
        $book = $this->book_model->findById($id);
        if ($book) {
            $reviews = $this->review_model->findByBookId($id);
            $in_wishlist = isset($_SESSION['user_id']) ? $this->wishlist_model->isInWishlist($_SESSION['user_id'], $id) : false;
            $this->view('book/show', ['book' => $book, 'reviews' => $reviews, 'in_wishlist' => $in_wishlist]);
        } else {
            http_response_code(404);
            echo "<h1>404 Not Found</h1><p>The book you are looking for could not be found.</p>";
        }
    }

    // --- Add a review ---
    public function addReview($book_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $spoilers = isset($_POST['spoilers']);
            $this->review_model->create($_SESSION['user_id'], $book_id, $title, $content, $spoilers);
        }
        $this->redirect('/book/show/' . $book_id);
    }

    // --- Add a rating ---
    public function rate($book_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $rating = $_POST['rating'];
            $this->rating_model->rate($_SESSION['user_id'], $book_id, $rating);
        }
        $this->redirect('/book/show/' . $book_id);
    }

    // --- Add to wishlist ---
    public function addToWishlist($book_id) {
        if (isset($_SESSION['user_id'])) {
            $this->wishlist_model->add($_SESSION['user_id'], $book_id);
        }
        $this->redirect('/book/show/' . $book_id);
    }

    // --- Remove from wishlist ---
    public function removeFromWishlist($book_id) {
        if (isset($_SESSION['user_id'])) {
            $this->wishlist_model->remove($_SESSION['user_id'], $book_id);
        }
        $this->redirect('/book/show/' . $book_id);
    }
}
?>