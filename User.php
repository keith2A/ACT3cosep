<?php 


class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register New User
    public function register($username, $email, $password, $profile_pic) {
        $sql = "INSERT INTO " . $this->table . " (username, email, password, profile_pic) 
                VALUES (:username, :email, :password, :profile_pic)";

        $stmt = $this->conn->prepare($sql);

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":profile_pic", $profile_pic);

        return $stmt->execute();
    }

    // Login user
    public function login($email, $password) {
        $sql = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }

        return false;
    }

    // Get user by ID
    public function getUserById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update profile picture
    public function updateProfilePic($id, $profile_pic) {
        $sql = "UPDATE " . $this->table . " SET profile_pic = :profile_pic WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":profile_pic", $profile_pic);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Update username (returns true on success, false on failure)
    public function updateUsername($id, $username) {
        // Check if username is used by another user
        $sql = "SELECT id FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && $row['id'] != $id) {
            // username taken
            return false;
        }

        $sql = "UPDATE " . $this->table . " SET username = :username WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
