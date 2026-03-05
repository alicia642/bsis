<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$result = $conn->query("SELECT * FROM publishers ORDER BY name");
?>
<div class="table-container">
    <h2>Publishers</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr><th>Name</th><th>Address</th><th>Contact</th><?php if(isLibrarian()): ?><th>Action</th><?php endif; ?></tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['address']); ?></td>
                        <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                        <?php if(isLibrarian()): ?>
                        <td><a href="edit_publisher.php?id=<?php echo $row['publisher_id']; ?>">Edit</a> |
                            <a href="delete_publisher.php?id=<?php echo $row['publisher_id']; ?>" onclick="return confirm('Delete publisher?');">Delete</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No publishers found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';

