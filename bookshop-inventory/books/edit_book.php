<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// fetch categories and publishers
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
$publishers = $conn->query("SELECT * FROM publishers ORDER BY name");
$suppliers = $conn->query("SELECT * FROM suppliers ORDER BY name");

// get book id
$book_id = intval($_GET['id'] ?? 0);
if (!$book_id) {
    die('Book ID missing');
}

// load existing data
$stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$book) {
    die('Book not found');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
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

    if (empty($title)) { $errors[] = "Title is required"; }
    if (empty($author)) { $errors[] = "Author is required"; }

    // image upload optional
    $image_path = $book['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $uploads_dir = __DIR__ . '/uploads';
            if (!is_dir($uploads_dir)) { mkdir($uploads_dir,0755,true); }
            $filename = time() . '_' . basename($_FILES['image']['name']);
            $target = $uploads_dir . '/' . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'uploads/' . $filename;
            }
        }
    }

    if (empty($errors)) {
        $oldQty = (int)$book['quantity'];
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, isbn=?, barcode=?, description=?, image=?, price=?, quantity=?, category_id=?, publisher_id=?, supplier_id=? WHERE book_id=?");
        $stmt->bind_param("ssssssdiiiii", $title, $author, $isbn, $barcode, $description, $image_path, $price, $quantity, $category_id, $publisher_id, $supplier_id, $book_id);
        if ($stmt->execute()) {
            $message = "Book updated successfully";
            $messageType = "success";
            // log stock change
            $diff = $quantity - $oldQty;
            if ($diff !== 0) {
                $reason = $diff > 0 ? 'adjustment_in' : 'adjustment_out';
                $logStmt = $conn->prepare("INSERT INTO stock_history (book_id, change_qty, reason, reference_id) VALUES (?,?,?,?)");
                if ($logStmt) {
                    $logStmt->bind_param('iisi', $book_id, $diff, $reason, $book_id);
                    $logStmt->execute();
                    $logStmt->close();
                }
            }
            // reload book data
            $book['title']=$title; $book['author']=$author; $book['description']=$description;
            $book['image']=$image_path; $book['price']=$price; $book['quantity']=$quantity;
            $book['category_id']=$category_id; $book['publisher_id']=$publisher_id; $book['supplier_id']=$supplier_id;
        } else {
            $message = "Error updating book: " . $stmt->error;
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
    <h2>Edit Book</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="title">Title *</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="author">Author *</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
        </div>
        <div class="form-group">
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="barcode">Barcode</label>
            <input type="text" id="barcode" name="barcode" value="<?php echo htmlspecialchars($book['barcode'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($book['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Book Image</label>
            <?php if ($book['image']): ?>
                <div><img src="<?php echo htmlspecialchars('../' . $book['image']); ?>" alt="cover" style="max-width:100px;"></div>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div class="form-group">
            <label for="price">Price *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($book['price']); ?>" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" id="quantity" name="quantity" min="0" value="<?php echo htmlspecialchars($book['quantity']); ?>" required>
        </div>
        <div class="form-group">
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php $categories->data_seek(0); while ($row = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $row['category_id']; ?>" <?php if($row['category_id']==$book['category_id']) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="publisher_id">Publisher *</label>
            <select id="publisher_id" name="publisher_id" required>
                <option value="">-- Select Publisher --</option>
                <?php $publishers->data_seek(0); while ($row = $publishers->fetch_assoc()): ?>
                    <option value="<?php echo $row['publisher_id']; ?>" <?php if($row['publisher_id']==$book['publisher_id']) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="supplier_id">Supplier</label>
            <select id="supplier_id" name="supplier_id">
                <option value="">-- Select Supplier --</option>
                <?php $suppliers->data_seek(0); while ($row = $suppliers->fetch_assoc()): ?>
                    <option value="<?php echo $row['supplier_id']; ?>" <?php if($row['supplier_id']==($book['supplier_id'] ?? '')) echo 'selected'; ?>><?php echo htmlspecialchars($row['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>        <button type="submit" class="btn btn-block">Save Changes</button>
    </form>
</div>

<?php closeDBConnection($conn);
include '../includes/footer.php';

