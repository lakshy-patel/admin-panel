# Admin Panel - Week 3 Project

Complete back-end development project demonstrating PHP/MySQL fundamentals, CRUD operations, authentication, and file handling.

## 📋 Project Overview

This admin panel project covers all Week 3 curriculum requirements:
- ✅ PHP/MySQL Database Setup
- ✅ CRUD Operations (Create, Read, Update, Delete)
- ✅ Authentication System (Login/Signup)
- ✅ File Upload & Data Handling
- ✅ Data Validation & Error Handling
- ✅ Session Management
- ✅ Pagination & Search

## 🗂️ Project Structure

```
admin-panel/
├── config.php              # Database configuration & helper functions
├── user.php                # User class with CRUD operations
├── index.php               # Login & Signup page
├── dashbord.php            # Admin dashboard & user list (typo preserved for consistency)
├── add-user.php            # Add new user form
├── edit-user.php           # Edit user profile with file upload
├── delete-user.php         # Delete user confirmation
├── logout.php              # Session logout
├── database.sql            # Database schema
├── uploads/                # User profile images (auto-created)
└── README.md               # This file
```

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB server
- Web server (Apache/Nginx)

### Installation Steps

1. **Create Database**
   - Open your MySQL client (phpMyAdmin, MySQL Workbench, etc.)
   - Import `database.sql` file
   - Or copy and execute the SQL queries

2. **Configure Database Connection**
   - Edit `config.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'admin_panel');
     ```

3. **Place Files on Web Server**
   - Copy all files to your web server's document root
   - Example: `C:\xampp\htdocs\admin-panel` or `/var/www/html/admin-panel`

4. **Create Uploads Directory**
   - The `uploads/` folder will be created automatically on first file upload
   - Ensure write permissions are set correctly

5. **Access the Application**
   - Open browser: `http://localhost/admin-panel/`
   - Default credentials:
     - Username: `admin`
     - Password: `admin123`

## 📋 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    profile_image VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Audit Logs Table
```sql
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

## 🔐 Security Features

- **Password Hashing**: Using PHP's `password_hash()` with BCRYPT
- **Input Sanitization**: All user inputs are sanitized with `htmlspecialchars()` and `strip_tags()`
- **SQL Injection Prevention**: Using prepared statements with parameterized queries
- **File Validation**: Checking file type, size, and extension
- **Session Management**: Secure session handling with authentication checks
- **XSS Prevention**: Output encoding with `htmlspecialchars()`

## ✨ Features

### Authentication System
- User registration with validation
- Secure login with password verification
- Session management
- Automatic redirect for unauthorized access
- Logout functionality

### User Management
- **Create**: Add new users with validation
- **Read**: List all users with pagination and search
- **Update**: Edit user profiles with file upload support
- **Delete**: Soft delete (mark as inactive)

### File Upload
- Profile image upload support
- File type validation (JPG, JPEG, PNG, GIF)
- File size limit (2MB max)
- Automatic filename generation for security
- Images stored in `uploads/` directory

### Pagination & Search
- Display users with pagination (10 per page)
- Search by username, email, or full name
- Dynamic pagination links
- Search persistence across pages

### Data Validation
- Username: Min 3 characters, unique
- Email: Valid format, unique
- Password: Min 6 characters, hashed
- File upload: Type and size validation
- Phone: Optional, any format
- Address: Optional, text field

## 📁 File Descriptions

### config.php
Contains database configuration and helper functions:
- Database connection setup
- `sanitize()` - Input sanitization
- `hashPassword()` - Password hashing
- `verifyPassword()` - Password verification
- `isLoggedIn()` - Check if user is authenticated
- `requireLogin()` - Force login redirect
- `setFlash()` & `getFlash()` - Flash messages

### user.php
User class with CRUD operations:
- `register()` - Create new user with validation
- `getUserById()` - Retrieve single user
- `getUserByUsername()` - Get user for login
- `getAllUsers()` - List users with pagination and search
- `updateUser()` - Update user profile and upload image
- `deleteUser()` - Soft delete user
- `login()` - Authenticate user
- `uploadProfileImage()` - Handle file uploads

### Pages

#### index.php - Login/Signup
- Tab-based interface for login and registration
- Form validation with error messages
- Session management after login
- Test credentials provided

#### dashbord.php - Dashboard
- List all users with details
- Search functionality
- Pagination controls
- Quick action buttons (Edit/Delete)
- User statistics
- Status indicators (Active/Inactive)
- User type badges (Admin/User)

#### add-user.php - Add User
- Form to create new user
- Input validation
- Success/error messages
- Form preservation on error

#### edit-user.php - Edit User
- Update user profile information
- Profile image upload
- Edit phone, address, email, name
- Read-only username field
- User information header

#### delete-user.php - Delete User
- Confirmation dialog with user details
- Warning about soft delete behavior
- Action logging
- Redirect after deletion

#### logout.php
- Session destruction
- Redirect to login page

## 🎨 User Interface

The project includes a modern, responsive UI with:
- Gradient backgrounds
- Clean card-based layout
- Consistent color scheme (Purple gradient)
- Responsive tables
- Form validation feedback
- Alert messages (success/error)
- Status badges and indicators
- Navigation bar with user info
- Pagination controls

## 🔍 Usage Examples

### Login
1. Go to `http://localhost/admin-panel/`
2. Enter username: `admin`
3. Enter password: `admin123`
4. Click Login

### Add User
1. Click "Add New User" button
2. Fill in the form (username, email, password required)
3. Click "Add User"
4. You'll be redirected to dashboard

### Search Users
1. On dashboard, use search box
2. Type username, email, or name
3. Click "Search" or press Enter
4. Click "Clear" to reset search

### Edit User
1. Click "Edit" button next to user
2. Update profile information
3. Optionally upload profile image
4. Click "Save Changes"

### Delete User
1. Click "Delete" button next to user
2. Review user information
3. Click "Yes, Delete User" to confirm
4. User is marked as inactive

## 🛠️ Customization

### Change Color Scheme
Search for `#667eea` (primary color) and `#764ba2` (secondary color) in CSS and replace with your preferred colors.

### Modify Database
- Edit table structure in `database.sql`
- Update `user.php` class methods accordingly
- Update form fields in HTML pages

### Change Pagination Limit
In `dashbord.php`, modify:
```php
$limit = 10; // Change to desired number
```

### Add New Fields
1. Alter `users` table in database
2. Update User class methods
3. Update form fields in HTML pages
4. Update database queries

## 📝 Key Learning Points

### This project demonstrates:

1. **PHP Fundamentals**
   - Object-oriented programming (User class)
   - Session management
   - Form handling (GET/POST)
   - Error handling

2. **MySQL Operations**
   - Database design
   - Prepared statements for security
   - Joins and queries
   - Transactions (in audit logs)

3. **CRUD Operations**
   - Create: User registration and new user addition
   - Read: User listing and search
   - Update: Profile editing
   - Delete: Soft delete implementation

4. **Authentication**
   - User registration with validation
   - Secure password hashing
   - Login verification
   - Session-based authorization

5. **File Handling**
   - File upload validation
   - Security checks (type, size)
   - Unique filename generation
   - Directory management

6. **Data Validation**
   - Input sanitization
   - Form validation
   - Error messaging
   - User feedback

7. **UI/UX**
   - Responsive design
   - Form usability
   - Error display
   - Navigation

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Check database credentials in `config.php`
- Ensure MySQL server is running
- Verify database exists

**"Access Denied" on Login**
- Check default admin user exists in database
- Verify password hash matches
- Clear cookies and try again

**File Upload Not Working**
- Check `uploads/` directory exists and is writable
- Verify file size is under 2MB
- Check file format is allowed

**Login Redirects Immediately**
- Session might not be starting
- Check `session_start()` is called
- Verify session directory permissions

**Search Not Working**
- Check database connection
- Verify table columns exist
- Clear search field and try again

## 📚 Additional Resources

- [PHP Documentation](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Password Hashing Best Practices](https://www.php.net/manual/en/function.password-hash.php)
- [SQL Injection Prevention](https://owasp.org/www-community/attacks/SQL_Injection)
- [File Upload Security](https://owasp.org/www-community/vulnerabilities/Unrestricted_File_Upload)

## 📄 License

This project is provided for educational purposes as part of the Week 3 Back-End Development course curriculum.

## ✅ Checklist - Week 3 Requirements

- [x] PHP/MySQL database setup
- [x] CRUD operations (Create, Read, Update, Delete)
- [x] Authentication system (Login/Signup)
- [x] File upload functionality
- [x] Data handling and validation
- [x] Admin panel interface
- [x] Session management
- [x] Error handling
- [x] User-friendly UI
- [x] Security best practices

---

**Happy Learning!** 🚀

For questions or improvements, refer to the code comments throughout the project.
