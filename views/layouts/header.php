<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Social Media App'; ?></title>
    <link rel="stylesheet" href="/css/webStyle.css">
    <script src="/js/validation.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="/home" class="brand-link">WeShare</a>
            </div>
            <div class="nav-menu">
                <a href="/home" class="nav-link">Home</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/posts/create" class="nav-link">Create Post</a>
                    <a href="/posts/my-posts" class="nav-link">My Posts</a>
                    <a href="/profile" class="nav-link">Profile</a>
                    <a href="/auth/logout" class="nav-link logout-btn">Logout</a>
                    <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <?php else: ?>
                    <a href="/auth/login" class="nav-link login-btn">Login</a>
                    <a href="/auth/register" class="nav-link register-btn">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="main-content">