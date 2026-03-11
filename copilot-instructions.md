# Copilot Instructions - Admin Panel

## Project Architecture

This is a PHP/MySQL admin panel for user management built on a three-tier architecture:

- **Frontend**: HTML forms in separate pages (login, dashboard, add/edit users)
- **Business Logic**: `User` class in `user.php` handles all CRUD operations and authentication
- **Data Access**: MySQLi prepared statements through global `$conn` in `config.php`
- **Session Management**: PHP sessions store authenticated user data (`user_id`, `username`, `user_type`, etc.)

### Key Components

| File | Purpose |
|------|---------|
| `config.php` | Database connection, helper functions (sanitize, hashPassword, isLoggedIn), session middleware |
| `user.php` | `User` class with methods: `register()`, `login()`, `getUserById()`, `getAllUsers()`, `updateUser()`, `deleteUser()` |
| `index.php` | Login/signup entry point with form handling |
| `dashbord.php` | Admin dashboard listing all users with pagination/search |
| `add-user.php`, `edit-user.php` | CRUD operations with form validation |
| `logout.php` | Session termination |
| `database.sql` | Schema with `users` table and `audit_logs` table |

## Critical Workflows & Patterns

### Database Setup
Before running the app, import `database.sql` to create the `admin_panel` database and `users` table. The schema includes unique constraints on `username` and `email`, and a sample admin account (username: `admin`, password: `admin123`).

### Authentication Flow
1. User submits login form → `index.php` calls `User->login()` 
2. Password verified with `verifyPassword()` (bcrypt)
3. User data stored in `$_SESSION` 
4. All pages use `requireLogin()` middleware in `config.php` to redirect unauthenticated users back to `index.php`

### CRUD Operations Pattern
- **CREATE**: `register()` validates input, sanitizes, hashes password, inserts via prepared statement
- **READ**: `getUserById()`, `getUserByUsername()`, `getAllUsers()` with pagination support
- **UPDATE**: `updateUser()` dynamically builds UPDATE query based on provided fields
- **DELETE**: Soft delete—sets `status = 'inactive'` instead of removing records

### Input Validation & Security
- Use `sanitize()` helper to prevent SQL injection (htmlspecialchars, strip_tags, real_escape_string)
- Prepared statements with bound parameters used throughout
- Password validation: minimum 6 characters, hashed with bcrypt
- File upload validation: file type whitelist (jpg, jpeg, png, gif), 2MB max, stored in `uploads/` with unique timestamp-based filenames

### Pagination & Search
`getAllUsers()` supports:
- `$page` parameter for pagination (default limit: 10 per page)
- `$search` parameter to filter by username, email, or full_name using LIKE queries
- Returns array with `users`, `total`, `page`, `total_pages`

## Project-Specific Conventions

- **Typo preserved**: File is named `dashbord.php` (not dashboard)—maintain consistency when referencing
- **Soft deletes**: Users are never truly deleted; `status` column marks them inactive
- **Session variables**: Always access user data from `$_SESSION` (set during login)
- **File upload path**: Always check if `uploads/` directory exists before uploading; create with `mkdir('uploads', 0777, true)`
- **Flash messages**: Use `setFlash()` and `getFlash()` helpers for temporary messages across page redirects
- **HTML inline styling**: CSS is embedded in `<style>` tags within HTML files (not external stylesheets)

## Common Tasks

### Add a new validation rule
Edit `User->register()` method in `user.php`. Add validation before database insertion and push errors to `$errors[]` array.

### Extend user profile fields
1. Add column to `users` table in `database.sql`
2. Update form inputs in `add-user.php` and `edit-user.php`
3. Update `updateUser()` method in `user.php` to handle the new field

### Fix pagination/search issues
Review `getAllUsers()` in `user.php`—it builds the query dynamically based on `$search` parameter using LIKE on three fields.

### Database connection errors
Check `config.php`: Verify `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME` constants match your MySQL setup. Connection is global via `$conn`.

## Dependencies & External Integration

- **PHP 7.4+** with MySQLi extension
- **MySQL/MariaDB** for persistent storage
- **No external libraries**—pure PHP and HTML
- Credentials (username, password) use bcrypt hashing; sample admin has pre-hashed password in `database.sql`
