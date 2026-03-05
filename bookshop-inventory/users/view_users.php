<?php
require_once '../config.php';
requireLibrarian();
include '../includes/header.php';

$conn = getDBConnection();
$result = $conn->query("SELECT user_id, full_name, email, username, role, created_at FROM users ORDER BY full_name");
?>
<div class="table-container">
    <h2>Users</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Created</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo getRoleDisplayName($row['role']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td><a href="edit_user.php?id=<?php echo $row['user_id']; ?>">Edit</a> |
                            <a href="delete_user.php?id=<?php echo $row['user_id']; ?>" onclick="return confirm('Delete user?');">Delete</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>
<?php closeDBConnection($conn);
include '../includes/footer.php';

