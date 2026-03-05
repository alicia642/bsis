<?php
require_once '../config.php';
ensureSession();

$token = $_GET['token'] ?? '';
$message = '';
$valid = false;
$user_id = null;

if ($token) {
    $user_id = verifyPasswordResetToken($token);
    if ($user_id) {
        $valid = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $token = $_POST['token'] ?? '';
        $user_id = verifyPasswordResetToken($token);
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!$user_id) {
            $message = 'Invalid or expired token';
        } elseif (!$password || strlen($password) < 6) {
            $message = 'Password must be at least 6 characters';
        } elseif ($password !== $confirm) {
            $message = 'Passwords do not match';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $conn = getDBConnection();
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $stmt->bind_param('si', $hash, $user_id);
            if ($stmt->execute()) {
                markPasswordResetUsed($token);
                $message = 'Password updated successfully. You can <a href="login.php">login</a> now.';
                $valid = false;
            } else {
                $message = 'Update failed';
            }
            $stmt->close();
            closeDBConnection($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<h2>Reset Password</h2>
<?php if ($message): ?>
    <div class="alert error"><?php echo $message; ?></div>
<?php endif; ?>
<?php if ($valid): ?>
<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
    <label for="password">New password:</label><br>
    <input type="password" id="password" name="password" required><br><br>
    <label for="confirm_password">Confirm password:</label><br>
    <input type="password" id="confirm_password" name="confirm_password" required><br><br>
    <button type="submit">Reset Password</button>
</form>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
</body>
</html>
