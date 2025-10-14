<?php
// app/Models/Review.php

class Review {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Finds all reviews for a specific book.
     * @param int $bookId
     * @return array An array of review records.
     */
    public function findForBook($bookId) {
        $sql = "SELECT r.*, p.Username AS reviewer_name 
                FROM Review r 
                JOIN Person p ON r.Person_ID = p.Person_ID 
                WHERE r.Book_ID = ? AND r.InDltProcess = 0 
                ORDER BY r.Review_Date DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$bookId]);
        return $stmt->fetchAll();
    }

    /**
     * Checks if a user has already reviewed a specific book.
     * @param int $userId
     * @param int $bookId
     * @return mixed The user's review record or false if not found.
     */
    public function findByUserForBook($userId, $bookId) {
        $stmt = $this->pdo->prepare("SELECT * FROM Review WHERE Person_ID = ? AND Book_ID = ?");
        $stmt->execute([$userId, $bookId]);
        return $stmt->fetch();
    }

    /**
     * Creates or updates a review for a user and book.
     * @param int $userId
     * @param int $bookId
     * @param string $title
     * @param string $content
     * @param int $containsSpoilers (0 or 1)
     * @return bool True on success, false on failure.
     */
    public function save($userId, $bookId, $title, $content, $containsSpoilers) {
        // Use "INSERT ... ON DUPLICATE KEY UPDATE" to handle both create and update in one query.
        $sql = "INSERT INTO Review (Person_ID, Book_ID, Title, Content, Contains_Spoilers, Review_Date, InDltProcess)
                VALUES (?, ?, ?, ?, ?, NOW(), 0)
                ON DUPLICATE KEY UPDATE 
                    Title = VALUES(Title), 
                    Content = VALUES(Content), 
                    Contains_Spoilers = VALUES(Contains_Spoilers), 
                    Review_Date = NOW()";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId, $bookId, $title, $content, $containsSpoilers]);
    }
}