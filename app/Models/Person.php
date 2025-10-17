<?php

class Person {
    private $pdo;

    // The constructor requires a PDO database connection
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Creates a new user in the database.
     *
     * @param string $username The user's chosen username.
     * @param string $email The user's email address.
     * @param string $password The user's plain-text password.
     * @return bool True on successful registration, false otherwise.
     */
    public function register($username, $email, $password) {
        // Hash the password for secure storage
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL statement to prevent SQL injection
        $stmt = $this->pdo->prepare(
            "INSERT INTO person (Username, Email, Password, Role) VALUES (:username, :email, :password, 0)" // Default role is 0 (Regular User)
        );

        // Bind the parameters to the prepared statement
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        // Execute the statement and return the result
        return $stmt->execute();
    }

    /**
     * Attempts to log in a user.
     *
     * @param string $email The user's email address.
     * @param string $password The user's plain-text password.
     * @return array|false The user's data on success, false on failure.
     */
    public function login($email, $password) {
        // Find the user by their email address
        $user = $this->findByEmail($email);

        // If a user is found and the password is correct
        if ($user && password_verify($password, $user['Password'])) {
            return $user; // Return user data
        }

        // If login fails, return false
        return false;
    }

    /**
     * Finds a user by their email address.
     *
     * @param string $email The email address to search for.
     * @return mixed The user data if found, false otherwise.
     */
    public function findByEmail($email) {
        // Prepare the SQL statement to fetch the user
        $stmt = $this->pdo->prepare("SELECT * FROM person WHERE Email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        // Fetch the user and return the result
        return $stmt->fetch();
    }

    /**
     * Finds a user by their ID.
     *
     * @param int $id The ID of the user to find.
     * @return mixed The user data if found, false otherwise.
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM person WHERE Person_ID = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Fetches all users from the database.
     *
     * @return array An array of all user records.
     */
    public function getAll() {
        $stmt = $this->pdo->query("SELECT Person_ID, Username, Email, Role, Join_Date FROM person");
        return $stmt->fetchAll();
    }

    /**
     * Updates a user's role.
     *
     * @param int $id The user's ID.
     * @param int $role The new role (0 for User, 1 for Admin).
     * @return bool True on success, false otherwise.
     */
    public function updateRole($id, $role) {
        $stmt = $this->pdo->prepare("UPDATE person SET Role = :role WHERE Person_ID = :id");
        $stmt->bindParam(':role', $role, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Deletes a user from the database.
     *
     * @param int $id The ID of the user to delete.
     * @return bool True on success, false otherwise.
     */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM person WHERE Person_ID = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>