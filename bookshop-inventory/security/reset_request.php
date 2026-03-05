<?php
require_once '../config.php';
ensureSession();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = sanitizeInput($_POST['identifier'] ?? ''); // email or username
    if ($identifier) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT user_id, email FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $stmt->bind_result($uid, $email);
        if ($stmt->fetch()) {
            // create token
            $token = createPasswordResetToken($uid);
            // in a real app you'd email the link; for now just show it
            $message = "A reset link has been generated. Use the following URL:<br>" .
                "<a href=\"reset_password.php?token={$token}\">reset_password.php?token={$token}</a>";
        } else {
            $message = 'No user found with that username or email';
        }
        $stmt->close();
        closeDBConnection($conn);
    } else {
        $message = 'Please enter your username or email';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset Request</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php include '../includes/header.php'; ?>
<h2>Password Reset</h2>
<?php if ($message): ?>
    <div class="alert error"><?php echo $message; ?></div>
<?php endif; ?>
<form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
    <label for="identifier">Username or Email:</label><br>
    <input type="text" id="identifier" name="identifier" required><br><br>
    <button type="submit">Request Reset</button>
</form>
<?php include '../includes/footer.php'; ?>
</body>
</html>
