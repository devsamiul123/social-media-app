<?php 
$title = 'My Posts';
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">My Posts</h1>
        <a href="/posts/create" class="btn btn-primary">Create New Post</a>
    </div>

    <?php if (empty($posts)): ?>
        <div class="empty-state">
            <p class="empty-message">You haven't created any posts yet.</p>
        </div>
    <?php else: ?>
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
                <div class="post-card">
                    <?php if ($post['image_path']): ?>
                        <div class="post-image">
                            <img src="/<?php echo htmlspecialchars($post['image_path']); ?>" 
                                 alt="Post image" class="post-img">
                        </div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <h3 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p class="post-excerpt">
                            <?php echo htmlspecialchars(substr($post['content'], 0, 150)); ?>
                            <?php if (strlen($post['content']) > 150): ?>...<?php endif; ?>
                        </p>
                        
                        <div class="post-meta">
                            <p class="post-category"><strong>Category:</strong> <?php echo htmlspecialchars($post['category_name']); ?></p>
                            <p class="post-date"><strong>Posted:</strong> <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></p>
                            <p class="post-likes"><strong>Likes:</strong> <?php echo $post['like_count']; ?></p>
                        </div>
                        
                        <div class="post-actions">
                            <a href="/posts/<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">View</a>
                            <a href="/posts/<?php echo $post['id']; ?>/edit" class="btn btn-secondary btn-sm">Edit</a>
                            <a href="/posts/<?php echo $post['id']; ?>/delete" 
                               onclick="return confirm('Are you sure you want to delete this post?')" 
                               class="btn btn-danger btn-sm">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/layouts/footer.php'; ?>