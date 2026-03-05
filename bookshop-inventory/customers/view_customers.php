<?php
require_once '../config.php';
include '../includes/header.php';

$conn = getDBConnection();
?>
<div class="table-container">
    <h2>Members/Customers</h2>
    <?php
    $result = $conn->query("SELECT * FROM customers ORDER BY full_name");
    ?>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
            <tbody>
                <?php while ($r = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['email']); ?></td>
                        <td><?php echo htmlspecialchars($r['phone']); ?></td>
                        <td><span style="padding:4px 8px;border-radius:3px;background:<?php echo ($r['status'] === 'active') ? '#c8e6c9' : '#ffcccc'; ?>;color:#333"><?php echo htmlspecialchars($r['status']); ?></span></td>
                        <td><?php echo $r['created_at']; ?></td>
                        <td><a href="edit_customer.php?id=<?php echo $r['customer_id']; ?>">Edit</a> | <a href="view_customer_history.php?id=<?php echo $r['customer_id']; ?>">History</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No members/customers found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';
?>
