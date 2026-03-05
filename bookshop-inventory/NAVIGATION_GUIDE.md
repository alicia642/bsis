#  System Navigation & Feature Map

## User Roles & Access Matrix

| Feature | User | Staff | Librarian | Admin |
|---------|------|-------|-----------|-------|
| Browse Books |  |  |  |  |
| Record Sale |  |  |  |  |
| Borrow/Return |  |  |  |  |
| Manage Inventory |  |  |  |  |
| Manage Members |  |  |  |  |
| View Reports |  |  |  |  |
| Manage Users |  |  |  |  |
| View Audit Log |  |  |  |  |

---

## Main Navigation Menu (After Login)

### For Admin/Librarian Users:

** Dashboard**
- `index.php` - Summary of key metrics

** Book Management**
- `add_book.php` - Add new book
- `view_books.php` - Browse & search books
- `edit_book.php` - Edit book details (from view_books)
- `delete_book.php` - Delete book (from view_books)

** Inventory Setup**
- `add_category.php` - Add genre/category
- `view_categories.php` - Manage categories
- `edit_category.php` - Edit category (from view_categories)
- `delete_category.php` - Delete category (from view_categories)

** Publisher & Supplier**
- `add_publisher.php` - Add publisher
- `view_publishers.php` - Manage publishers
- `edit_publisher.php` - Edit publisher (from view_publishers)
- `delete_publisher.php` - Delete publisher (from view_publishers)
- `add_supplier.php` - Add supplier
- `view_suppliers.php` - Manage suppliers
- `edit_supplier.php` - Edit supplier (from view_suppliers)
- `delete_supplier.php` - Delete supplier (from view_suppliers)

** Sales Management**
- `add_sale.php` - Record new sale
- `view_sales.php` - View all sales
- `view_sale_detail.php` - See receipt (from view_sales)

** Member/Customer Management**
- `add_customer.php` - Add member
- `view_customers.php` - View members
- `edit_customer.php` - Edit member (from view_customers)
- `view_customer_history.php` - View member transactions (from view_customers)

** Library Operations**
- `add_borrow.php` - Borrow a book
- `return_book.php` - Return borrowed book

** Stock & Reports**
- `view_stock_history.php` - Stock audit trail
- `low_stock_alert.php` - Books below threshold
- `inventory_report.php` - Full inventory valuation
- `reports.php` - Sales/Library summary reports

** System**
- `view_users.php` - Manage users (Admin only)
- `add_user.php` - Create new user (Admin only)
- `edit_user.php` - Edit user (Admin only)
- `delete_user.php` - Remove user (Admin only)
- `activity_log.php` - Audit trail (Librarian+)
- `logout.php` - Sign out

---

## Common User Workflows

### Workflow 1: Add a New Book

1. **Login**  `login.php`
2. **Setup** (First time only):
   - Add Supplier  `add_supplier.php`
   - Add Category  `add_category.php`
   - Add Publisher  `add_publisher.php`
3. **Add Book**  `add_book.php`
   - Fill in all details
   - Select supplier/category/publisher
   - Initial stock logged automatically
4. **View**  `view_books.php` (see your new book)

---

### Workflow 2: Record a Sale (Bookshop)

1. **Login**
2. **Record Sale**  `add_sale.php`
   - Select book
   - Enter quantity
   - Submit (auto-deducts stock, logs transaction)
3. **View Receipt**  `view_sales.php`  click book  `view_sale_detail.php`
4. **Check Stock**  `view_books.php` (quantity updated)
5. **Monitor**  `low_stock_alert.php` (if qty < 5)

---

### Workflow 3: Manage Borrowing (Library)

1. **Login**
2. **First time - Add Member**  `add_customer.php`
3. **Record Borrow**  `add_borrow.php`
   - Select member
   - Select available book
   - Set due date
   - Submit (stock deducted)
4. **Check Status**  `view_customers.php`  click member  `view_customer_history.php`  mode=borrow
5. **Process Return**  `return_book.php`
   - Select borrowed record
   - Enter fine (if overdue)
   - Submit (stock restored, status updated)
6. **View History**  Stock and member history updated automatically

---

### Workflow 4: Generate Reports

1. **Login**
2. **For Sales Metrics**  `reports.php`
   - Select "Sales Report (Bookshop)"
   - Set date range
   - Optional: Filter by staff role
   - View daily/period totals
3. **For Library Metrics**  `reports.php`
   - Select "Borrow/Return Report (Library)"
   - Set date range
   - View borrowing activity and fines
4. **For Inventory**  `inventory_report.php`
   - See all books with valuations
   - Total stock worth
5. **For Low Stock**  `low_stock_alert.php`
   - Books below qty 5
   - Direct edit links for restock

---

### Workflow 5: Monitor Inventory Health

1. **Login**
2. **Quick Check**  `low_stock_alert.php`
   - Red items need immediate attention
3. **Edit Stock**  Click edit from alert  `edit_book.php`
   - Update quantity
   - Stock history automatically logs the change
4. **Audit Trail**  `view_stock_history.php`
   - See all stock movements
   - Who made changes, when, why
5. **Full Valuation**  `inventory_report.php`
   - Total inventory value
   - Per-item breakdown

---

### Workflow 6: Security & Access Control

1. **Admin Only**  `view_users.php`
   - Create staff accounts with appropriate roles
   - Set as "librarian", "staff", or "user"
2. **Self-Service**  `reset_request.php`
   - Forgot password?
   - Enter username/email
   - Click reset link from output
   - `reset_password.php?token=XXX` set new password
3. **Audit Compliance**  `activity_log.php`
   - Who logged in when
   - What actions were performed
   - From which IP address
   - Perfect for compliance audits

---

## Key URLs (Quick Reference)

| Feature | URL |
|---------|-----|
| **Login** | `/login.php` |
| **Forgot Password** | `/reset_request.php` |
| **Dashboard** | `/index.php` |
| **View Books** | `/view_books.php` |
| **Add Book** | `/add_book.php` |
| **New Sale** | `/add_sale.php` |
| **New Member** | `/add_customer.php` |
| **Borrow Book** | `/add_borrow.php` |
| **Return Book** | `/return_book.php` |
| **Members** | `/view_customers.php` |
| **Suppliers** | `/view_suppliers.php` |
| **Inventory Report** | `/inventory_report.php` |
| **Sales Report** | `/reports.php` |
| **Low Stock** | `/low_stock_alert.php` |
| **Activity Log** | `/activity_log.php` |
| **Logout** | `/logout.php` |

---

## Search & Filter Capabilities

### Book Search (view_books.php)
- **By Title**: "Harry Potter"
- **By Author**: "J.K. Rowling"
- **By ISBN**: "978-0-13-468599-1"
- **By Barcode**: "123456789"
- **By Category**: Filter dropdown
- **Combine**: Search + Category filter

### Stock History (view_stock_history.php)
- **By Book Title**: Search field
- Filters: reason (initial, sale, adjustment_in, adjustment_out)
- Shows reference ID (sale ID, borrow ID)

### Reports (reports.php)
- **By Date Range**: Start  End date
- **By Staff Role**: Admin, Librarian, Staff, User
- **By Mode**: Bookshop (sales) or Library (borrow/return)

### Members (view_customers.php)
- **All Active**: Default view
- **By Status**: Filter active/inactive
- **By Name**: Sort alphabetically

---

## Performance Tips

1. **Regular Backups**: `database.sql` contains schema; backup regularly
2. **Monitor Stock**: Check `low_stock_alert.php` weekly
3. **Review Audit Log**: Check `activity_log.php` monthly
4. **Archive Old Records**: For large systems, archive old sales/borrow data
5. **Supplier Updates**: Update `view_suppliers.php` when supplier details change

---

## Troubleshooting

### "Access Denied" Error
- Check your user role in `view_users.php`
- Admin features require admin role
- Contact administrator to upgrade role

### "Invalid Session" on Form Submission
- Page may have timed out
- Refresh page and resubmit
- Happens if CSRF token expired

### Stock Not Deducting
- Confirm sale was recorded successfully
- Check `view_stock_history.php` for audit trail
- Verify transaction completed (not rolled back)

### Password Reset Not Working
- Check email for reset link (development: links shown in page)
- Link expires after 1 hour
- Request new reset if expired

---

**All features are fully implemented and ready to use!**
