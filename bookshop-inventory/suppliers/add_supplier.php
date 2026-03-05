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
    $name = sanitizeInput($_POST['name'] ?? '');
    $contact = sanitizeInput($_POST['contact_person'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');

    if (empty($name)) {
        $errors[] = "Supplier name is required";
    }
    if (strlen($name) > 150) {
        $errors[] = "Name must not exceed 150 characters";
    }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO suppliers (name, contact_person, address, phone, email) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $contact, $address, $phone, $email);
        if ($stmt->execute()) {
            $message = "Supplier added successfully! ID: " . $stmt->insert_id;
            $messageType = "success";
            $_POST = [];
        } else {
            $message = "Error adding supplier: " . $stmt->error;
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
    <h2>Add New Supplier</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" maxlength="150" value="<?php echo $_POST['name'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="contact_person">Contact Person</label>
            <input type="text" id="contact_person" name="contact_person" value="<?php echo $_POST['contact_person'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo $_POST['address'] ?? ''; ?></textarea>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo $_POST['phone'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
        </div>
        <button type="submit" class="btn btn-block">Add Supplier</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
