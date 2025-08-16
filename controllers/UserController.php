<?php
require_once '../models/User.php';
require_once '../models/Category.php';
require_once '../includes/session.php';

class UserController {
    private $user;
    private $category;

    public function __construct() {
        $this->user = new User();
        $this->category = new Category();
    }

    public function profile() {
        requireLogin();
        
        $user = getCurrentUser();
        $interests = $this->user->getUserInterests(getCurrentUserId());
        
        include '../views/users/profile.php';
    }

    public function editProfile() {
        requireLogin();
        
        $user = getCurrentUser();
        $categories = $this->category->getAll();
        $user_interests = $this->user->getUserInterests(getCurrentUserId());
        $user_interest_ids = array_column($user_interests, 'id');
        
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $interests = $_POST['interests'] ?? [];

            if (empty($interests)) {
                $error = 'Please select at least one interest';
            } else {
                if ($this->user->updateInterests(getCurrentUserId(), $interests)) {
                    $success = 'Profile updated successfully!';
                    $user_interest_ids = $interests;
                } else {
                    $error = 'Failed to update profile';
                }
            }
        }

        include '../views/users/edit_profile.php';
    }
}
?>