<?php
// app/Models/User.php

class User {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    // --- Methods from previous batches ---
    public function findByEmail($email) { /* ... */ }
    public function create($username, $email, $password) { /* ... */ }
    
    // --- NEW: Admin & Profile Management Methods ---

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM Person WHERE Person_ID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findAll($searchTerm = '') {
        $sql = "SELECT Person_ID, Username, Email, Role FROM Person";
        $params = [];
        if (!empty($searchTerm)) {
            $sql .= " WHERE Username LIKE ? OR Email LIKE ?";
            $params[] = "%$searchTerm%";
            $params[] = "%$searchTerm%";
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function update($userId, $data) {
        // Update basic details
        $stmt = $this->pdo->prepare("UPDATE Person SET Username = ?, Email = ? WHERE Person_ID = ?");
        $stmt->execute([$data['name'], $data['email'], $userId]);

        // Check if a new password was submitted and update it if so
        if (!empty($data['new_password'])) {
            if ($data['new_password'] === $data['confirm_password']) {
                $hashedPassword = password_hash($data['new_password'], PASSWORD_DEFAULT);
                $stmt = $this->pdo->prepare("UPDATE Person SET Password = ? WHERE Person_ID = ?");
                $stmt->execute([$hashedPassword, $userId]);
            }
            // In a real app, you would return an error if passwords don't match
        }
    }

    public function deleteById($id) {
        // It's best practice to have ON DELETE CASCADE for foreign keys (e.g., reviews, ratings).
        // If not, you must delete related data manually first.
        $stmt = $this->pdo->prepare("DELETE FROM Person WHERE Person_ID = ?");
        $stmt->execute([$id]);
    }

    public function toggleRole($id) {
        // This logic safely toggles the role between 0 and 1
        $stmt = $this->pdo->prepare("UPDATE Person SET Role = 1 - Role WHERE Person_ID = ?");
        $stmt->execute([$id]);
    }
}