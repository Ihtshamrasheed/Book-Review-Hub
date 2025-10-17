<?php

class Review {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Creates a new review for a book.
     *
     * @param int $person_id The ID of the user writing the review.
     * @param int $book_id The ID of the book being reviewed.
     * @param string $title The title of the review.
     * @param string $content The content of the review.
     * @param bool $contains_spoilers Whether the review contains spoilers.
     * @return bool True on success, false otherwise.
     */
    public function create($person_id, $book_id, $title, $content, $contains_spoilers) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO review (Person_ID, Book_ID, Title, Content, Contains_Spoilers)
             VALUES (:person_id, :book_id, :title, :content, :contains_spoilers)"
        );
        $stmt->bindParam(':person_id', $person_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':contains_spoilers', $contains_spoilers, PDO::PARAM_BOOL);
        return $stmt->execute();
    }

    /**
     * Fetches all reviews for a specific book.
     *
     * @param int $book_id The ID of the book.
     * @return array An array of review records.
     */
    public function findByBookId($book_id) {
        $stmt = $this->pdo->prepare(
            "SELECT r.*, p.Username
             FROM review r
             JOIN person p ON r.Person_ID = p.Person_ID
             WHERE r.Book_ID = :book_id"
        );
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->pdo->query(
            "SELECT r.*, p.Username, b.Title as BookTitle
             FROM review r
             JOIN person p ON r.Person_ID = p.Person_ID
             JOIN book b ON r.Book_ID = b.Book_ID"
        );
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM review WHERE Review_ID = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>