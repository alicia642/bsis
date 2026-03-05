<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

$cat_id = intval($_GET['id'] ?? 0);
if (!$cat_id) die('Category ID missing');

$stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
$stmt->bind_param("i", $cat_id);
$stmt->execute();
$cat = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cat) die('Category not found');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $errors = [];
    if (empty($name)) $errors[] = "Name required";
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE category_id=?");
        $stmt->bind_param("ssi", $name, $description, $cat_id);
        if ($stmt->execute()) {
            $message = "Category updated";
            $messageType = "success";
            $cat['name']=$name; $cat['description']=$description;
        } else {
            $message = "Error: " . $stmt->error;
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
    <h2>Edit Category</h2>
    <?php if ($message): ?><div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div><?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($cat['description']); ?></textarea>
        </div>
        <button class="btn btn-block" type="submit">Save</button>
    </form>
</div>
<?php closeDBConnection($conn); include '../includes/footer.php';

