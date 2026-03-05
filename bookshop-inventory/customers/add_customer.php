<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// fetch suppliers
$suppliersRes = $conn->query("SELECT * FROM suppliers ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $errors = [];
        $name = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');
        $status = sanitizeInput($_POST['status'] ?? 'active');

        if (empty($name)) {
            $errors[] = "Name is required";
        }
        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email";
        }

        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO customers (full_name, email, phone, address, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $name, $email, $phone, $address, $status);
            if ($stmt->execute()) {
                $message = "Member added successfully! ID: " . $stmt->insert_id;
                $messageType = 'success';
                $_POST = [];
            } else {
                $message = "Error: " . $stmt->error;
                $messageType = 'error';
            }
            $stmt->close();
        } else {
            $message = implode("<br>", $errors);
            $messageType = 'error';
        }
    }
}
?>
<div class="form-container">
    <h2>Add Member/Customer</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo $_POST['full_name'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo $_POST['address'] ?? ''; ?></textarea>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?php echo (($_POST['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo (($_POST['status'] ?? '') === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-block">Add Member</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
