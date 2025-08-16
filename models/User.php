<?php
require_once '../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($username, $email, $password, $full_name, $interests = []) {
        try {
            $this->conn->beginTransaction();
            
            $query = "INSERT INTO " . $this->table_name . " (username, email, password, full_name) VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            if ($stmt->execute([$username, $email, $hashed_password, $full_name])) {
                $user_id = $this->conn->lastInsertId();
                
                // Insert user interests
                if (!empty($interests)) {
                    $query = "INSERT INTO user_interests (user_id, category_id) VALUES (?, ?)";
                    $stmt = $this->conn->prepare($query);
                    foreach ($interests as $category_id) {
                        $stmt->execute([$user_id, $category_id]);
                    }
                }
                
                $this->conn->commit();
                return $user_id;
            }
            
            $this->conn->rollback();
            return false;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public function getUserInterests($user_id) {
        $query = "SELECT c.* FROM categories c 
                  JOIN user_interests ui ON c.id = ui.category_id 
                  WHERE ui.user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateInterests($user_id, $interests) {
        try {
            $this->conn->beginTransaction();
            
            // Delete existing interests
            $query = "DELETE FROM user_interests WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$user_id]);
            
            // Insert new interests
            if (!empty($interests)) {
                $query = "INSERT INTO user_interests (user_id, category_id) VALUES (?, ?)";
                $stmt = $this->conn->prepare($query);
                foreach ($interests as $category_id) {
                    $stmt->execute([$user_id, $category_id]);
                }
            }
            
            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
?>