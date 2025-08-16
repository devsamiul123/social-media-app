<?php
class SeederSetup {
    private $baseDir;
    private $seedImagesDir;
    private $uploadsDir;
    
    public function __construct() {
        $this->baseDir = __DIR__;
        $this->seedImagesDir = $this->baseDir . '/seed_images';
        $this->uploadsDir = $this->baseDir . '/../public/uploads';
    }
    
    public function run() {
        echo "=== Social Media App Seeding Setup ===\n\n";
        
        // Step 1: Create directories
        $this->createDirectories();
        
        // Step 2: Check for images
        $this->checkImages();
        
        // Step 3: Run seeder
        $this->runSeeder();
        
        echo "\n=== Setup Complete ===\n";
        echo "Your database has been populated with sample data!\n";
        echo "You can now test your application.\n\n";
    }
    
    private function createDirectories() {
        echo "Step 1: Creating necessary directories...\n";
        
        // Create seed_images directory
        if (!file_exists($this->seedImagesDir)) {
            mkdir($this->seedImagesDir, 0755, true);
            echo "✓ Created: seed_images/\n";
        } else {
            echo "✓ Exists: seed_images/\n";
        }
        
        // Create uploads directory
        if (!file_exists($this->uploadsDir)) {
            mkdir($this->uploadsDir, 0755, true);
            echo "✓ Created: public/uploads/\n";
        } else {
            echo "✓ Exists: public/uploads/\n";
        }
        
        echo "Directories ready!\n\n";
    }
    
    private function checkImages() {
        echo "Step 2: Checking for images...\n";
        
        $images = glob($this->seedImagesDir . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        $imageCount = count($images);
        
        if ($imageCount > 0) {
            echo "✓ Found $imageCount images in seed_images/\n";
        } else {
            echo "No images found. Would you like to download sample images? (y/n): ";
            $handle = fopen("php://stdin", "r");
            $response = trim(fgets($handle));
            fclose($handle);
            
            if (strtolower($response) === 'y' || strtolower($response) === 'yes') {
                $this->downloadSampleImages();
            } else {
                echo "Proceeding without images. Posts will be created without images.\n";
            }
        }
        
        echo "\n";
    }
    
    private function downloadSampleImages() {
        echo "Downloading sample images...\n";
        
        // Simple image URLs for testing
        $imageUrls = [
            'https://picsum.photos/800/600?random=1',
            'https://picsum.photos/800/600?random=2',
            'https://picsum.photos/800/600?random=3',
            'https://picsum.photos/800/600?random=4',
            'https://picsum.photos/800/600?random=5',
            'https://picsum.photos/800/600?random=6',
            'https://picsum.photos/800/600?random=7',
            'https://picsum.photos/800/600?random=8',
            'https://picsum.photos/800/600?random=9',
            'https://picsum.photos/800/600?random=10'
        ];
        
        $downloaded = 0;
        foreach ($imageUrls as $index => $url) {
            $fileName = 'sample_' . ($index + 1) . '.jpg';
            $filePath = $this->seedImagesDir . '/' . $fileName;
            
            echo "Downloading image " . ($index + 1) . "... ";
            
            try {
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 10,
                        'user_agent' => 'Social Media App Seeder'
                    ]
                ]);
                
                $imageData = @file_get_contents($url, false, $context);
                
                if ($imageData !== false && file_put_contents($filePath, $imageData) !== false) {
                    echo "✓\n";
                    $downloaded++;
                } else {
                    echo "✗\n";
                }
            } catch (Exception $e) {
                echo "✗\n";
            }
            
            // Small delay
            usleep(200000); // 0.2 seconds
        }
        
        echo "Downloaded $downloaded images.\n";
    }
    
    private function runSeeder() {
        echo "Step 3: Running database seeder...\n";
        
        try {
            require_once 'DatabaseSeeder.php';
            $seeder = new DatabaseSeeder();
            $seeder->run();
        } catch (Exception $e) {
            echo "Error running seeder: " . $e->getMessage() . "\n";
            throw $e;
        }
    }
}

// Check if running from command line
if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.\n");
}

// Run the setup
try {
    $setup = new SeederSetup();
    $setup->run();
} catch (Exception $e) {
    echo "Setup failed: " . $e->getMessage() . "\n";
    exit(1);
}