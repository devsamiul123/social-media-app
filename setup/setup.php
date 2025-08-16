<?php
require_once '../config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "<h2>Setting up Social Media App Database...</h2>";
    
    // Create categories table
    $sql = "CREATE TABLE IF NOT EXISTS categories (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "✅ Categories table created successfully<br>";

    // Create users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql);
    echo "✅ Users table created successfully<br>";

    // Create user_interests table (many-to-many relationship)
    $sql = "CREATE TABLE IF NOT EXISTS user_interests (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        category_id INT NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
        UNIQUE KEY unique_user_category (user_id, category_id)
    )";
    $conn->exec($sql);
    echo "✅ User interests table created successfully<br>";

    // Create posts table
    $sql = "CREATE TABLE IF NOT EXISTS posts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(200) NOT NULL,
        content TEXT NOT NULL,
        image_path VARCHAR(255),
        author_id INT NOT NULL,
        category_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )";
    $conn->exec($sql);
    echo "✅ Posts table created successfully<br>";

    // Create post_likes table
    $sql = "CREATE TABLE IF NOT EXISTS post_likes (
        id INT PRIMARY KEY AUTO_INCREMENT,
        post_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_user_post_like (user_id, post_id)
    )";
    $conn->exec($sql);
    echo "✅ Post likes table created successfully<br>";

    // Insert sample categories
    $categories = [
        'Technology', 'Sports', 'Music', 'Travel', 'Food', 
        'Fashion', 'Photography', 'Gaming', 'Movies', 'Books',
        'Health', 'Science', 'Art', 'Business', 'Education'
    ];

    $stmt = $conn->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
    foreach ($categories as $category) {
        $stmt->execute([$category]);
    }
    echo "✅ Sample categories inserted successfully<br>";

    echo "<br><h3>🎉 Database setup completed successfully!</h3>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure the 'uploads' folder exists in the public directory with write permissions</li>";
    echo "<li>You can now delete this setup.php file for security</li>";
    echo "<li>Start using your social media app by visiting <a href='/'>Homepage</a></li>";
    echo "</ul>";
    
    // Show created tables
    $result = $conn->query("SHOW TABLES");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<br><h4>Created Tables:</h4>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>" . htmlspecialchars($table) . "</li>";
    }
    echo "</ul>";
    
    // Show categories count
    $result = $conn->query("SELECT COUNT(*) FROM categories");
    $count = $result->fetchColumn();
    echo "<p>Total categories available: <strong>$count</strong></p>";

} catch(PDOException $e) {
    echo "<div style='color: red;'>";
    echo "<h3>❌ Error occurred during setup:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Please check:</strong></p>";
    echo "<ul>";
    echo "<li>Database connection settings in config/database.php</li>";
    echo "<li>Make sure MySQL server is running</li>";
    echo "<li>Database exists (create 'social_media_app' database if it doesn't exist)</li>";
    echo "<li>User has proper permissions</li>";
    echo "</ul>";
    echo "</div>";
} catch(Exception $e) {
    echo "<div style='color: red;'>";
    echo "<h3>❌ General error:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h2, h3 {
    color: #333;
}
ul {
    background: white;
    padding: 15px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
</style>