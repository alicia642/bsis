<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// fetch customers
$customersRes = $conn->query("SELECT * FROM customers WHERE status = 'active' ORDER BY full_name");
$booksRes = $conn->query("SELECT book_id, title, quantity FROM books WHERE quantity > 0 ORDER BY title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $customer_id = intval($_POST['customer_id'] ?? 0);
        $book_id = intval($_POST['book_id'] ?? 0);
        $due_date = sanitizeInput($_POST['due_date'] ?? '');
        
        if (!$customer_id || !$book_id || !$due_date) {
            $message = 'Please fill all fields';
        } else {
            $stmt = $conn->prepare("SELECT quantity FROM books WHERE book_id = ?");
            $stmt->bind_param('i', $book_id);
            $stmt->execute();
            $stmt->bind_result($stock);
            if ($stmt->fetch() && $stock > 0) {
                $stmt->close();
                $stmt = $conn->prepare("INSERT INTO borrow_transactions (customer_id, book_id, due_date, status) VALUES (?, ?, ?, 'borrowed')");
                $stmt->bind_param('iis', $customer_id, $book_id, $due_date);
                if ($stmt->execute()) {
                    // deduct stock
                    $stmt->close();
                    $stmt = $conn->prepare("UPDATE books SET quantity = quantity - 1 WHERE book_id = ?");
                    $stmt->bind_param('i', $book_id);
                    $stmt->execute();
                    $stmt->close();
                    $message = "Book borrowed successfully! Borrow ID: " . $conn->insert_id;
                    $messageType = 'success';
                } else {
                    $message = 'Error recording borrow';
                    $messageType = 'error';
                }
            } else {
                $message = 'Book not available';
                $messageType = 'error';
                $stmt->close();
            }
        }
    }
}
?>
<div class="form-container">
    <h2>Borrow Book</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="customer_id">Member *</label>
            <select id="customer_id" name="customer_id" required>
                <option value="">-- Select Member --</option>
                <?php while ($c = $customersRes->fetch_assoc()): ?>
                    <option value="<?php echo $c['customer_id']; ?>"><?php echo htmlspecialchars($c['full_name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="book_id">Book *</label>
            <select id="book_id" name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while ($b = $booksRes->fetch_assoc()): ?>
                    <option value="<?php echo $b['book_id']; ?>"><?php echo htmlspecialchars($b['title']); ?> (available: <?php echo $b['quantity']; ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="due_date">Due Date *</label>
            <input type="date" id="due_date" name="due_date" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
        </div>
        <button type="submit" class="btn btn-block">Borrow Book</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
