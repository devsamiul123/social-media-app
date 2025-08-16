<?php 
$title = 'Profile';
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">My Profile</h1>
    </div>

    <div class="profile-card">
        <div class="profile-info">
            <div class="info-item">
                <span class="info-label">Username:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['username']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Full Name:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['full_name']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Member Since:</span>
                <span class="info-value"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></span>
            </div>
        </div>
        
        <div class="interests-section">
            <h3 class="interests-title">Interests:</h3>
            <?php if (empty($interests)): ?>
                <p class="no-interests">No interests selected.</p>
            <?php else: ?>
                <div class="interests-list">
                    <?php foreach ($interests as $interest): ?>
                        <span class="interest-tag"><?php echo htmlspecialchars($interest['name']); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="profile-actions">
            <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
            <a href="/posts/my-posts" class="btn btn-secondary">My Posts</a>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>