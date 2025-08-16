<?php 
$title = $post['title'];
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="post-detail">
        <div class="post-header">
            <h1 class="post-detail-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        </div>

        <?php if ($post['image_path']): ?>
            <div class="post-detail-image">
                <img src="/<?php echo htmlspecialchars($post['image_path']); ?>" 
                     alt="Post image" class="detail-img">
            </div>
        <?php endif; ?>

        <div class="post-detail-content">
            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </div>

        <div class="post-detail-meta">
            <div class="meta-item">
                <span class="meta-label">Author:</span>
                <span class="meta-value"><?php echo htmlspecialchars($post['full_name']); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Category:</span>
                <span class="meta-value"><?php echo htmlspecialchars($post['category_name']); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Posted:</span>
                <span class="meta-value"><?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Likes:</span>
                <span class="meta-value" id="like-count-<?php echo $post['id']; ?>"><?php echo $post['like_count']; ?></span>
            </div>
        </div>

        <div class="post-detail-actions">
            <?php if (isLoggedIn()): ?>
                <?php if ($user_liked): ?>
                    <button onclick="toggleLike(<?php echo $post['id']; ?>)" 
                            id="like-btn-<?php echo $post['id']; ?>" class="btn btn-liked">👍</button>
                <?php else: ?>
                    <button onclick="toggleLike(<?php echo $post['id']; ?>)" 
                            id="like-btn-<?php echo $post['id']; ?>" class="btn btn-outline">👍</button>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (isLoggedIn() && $post['author_id'] == getCurrentUserId()): ?>
                <div class="author-actions">
                    <a href="/posts/<?php echo $post['id']; ?>/edit" class="btn btn-secondary">Edit</a>
                    <a href="/posts/<?php echo $post['id']; ?>/delete" 
                       onclick="return confirm('Are you sure you want to delete this post?')" 
                       class="btn btn-danger">Delete</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="back-link">
            <a href="/home" class="btn btn-outline">← Back to Home</a>
        </div>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>