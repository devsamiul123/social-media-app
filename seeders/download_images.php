<?php
class ImageDownloader {
    private $imageDir;
    private $imageUrls;
    
    public function __construct() {
        $this->imageDir = __DIR__ . '/seed_images/';
        
        // Sample image URLs (using placeholder services)
        $this->imageUrls = [
            'https://picsum.photos/800/600?random=1',
            'https://picsum.photos/800/600?random=2',
            'https://picsum.photos/800/600?random=3',
            'https://picsum.photos/800/600?random=4',
            'https://picsum.photos/800/600?random=5',
            'https://picsum.photos/800/600?random=6',
            'https://picsum.photos/800/600?random=7',
            'https://picsum.photos/800/600?random=8',
            'https://picsum.photos/800/600?random=9',
            'https://picsum.photos/800/600?random=10',
            'https://picsum.photos/800/600?random=11',
            'https://picsum.photos/800/600?random=12',
            'https://picsum.photos/800/600?random=13',
            'https://picsum.photos/800/600?random=14',
            'https://picsum.photos/800/600?random=15',
            'https://picsum.photos/800/600?random=16',
            'https://picsum.photos/800/600?random=17',
            'https://picsum.photos/800/600?random=18',
            'https://picsum.photos/800/600?random=19',
            'https://picsum.photos/800/600?random=20'
        ];
    }
    
    public function downloadImages() {
        echo "Downloading sample images for seeding...\n";
        
        // Create directory if it doesn't exist
        if (!file_exists($this->imageDir)) {
            mkdir($this->imageDir, 0755, true);
            echo "Created directory: {$this->imageDir}\n";
        }
        
        $downloaded = 0;
        $failed = 0;
        
        foreach ($this->imageUrls as $index => $url) {
            $fileName = 'sample_' . ($index + 1) . '.jpg';
            $filePath = $this->imageDir . $fileName;
            
            echo "Downloading image " . ($index + 1) . "... ";
            
            if ($this->downloadFile($url, $filePath)) {
                echo "✓ Success\n";
                $downloaded++;
            } else {
                echo "✗ Failed\n";
                $failed++;
            }
            
            // Add small delay to be respectful to the server
            usleep(500000); // 0.5 seconds
        }
        
        echo "\nDownload completed!\n";
        echo "Downloaded: $downloaded images\n";
        echo "Failed: $failed images\n";
        
        if ($downloaded > 0) {
            echo "\nImages are ready for seeding. Run: php seed.php\n";
        }
    }
    
    private function downloadFile($url, $filePath) {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 30,
                    'user_agent' => 'Social Media App Seeder'
                ]
            ]);
            
            $imageData = file_get_contents($url, false, $context);
            
            if ($imageData !== false) {
                return file_put_contents($filePath, $imageData) !== false;
            }
            
            return false;
        } catch (Exception $e) {
            return false;
        }
    }
}

// Run the image downloader
try {
    echo "=== Image Downloader for Database Seeding ===\n\n";
    
    $downloader = new ImageDownloader();
    $downloader->downloadImages();
    
} catch (Exception $e) {
    echo "Error downloading images: " . $e->getMessage() . "\n";
    exit(1);
}