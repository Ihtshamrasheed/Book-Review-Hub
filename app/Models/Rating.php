<?php
// app/Models/Rating.php

class Rating {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Gets a specific user's rating for a specific book.
     * @param int $userId
     * @param int $bookId
     * @return mixed The rating value (e.g., 8) or false if not rated.
     */
    public function findRatingByUserForBook($userId, $bookId) {
        $stmt = $this->pdo->prepare("SELECT Rating FROM Rating WHERE Person_ID = ? AND Book_ID = ?");
        $stmt->execute([$userId, $bookId]);
        return $stmt->fetchColumn();
    }

    /**
     * Saves (inserts or updates) a user's rating for a book.
     * @param int $userId
     * @param int $bookId
     * @param int $ratingValue
     * @return bool True on success.
     */
    public function save($userId, $bookId, $ratingValue) {
        $sql = "INSERT INTO Rating (Person_ID, Book_ID, Rating) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE Rating = VALUES(Rating)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId, $bookId, $ratingValue]);
    }

    /**
     * Recalculates and updates the average rating and rating count for a book.
     * This should be called after every successful rating save.
     * @param int $bookId
     */
    public function updateBookAverageRating($bookId) {
        // Calculate the new average and count in one query for efficiency
        $sql = "SELECT AVG(Rating) as avg_rating, COUNT(*) as rating_count 
                FROM Rating WHERE Book_ID = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$bookId]);
        $result = $stmt->fetch();

        $avgRating = $result['avg_rating'] ? round($result['avg_rating'], 1) : null;
        $ratingCount = $result['rating_count'] ?? 0;
        
        // Update the book table
        $updateStmt = $this->pdo->prepare("UPDATE Book SET Curr_Rating = ?, Rating_User_Count = ? WHERE Book_ID = ?");
        $updateStmt->execute([$avgRating, $ratingCount, $bookId]);
    }
}