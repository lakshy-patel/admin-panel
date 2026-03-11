<?php
/**
 * User Class - CRUD Operations
 * Week 3: Back-End Development - Create, Read, Update, Delete Operations
 */

require_once 'config.php';

class User {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * CREATE - Register new user
     * Handles: Data validation, password hashing, file upload
     */
    public function register($data) {
        $errors = [];
        
        // Validate username
        if (empty($data['username'])) {
            $errors[] = "Username is required";
        } elseif (strlen($data['username']) < 3) {
            $errors[] = "Username must be at least 3 characters";
        } elseif ($this->usernameExists($data['username'])) {
            $errors[] = "Username already exists";
        }
        
        // Validate email
        if (empty($data['email'])) {
            $errors[] = "Email is required";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        } elseif ($this->emailExists($data['email'])) {
            $errors[] = "Email already exists";
        }
        
        // Validate password
        if (empty($data['password'])) {
            $errors[] = "Password is required";
        } elseif (strlen($data['password']) < 6) {
            $errors[] = "Password must be at least 6 characters";
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        // Sanitize input
        $username = sanitize($data['username']);
        $email = sanitize($data['email']);
        $password = hashPassword($data['password']);
        $full_name = sanitize($data['full_name'] ?? '');
        
        // Insert into database
        $query = "INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return ['success' => false, 'errors' => ['Database error: ' . $this->conn->error]];
        }
        
        $stmt->bind_param("ssss", $username, $email, $password, $full_name);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'user_id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'errors' => ['Could not register user']];
        }
    }
    
    /**
     * READ - Get user by ID
     */
    public function getUserById($id) {
        $query = "SELECT * FROM users WHERE id = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * READ - Get user by username (for login)
     */
    public function getUserByUsername($username) {
        $query = "SELECT * FROM users WHERE username = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * READ - Get all users with pagination
     */
    public function getAllUsers($page = 1, $limit = 10, $search = '') {
        $offset = ($page - 1) * $limit;
        $search = sanitize($search);
        
        // Count total users
        $count_query = "SELECT COUNT(*) as total FROM users WHERE (username LIKE ? OR email LIKE ? OR full_name LIKE ?)";
        $search_term = "%$search%";
        
        $count_stmt = $this->conn->prepare($count_query);
        $count_stmt->bind_param("sss", $search_term, $search_term, $search_term);
        $count_stmt->execute();
        $count_result = $count_stmt->get_result();
        $total = $count_result->fetch_assoc()['total'];
        $count_stmt->close();
        
        // Get users with pagination
        $query = "SELECT id, username, email, full_name, phone, user_type, status, profile_image, created_at 
                  FROM users 
                  WHERE (username LIKE ? OR email LIKE ? OR full_name LIKE ?) 
                  ORDER BY created_at DESC 
                  LIMIT ? OFFSET ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssii", $search_term, $search_term, $search_term, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        $users = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        $total_pages = ceil($total / $limit);
        
        return [
            'users' => $users,
            'total' => $total,
            'page' => $page,
            'total_pages' => $total_pages,
            'limit' => $limit
        ];
    }
    
    /**
     * UPDATE - Update user profile
     * Handles: Profile image upload
     */
    public function updateUser($id, $data) {
        $errors = [];
        
        // Validate email if changed
        if (!empty($data['email']) && $data['email'] !== $this->getUserById($id)['email']) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format";
            } elseif ($this->emailExists($data['email'])) {
                $errors[] = "Email already in use";
            }
        }
        
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }
        
        // Sanitize data
        $full_name = sanitize($data['full_name'] ?? '');
        $email = sanitize($data['email'] ?? '');
        $phone = sanitize($data['phone'] ?? '');
        $address = sanitize($data['address'] ?? '');
        
        // Handle file upload for profile image
        $profile_image = null;
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['size'] > 0) {
            $upload_result = $this->uploadProfileImage($_FILES['profile_image']);
            if ($upload_result['success']) {
                $profile_image = $upload_result['filename'];
            } else {
                return $upload_result;
            }
        }
        
        // Build query
        $updates = [];
        $params = [];
        $types = "";
        
        if (!empty($full_name)) {
            $updates[] = "full_name = ?";
            $params[] = $full_name;
            $types .= "s";
        }
        if (!empty($email)) {
            $updates[] = "email = ?";
            $params[] = $email;
            $types .= "s";
        }
        if (!empty($phone)) {
            $updates[] = "phone = ?";
            $params[] = $phone;
            $types .= "s";
        }
        if (!empty($address)) {
            $updates[] = "address = ?";
            $params[] = $address;
            $types .= "s";
        }
        if ($profile_image) {
            $updates[] = "profile_image = ?";
            $params[] = $profile_image;
            $types .= "s";
        }
        
        if (empty($updates)) {
            return ['success' => false, 'errors' => ['No data to update']];
        }
        
        $params[] = $id;
        $types .= "i";
        
        $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        if (!$stmt) {
            return ['success' => false, 'errors' => ['Database error: ' . $this->conn->error]];
        }
        
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true];
        } else {
            return ['success' => false, 'errors' => ['Could not update user']];
        }
    }
    
    /**
     * DELETE - Soft delete user (mark as inactive)
     */
    public function deleteUser($id) {
        $query = "UPDATE users SET status = 'inactive' WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true];
        } else {
            return ['success' => false, 'errors' => ['Could not delete user']];
        }
    }
    
    /**
     * Handle profile image upload
     */
    private function uploadProfileImage($file) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $file['name'];
        $filesize = $file['size'];
        $filetmp = $file['tmp_name'];
        $fileerror = $file['error'];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Validate
        if ($fileerror !== 0) {
            return ['success' => false, 'errors' => ['Error uploading file']];
        }
        
        if (!in_array($file_ext, $allowed)) {
            return ['success' => false, 'errors' => ['Invalid file type. Allowed: ' . implode(', ', $allowed)]];
        }
        
        if ($filesize > 2097152) { // 2MB
            return ['success' => false, 'errors' => ['File too large. Maximum 2MB allowed']];
        }
        
        // Create uploads directory if it doesn't exist
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        
        // Generate unique filename
        $new_filename = 'profile_' . time() . '_' . uniqid() . '.' . $file_ext;
        $file_destination = 'uploads/' . $new_filename;
        
        if (move_uploaded_file($filetmp, $file_destination)) {
            return ['success' => true, 'filename' => $new_filename];
        } else {
            return ['success' => false, 'errors' => ['Could not upload file']];
        }
    }
    
    /**
     * Helper - Check if username exists
     */
    private function usernameExists($username) {
        $query = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result->num_rows > 0;
    }
    
    /**
     * Helper - Check if email exists
     */
    private function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result->num_rows > 0;
    }
    
    /**
     * Login user
     */
    public function login($username, $password) {
        $user = $this->getUserByUsername($username);
        
        if (!$user) {
            return ['success' => false, 'error' => 'Invalid username or password'];
        }
        
        if (!verifyPassword($password, $user['password'])) {
            return ['success' => false, 'error' => 'Invalid username or password'];
        }
        
        // Start session and set user data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['full_name'] = $user['full_name'];
        
        return ['success' => true, 'user' => $user];
    }
}

?>
