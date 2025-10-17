<?php

class Wishlist {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Adds a book to a user's wishlist.
     *
     * @param int $person_id The user's ID.
     * @param int $book_id The book's ID.
     * @return bool True on success, false otherwise.
     */
    public function add($person_id, $book_id) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO wishlist (Person_ID, Book_ID) VALUES (:person_id, :book_id)"
        );
        $stmt->bindParam(':person_id', $person_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Removes a book from a user's wishlist.
     *
     * @param int $person_id The user's ID.
     * @param int $book_id The book's ID.
     * @return bool True on success, false otherwise.
     */
    public function remove($person_id, $book_id) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM wishlist WHERE Person_ID = :person_id AND Book_ID = :book_id"
        );
        $stmt->bindParam(':person_id', $person_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Checks if a book is in a user's wishlist.
     *
     * @param int $person_id The user's ID.
     * @param int $book_id The book's ID.
     * @return bool True if the book is in the wishlist, false otherwise.
     */
    public function isInWishlist($person_id, $book_id) {
        $stmt = $this->pdo->prepare(
            "SELECT 1 FROM wishlist WHERE Person_ID = :person_id AND Book_ID = :book_id"
        );
        $stmt->bindParam(':person_id', $person_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }
}
?>