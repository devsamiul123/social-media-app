<?php
require_once __DIR__ . '/../config/database.php';

class DatabaseSeeder {
    private $db;
    private $users = [];
    private $categories = [];
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        // $this->db = Database::getInstance()->getConnection();
    }
    
    public function run() {
        echo "Starting database seeding...\n";
        
        // Clear existing data (optional)
        $this->clearData();
        
        // Seed categories first
        $this->seedCategories();
        
        // Seed users
        $this->seedUsers();
        
        // Seed user interests
        $this->seedUserInterests();
        
        // Seed posts
        $this->seedPosts();
        
        echo "Database seeding completed successfully!\n";
    }
    
    private function clearData() {
        echo "Clearing existing data...\n";
        
        // Disable foreign key checks
        $this->db->exec("SET FOREIGN_KEY_CHECKS = 0");
        
        // Clear tables in correct order
        $this->db->exec("DELETE FROM post_likes");
        $this->db->exec("DELETE FROM user_interests");
        $this->db->exec("DELETE FROM posts");
        $this->db->exec("DELETE FROM users");
        $this->db->exec("DELETE FROM categories");
        
        // Reset auto increment
        $this->db->exec("ALTER TABLE post_likes AUTO_INCREMENT = 1");
        $this->db->exec("ALTER TABLE user_interests AUTO_INCREMENT = 1");
        $this->db->exec("ALTER TABLE posts AUTO_INCREMENT = 1");
        $this->db->exec("ALTER TABLE users AUTO_INCREMENT = 1");
        $this->db->exec("ALTER TABLE categories AUTO_INCREMENT = 1");
        
        // Re-enable foreign key checks
        $this->db->exec("SET FOREIGN_KEY_CHECKS = 1");
        
        echo "Data cleared successfully.\n";
    }
    
    private function seedCategories() {
        echo "Seeding categories...\n";
        
        $categories = [
            'Art',
            'Books',
            'Business',
            'Education',
            'Fashion',
            'Food',
            'Gaming',
            'Health',
            'Movies',
            'Music',
            'Photography',
            'Science',
            'Sports',
            'Technology',
            'Travel'
        ];
        
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        
        foreach ($categories as $category) {
            $stmt->execute([$category]);
            $this->categories[] = $this->db->lastInsertId();
            echo "Created category: $category\n";
        }
        
        echo "Categories seeded successfully.\n";
    }
    
    private function seedUsers() {
        echo "Seeding users...\n";
        
        $users = [
            ['john_doe', 'John Doe', 'john@example.com'],
            ['jane_smith', 'Jane Smith', 'jane@example.com'],
            ['mike_johnson', 'Mike Johnson', 'mike@example.com'],
            ['sarah_wilson', 'Sarah Wilson', 'sarah@example.com'],
            ['david_brown', 'David Brown', 'david@example.com'],
            ['lisa_davis', 'Lisa Davis', 'lisa@example.com'],
            ['tom_miller', 'Tom Miller', 'tom@example.com'],
            ['emma_garcia', 'Emma Garcia', 'emma@example.com'],
            ['james_taylor', 'James Taylor', 'james@example.com'],
            ['olivia_anderson', 'Olivia Anderson', 'olivia@example.com'],
            ['alex_martinez', 'Alex Martinez', 'alex@example.com'],
            ['sophia_thompson', 'Sophia Thompson', 'sophia@example.com'],
            ['ryan_white', 'Ryan White', 'ryan@example.com'],
            ['maya_lopez', 'Maya Lopez', 'maya@example.com'],
            ['chris_clark', 'Chris Clark', 'chris@example.com']
        ];
        
        $stmt = $this->db->prepare("INSERT INTO users (username, full_name, email, password, created_at) VALUES (?, ?, ?, ?, NOW())");
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        
        foreach ($users as $user) {
            $stmt->execute([$user[0], $user[1], $user[2], $hashedPassword]);
            $this->users[] = $this->db->lastInsertId();
            echo "Created user: {$user[1]} ({$user[0]})\n";
        }
        
        echo "Users seeded successfully.\n";
    }
    
    private function seedUserInterests() {
        echo "Seeding user interests...\n";
        
        $stmt = $this->db->prepare("INSERT INTO user_interests (user_id, category_id) VALUES (?, ?)");
        
        foreach ($this->users as $userId) {
            // Each user gets 2-5 random interests
            $numInterests = rand(2, 5);
            $userInterests = array_rand($this->categories, $numInterests);
            
            if (!is_array($userInterests)) {
                $userInterests = [$userInterests];
            }
            
            foreach ($userInterests as $interestIndex) {
                $categoryId = $this->categories[$interestIndex];
                $stmt->execute([$userId, $categoryId]);
            }
            
            echo "Added $numInterests interests for user ID: $userId\n";
        }
        
        echo "User interests seeded successfully.\n";
    }
    
    private function seedPosts() {
        echo "Seeding posts...\n";
        
        // Sample post data
        $samplePosts = [
            ['Exploring Modern Art Techniques', 'Discovering new ways to express creativity through contemporary art forms...', 1],
            ['Best Programming Books for 2025', 'Here are my top recommendations for developers looking to expand their knowledge...', 2],
            ['Startup Success Stories', 'Learn from entrepreneurs who built successful companies from scratch...', 3],
            ['Online Learning Revolution', 'How digital education is changing the way we acquire new skills...', 4],
            ['Spring Fashion Trends', 'The latest styles that are dominating the fashion world this season...', 5],
            ['Homemade Italian Pasta Recipe', 'Step-by-step guide to making authentic Italian pasta from scratch...', 6],
            ['Gaming Industry Insights', 'Analysis of the current state and future of the gaming industry...', 7],
            ['Mental Health Awareness', 'Understanding the importance of mental wellness in our daily lives...', 8],
            ['Upcoming Movie Releases', 'Exciting films to watch out for in the coming months...', 9],
            ['Music Production Tips', 'Professional techniques for creating high-quality music tracks...', 10],
            ['Photography Composition Rules', 'Master the fundamentals of creating visually appealing photographs...', 11],
            ['Climate Change Research', 'Latest scientific findings on environmental changes and their impact...', 12],
            ['Football Season Preview', 'Analysis and predictions for the upcoming football season...', 13],
            ['AI Technology Advances', 'How artificial intelligence is reshaping various industries...', 14],
            ['Solo Travel Adventures', 'Tips and experiences from traveling the world alone...', 15],
            ['Digital Art Creation', 'Modern tools and techniques for creating stunning digital artwork...', 1],
            ['JavaScript Frameworks Guide', 'Comparing popular JavaScript frameworks for web development...', 2],
            ['Small Business Marketing', 'Effective strategies for marketing your small business on a budget...', 3],
            ['Remote Learning Tips', 'How to stay productive while learning from home...', 4],
            ['Sustainable Fashion', 'Eco-friendly fashion choices that make a difference...', 5],
            ['Healthy Cooking Habits', 'Simple ways to make your daily meals more nutritious...', 6],
            ['Indie Game Development', 'Journey of creating an independent video game...', 7],
            ['Fitness During Pandemic', 'Maintaining physical health during challenging times...', 8],
            ['Film Festival Reviews', 'Highlights from recent international film festivals...', 9],
            ['Music Theory Basics', 'Understanding the fundamentals of music composition...', 10],
            ['Street Photography', 'Capturing life and culture through candid photography...', 11],
            ['Space Exploration News', 'Recent developments in space technology and exploration...', 12],
            ['Basketball Training', 'Professional techniques to improve your basketball skills...', 13],
            ['Cybersecurity Trends', 'Protecting yourself in the digital age...', 14],
            ['Budget Travel Hacks', 'How to explore the world without breaking the bank...', 15]
        ];
        
        // Get images from seed_images folder
        $imageDir = __DIR__ . '/seed_images/';
        $uploadDir = __DIR__ . '/../public/uploads/';
        
        // Create uploads directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $images = glob($imageDir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        
        if (empty($images)) {
            echo "Warning: No images found in $imageDir. Posts will be created without images.\n";
        }
        
        $stmt = $this->db->prepare("INSERT INTO posts (title, content, image_path, author_id, category_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        
        foreach ($samplePosts as $index => $postData) {
            $title = $postData[0];
            $content = $postData[1] . ' ' . $this->generateRandomContent();
            $categoryId = $postData[2];
            
            // Select random user
            $authorId = $this->users[array_rand($this->users)];
            
            // Handle image
            $imagePath = '';
            if (!empty($images)) {
                $randomImage = $images[array_rand($images)];
                $extension = pathinfo($randomImage, PATHINFO_EXTENSION);
                $newFileName = uniqid() . '.' . $extension;
                $newImagePath = $uploadDir . $newFileName;
                
                if (copy($randomImage, $newImagePath)) {
                    $imagePath = 'uploads/' . $newFileName;
                }
            }
            
            $stmt->execute([$title, $content, $imagePath, $authorId, $categoryId]);
            echo "Created post: $title (Author ID: $authorId, Category ID: $categoryId)\n";
        }
        
        echo "Posts seeded successfully.\n";
    }
    
    private function generateRandomContent() {
        $sentences = [
            "This is an interesting topic that deserves more attention.",
            "I've been researching this subject for quite some time now.",
            "The implications of this are far-reaching and significant.",
            "Many people have different opinions about this matter.",
            "It's important to consider various perspectives on this issue.",
            "The data supports some fascinating conclusions.",
            "This trend has been growing rapidly in recent years.",
            "Experts in the field have varying viewpoints on this subject.",
            "The practical applications are numerous and diverse.",
            "Further research is needed to fully understand the implications."
        ];
        
        $numSentences = rand(3, 6);
        $randomSentences = array_rand($sentences, $numSentences);
        
        if (!is_array($randomSentences)) {
            $randomSentences = [$randomSentences];
        }
        
        $content = [];
        foreach ($randomSentences as $index) {
            $content[] = $sentences[$index];
        }
        
        return implode(' ', $content);
    }
}