<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$result = $conn->query("SELECT * FROM categories ORDER BY name");
?>
<div class="table-container">
    <h2>Categories</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr><th>Name</th><th>Description</th><?php if(isLibrarian()): ?><th>Action</th><?php endif; ?></tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <?php if(isLibrarian()): ?>
                        <td><a href="edit_category.php?id=<?php echo $row['category_id']; ?>">Edit</a> |
                            <a href="delete_category.php?id=<?php echo $row['category_id']; ?>" onclick="return confirm('Delete category?');">Delete</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No categories found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';

