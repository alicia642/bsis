<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();

// prepare filters
$filterSql = [];
$params = [];

$q = sanitizeInput($_GET['q'] ?? '');
$filterCat = intval($_GET['category_id'] ?? 0);
$filterPub = intval($_GET['publisher_id'] ?? 0);
$filterAuthor = sanitizeInput($_GET['author'] ?? '');
if ($q !== '') {
    $filterSql[] = "(b.title LIKE ? OR b.author LIKE ? OR b.description LIKE ? OR b.isbn LIKE ? OR b.barcode LIKE ? )";
    $wild = "%$q%";
    $params[] = $wild; $params[] = $wild; $params[] = $wild; $params[] = $wild; $params[] = $wild;
}
if ($filterCat) {
    $filterSql[] = "b.category_id = ?";
    $params[] = $filterCat;
}

if ($filterPub) {
    $filterSql[] = "b.publisher_id = ?";
    $params[] = $filterPub;
}

if ($filterAuthor !== '') {
    $filterSql[] = "b.author = ?";
    $params[] = $filterAuthor;
}

$sql = "SELECT b.book_id, b.title, b.author, b.isbn, b.barcode, b.price, b.quantity,
          b.image, b.description, b.date_added, b.category_id, b.publisher_id,
          c.name AS category_name,
          p.name AS publisher_name,
          s.name AS supplier_name
          FROM books b
          LEFT JOIN categories c ON b.category_id = c.category_id
          LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
          LEFT JOIN suppliers s ON b.supplier_id = s.supplier_id";
if ($filterSql) {
    $sql .= " WHERE " . implode(" AND ", $filterSql);
}
$sql .= " ORDER BY b.book_id DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    // build types string
    $types = '';
    foreach ($params as $_) {
        $types .= is_int($_) ? 'i' : 's';
    }
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// fetch category list for filter dropdown
$catRes = $conn->query("SELECT category_id, name FROM categories ORDER BY name");
?>

<div class="table-container">
    <h2>All Books</h2>
    <form method="GET" action="" class="filter-form">
        <input type="text" name="q" placeholder="Search..." value="<?php echo htmlspecialchars($q ?? ''); ?>">
        <select name="category_id">
            <option value="">All Categories</option>
            <?php while($cr = $catRes->fetch_assoc()): ?>
                <option value="<?php echo $cr['category_id']; ?>" <?php echo (($filterCat ?? 0) == $cr['category_id'])?'selected':''; ?>><?php echo htmlspecialchars($cr['name']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
    </form>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="book-cards">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="book-card">
                    <?php if ($row['image']): ?>
                        <img src="<?php echo htmlspecialchars('../' . $row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <?php endif; ?>
                    <h3><a href="book_detail.php?id=<?php echo $row['book_id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h3>
                    <p><strong>Author:</strong> <a href="?author=<?php echo urlencode($row['author']); ?>"><?php echo htmlspecialchars($row['author']); ?></a></p>
                    <?php if (!empty($row['isbn'])): ?><p><strong>ISBN:</strong> <?php echo htmlspecialchars($row['isbn']); ?></p><?php endif; ?>
                    <?php if (!empty($row['barcode'])): ?><p><strong>Barcode:</strong> <?php echo htmlspecialchars($row['barcode']); ?></p><?php endif; ?>
                    <p><strong>Category:</strong> <?php if(!empty($row['category_id'])): ?><a href="?category_id=<?php echo $row['category_id']; ?>"><?php echo htmlspecialchars($row['category_name']); ?></a><?php else: echo htmlspecialchars($row['category_name']); endif; ?></p>
                    <p><strong>Publisher:</strong> <?php if(!empty($row['publisher_id'])): ?><a href="?publisher_id=<?php echo $row['publisher_id']; ?>"><?php echo htmlspecialchars($row['publisher_name']); ?></a><?php else: echo htmlspecialchars($row['publisher_name']); endif; ?></p>
                    <?php if (!empty($row['supplier_name'])): ?><p><strong>Supplier:</strong> <?php echo htmlspecialchars($row['supplier_name']); ?></p><?php endif; ?>
                    <p><strong>Date Added:</strong> <?php echo htmlspecialchars($row['date_added']); ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($row['price'], 2); ?></p>
                    <p><strong>Qty:</strong> <span<?php if($row['quantity'] < 5) echo ' style="color:red;font-weight:bold;"'; ?>><?php echo $row['quantity']; ?></span></p>
                    <?php if(isLibrarian()): ?>
                        <p><a href="edit_book.php?id=<?php echo $row['book_id']; ?>">Edit</a> |
                        <a href="delete_book.php?id=<?php echo $row['book_id']; ?>" onclick="return confirm('Are you sure?');">Delete</a></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="message warning">
            No books found in the inventory. <a href="add_book.php">Add your first book</a>
        </div>
    <?php endif; ?>
</div>

<?php
closeDBConnection($conn);
include '../includes/footer.php';
?>

