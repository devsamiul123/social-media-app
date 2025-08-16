<?php
require_once '../includes/session.php';

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);
$path = str_replace('/social_media_app', '', $path);

switch ($path) {
    case '/':
    case '/home':
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->home();
        break;
        
    case '/auth/login':
        require_once '../controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case '/auth/register':
        require_once '../controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
        
    case '/auth/logout':
        require_once '../controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case '/posts/create':
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->create();
        break;
        
    case '/posts/my-posts':
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->myPosts();
        break;
        
    case (preg_match('/\/posts\/(\d+)\/edit/', $path, $matches) ? true : false):
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->edit($matches[1]);
        break;
        
    case (preg_match('/\/posts\/(\d+)\/delete/', $path, $matches) ? true : false):
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->delete($matches[1]);
        break;
        
    case (preg_match('/\/posts\/(\d+)\/toggle-like/', $path, $matches) ? true : false):
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->toggleLike($matches[1]);
        break;
    
    case (preg_match('/\/posts\/(\d+)/', $path, $matches) ? true : false):
        require_once '../controllers/PostController.php';
        $controller = new PostController();
        $controller->detail($matches[1]);
        break;
        
    case '/profile':
        require_once '../controllers/UserController.php';
        $controller = new UserController();
        $controller->profile();
        break;
        
    case '/profile/edit':
        require_once '../controllers/UserController.php';
        $controller = new UserController();
        $controller->editProfile();
        break;
        
    default:
        http_response_code(404);
        echo "Page not found";
        break;
}
?>