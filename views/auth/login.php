<?php 
$title = 'Login';
include '../views/layouts/header.php'; 
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Login</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form" onsubmit="return validateLoginForm()">
            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>

        <p class="auth-link">
            <a href="/auth/register" class="link">Don't have an account? Register here</a>
        </p>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>