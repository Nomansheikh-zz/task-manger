# Laravel Task Management System

A simple and elegant task management web application built with Laravel. Features include creating, editing, deleting, and reordering tasks with drag-and-drop functionality, plus project organization capabilities.

## Features

- **Task Management**
  - Create tasks with name and priority
  - Edit existing tasks
  - Delete tasks with confirmation
  - Drag and drop reordering with automatic priority updates
  - Timestamps for creation and updates

- **Project Organization**
  - Create and manage projects
  - Assign tasks to projects
  - Filter tasks by project
  - View task counts per project

- **User Interface**
  - Responsive Bootstrap design
  - Intuitive drag-and-drop interface using SortableJS
  - Modal dialogs for CRUD operations
  - Success/error message notifications
  - Font Awesome icons

## Technology Stack

- **Backend**: Laravel 10 (PHP)
- **Frontend**: Bootstrap 5, jQuery, SortableJS
- **Database**: MySQL
- **Icons**: Font Awesome

## Requirements

- PHP >= 8.1
- Composer
- MySQL
- Web server (Apache/Nginx) or Laravel development server

## Installation & Setup

### 1. Clone or Download
```bash
# If using Git
git clone <repository-url>
cd test-app

# Or extract the ZIP file to your desired directory
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE task_management;
```

2. Update your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

3. Run migrations to create tables:
```bash
php artisan migrate
```

### 5. Start the Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Production Deployment

### Prerequisites
- Web server (Apache/Nginx)
- PHP >= 8.1 with required extensions
- MySQL database
- Composer

### Deployment Steps

1. **Upload Files**: Upload all project files to your web server's document root or appropriate directory.

2. **Install Dependencies**:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. **Set Environment Variables**:
   - Copy `.env.example` to `.env`
   - Configure database settings
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Generate app key: `php artisan key:generate`

4. **Database Migration**:
   ```bash
   php artisan migrate --force
   ```

5. **Optimize Laravel**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. **Set Permissions**:
   ```bash
   chmod -R 755 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

7. **Web Server Configuration**:
   
   **Apache** (`.htaccess` in public folder):
   ```apache
   <IfModule mod_rewrite.c>
       <IfModule mod_negotiation.c>
           Options -MultiViews -Indexes
       </IfModule>

       RewriteEngine On

       # Handle Authorization Header
       RewriteCond %{HTTP:Authorization} .
       RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

       # Redirect Trailing Slashes If Not A Folder...
       RewriteCond %{REQUEST_FILENAME} !-d
       RewriteCond %{REQUEST_URI} (.+)/$
       RewriteRule ^ %1 [L,R=301]

       # Send Requests To Front Controller...
       RewriteCond %{REQUEST_FILENAME} !-d
       RewriteCond %{REQUEST_FILENAME} !-f
       RewriteRule ^ index.php [L]
   </IfModule>
   ```

   **Nginx**:
   ```nginx
   server {
       listen 80;
       listen [::]:80;
       server_name your-domain.com;
       root /var/www/html/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }

       error_page 404 /index.php;

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

## Usage Guide

### Managing Projects
1. Navigate to "Projects" in the top menu
2. Click "Add Project" to create a new project
3. Fill in project name and description
4. Edit or delete projects using the dropdown menu on each project card

### Managing Tasks
1. Go to the main "Tasks" page
2. Use "Add Task" button to create new tasks
3. Assign tasks to projects using the dropdown
4. Edit tasks by clicking the edit icon
5. Delete tasks with the trash icon (requires confirmation)

### Reordering Tasks
1. Simply drag and drop tasks in the desired order
2. Priority numbers will automatically update
3. Changes are saved immediately via AJAX

### Filtering Tasks
1. Use the project filter dropdown to view tasks from specific projects
2. Select "All Projects" to view all tasks

## Database Structure

### Projects Table
- `id`: Primary key
- `name`: Project name (required)
- `description`: Project description (nullable)
- `created_at`: Creation timestamp
- `updated_at`: Update timestamp

### Tasks Table
- `id`: Primary key
- `name`: Task name (required)
- `priority`: Task priority (integer, auto-assigned)
- `project_id`: Foreign key to projects (nullable)
- `created_at`: Creation timestamp
- `updated_at`: Update timestamp

## API Endpoints

### Task Routes
- `GET /` - Task list (home page)
- `GET /tasks` - Task index with filtering
- `POST /tasks` - Create new task
- `PUT /tasks/{id}` - Update task
- `DELETE /tasks/{id}` - Delete task
- `POST /tasks/reorder` - Update task priorities via AJAX

### Project Routes
- `GET /projects` - Project index
- `POST /projects` - Create new project
- `PUT /projects/{id}` - Update project
- `DELETE /projects/{id}` - Delete project (cascades to tasks)

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check `.env` file database credentials
   - Ensure MySQL service is running
   - Verify database exists

2. **Permission Denied Errors**
   - Check storage and bootstrap/cache folder permissions
   - Ensure web server can write to these directories

3. **Drag and Drop Not Working**
   - Check browser console for JavaScript errors
   - Ensure SortableJS library is loading
   - Verify CSRF token is properly set

4. **CSS/JS Not Loading**
   - Clear browser cache
   - Check if CDN resources are accessible
   - Verify internet connection for external resources

### Debug Mode
To enable debug mode for troubleshooting, set `APP_DEBUG=true` in your `.env` file (remember to disable in production).

## Contributing

This is a demonstration application. Feel free to fork and modify according to your needs.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
