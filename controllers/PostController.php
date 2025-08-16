<?php
require_once '../models/Post.php';
require_once '../models/Category.php';
require_once '../models/Like.php';
require_once '../includes/session.php';

class PostController {
    private $post;
    private $category;
    private $like;

    public function __construct() {
        $this->post = new Post();
        $this->category = new Category();
        $this->like = new Like();
    }

    public function home() {
        $user_id = getCurrentUserId();
        
        if ($user_id) {
            $posts = $this->post->getPostsByUserInterests($user_id);
        } else {
            $posts = $this->post->getAllPosts();
        }

        include '../views/posts/home.php';
    }

    public function detail($id) {
        $post = $this->post->findById($id);
        
        if (!$post) {
            header("Location: /home");
            exit();
        }

        $user_liked = false;
        if (isLoggedIn()) {
            $user_liked = $this->post->isUserLiked($id, getCurrentUserId());
        }

        include '../views/posts/detail.php';
    }

    public function create() {
        requireLogin();
        
        $categories = $this->category->getAll();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $category_id = $_POST['category_id'] ?? '';

            if (empty($title) || empty($content) || empty($category_id)) {
                $error = 'Please fill in all fields';
            } else {
                $image_path = '';
                
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../public/uploads/';
                    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $file_name = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image_path = 'uploads/' . $file_name;
                    }
                }

                if ($this->post->create($title, $content, $image_path, getCurrentUserId(), $category_id)) {
                    header("Location: /posts/my-posts");
                    exit();
                } else {
                    $error = 'Failed to create post';
                }
            }
        }

        include '../views/posts/create.php';
    }

    public function edit($id) {
        requireLogin();
        
        $post = $this->post->findById($id);
        
        if (!$post || $post['author_id'] != getCurrentUserId()) {
            header("Location: /home");
            exit();
        }

        $categories = $this->category->getAll();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $category_id = $_POST['category_id'] ?? '';

            if (empty($title) || empty($content) || empty($category_id)) {
                $error = 'Please fill in all fields';
            } else {
                $image_path = $post['image_path'];
                
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $upload_dir = '../public/uploads/';
                    $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $file_name = uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $file_name;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image_path = 'uploads/' . $file_name;
                    }
                }

                if ($this->post->update($id, $title, $content, $image_path, $category_id)) {
                    header("Location: /posts/my-posts");
                    exit();
                } else {
                    $error = 'Failed to update post';
                }
            }
        }

        include '../views/posts/edit.php';
    }

    public function delete($id) {
        requireLogin();
        
        $post = $this->post->findById($id);
        
        if ($post && $post['author_id'] == getCurrentUserId()) {
            $this->post->delete($id);
        }
        
        header("Location: /posts/my-posts");
        exit();
    }

    public function myPosts() {
        requireLogin();
        
        $posts = $this->post->getPostsByAuthor(getCurrentUserId());
        include '../views/posts/my_posts.php';
    }

    public function toggleLike($post_id) {
        requireLogin();
        
        $result = $this->like->toggleLike($post_id, getCurrentUserId());
        
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode($result);
            exit();
        } else {
            header("Location: /posts/" . $post_id);
            exit();
        }
    }
}
?>