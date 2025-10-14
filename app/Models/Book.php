<?php
// app/Models/Book.php

class Book {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function findById($id) { /* ... (from previous batch) ... */ }
    public function findAllWithFilters($searchTerm, $sortKey, $genres = []) { /* ... (from previous batch) ... */ }

    // --- NEW: Data Modification Methods ---

    /**
     * Creates a new book record.
     * @param array $data The $_POST data from the form.
     */
    public function create($data) {
        $coverImagePath = $this->handleImageUpload($data, $_FILES);

        $sql = "INSERT INTO Book (Title, Author, Description, Genre, Cover_Image) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        // Note: Genre handling should be improved to use the junction table
        $stmt->execute([
            $data['title'],
            $data['author'],
            $data['description'],
            $data['genre'] ?? '', // Placeholder for simplified genre string
            $coverImagePath
        ]);
    }

    /**
     * Updates an existing book record.
     * @param int $id The Book_ID to update.
     * @param array $data The $_POST data from the form.
     */
    public function update($id, $data) {
        // First, get the existing book to check for a new image
        $existingBook = $this->findById($id);
        $coverImagePath = $this->handleImageUpload($data, $_FILES, $existingBook['Cover_Image']);
        
        $sql = "UPDATE Book SET Title = ?, Author = ?, Description = ?, Genre = ?, Cover_Image = ? WHERE Book_ID = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['title'],
            $data['author'],
            $data['description'],
            $data['genre'] ?? '',
            $coverImagePath,
            $id
        ]);
    }

    /**
     * Deletes a book and its related records.
     * @param int $id The Book_ID to delete.
     */
    public function deleteById($id) {
        // Using foreign key constraints with ON DELETE CASCADE is the best way to handle this.
        // If not set up, you must delete related records manually first.
        // $this->pdo->prepare("DELETE FROM Review WHERE Book_ID = ?")->execute([$id]);
        // $this->pdo->prepare("DELETE FROM Rating WHERE Book_ID = ?")->execute([$id]);
        // $this->pdo->prepare("DELETE FROM Wishlist WHERE Book_ID = ?")->execute([$id]);
        
        $stmt = $this->pdo->prepare("DELETE FROM Book WHERE Book_ID = ?");
        $stmt->execute([$id]);
    }

    /**
     * Handles cover image upload logic.
     * @return string The path to the saved image.
     */
    private function handleImageUpload($data, $files, $existingPath = '') {
        $coverImagePath = $existingPath;

        if (isset($files['cover_image']) && $files['cover_image']['error'] == 0) {
            $targetDir = "img/"; // Relative to the public folder
            $filename = uniqid() . '-' . basename($files["cover_image"]["name"]);
            $targetFilePath = $targetDir . $filename;
            
            // The move_uploaded_file destination path must be relative to the file executing the script.
            // This assumes your script runs from public/index.php.
            if (move_uploaded_file($files["cover_image"]["tmp_name"], $targetFilePath)) {
                 $coverImagePath = '/' . $targetFilePath; // Store root-relative path
            }
        } elseif (!empty($data['cover_url'])) {
            $coverImagePath = trim($data['cover_url']);
        }

        return $coverImagePath;
    }
}