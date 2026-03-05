<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $message = 'Invalid session';
    } else {
        $borrow_id = intval($_POST['borrow_id'] ?? 0);
        $fine = floatval($_POST['fine'] ?? 0);
        if (!$borrow_id) {
            $message = 'Invalid borrow record';
        } else {
            $stmt = $conn->prepare("SELECT book_id, customer_id, due_date FROM borrow_transactions WHERE borrow_id = ? AND status = 'borrowed'");
            $stmt->bind_param('i', $borrow_id);
            $stmt->execute();
            $stmt->bind_result($book_id, $customer_id, $due_date);
            if ($stmt->fetch()) {
                $stmt->close();
                // check if overdue and calculate fine if needed
                $status = (strtotime(date('Y-m-d')) > strtotime($due_date)) ? 'overdue' : 'returned';
                $stmt = $conn->prepare("UPDATE borrow_transactions SET return_date = NOW(), status = ?, fine = ? WHERE borrow_id = ?");
                $stmt->bind_param('sdi', $status, $fine, $borrow_id);
                $stmt->execute();
                $stmt->close();
                // return book to stock
                $stmt = $conn->prepare("UPDATE books SET quantity = quantity + 1 WHERE book_id = ?");
                $stmt->bind_param('i', $book_id);
                $stmt->execute();
                $stmt->close();
                $message = "Book returned successfully!";
            } else {
                $message = 'Borrow record not found or already returned';
                $stmt->close();
            }
        }
    }
}

// list borrowed books
$result = $conn->query("SELECT bt.borrow_id, c.full_name, b.title, bt.borrow_date, bt.due_date, bt.status FROM borrow_transactions bt LEFT JOIN customers c ON bt.customer_id = c.customer_id LEFT JOIN books b ON bt.book_id = b.book_id WHERE bt.status IN ('borrowed', 'overdue') ORDER BY bt.due_date ASC");
?>
<div class="form-container">
    <h2>Return Book</h2>
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
        <div class="form-group">
            <label for="borrow_id">Select Borrow Record *</label>
            <select id="borrow_id" name="borrow_id" required>
                <option value="">-- Select --</option>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($r = $result->fetch_assoc()): ?>
                        <option value="<?php echo $r['borrow_id']; ?>"><?php echo htmlspecialchars($r['full_name']); ?> - <?php echo htmlspecialchars($r['title']); ?> (Due: <?php echo $r['due_date']; ?>, Status: <?php echo $r['status']; ?>)</option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="fine">Fine Amount (if overdue)</label>
            <input type="number" id="fine" name="fine" min="0" step="0.01" value="0">
        </div>
        <button type="submit" class="btn btn-block">Return Book</button>
    </form>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
