<?php

require_once 'BaseController.php';
require_once '../app/Models/Person.php';
require_once '../app/Models/Book.php';
require_once '../app/Models/Review.php';

class AdminController extends BaseController {
    private $person_model;
    private $book_model;
    private $review_model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->checkAdmin();
        $this->person_model = new Person($pdo);
        $this->book_model = new Book($pdo);
        $this->review_model = new Review($pdo);
    }

    /**
     * Checks if the current user is an administrator.
     * If not, it redirects them to the home page.
     */
    private function checkAdmin() {
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            $this->redirect('/');
        }
    }

    // --- Admin Dashboard ---
    public function index() {
        $this->view('admin/index');
    }

    // --- User Management ---
    public function users() {
        $users = $this->person_model->getAll();
        $this->view('admin/users', ['users' => $users]);
    }

    public function editUser($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role = $_POST['role'];
            $this->person_model->updateRole($id, $role);
            $this->redirect('/admin/users');
        } else {
            $user = $this->person_model->findById($id);
            $this->view('admin/edit_user', ['user' => $user]);
        }
    }

    public function deleteUser($id) {
        // Prevent admin from deleting themselves
        if ($id != $_SESSION['user_id']) {
            $this->person_model->delete($id);
        }
        $this->redirect('/admin/users');
    }

    // --- Book Management ---
    public function books() {
        $books = $this->book_model->findAll();
        $this->view('admin/books', ['books' => $books]);
    }

    public function addBook() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->book_model->create($_POST['title'], $_POST['author'], $_POST['description'], $_POST['cover_image']);
            $this->redirect('/admin/books');
        } else {
            $this->view('admin/add_book');
        }
    }

    public function editBook($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->book_model->update($id, $_POST['title'], $_POST['author'], $_POST['description'], $_POST['cover_image']);
            $this->redirect('/admin/books');
        } else {
            $book = $this->book_model->findById($id);
            $this->view('admin/edit_book', ['book' => $book]);
        }
    }

    public function deleteBook($id) {
        $this->book_model->delete($id);
        $this->redirect('/admin/books');
    }

    // --- Review Management ---
    public function reviews() {
        $reviews = $this->review_model->getAll();
        $this->view('admin/reviews', ['reviews' => $reviews]);
    }

    public function deleteReview($id) {
        $this->review_model->delete($id);
        $this->redirect('/admin/reviews');
    }
}
?>