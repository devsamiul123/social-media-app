# Database Seeding System

This seeding system will populate your social media app database with sample data for testing and development.

## What Gets Seeded

1. **Categories** (15 items):
   - Art, Books, Business, Education, Fashion, Food, Gaming, Health, Movies, Music, Photography, Science, Sports, Technology, Travel

2. **Users** (15 items):
   - Sample users with usernames, full names, emails, and hashed passwords
   - All users have the password: `password123`

3. **User Interests**:
   - Each user gets 2-5 randomly assigned interests from the categories

4. **Posts** (30 items):
   - Sample posts with titles, content, images, and random author/category assignments
   - Images are copied from seed_images folder to public/uploads with unique names

## File Structure

```
your_project/
├── config/
├── controllers/
├── includes/
├── models/
├── public/
│   └── uploads/          # Images will be copied here
├── views/
└── seeders/              # Create this folder
    ├── DatabaseSeeder.php
    ├── seed.php
    ├── download_images.php
    ├── seed_images/       # Create this folder for source images
    └── SEEDING_README.md
```

## Setup Instructions

### 1. Create the seeders folder
```bash
mkdir seeders
cd seeders
```

### 2. Place the seeding files
- Copy `DatabaseSeeder.php` to `seeders/`
- Copy `seed.php` to `seeders/`
- Copy `download_images.php` to `seeders/`

### 3. Prepare images (Option A - Download sample images)
```bash
php download_images.php
```

### 3. Prepare images (Option B - Manual setup)
```bash
mkdir seed_images
# Copy your own images (jpg, jpeg, png, gif) to seed_images/
```

### 4. Run the seeder
```bash
php seed.php
```

## Important Notes

### Database Requirements
Make sure your database has these tables:
- `categories` (id, name)
- `users` (id, username, full_name, email, password, created_at)
- `user_interests` (id, user_id, category_id)
- `posts` (id, title, content, image_path, author_id, category_id, created_at)
- `likes` (id, user_id, post_id, created_at)

### File Permissions
Ensure the following folders are writable:
- `public/uploads/` - for uploaded post images
- `seeders/seed_images/` - for source images

### Sample Login Credentials
After seeding, you can login with any of these:
- **Email**: john@example.com, jane@example.com, mike@example.com, etc.
- **Password**: password123

## Customization

### Adding More Users
Edit the `$users` array in `DatabaseSeeder.php`:

```php
$users = [
    ['username', 'Full Name', 'email@example.com'],
    // Add more users here
];
```

### Adding More Categories
Edit the `$categories` array in `DatabaseSeeder.php`:

```php
$categories = [
    'Art', 'Books', 'Business',
    // Add more categories here
];
```

### Custom Post Content
Edit the `$samplePosts` array in `DatabaseSeeder.php` to add your own sample posts.

### Using Your Own Images
1. Create `seeders/seed_images/` folder
2. Add your images (jpg, jpeg, png, gif)
3. Run `php seed.php`

## Troubleshooting

### "No images found" warning
- Make sure `seed_images/` folder exists
- Run `php download_images.php` to get sample images
- Or manually add images to `seed_images/` folder

### Permission errors
```bash
chmod 755 public/uploads/
chmod 755 seeders/seed_images/
```

### Database connection errors
- Check your `config/database.php` file
- Ensure database credentials are correct
- Make sure database server is running

### Foreign key constraint errors
- Ensure all required tables exist
- Check that table relationships are properly set up
- The seeder temporarily disables foreign key checks during clearing

## Resetting Data

The seeder will automatically clear existing data before seeding new data. If you want to keep existing data, comment out the `$this->clearData();` line in the `run()` method.

## Production Warning

⚠️ **Never run this seeder on a production database!** It will delete all existing data. This is meant for development and testing only.