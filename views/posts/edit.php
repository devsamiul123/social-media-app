<?php 
$title = 'Edit Post';
include '../views/layouts/header.php'; 
?>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">Edit Post</h1>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" enctype="multipart/form-data" class="post-form" onsubmit="return validatePostForm()">
            <div class="form-group">
                <label for="title" class="form-label">Title:</label>
                <input type="text" id="title" name="title" class="form-input" required
                       value="<?php echo htmlspecialchars($post['title']); ?>">
            </div>
            
            <div class="form-group">
                <label for="content" class="form-label">Content:</label>
                <textarea id="content" name="content" class="form-textarea" required rows="10"><?php echo htmlspecialchars($post['content']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="category_id" class="form-label">Category:</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"
                                <?php echo ($category['id'] == $post['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <?php if ($post['image_path']): ?>
                <div class="form-group">
                    <label class="form-label">Current Image:</label>
                    <div class="current-image">
                        <img src="/<?php echo htmlspecialchars($post['image_path']); ?>" 
                             alt="Current image" class="current-img">
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="image" class="form-label">New Image (optional):</label>
                <input type="file" id="image" name="image" class="form-file" accept="image/*">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Post</button>
                <a href="/posts/my-posts" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include '../views/layouts/footer.php'; ?>