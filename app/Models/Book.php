<?php

class Book {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Fetches all books from the database.
     * Can be filtered by title and author, and sorted.
     *
     * @param string $searchTerm The term to search for in title and author.
     * @param string $sortBy The column to sort by.
     * @return array An array of book records.
     */
    public function findAll($searchTerm = '', $sortBy = 'Title') {
        // Base SQL query
        $sql = "SELECT * FROM book";
        $params = [];

        // Add search functionality
        if (!empty($searchTerm)) {
            $sql .= " WHERE Title LIKE :searchTerm OR Author LIKE :searchTerm";
            $params[':searchTerm'] = '%' . $searchTerm . '%';
        }

        // Add sorting functionality
        // Whitelist the sortable columns to prevent SQL injection
        $allowedSortBy = ['Title', 'Author', 'Curr_Rating'];
        if (in_array($sortBy, $allowedSortBy)) {
            $sql .= " ORDER BY " . $sortBy;
        } else {
            $sql .= " ORDER BY Title"; // Default sort
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Finds a single book by its ID.
     *
     * @param int $id The ID of the book to find.
     * @return mixed The book data if found, false otherwise.
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM book WHERE Book_ID = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($title, $author, $description, $cover_image) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO book (Title, Author, Description, Cover_Image) VALUES (:title, :author, :description, :cover_image)"
        );
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':cover_image', $cover_image);
        return $stmt->execute();
    }

    public function update($id, $title, $author, $description, $cover_image) {
        $stmt = $this->pdo->prepare(
            "UPDATE book SET Title = :title, Author = :author, Description = :description, Cover_Image = :cover_image WHERE Book_ID = :id"
        );
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':author', $author);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':cover_image', $cover_image);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM book WHERE Book_ID = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>