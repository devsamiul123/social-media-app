<?php 
$title = 'Register';
include '../views/layouts/header.php'; 
?>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="auth-title">Register</h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" class="auth-form" onsubmit="return validateRegistrationForm()">
            <div class="form-group">
                <label for="username" class="form-label">Username:</label>
                <input type="text" id="username" name="username" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label for="full_name" class="form-label">Full Name:</label>
                <input type="text" id="full_name" name="full_name" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Select Your Interests:</label>
                <div class="checkbox-group">
                    <?php foreach ($categories as $category): ?>
                        <div class="checkbox-item">
                            <input type="checkbox" id="interest_<?php echo $category['id']; ?>" 
                                   name="interests[]" value="<?php echo $category['id']; ?>" class="checkbox-input">
                            <label for="interest_<?php echo $category['id']; ?>" class="checkbox-label">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="interests-error" class="error-message"></div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-full">Register</button>
        </form>

        <p class="auth-link">
            <a href="/auth/login" class="link">Already have an account? Login here</a>
        </p>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>