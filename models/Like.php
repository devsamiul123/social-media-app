<?php
require_once '../config/database.php';

class Like {
    private $conn;
    private $table_name = "post_likes";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function toggleLike($post_id, $user_id) {
        try {
            $this->conn->beginTransaction();
            
            // Check if like exists
            $query = "SELECT id FROM " . $this->table_name . " WHERE post_id = ? AND user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$post_id, $user_id]);
            
            if ($stmt->fetch()) {
                // Unlike
                $query = "DELETE FROM " . $this->table_name . " WHERE post_id = ? AND user_id = ?";
                $stmt = $this->conn->prepare($query);
                $result = $stmt->execute([$post_id, $user_id]);
                $action = 'unliked';
            } else {
                // Like
                $query = "INSERT INTO " . $this->table_name . " (post_id, user_id) VALUES (?, ?)";
                $stmt = $this->conn->prepare($query);
                $result = $stmt->execute([$post_id, $user_id]);
                $action = 'liked';
            }
            
            if ($result) {
                $this->conn->commit();
                return ['success' => true, 'action' => $action];
            } else {
                $this->conn->rollback();
                return ['success' => false];
            }
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getLikeCount($post_id) {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE post_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$post_id]);
        return $stmt->fetchColumn();
    }
}
?>