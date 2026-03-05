<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';
$messageType = '';

// fetch books
$booksRes = $conn->query("SELECT book_id, title, quantity FROM books ORDER BY title");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $book_id = intval($_POST['book_id'] ?? 0);
        $qty = intval($_POST['quantity'] ?? 0);
        if (!$book_id || $qty <= 0) {
            $message = 'Please select a book and enter a valid quantity';
        } else {
            // check stock
            $stmt = $conn->prepare("SELECT quantity, price FROM books WHERE book_id = ?");
            $stmt->bind_param('i', $book_id);
            $stmt->execute();
            $stmt->bind_result($stock, $price);
            if ($stmt->fetch()) {
                if ($stock < $qty) {
                    $message = 'Not enough stock';
                    $stmt->close();
                } else {
                    // create sale record
                    $stmt->close();
                    $conn->begin_transaction();
                    try {
                        $stmt2 = $conn->prepare("INSERT INTO sales (sales_date, user_id) VALUES (NOW(), ?)");
                        $uid = $_SESSION['user_id'];
                        $stmt2->bind_param('i', $uid);
                        $stmt2->execute();
                        $sale_id = $stmt2->insert_id;
                        $stmt2->close();
                        $stmt3 = $conn->prepare("INSERT INTO sales_items (sale_id, book_id, quantity) VALUES (?, ?, ?)");
                        $stmt3->bind_param('iii', $sale_id, $book_id, $qty);
                        $stmt3->execute();
                        $stmt3->close();
                        // deduct stock
                        $newStock = $stock - $qty;
                        $stmt4 = $conn->prepare("UPDATE books SET quantity = ? WHERE book_id = ?");
                        $stmt4->bind_param('ii', $newStock, $book_id);
                        $stmt4->execute();
                        $stmt4->close();
                        // log history
                        $change_qty = -$qty; // Store negated quantity in a variable for bind_param
                        $stmt5 = $conn->prepare("INSERT INTO stock_history (book_id, change_qty, reason, reference_id) VALUES (?, ?, 'sale', ?)");
                        $stmt5->bind_param('iii', $book_id, $change_qty, $sale_id);
                        $stmt5->execute();
                        $stmt5->close();
                        $conn->commit();
                        $message = "Sale recorded successfully. Sale ID: $sale_id";
                        $messageType = 'success';
                    } catch (Exception $e) {
                        $conn->rollback();
                        $message = 'Transaction failed: ' . $e->getMessage();
                        $messageType = 'error';
                    }
                }
            } else {
                $message = 'Book not found';
            }
        }
    }
}
?>
<div class="form-container">
    <h2>Record Sale</h2>
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="book_id">Book *</label>
            <select id="book_id" name="book_id" required>
                <option value="">-- select book --</option>
                <?php $booksRes->data_seek(0); while ($b = $booksRes->fetch_assoc()): ?>
                    <option value="<?php echo $b['book_id']; ?>"><?php echo htmlspecialchars($b['title']); ?> (stock: <?php echo $b['quantity']; ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity *</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" required>
        </div>
        <button type="submit" class="btn btn-block">Record Sale</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
