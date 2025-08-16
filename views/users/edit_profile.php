<?php 
$title = 'Edit Profile';
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">Edit Profile</h1>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" class="profile-form">
            <div class="form-group">
                <label class="form-label">Update Your Interests:</label>
                <div class="checkbox-group">
                    <?php foreach ($categories as $category): ?>
                        <div class="checkbox-item">
                            <input type="checkbox" id="interest_<?php echo $category['id']; ?>" 
                                   name="interests[]" value="<?php echo $category['id']; ?>" class="checkbox-input"
                                   <?php echo in_array($category['id'], $user_interest_ids) ? 'checked' : ''; ?>>
                            <label for="interest_<?php echo $category['id']; ?>" class="checkbox-label">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="interests-error" class="error-message"></div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Profile</button>
                <a href="/profile" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>