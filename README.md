# Community Forum Platform

A full-featured community forum platform built with Laravel, featuring user authentication, content management, voting, tags, notifications, private messaging, badges, polls, and events.

## 🚀 Features

### Phase 1: Core Functionality
- **User Authentication & Management**
  - User registration and login
  - Email verification
  - Password reset functionality
  - User profiles with bio and avatar
  - Reputation scoring system
  - User roles (User, Moderator, Admin)

- **Content Management**
  - Thread creation, editing, and deletion
  - Post/reply system with nested replies
  - Category organization
  - Thread pinning and locking
  - View counting

### Phase 2: Interaction & Growth
- **Voting System**
  - Upvote/downvote threads and posts
  - Real-time vote score updates
  - Reputation points awarded for upvotes

- **Search & Discovery**
  - Full-text search for threads and users
  - Category filtering
  - Tag-based organization
  - Popular and unanswered thread sorting

- **Tags System**
  - Tag creation and management
  - Multiple tags per thread
  - Tag browsing and filtering

- **Notifications**
  - Reply notifications
  - Mention notifications (@username)
  - Message notifications
  - Badge award notifications
  - Unread notification count

- **Moderation Tools**
  - Content reporting system
  - Moderation queue for moderators
  - Report status management

### Phase 3: Community Features
- **Private Messaging**
  - One-on-one messaging between users
  - Conversation list view
  - Message read status
  - Unread message indicators

- **Follow System**
  - Follow/unfollow users
  - Follower and following counts
  - Activity tracking

- **Badges & Reputation**
  - Automatic badge awards based on activity:
    - **First Vote**: Received first upvote (1+ reputation)
    - **Popular**: Reached 100 reputation points
    - **Expert**: Reached 500 reputation points
    - **Legend**: Reached 1000 reputation points
    - **Thread Master**: Created 50+ threads
    - **Contributor**: Made 100+ posts
  - Badge browsing and user badge display

- **Polls**
  - Create polls in threads
  - Multiple choice options
  - Voting functionality
  - Poll results display
  - Optional end dates

- **Events**
  - Event creation with date and location
  - RSVP system (Going/Maybe/Not Going)
  - Attendee count tracking
  - Maximum attendees limit

## 🛠️ Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js, Flowbite
- **Database**: MySQL
- **Authentication**: Laravel Breeze

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache/Nginx) or PHP built-in server

## 🔧 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd Projek-UAS-PBP
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install frontend dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   Edit `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed initial data**
   ```bash
   php artisan db:seed
   ```
   This will create:
   - Default categories (Technology, Hobbies, News, General Discussion, Help & Support)
   - Default badges (First Vote, Popular, Expert, Legend, Thread Master, Contributor)
   - A test user (test@example.com)

8. **Build frontend assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

   The application will be available at `http://localhost:8000`

## 👥 User Roles & Permissions

### Guest
- View threads and posts
- Browse categories and tags
- Search content
- View user profiles

### User (Authenticated)
- All guest permissions
- Create, edit, and delete own threads
- Post replies
- Vote on content
- Send private messages
- Follow other users
- Create polls and events
- Report content

### Moderator
- All user permissions
- Access moderation dashboard
- View and manage reports
- Lock/unlock threads
- Pin threads
- Moderate content

### Admin
- All moderator permissions
- Full system access
- User management
- Category management
- System configuration

## 🔐 Admin & Moderator Management

### Creating an Admin User

#### Method 1: Using Tinker (Recommended)
```bash
php artisan tinker
```

Then run:
```php
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->role = 'admin';
$user->save();
```

Or create a new admin:
```php
$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('your-secure-password'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

#### Method 2: Using Database Directly
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```

#### Method 3: Create a Seeder
Create a seeder file:
```bash
php artisan make:seeder AdminSeeder
```

Edit `database/seeders/AdminSeeder.php`:
```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@forum.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
```

Run the seeder:
```bash
php artisan db:seed --class=AdminSeeder
```

### Creating a Moderator User

Similar to creating an admin, but set `role` to `'moderator'`:

```php
$user = App\Models\User::where('email', 'moderator@example.com')->first();
$user->role = 'moderator';
$user->save();
```

### Promoting Users via Admin Panel (Future Enhancement)

To add an admin panel for user management, you can create:

1. **Admin User Management Controller**
   ```bash
   php artisan make:controller Admin/UserController --resource
   ```

2. **Admin Routes**
   Add to `routes/web.php`:
   ```php
   Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
       Route::resource('users', Admin\UserController::class);
   });
   ```

3. **Admin Middleware**
   Create `app/Http/Middleware/EnsureUserIsAdmin.php`:
   ```php
   public function handle(Request $request, Closure $next): Response
   {
       if (!auth()->check() || !auth()->user()->isAdmin()) {
           abort(403, 'Only administrators can access this page.');
       }
       return $next($request);
   }
   ```

## 🛡️ Moderation Features

### Accessing Moderation Dashboard

Moderators and admins can access the moderation dashboard at:
```
/reports
```

### Managing Reports

1. **View Reports**: Navigate to `/reports` to see all reported content
2. **Review Reports**: Each report shows:
   - Reported content (thread/post)
   - Reporter information
   - Reason for report
   - Report status
3. **Take Action**:
   - Dismiss report (mark as resolved)
   - Delete reported content
   - Lock threads
   - Warn users

### Moderation Actions

Moderators can:
- **Lock Threads**: Prevent new replies
- **Pin Threads**: Keep important threads at the top
- **Delete Content**: Remove inappropriate threads/posts
- **Ban Users**: Temporarily or permanently ban users (via `banned_until` field)

### Banning Users

To ban a user, update their `banned_until` field:

```php
// Temporary ban (7 days)
$user = User::find($userId);
$user->banned_until = now()->addDays(7);
$user->save();

// Permanent ban
$user->banned_until = now()->addYears(100);
$user->save();

// Unban user
$user->banned_until = null;
$user->save();
```

## 🔧 Maintenance & Administration

### Database Maintenance

#### Backup Database
```bash
php artisan backup:run
# Or manually:
mysqldump -u username -p database_name > backup.sql
```

#### Clear Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Optimize Application
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### User Management

#### View All Users
```bash
php artisan tinker
```
```php
User::all();
User::where('role', 'admin')->get();
User::where('role', 'moderator')->get();
```

#### Reset User Password
```php
$user = User::where('email', 'user@example.com')->first();
$user->password = Hash::make('new-password');
$user->save();
```

#### Delete User Account
```php
$user = User::find($userId);
$user->delete(); // This will cascade delete threads, posts, etc.
```

### Content Management

#### Bulk Operations
```php
// Delete all threads in a category
Category::find($categoryId)->threads()->delete();

// Delete old threads (older than 1 year)
Thread::where('created_at', '<', now()->subYear())->delete();

// Archive old posts
Post::where('created_at', '<', now()->subMonths(6))->update(['archived' => true]);
```

### System Monitoring

#### Check System Health
```bash
php artisan about
```

#### View Logs
```bash
tail -f storage/logs/laravel.log
```

#### Monitor Queue Jobs
```bash
php artisan queue:work
```

### Scheduled Tasks

Add to `app/Console/Kernel.php` for automated maintenance:

```php
protected function schedule(Schedule $schedule)
{
    // Clean up old notifications (older than 30 days)
    $schedule->call(function () {
        Notification::where('created_at', '<', now()->subDays(30))->delete();
    })->daily();

    // Archive old threads
    $schedule->call(function () {
        Thread::where('created_at', '<', now()->subYear())
            ->where('is_pinned', false)
            ->update(['archived' => true]);
    })->weekly();

    // Send weekly digest emails
    $schedule->command('forum:weekly-digest')->weekly();
}
```

## 📊 Statistics & Analytics

### View Forum Statistics

```php
// Total users
User::count();

// Total threads
Thread::count();

// Total posts
Post::count();

// Most active users
User::withCount('posts')->orderBy('posts_count', 'desc')->take(10)->get();

// Most popular threads
Thread::withCount('votes')->orderBy('votes_count', 'desc')->take(10)->get();

// Category statistics
Category::withCount('threads')->get();
```

## 🔒 Security Best Practices

1. **Environment Variables**: Never commit `.env` file
2. **Password Hashing**: Always use `Hash::make()` for passwords
3. **CSRF Protection**: All forms include CSRF tokens
4. **SQL Injection**: Using Eloquent ORM prevents SQL injection
5. **XSS Protection**: Blade templates escape output by default
6. **Rate Limiting**: Implement rate limiting for API endpoints
7. **Input Validation**: All user input is validated
8. **Authorization**: Policies control access to resources

## 🧪 Testing

Run tests:
```bash
php artisan test
```

## 📝 API Documentation (Future)

The application can be extended with API endpoints for:
- Mobile app integration
- Third-party integrations
- Webhook support

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📄 License

[Specify your license here]

## 🆘 Support

For issues and questions:
- Create an issue on GitHub
- Contact the development team
- Check the documentation

## 🎯 Roadmap

Future enhancements:
- [ ] Real-time notifications (WebSockets)
- [ ] Advanced search with Elasticsearch
- [ ] Image uploads and galleries
- [ ] Email notifications
- [ ] Mobile app
- [ ] API endpoints
- [ ] Multi-language support
- [ ] Advanced analytics dashboard
- [ ] Content moderation AI
- [ ] User groups and permissions

## 📞 Contact

[Your contact information]

---

**Built with ❤️ using Laravel**
