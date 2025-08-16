<?php
// Set script execution time limit
set_time_limit(300); // 5 minutes

// Include the seeder class
require_once 'DatabaseSeeder.php';

try {
    echo "=== Social Media App Database Seeder ===\n\n";
    
    // Create seeder instance and run
    $seeder = new DatabaseSeeder();
    $seeder->run();
    
    echo "\n=== Seeding Summary ===\n";
    echo "✓ Categories: 15 items\n";
    echo "✓ Users: 15 items\n";
    echo "✓ User Interests: Multiple per user\n";
    echo "✓ Posts: 30 items with images\n";
    echo "\nAll data has been seeded successfully!\n";
    echo "You can now test your application with sample data.\n\n";
    
    echo "Default login credentials for all users:\n";
    echo "Password: password123\n";
    echo "Example: john@example.com / password123\n\n";
    
} catch (Exception $e) {
    echo "Error during seeding: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}