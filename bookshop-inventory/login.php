<?php
require_once 'config.php';
ensureSession();

// redirect if already logged in
if (isLoggedIn()) {
    if (isLibrarian()) {
        header('Location: index.php');
    } else {
        header('Location: books/view_books.php');
    }
    exit;
}

// check for admin existence
$conn = getDBConnection();
$adminResult = $conn->query("SELECT COUNT(*) as admin_count FROM users WHERE role = 'admin'");
$adminRow = $adminResult->fetch_assoc();
$hasAdmin = $adminRow['admin_count'] > 0;
closeDBConnection($conn);

$message = '';
$isRegistering = !$hasAdmin; // only register when no admin exists

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session. Please reload the page and try again.';
    } elseif ($isRegistering) {
        $fullName = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!$fullName || !$email || !$username || !$password) {
            $message = 'All fields are required';
        } elseif ($password !== $confirmPassword) {
            $message = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
            $message = 'Password must be at least 6 characters';
        } else {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            if ($stmt->fetch()) {
                $message = 'Username or email already exists';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, 'admin')");
                $stmt->bind_param("ssss", $fullName, $email, $username, $hashedPassword);
                if ($stmt->execute()) {
                    header('Location: login.php');
                    exit;
                } else {
                    $message = 'Registration failed. Please try again.';
                }
            }
            $stmt->close();
            closeDBConnection($conn);
        }
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username && $password) {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT user_id, username, password, role, full_name FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->bind_result($uid, $uname, $hash, $role, $full_name);
            if ($stmt->fetch()) {
                if (password_verify($password, $hash)) {
                    $_SESSION['user_id'] = $uid;
                    $_SESSION['username'] = $uname;
                    $_SESSION['role'] = $role;
                    $_SESSION['full_name'] = $full_name;
                    logActivity($uid, 'login');
                    if ($role === 'librarian' || $role === 'admin') {
                        header('Location: index.php');
                    } else {
                        header('Location: books/view_books.php');
                    }
                    exit;
                }
            }
            $message = 'Invalid credentials';
            $stmt->close();
            closeDBConnection($conn);
        } else {
            $message = 'Please enter username and password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isRegistering ? 'Register' : 'Login'; ?> - Bookshop Inventory</title>
    <style>
        * {margin:0;padding:0;box-sizing:border-box;}
        body {
            font-family:-apple-system,BlinkMacSystemFont,'Segoe UI','Roboto','Oxygen','Ubuntu','Cantarell',sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:1rem;
            position:relative;
            overflow:hidden;
        }
        body::before {
            content:'';
            position:absolute;
            top:-50%;
            right:-10%;
            width:500px;
            height:500px;
            background:rgba(255,255,255,0.1);
            border-radius:50%;
            animation:float 8s ease-in-out infinite;
        }
        body::after {
            content:'';
            position:absolute;
            bottom:-30%;
            left:-5%;
            width:400px;
            height:400px;
            background:rgba(255,255,255,0.05);
            border-radius:50%;
            animation:float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% {transform:translateY(0px);}
            50% {transform:translateY(20px);}
        }
        @keyframes slideUp {
            from {opacity:0;transform:translateY(20px);}
            to {opacity:1;transform:translateY(0);}
        }
        .auth-container {
            width:100%;
            max-width:450px;
            position:relative;
            z-index:10;
            animation:slideUp 0.6s ease-out;
        }
        .auth-card {
            background:white;
            border-radius:20px;
            box-shadow:0 20px 60px rgba(0,0,0,0.25), 0 0 1px rgba(0,0,0,0.1);
            overflow:hidden;
            backdrop-filter:blur(10px);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding:3rem 2rem;
            text-align:center;
            color:white;
            position:relative;
        }
        .card-header::before {
            content:'';
            position:absolute;
            top:0;
            right:0;
            width:100px;
            height:100px;
            background:rgba(255,255,255,0.1);
            border-radius:50%;
            transform:translate(50%, -50%);
        }
        .card-header::after {
            content:'';
            position:absolute;
            bottom:0;
            left:0;
            width:150px;
            height:150px;
            background:rgba(255,255,255,0.05);
            border-radius:50%;
            transform:translate(-30%, 50%);
        }
        .card-header h1 {
            font-size:2rem;
            font-weight:700;
            margin-bottom:0.5rem;
            letter-spacing:-0.5px;
            position:relative;
            z-index:1;
        }
        .card-header p {
            font-size:0.95rem;
            opacity:0.95;
            font-weight:400;
            position:relative;
            z-index:1;
        }
        .card-body {
            padding:2.5rem;
        }
        .alert {
            padding:1rem 1.25rem;
            border-radius:10px;
            margin-bottom:1.5rem;
            font-size:0.95rem;
            border-left:4px solid;
        }
        .alert.error {
            background:#fff5f5;
            color:#c92a2a;
            border-left-color:#c92a2a;
        }
        .alert.success {
            background:#f0fdf4;
            color:#22c55e;
            border-left-color:#22c55e;
        }
        .form-group {
            margin-bottom:1.5rem;
        }
        .form-group label {
            display:block;
            margin-bottom:0.7rem;
            color:#333;
            font-weight:600;
            font-size:0.95rem;
        }
        .form-group input {
            width:100%;
            padding:0.9rem 1.1rem;
            border:2px solid #e5e7eb;
            border-radius:10px;
            font-size:1rem;
            transition:all 0.3s ease;
            background:#f9fafb;
            color:#1f2937;
        }
        .form-group input:hover {
            border-color:#d1d5db;
            background:white;
        }
        .form-group input:focus {
            outline:none;
            border-color:#667eea;
            background:white;
            box-shadow:0 0 0 4px rgba(102,126,234,0.15);
        }
        .form-group input::placeholder {
            color:#9ca3af;
        }
        .toggle-link {
            text-align:center;
            margin-bottom:1.5rem;
            font-size:0.9rem;
        }
        .toggle-link a {
            color:#667eea;
            text-decoration:none;
            font-weight:600;
            cursor:pointer;
        }
        .toggle-link a:hover {
            text-decoration:underline;
        }
        .btn {
            width:100%;
            padding:1rem;
            border:none;
            border-radius:10px;
            font-size:1rem;
            font-weight:600;
            cursor:pointer;
            transition:all 0.3s ease;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color:white;
            text-transform:uppercase;
            letter-spacing:0.5px;
            box-shadow:0 4px 15px rgba(102,126,234,0.3);
        }
        .btn:hover {
            transform:translateY(-3px);
            box-shadow:0 8px 25px rgba(102,126,234,0.4);
        }
        .btn:active {
            transform:translateY(-1px);
        }
        .card-footer {
            padding:1.5rem 2rem;
            background:#f9fafb;
            text-align:center;
            font-size:0.9rem;
            color:#6b7280;
            border-top:1px solid #e5e7eb;
        }
        .card-footer a {
            color:#667eea;
            text-decoration:none;
            font-weight:600;
        }
        .card-footer a:hover {
            text-decoration:underline;
        }
        body.dark-mode {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
        }
        body.dark-mode .auth-card {
            background:#1e1e1e;
            box-shadow:0 20px 60px rgba(0,0,0,0.5), 0 0 1px rgba(0,0,0,0.3);
        }
        body.dark-mode .form-group label {
            color:#e5e7eb;
        }
        body.dark-mode .form-group input {
            border-color:#374151;
            background:#2d2d2d;
            color:#f3f4f6;
        }
        body.dark-mode .form-group input:hover {
            border-color:#4b5563;
            background:#363636;
        }
        body.dark-mode .form-group input:focus {
            border-color:#8b9eff;
            background:#363636;
            box-shadow:0 0 0 4px rgba(139,158,255,0.15);
        }
        body.dark-mode .toggle-link a {
            color:#8b9eff;
        }
        body.dark-mode .card-footer {
            background:#2a2a2a;
            color:#9ca3af;
            border-top-color:#374151;
        }
        body.dark-mode .card-footer a {
            color:#8b9eff;
        }
        body.dark-mode .alert.error {
            background:#5a1f1f;
            color:#ff6b6b;
            border-left-color:#ff6b6b;
        }
        body.dark-mode .alert.success {
            background:#1e4620;
            color:#90ee90;
            border-left-color:#90ee90;
        }
        @media(max-width:480px) {
            .auth-container {
                max-width:100%;
            }
            .card-header {
                padding:2.5rem 1.5rem;
            }
            .card-header h1 {
                font-size:1.5rem;
            }
            .card-body {
                padding:1.5rem;
            }
            .card-footer {
                padding:1rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="card-header">
                <h1>Bookshop</h1>
                <p><?php echo $isRegistering ? 'Create Admin Account' : 'Welcome Back'; ?></p>
            </div>
            <div class="card-body">
                <?php if ($message): ?>
                    <div class="alert error"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <?php if ($isRegistering): ?>

                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="your@email.com" required>
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Choose a username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="At least 6 characters" required>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                        </div>
                        <button class="btn" type="submit">Create Admin Account</button>
                    <?php else: ?>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Your username" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Your password" required>
                        </div>
                        <button class="btn" type="submit">Sign In</button>
                        <?php if (!$isRegistering): ?>
                            <p style="text-align:center;margin-top:1rem;"><a href="security/reset_request.php">Forgot password?</a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </form>
            </div>
            <div class="card-footer">
                <?php if ($isRegistering): ?>
                    <strong>No admin account found.</strong> Please create one to continue.
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
