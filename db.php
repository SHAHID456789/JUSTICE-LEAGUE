<?php
// db.php - Database configuration and connection

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'legal_help_portal');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Function to check if table exists
function tableExists($table) {
    global $conn;
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    return $result && $result->num_rows > 0;
}

// Function to execute queries safely
function executeQuery($sql, $params = [], $types = "") {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return false;
    }
    
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt;
}

// Function to get single record
function getRecord($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    return null;
}

// Function to get multiple records
function getRecords($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    if ($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}

// Function to insert record and return ID
function insertRecord($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    if ($stmt) {
        return $stmt->insert_id;
    }
    return 0;
}

// Function to update/delete and return affected rows
function executeUpdate($sql, $params = [], $types = "") {
    $stmt = executeQuery($sql, $params, $types);
    if ($stmt) {
        return $stmt->affected_rows;
    }
    return 0;
}

// Authentication functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: index.php');
        exit();
    }
}

// Log user activity (with error handling)
function logActivity($user_id, $action, $details = '') {
    global $conn;
    
    // Check if activity_logs table exists
    if (!tableExists('activity_logs')) {
        return false;
    }
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $sql = "INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("issss", $user_id, $action, $details, $ip, $user_agent);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}

// Get site setting
function getSetting($key) {
    global $conn;
    if (!tableExists('site_settings')) {
        return null;
    }
    
    $sql = "SELECT setting_value FROM site_settings WHERE setting_key = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $key);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $stmt->close();
            return $row['setting_value'];
        }
        $stmt->close();
    }
    return null;
}

// Get user by ID
function getUserById($user_id) {
    global $conn;
    if (!tableExists('users')) {
        return null;
    }
    
    $sql = "SELECT id, name, email, phone, role, is_active, created_at, last_login FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    return null;
}

// Update user last login
function updateLastLogin($user_id) {
    global $conn;
    if (!tableExists('users')) {
        return false;
    }
    
    $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}

// Get total count from any table
function getTotalCount($table, $where = "") {
    global $conn;
    if (!tableExists($table)) {
        return 0;
    }
    
    $sql = "SELECT COUNT(*) as count FROM $table";
    if ($where) {
        $sql .= " WHERE $where";
    }
    $result = $conn->query($sql);
    if ($result) {
        return $result->fetch_assoc()['count'];
    }
    return 0;
}

// Get recent items
function getRecentItems($table, $limit = 5, $order_by = "created_at DESC") {
    global $conn;
    if (!tableExists($table)) {
        return [];
    }
    
    $sql = "SELECT * FROM $table ORDER BY $order_by LIMIT $limit";
    $result = $conn->query($sql);
    if ($result) {
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    return [];
}

// Sanitize input data
function sanitizeInput($data) {
    global $conn;
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate phone number
function validatePhone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Get dashboard statistics for admin
function getAdminStats() {
    global $conn;
    $stats = [
        'total_users' => 0,
        'total_messages' => 0,
        'unread_messages' => 0,
        'total_cases' => 0,
        'active_campaigns' => 0,
        'total_resources' => 0,
        'new_users_week' => 0
    ];
    
    if (tableExists('users')) {
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $result ? $result->fetch_assoc()['count'] : 0;
        
        $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
        $stats['new_users_week'] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    
    if (tableExists('contact_messages')) {
        $result = $conn->query("SELECT COUNT(*) as count FROM contact_messages");
        $stats['total_messages'] = $result ? $result->fetch_assoc()['count'] : 0;
        
        $result = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'");
        $stats['unread_messages'] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    
    if (tableExists('cases')) {
        $result = $conn->query("SELECT COUNT(*) as count FROM cases");
        $stats['total_cases'] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    
    if (tableExists('campaigns')) {
        $result = $conn->query("SELECT COUNT(*) as count FROM campaigns WHERE is_active = 1");
        $stats['active_campaigns'] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    
    if (tableExists('legal_resources')) {
        $result = $conn->query("SELECT COUNT(*) as count FROM legal_resources");
        $stats['total_resources'] = $result ? $result->fetch_assoc()['count'] : 0;
    }
    
    return $stats;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>