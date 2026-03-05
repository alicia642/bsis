<?php
require_once '../config.php';
// both users and librarians can view
include '../includes/header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) die('Book ID missing');
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT b.*, c.name AS category_name, p.name AS publisher_name FROM books b
    LEFT JOIN categories c ON b.category_id=c.category_id
    LEFT JOIN publishers p ON b.publisher_id=p.publisher_id
    WHERE book_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$book) die('Book not found');

?>
<div class="book-detail">
    <?php if ($book['image']): ?>
        <img src="<?php echo htmlspecialchars('../' . $book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" style="max-width:200px;float:left;margin-right:1rem;">
    <?php endif; ?>
    <h2><?php echo htmlspecialchars($book['title']); ?></h2>
    <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
    <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category_name']); ?></p>
    <p><strong>Publisher:</strong> <?php echo htmlspecialchars($book['publisher_name']); ?></p>
    <p><strong>Date Added:</strong> <?php echo htmlspecialchars($book['date_added']); ?></p>
    <p><strong>Price:</strong> $<?php echo number_format($book['price'],2); ?></p>
    <p><strong>Quantity:</strong> <?php echo $book['quantity']; ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
    <?php if(isLibrarian()): ?>
        <p><a href="edit_book.php?id=<?php echo $book['book_id']; ?>">Edit</a> | 
           <a href="delete_book.php?id=<?php echo $book['book_id']; ?>" onclick="return confirm('Are you sure?');">Delete</a></p>
    <?php endif; ?>
    <div style="clear:both;"></div>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';

