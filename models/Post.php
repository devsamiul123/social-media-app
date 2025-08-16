<?php
require_once '../config/database.php';

class Post {
    private $conn;
    private $table_name = "posts";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create($title, $content, $image_path, $author_id, $category_id) {
        $query = "INSERT INTO " . $this->table_name . " (title, content, image_path, author_id, category_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$title, $content, $image_path, $author_id, $category_id]);
    }

    public function findById($id) {
        $query = "SELECT p.*, u.username, u.full_name, c.name as category_name,
                  (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                  FROM " . $this->table_name . " p 
                  JOIN users u ON p.author_id = u.id 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPostsByUserInterests($user_id, $limit = 50) {
        $query = "SELECT p.*, u.username, u.full_name, c.name as category_name,
                (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count,
                (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id AND user_id = :uid) as user_liked
                FROM " . $this->table_name . " p 
                JOIN users u ON p.author_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.category_id IN (
                    SELECT category_id FROM user_interests WHERE user_id = :uid2
                )
                ORDER BY p.created_at DESC 
                LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':uid', (int)$user_id, PDO::PARAM_INT);
        $stmt->bindValue(':uid2', (int)$user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllPosts($limit = 50) {
        $query = "SELECT p.*, u.username, u.full_name, c.name as category_name,
                (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                FROM " . $this->table_name . " p 
                JOIN users u ON p.author_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC 
                LIMIT :limit";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT); // <-- integer bind
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPostsByAuthor($author_id) {
        $query = "SELECT p.*, u.username, u.full_name, c.name as category_name,
                  (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as like_count
                  FROM " . $this->table_name . " p 
                  JOIN users u ON p.author_id = u.id 
                  JOIN categories c ON p.category_id = c.id 
                  WHERE p.author_id = ?
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$author_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $title, $content, $image_path, $category_id) {
        $query = "UPDATE " . $this->table_name . " SET title = ?, content = ?, image_path = ?, category_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$title, $content, $image_path, $category_id, $id]);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function isUserLiked($post_id, $user_id) {
        $query = "SELECT COUNT(*) FROM post_likes WHERE post_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$post_id, $user_id]);
        return $stmt->fetchColumn() > 0;
    }
}
?>