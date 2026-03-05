<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();
$id = intval($_GET['id'] ?? 0);

if (!$id) {
    die('Customer ID missing');
}

$stmt = $conn->prepare("SELECT * FROM customers WHERE customer_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    die('Customer not found');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $name = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');
        $status = sanitizeInput($_POST['status'] ?? '');

        if (!$name) {
            $message = 'Name required';
        } elseif ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Invalid email';
        } else {
            $stmt = $conn->prepare("UPDATE customers SET full_name = ?, email = ?, phone = ?, address = ?, status = ? WHERE customer_id = ?");
            $stmt->bind_param('sssssi', $name, $email, $phone, $address, $status, $id);
            if ($stmt->execute()) {
                $message = "Updated successfully";
                $messageType = 'success';
                $customer['full_name'] = $name;
                $customer['email'] = $email;
                $customer['phone'] = $phone;
                $customer['address'] = $address;
                $customer['status'] = $status;
            } else {
                $message = "Error: " . $stmt->error;
                $messageType = 'error';
            }
            $stmt->close();
        }
    }
}
?>
<div class="form-container">
    <h2>Edit Member/Customer</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($customer['full_name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>">
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($customer['address']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" <?php echo ($customer['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo ($customer['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-block">Save Changes</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
