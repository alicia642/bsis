<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// Get categories, publishers, suppliers for dropdowns
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
$publishers = $conn->query("SELECT * FROM publishers ORDER BY name");
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    
    // Validate inputs
    $title = sanitizeInput($_POST['title'] ?? '');
    $author = sanitizeInput($_POST['author'] ?? '');
    $isbn = sanitizeInput($_POST['isbn'] ?? '');
    $barcode = sanitizeInput($_POST['barcode'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $price = sanitizeInput($_POST['price'] ?? '');
    $quantity = sanitizeInput($_POST['quantity'] ?? '');
    $category_id = sanitizeInput($_POST['category_id'] ?? '');
    $publisher_id = sanitizeInput($_POST['publisher_id'] ?? '');
    $supplier_id = sanitizeInput($_POST['supplier_id'] ?? '');
    
    // Validation
    if (empty($title)) {
        $errors[] = "Title is required";
    }
    if (empty($author)) {
        $errors[] = "Author is required";
    }
    if (empty($price) || !is_numeric($price) || $price < 0) {
        $errors[] = "Valid price is required";
    }
    if (empty($quantity) || !is_numeric($quantity) || $quantity < 0) {
        $errors[] = "Valid quantity is required";
    }
    if (empty($category_id)) {
        $errors[] = "Category is required";
    }
    if (empty($publisher_id)) {
        $errors[] = "Publisher is required";
    }
    
    // handle image upload
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $uploads_dir = __DIR__ . '/../uploads'; // Store in root uploads directory
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0755, true);
            }
            $filename = time() . '_' . basename($_FILES['image']['name']);
            $target = $uploads_dir . '/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'uploads/' . $filename; // Path relative to root
            }
        }
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, barcode, description, image, price, quantity, category_id, publisher_id, supplier_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssdiiii", $title, $author, $isbn, $barcode, $description, $image_path, $price, $quantity, $category_id, $publisher_id, $supplier_id);
        
        if ($stmt->execute()) {
            // Get the inserted book ID from the connection (not from the statement)
            $book_id = $conn->insert_id;
            $message = "Book added successfully! Book ID: " . $book_id;
            $messageType = "success";

            // log initial stock if any
            if ($quantity > 0) {
                $logStmt = $conn->prepare("INSERT INTO stock_history (book_id, change_qty, reason) VALUES (?, ?, 'initial')");
                if ($logStmt) {
                    $logStmt->bind_param('ii', $book_id, $quantity);
                    $logStmt->execute();
                    $logStmt->close();
                }
            }

            // Clear form
            $_POST = [];
        } else {
            $message = "Error adding book: " . $stmt->error;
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
    <h2>Add New Book</h2>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="<?php echo $_POST['title'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" id="author" name="author" value="<?php echo $_POST['author'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo $_POST['isbn'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="barcode">Barcode</label>
            <input type="text" id="barcode" name="barcode" value="<?php echo $_POST['barcode'] ?? ''; ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo $_POST['description'] ?? ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="image">Book Image</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        
        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $_POST['price'] ?? ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" id="quantity" name="quantity" min="0" value="<?php echo $_POST['quantity'] ?? '0'; ?>" required>
        </div>
        <div class="form-group">
            <label for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id">
                <option value="">-- Select Supplier --</option>
                <?php if (isset($suppliers)): while ($row = $suppliers->fetch_assoc()): ?>
                    <option value="<?php echo $row['supplier_id']; ?>" <?php echo (isset($_POST['supplier_id']) && $_POST['supplier_id'] == $row['supplier_id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                <?php endwhile; endif; ?>
            </select>
        </div>        
        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php while ($row = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $row['category_id']; ?>" 
                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $row['category_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="publisher_id">Publisher *</label>
            <select id="publisher_id" name="publisher_id" required>
                <option value="">-- Select Publisher --</option>
                <?php while ($row = $publishers->fetch_assoc()): ?>
                    <option value="<?php echo $row['publisher_id']; ?>" 
                        <?php echo (isset($_POST['publisher_id']) && $_POST['publisher_id'] == $row['publisher_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-block">Add Book</button>
    </form>
</div>

<?php
closeDBConnection($conn);
include '../includes/footer.php';
?>

