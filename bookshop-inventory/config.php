<?php
/**
 * Database Configuration File
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bookshop_inventory');

// Create connection, ensure database exists
function getDBConnection() {
    // try creating database if it doesn't exist (requires sufficient privileges)
    $init = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($init->connect_error) {
        die("Init connection failed: " . $init->connect_error);
    }
    $init->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $init->close();

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");

    // ensure schema initialized
    initSchema($conn);
    return $conn;
}

// create tables if they don't exist by loading the SQL script
function initSchema($conn) {
    // simple check: look for the books table
    $res = $conn->query("SHOW TABLES LIKE 'books'");
    if ($res && $res->num_rows === 0) {
        $sql = @file_get_contents(__DIR__ . '/database.sql');
        if ($sql) {
            // execute multiple statements
            if ($conn->multi_query($sql)) {
                // flush results
                do {
                    /* discard results */
                    if ($res2 = $conn->store_result()) {
                        $res2->free();
                    }
                } while ($conn->more_results() && $conn->next_result());
            }
            // ensure default admin exists
            $hash = password_hash('admin123', PASSWORD_DEFAULT);
            $conn->query("INSERT IGNORE INTO users (full_name, email, username, password, role) VALUES ('Administrator','admin@localhost','admin','".$conn->real_escape_string($hash)."','admin')");
        }
    } else {
        // Tables exist, check if role column is present and up-to-date
        $columnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
        if ($columnCheck && $columnCheck->num_rows === 0) {
            $conn->query("ALTER TABLE users ADD COLUMN role ENUM('admin','librarian','staff','user') NOT NULL DEFAULT 'user'");
            // Make first user an admin
            $conn->query("UPDATE users SET role = 'admin' LIMIT 1");
        } else {
            // if column exists make sure enum includes all values
            $conn->query("ALTER TABLE users MODIFY COLUMN role ENUM('admin','librarian','staff','user') NOT NULL DEFAULT 'user'");
        }
        // ensure other essential user columns exist
        $cols = [];
        $res2 = $conn->query("SHOW COLUMNS FROM users");
        $hasAuto = false;
        if ($res2) {
            while ($row = $res2->fetch_assoc()) {
                $cols[$row['Field']] = $row;
                if (isset($row['Extra']) && stripos($row['Extra'], 'auto_increment') !== false) {
                    $hasAuto = true;
                }
            }
        }
        // handle old schema column names
        if (!isset($cols['user_id']) && isset($cols['id'])) {
            // rename id -> user_id (preserve auto_increment property)
            $extra = isset($cols['id']['Extra']) ? $cols['id']['Extra'] : '';
            $auto = stripos($extra, 'auto_increment') !== false ? ' AUTO_INCREMENT' : '';
            $conn->query("ALTER TABLE users CHANGE COLUMN id user_id INT NOT NULL{$auto}");
            $cols['user_id'] = true;
            if ($auto) {
                $hasAuto = true;
            }
            // ensure primary key
            $conn->query("ALTER TABLE users ADD PRIMARY KEY (user_id)");
        }
        if (!isset($cols['user_id'])) {
            if (!$hasAuto) {
                // safe to add auto column
                $conn->query("ALTER TABLE users ADD COLUMN user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST");
                $hasAuto = true;
            } else {
                // there is already an auto column; add non-auto and make it PK later
                $conn->query("ALTER TABLE users ADD COLUMN user_id INT NOT NULL FIRST");
                $conn->query("ALTER TABLE users ADD PRIMARY KEY (user_id)");
            }
        }
        if (!isset($cols['full_name'])) {
            $conn->query("ALTER TABLE users ADD COLUMN full_name VARCHAR(100) NOT NULL AFTER user_id");
        }
        if (!isset($cols['email'])) {
            $conn->query("ALTER TABLE users ADD COLUMN email VARCHAR(100) NOT NULL UNIQUE AFTER full_name");
        }
        if (!isset($cols['username'])) {
            $conn->query("ALTER TABLE users ADD COLUMN username VARCHAR(50) NOT NULL UNIQUE AFTER email");
        }
        if (!isset($cols['password'])) {
            $conn->query("ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL AFTER username");
        }
        if (!isset($cols['created_at'])) {
            $conn->query("ALTER TABLE users ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP AFTER role");
        }
    }

    // migrate books table to newer structure if necessary
    // add isbn, barcode, supplier_id columns
    $bcols = [];
    $res3 = $conn->query("SHOW COLUMNS FROM books");
    if ($res3) {
        while ($r = $res3->fetch_assoc()) {
            $bcols[$r['Field']] = true;
        }
    }
    if (!isset($bcols['isbn'])) {
        $conn->query("ALTER TABLE books ADD COLUMN isbn VARCHAR(20) DEFAULT NULL AFTER author");
    }
    if (!isset($bcols['barcode'])) {
        $conn->query("ALTER TABLE books ADD COLUMN barcode VARCHAR(100) DEFAULT NULL AFTER isbn");
    }
    if (!isset($bcols['supplier_id'])) {
        $conn->query("ALTER TABLE books ADD COLUMN supplier_id INT DEFAULT NULL AFTER publisher_id");
        $conn->query("ALTER TABLE books ADD FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE SET NULL");
    }
}

// Close connection
function closeDBConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Authentication helpers
function ensureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn() {
    ensureSession();
    return isset($_SESSION['user_id']);
}

// role helpers
function hasRole($role) {
    ensureSession();
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function isLibrarian() {
    // librarians and admins count as librarians
    return hasRole('librarian') || hasRole('admin');
}

function isStaff() {
    // any staff-type role (librarian, staff, admin)
    return hasRole('librarian') || hasRole('staff') || hasRole('admin');
}

function isAdmin() {
    return hasRole('admin');
}

function getRoleDisplayName($role = null) {
    if ($role === null) {
        ensureSession();
        $role = $_SESSION['role'] ?? 'user';
    }
    
    $roleNames = [
        'admin' => 'Admin Account',
        'librarian' => 'Librarian Account',
        'staff' => 'Staff Account',
        'user' => 'User Account'
    ];
    
    return $roleNames[$role] ?? ucfirst($role) . ' Account';
}

function requireLogin() {
    ensureSession();
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if (!hasRole($role) && !isAdmin()) {
        die('Access denied. ' . htmlspecialchars($role) . ' only.');
    }
}

function requireLibrarian() {
    requireRole('librarian');
}

// CSRF protection helpers
function generateCSRFToken() {
    ensureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    ensureSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// activity logging
function logActivity($user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, ip_address) VALUES (?,?,?)");
    if ($stmt) {
        $stmt->bind_param('iss', $user_id, $action, $ip);
        $stmt->execute();
        $stmt->close();
    }
    closeDBConnection($conn);
}

// password reset helpers
function createPasswordResetToken($user_id) {
    $token = bin2hex(random_bytes(16));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO password_resets (token, user_id, expires_at) VALUES (?,?,?)");
    if ($stmt) {
        $stmt->bind_param('sis', $token, $user_id, $expires);
        $stmt->execute();
        $stmt->close();
    }
    closeDBConnection($conn);
    return $token;
}

function verifyPasswordResetToken($token) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT user_id FROM password_resets WHERE token = ? AND expires_at > NOW() AND used = 0");
    $user_id = false;
    if ($stmt) {
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $stmt->bind_result($uid);
        if ($stmt->fetch()) {
            $user_id = $uid;
        }
        $stmt->close();
    }
    closeDBConnection($conn);
    return $user_id;
}

function markPasswordResetUsed($token) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
    if ($stmt) {
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $stmt->close();
    }
    closeDBConnection($conn);
}
?>
