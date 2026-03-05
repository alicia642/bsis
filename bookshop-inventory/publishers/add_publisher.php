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
    $name = sanitizeInput($_POST['name'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $contact_number = sanitizeInput($_POST['contact_number'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors[] = "Publisher name is required";
    }
    
    if (strlen($name) > 100) {
        $errors[] = "Publisher name must not exceed 100 characters";
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO publishers (name, address, contact_number) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $address, $contact_number);
        
        if ($stmt->execute()) {
            $message = "Publisher added successfully!";
            $messageType = "success";
            
            // Clear form
            $_POST = [];
        } else {
            $message = "Error adding publisher: " . $stmt->error;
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
    <h2>Add New Publisher</h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Publisher Name *</label>
            <input type="text" id="name" name="name" maxlength="100" value="<?php echo $_POST['name'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address" maxlength="255" value="<?php echo $_POST['address'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="contact_number">Contact Number</label>
            <input type="text" id="contact_number" name="contact_number" maxlength="50" value="<?php echo $_POST['contact_number'] ?? ''; ?>">
        </div>
        
        <button type="submit" class="btn btn-block">Add Publisher</button>
    </form>
</div>

<?php
closeDBConnection($conn);
include '../includes/footer.php';
?>

