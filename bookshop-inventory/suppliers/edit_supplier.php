<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    die('Supplier ID missing');
}

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$supplier = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$supplier) {
    die('Supplier not found');
}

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
        $stmt = $conn->prepare("UPDATE suppliers SET name=?, contact_person=?, address=?, phone=?, email=? WHERE supplier_id=?");
        $stmt->bind_param('sssssi', $name, $contact, $address, $phone, $email, $id);
        if ($stmt->execute()) {
            $message = "Supplier updated successfully";
            $messageType = 'success';
            $supplier['name'] = $name;
            $supplier['contact_person'] = $contact;
            $supplier['address'] = $address;
            $supplier['phone'] = $phone;
            $supplier['email'] = $email;
        } else {
            $message = "Error updating supplier: " . $stmt->error;
            $messageType = 'error';
        }
        $stmt->close();
    } else {
        $message = implode("<br>", $errors);
        $messageType = 'error';
    }
}
?>
<div class="form-container">
    <h2>Edit Supplier</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" maxlength="150" value="<?php echo htmlspecialchars($supplier['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="contact_person">Contact Person</label>
            <input type="text" id="contact_person" name="contact_person" value="<?php echo htmlspecialchars($supplier['contact_person']); ?>">
        </div>
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($supplier['address']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($supplier['phone']); ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($supplier['email']); ?>">
        </div>
        <button type="submit" class="btn btn-block">Save Changes</button>
    </form>
</div>
<?php
closeDBConnection($conn);
include '../includes/footer.php';
?>
