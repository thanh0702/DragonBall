# Implement RBAC for Unified Admin Interface

## Tasks
- [x] Create migration to add 'role' column to users table (skipped, edited directly)
- [x] Update User model to include role field and methods
- [x] Create StaffMiddleware to allow admin or employee access
- [x] Update routes to use StaffMiddleware for admin routes and add sales routes
- [x] Merge EmployeeController sales logic into AdminController
- [x] Update admin/layout.blade.php to conditionally show menus based on role
- [x] Remove resources/views/employee/ directory
- [ ] Run migration and update existing users' roles
- [ ] Test menu visibility and access for admin and employee roles
