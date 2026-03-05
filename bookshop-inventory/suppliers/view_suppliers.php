<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$result = $conn->query("SELECT * FROM suppliers ORDER BY name");
?>
<div class="table-container">
    <h2>Suppliers</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr><th>Name</th><th>Contact Person</th><th>Phone</th><th>Email</th><?php if(isLibrarian()): ?><th>Action</th><?php endif; ?></tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['contact_person']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <?php if(isLibrarian()): ?>
                        <td><a href="edit_supplier.php?id=<?php echo $row['supplier_id']; ?>">Edit</a> |
                            <a href="delete_supplier.php?id=<?php echo $row['supplier_id']; ?>" onclick="return confirm('Delete supplier?');">Delete</a></td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No suppliers found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
