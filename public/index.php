<?php
// public/index.php

require_once '../config/database.php';

// Load Controllers
require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/BookController.php';
require_once '../app/Controllers/ProfileController.php';
require_once '../app/Controllers/AdminController.php';
require_once '../app/Controllers/AjaxController.php';

$request_uri = strtok($_SERVER['REQUEST_URI'], '?');

// Instantiate Controllers
$authController = new AuthController($pdo);
$bookController = new BookController($pdo);
$profileController = new ProfileController($pdo);
$adminController = new AdminController($pdo);
$ajaxController = new AjaxController($pdo);

// Route the request
switch ($request_uri) {
    // Auth Routes
    case '/':
    case '/login':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $authController->handleLogin() : $authController->showLogin();
        break;
    case '/register':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $authController->handleRegister() : $authController->showRegister();
        break;
    case '/logout':
        $authController->logout();
        break;
        
    // Main App Routes
    case '/home':
        $bookController->listBooks();
        break;
    case '/book':
        $bookController->showBook();
        break;
    case '/profile':
        $profileController->show();
        break;
    case '/profile/edit':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $profileController->handleEditForm() : $profileController->showEditForm();
        break;

    // Admin Routes
    case '/admin/dashboard':
        $adminController->dashboard();
        break;
    case '/admin/books':
        $adminController->listBooks();
        break;
    case '/admin/books/add':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $adminController->handleAddBook() : $adminController->showAddBookForm();
        break;
    case '/admin/books/edit':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $adminController->handleEditBook() : $adminController->showEditBookForm();
        break;
    case '/admin/books/delete':
        $adminController->deleteBook();
        break;
    case '/admin/users':
        $adminController->listUsers();
        break;
    case '/admin/users/edit':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $adminController->handleEditUser() : $adminController->showEditUserForm();
        break;
    case '/admin/users/delete':
        $adminController->deleteUser();
        break;
    case '/admin/users/toggle-role':
        $adminController->toggleUserRole();
        break;
    case '/admin/reviews':
        $adminController->listReviews();
        break;
    case '/admin/reviews/delete':
        $adminController->deleteReview();
        break;

    // AJAX Routes
    case '/ajax/wishlist/toggle':
        $ajaxController->toggleWishlist();
        break;
    case '/ajax/rating/submit':
        $ajaxController->submitRating();
        break;
    case '/ajax/review/post':
        $ajaxController->postReview();
        break;

    default:
        http_response_code(404);
        require '../app/Views/errors/404.php';
        break;
}