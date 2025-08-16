<?php 
$title = 'Home';
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">Latest Posts</h1>
    </div>

    <?php if (empty($posts)): ?>
        <div class="empty-state">
            <p class="empty-message">No posts available.</p>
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
                            <p class="post-author"><strong>Author:</strong> <?php echo htmlspecialchars($post['full_name']); ?></p>
                            <p class="post-category"><strong>Category:</strong> <?php echo htmlspecialchars($post['category_name']); ?></p>
                            <p class="post-date"><strong>Posted:</strong> <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></p>
                            <p class="post-likes"><strong>Likes:</strong> <span id="like-count-<?php echo $post['id']; ?>"><?php echo $post['like_count']; ?></span></p>
                        </div>
                        
                        <div class="post-actions">
                            <a href="/posts/<?php echo $post['id']; ?>" class="btn btn-primary btn-sm">Read More</a>
                            
                            <?php if (isLoggedIn()): ?>
                                <?php if (isset($post['user_liked']) && $post['user_liked']): ?>
                                    <button onclick="toggleLike(<?php echo $post['id']; ?>)" 
                                            id="like-btn-<?php echo $post['id']; ?>" class="btn btn-liked btn-sm">👍</button>
                                <?php else: ?>
                                    <button onclick="toggleLike(<?php echo $post['id']; ?>)" 
                                            id="like-btn-<?php echo $post['id']; ?>" class="btn btn-outline btn-sm">👍</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../views/layouts/footer.php'; ?>