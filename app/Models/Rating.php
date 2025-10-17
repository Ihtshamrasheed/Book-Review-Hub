<?php

class Rating {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Adds or updates a rating for a book and recalculates the book's average rating.
     *
     * @param int $person_id The ID of the user giving the rating.
     * @param int $book_id The ID of the book being rated.
     * @param int $rating The rating value (e.g., 1-5).
     * @return bool True on success, false otherwise.
     */
    public function rate($person_id, $book_id, $rating) {
        try {
            $this->pdo->beginTransaction();

            // Insert or update the rating
            $stmt = $this->pdo->prepare(
                "INSERT INTO rating (Person_ID, Book_ID, Rating)
                 VALUES (:person_id, :book_id, :rating)
                 ON DUPLICATE KEY UPDATE Rating = :rating"
            );
            $stmt->bindParam(':person_id', $person_id, PDO::PARAM_INT);
            $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
            $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
            $stmt->execute();

            // Recalculate and update the book's average rating
            $this->updateBookRating($book_id);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            // In a real application, you would log this error
            return false;
        }
    }

    /**
     * Updates the average rating and user count for a book.
     *
     * @param int $book_id The ID of the book to update.
     */
    private function updateBookRating($book_id) {
        // Calculate the new average rating and count
        $stmt = $this->pdo->prepare(
            "SELECT AVG(Rating) as avg_rating, COUNT(Person_ID) as user_count
             FROM rating
             WHERE Book_ID = :book_id"
        );
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();

        // Update the book table
        $update_stmt = $this->pdo->prepare(
            "UPDATE book
             SET Curr_Rating = :avg_rating, Rating_User_Count = :user_count
             WHERE Book_ID = :book_id"
        );
        $update_stmt->bindParam(':avg_rating', $result['avg_rating']);
        $update_stmt->bindParam(':user_count', $result['user_count'], PDO::PARAM_INT);
        $update_stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $update_stmt->execute();
    }
}
?>