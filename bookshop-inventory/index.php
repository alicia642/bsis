<?php
require_once 'config.php';
requireLibrarian();
include 'includes/header.php';

// Get statistics
$conn = getDBConnection();

$stats = [
    'books' => 0,
    'categories' => 0,
    'publishers' => 0,
    'users' => 0
];

$result = $conn->query("SELECT COUNT(*) as count FROM books");
if ($result) {
    $stats['books'] = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM categories");
if ($result) {
    $stats['categories'] = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM publishers");
if ($result) {
    $stats['publishers'] = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $stats['users'] = $result->fetch_assoc()['count'];
}

// fetch recent books
$recent = [];
$res2 = $conn->query("SELECT book_id, title, image FROM books ORDER BY date_added DESC LIMIT 5");
if ($res2) {
    while ($r = $res2->fetch_assoc()) {
        $recent[] = $r;
    }
}
closeDBConnection($conn);
?>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="icon"></div>
        <h2>Books</h2>
        <p>Total: <strong><?php echo $stats['books']; ?></strong></p>
        <a href="add_book.php">Add New Book</a>
    </div>
    
    <div class="dashboard-card">
        <div class="icon"></div>
        <h2>Categories</h2>
        <p>Total: <strong><?php echo $stats['categories']; ?></strong></p>
        <a href="add_category.php">Add New Category</a>
    </div>
    
    <div class="dashboard-card">
        <div class="icon"></div>
        <h2>Publishers</h2>
        <p>Total: <strong><?php echo $stats['publishers']; ?></strong></p>
        <a href="add_publisher.php">Add New Publisher</a>
    </div>
    
    <div class="dashboard-card">
        <div class="icon"></div>
        <h2>Users</h2>
        <p>Total: <strong><?php echo $stats['users']; ?></strong></p>
        <a href="add_user.php">Add New User</a>
    </div>
</div>

<?php if (!empty($recent)): ?>
    <h2>Recently Added Books</h2>
    <div class="book-cards">
        <?php foreach($recent as $row): ?>
            <div class="book-card">
                <?php if ($row['image']): ?>
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><a href="edit_book.php?id=<?php echo $row['book_id']; ?>">Edit</a></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
