<?php
require_once '../models/User.php';
require_once '../models/Category.php';
require_once '../includes/session.php';

class AuthController {
    private $user;
    private $category;

    public function __construct() {
        $this->user = new User();
        $this->category = new Category();
    }

    public function login() {
        if (isLoggedIn()) {
            header("Location: /home");
            exit();
        }

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please fill in all fields';
            } else {
                $user = $this->user->findByEmail($email);
                
                if ($user && $this->user->verifyPassword($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: /home");
                    exit();
                } else {
                    $error = 'Invalid email or password';
                }
            }
        }

        include '../views/auth/login.php';
    }

    public function register() {
        if (isLoggedIn()) {
            header("Location: /home");
            exit();
        }

        $categories = $this->category->getAll();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $full_name = $_POST['full_name'] ?? '';
            $interests = $_POST['interests'] ?? [];

            if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
                $error = 'Please fill in all fields';
            } elseif (empty($interests)) {
                $error = 'Please select at least one interest';
            } else {
                $user_id = $this->user->create($username, $email, $password, $full_name, $interests);
                
                if ($user_id) {
                    $success = 'Registration successful! Please login.';
                } else {
                    $error = 'Registration failed. Username or email may already exist.';
                }
            }
        }

        include '../views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: /auth/login");
        exit();
    }
}
?>