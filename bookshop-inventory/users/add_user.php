<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    
    // Validate inputs
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = sanitizeInput($_POST['role'] ?? 'user');
    
    // Validation
    if (empty($full_name)) {
        $errors[] = "Full name is required";
    }
    if (strlen($full_name) > 100) {
        $errors[] = "Full name must not exceed 100 characters";
    }

    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (strlen($email) > 100) {
        $errors[] = "Email must not exceed 100 characters";
    }

    if (empty($username)) {
        $errors[] = "Username is required";
    } elseif (strlen($username) > 50) {
        $errors[] = "Username must not exceed 50 characters";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    if (!in_array($role, ['admin', 'librarian', 'staff', 'user'])) {
        $role = 'user';
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $full_name, $email, $username, $hashed, $role);
        
        if ($stmt->execute()) {
            $message = "User added successfully! User ID: " . $stmt->insert_id;
            $messageType = "success";
            
            // Clear form
            $_POST = [];
        } else {
            $message = "Error adding user: " . $stmt->error;
            $messageType = "error";
        }
        
        $stmt->close();
    } else {
        $message = implode("<br>", $errors);
        $messageType = "error";
    }
}

?>

<div class="form-container">
    <h2>Add New User</h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" maxlength="100" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" maxlength="100" value="<?php echo $_POST['email'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="username">Username *</label>
            <input type="text" id="username" name="username" maxlength="50" value="<?php echo $_POST['username'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label for="role">Role *</label>
            <select id="role" name="role" required>
                <option value="user" <?php echo (isset($_POST['role']) && $_POST['role']=='user')?'selected':''; ?>>User Account</option>
                <option value="librarian" <?php echo (isset($_POST['role']) && $_POST['role']=='librarian')?'selected':''; ?>>Librarian Account</option>
                <option value="staff" <?php echo (isset($_POST['role']) && $_POST['role']=='staff')?'selected':''; ?>>Staff Account</option>
                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role']=='admin')?'selected':''; ?>>Admin Account</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-block">Add User</button>
    </form>
</div>

<?php
closeDBConnection($conn);
include '../includes/footer.php';
?>

