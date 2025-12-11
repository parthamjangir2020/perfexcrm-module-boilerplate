---
description: How to create a new Perfex CRM module using the boilerplate
---

# Create New Perfex CRM Module Workflow

## Prerequisites
- PHP 8.1+ installed
- Access to Perfex CRM installation (for testing)

## Steps

### Step 1: Generate Module Structure
// turbo
```bash
cd g:/google-antigravity-projects/perfexcrm-module-boilerpate
php generator/create_module.php --name="MODULE_NAME" --author="Your Name" --description="Module description"
```

### Step 2: Customize Database Tables
Edit `modules/MODULE_NAME/install.php` to add your specific database tables and fields.

### Step 3: Update Language Strings
Edit `modules/MODULE_NAME/language/english/MODULE_NAME_lang.php` with all required translations.

### Step 4: Implement Controller Methods
Add your business logic to `modules/MODULE_NAME/controllers/MODULE_NAME.php`.

### Step 5: Create Model Methods
Add database operations to `modules/MODULE_NAME/models/MODULE_NAME_model.php`.

### Step 6: Design Admin Views
Update views in `modules/MODULE_NAME/views/admin/`:
- `dashboard.php` - Main dashboard
- `list.php` - Items listing with DataTables
- `form.php` - Create/Edit form
- `settings.php` - Module settings

### Step 7: Add Custom Styling
Edit `modules/MODULE_NAME/assets/css/MODULE_NAME.css`.

### Step 8: Add JavaScript Logic
Edit `modules/MODULE_NAME/assets/js/MODULE_NAME.js`.

### Step 9: Test Module
Copy the module folder to your Perfex CRM `/modules/` directory and activate it.

### Step 10: Package for Distribution
Create a ZIP file of the module folder for distribution.
