<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookshop Inventory System</title>
    <link rel="icon" href="data:image/x-icon;base64,AAABAAEAEBAQAAEABACoDAAARgAAACAgAAABACAAqAgAAE4DAAAoAAAAEAAAACAAAAABACAAAAAAAIAIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAD//wAA//8AAP7/AAD+fwAA//8AAP//AAD//wAA//8AAP//AAD//wAA//8AAP//AAD//wAA//8AAP7/AAD+fwAA//8AAP//AAA=" rel="icon" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <button class="menu-toggle" id="sidebarToggle">&#9776;</button>
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">&#127755;</button>
            <h1> Bookshop Inventory System</h1>
            <aside class="sidebar" id="sidebar">
                <ul class="main-nav">
                    <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                        <?php if(isLibrarian()): ?>
                            <li><a href="../index.php">Dashboard</a></li>
                            <li><a href="../books/add_book.php">Add Book</a></li>
                            <li><a href="../categories/add_category.php">Add Category</a></li>
                            <li><a href="../publishers/add_publisher.php">Add Publisher</a></li>
                            <li><a href="../suppliers/add_supplier.php">Add Supplier</a></li>
                            <li><a href="../users/add_user.php">Add User</a></li>
                            <li><a href="../categories/view_categories.php">View Categories</a></li>
                            <li><a href="../publishers/view_publishers.php">View Publishers</a></li>
                            <li><a href="../suppliers/view_suppliers.php">View Suppliers</a></li>
                            <li><a href="../sales/add_sale.php">Add Sale</a></li>
                            <li><a href="../sales/view_sales.php">View Sales</a></li>
                            <li><a href="../customers/add_customer.php">Add Member</a></li>
                            <li><a href="../customers/view_customers.php">View Members</a></li>
                            <li><a href="../borrowing/add_borrow.php">Borrow Book</a></li>
                            <li><a href="../borrowing/return_book.php">Return Book</a></li>
                            <li><a href="../inventory/view_stock_history.php">Stock History</a></li>
                            <li><a href="../inventory/low_stock_alert.php">Low Stock Alert</a></li>
                            <li><a href="../reports/reports.php">Reports</a></li>
                            <li><a href="../reports/inventory_report.php">Inventory Report</a></li>
                            <li><a href="../security/activity_log.php">Activity Log</a></li>
                            <li><a href="../users/view_users.php">View Users</a></li>
                        <?php endif; ?>
                        <li><a href="../books/view_books.php">View Books</a></li>
                        <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username'] ?? '') . ' - ' . (function_exists('getRoleDisplayName') ? getRoleDisplayName() : ''); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="../login.php">Login</a></li>
                        <li><a href="../books/view_books.php">View Books</a></li>
                    <?php endif; ?>
                </ul>
            </aside>
        </div>
    </header>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        });
        // Close sidebar when a link is clicked on mobile
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('active');
                }
            });
        });

        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;

        // Load saved theme preference on page load
        window.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                body.classList.add('dark-mode');
            }
        });

        // Toggle dark mode on button click
        themeToggle.addEventListener('click', function() {
            body.classList.toggle('dark-mode');
            const currentTheme = body.classList.contains('dark-mode') ? 'dark' : 'light';
            localStorage.setItem('theme', currentTheme);
        });
    </script>
    <main class="container">

