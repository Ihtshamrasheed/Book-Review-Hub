<?php
// app/Models/Wishlist.php

class Wishlist {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Checks if a book is in a user's wishlist.
     * @param int $userId
     * @param int $bookId
     * @return bool True if it exists, false otherwise.
     */
    public function exists($userId, $bookId) {
        $stmt = $this->pdo->prepare("SELECT 1 FROM Wishlist WHERE Person_ID = ? AND Book_ID = ?");
        $stmt->execute([$userId, $bookId]);
        return $stmt->fetchColumn() !== false;
    }

    /**
     * Adds a book to a user's wishlist.
     * @param int $userId
     * @param int $bookId
     */
    public function add($userId, $bookId) {
        $stmt = $this->pdo->prepare("INSERT INTO Wishlist (Person_ID, Book_ID) VALUES (?, ?)");
        $stmt->execute([$userId, $bookId]);
    }

    /**
     * Removes a book from a user's wishlist.
     * @param int $userId
     * @param int $bookId
     */
    public function remove($userId, $bookId) {
        $stmt = $this->pdo->prepare("DELETE FROM Wishlist WHERE Person_ID = ? AND Book_ID = ?");
        $stmt->execute([$userId, $bookId]);
    }
}