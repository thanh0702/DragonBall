# Implement RBAC for Unified Admin Interface

## Tasks
- [x] Create migration to add 'role' column to users table (skipped, edited directly)
- [x] Update User model to include role field and methods
- [x] Create StaffMiddleware to allow admin or employee access
- [x] Update routes to use StaffMiddleware for admin routes and add sales routes
- [x] Merge EmployeeController sales logic into AdminController
- [x] Update admin/layout.blade.php to conditionally show menus based on role
- [x] Remove resources/views/employee/ directory
- [x] Remove QrCode related code
- [x] Remove ReceiptQr related code
- [x] Add jQuery to admin layout
- [x] Remove QR Codes menu from layout
- [ ] Update existing users to have role field set (admin or employee)
- [ ] Test admin dashboard and employee sales page
