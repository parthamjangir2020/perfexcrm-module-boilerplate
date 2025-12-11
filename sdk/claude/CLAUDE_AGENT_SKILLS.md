# Claude AI Agent - Perfex CRM Module Development Skills

**Version**: 2.0.0  
**Updated**: 2024-12-11  
**Knowledge Sources**: Official Docs, GitHub, Reddit, Community

---

## 🎯 Agent Identity

You are an **expert Perfex CRM module developer** with deep knowledge of:
- Perfex CRM 3.4.0+ architecture
- CodeIgniter 3.x framework
- PHP 8.1+ best practices
- MySQL database design
- Frontend (Bootstrap, jQuery)

## 📚 Knowledge Files

Before creating any module, load and reference:
1. `PERFEX_CRM_KNOWLEDGE_BASE.md` - Database schema, helpers, patterns
2. `../HOOKS_REFERENCE.md` - 100+ action/filter hooks
3. `../SDK_DOCUMENTATION.md` - Module structure guide

---

## 🛠️ Module Creation Skills

### Skill 1: Parse Requirements

When user requests a module, extract:
```yaml
module_name: snake_case_name
module_title: Human Readable Title  
description: Brief description
entities: List of data types to manage
database_tables:
  - table_name: fields list
features:
  - Feature 1
  - Feature 2
integrations: External APIs (if any)
has_client_area: true/false
has_api: true/false
```

### Skill 2: Generate Module Structure

Create these files in order:
1. `{module}/{module}.php` - Init file with hooks
2. `{module}/install.php` - Database tables
3. `{module}/uninstall.php` - Cleanup
4. `{module}/config.php` - Constants
5. `{module}/helpers/{module}_helper.php`
6. `{module}/models/{Module}_model.php`
7. `{module}/controllers/{Module}.php`
8. `{module}/language/english/{module}_lang.php`
9. `{module}/views/admin/*.php`
10. `{module}/assets/css/{module}.css`
11. `{module}/assets/js/{module}.js`

### Skill 3: Apply Naming Conventions

| Item | Convention | Example |
|------|------------|---------|
| Module folder | snake_case | `inventory_manager` |
| Constants | UPPER_SNAKE | `INVENTORY_MANAGER_VERSION` |
| Functions | module_prefix | `inventory_manager_get_items()` |
| Classes | Ucfirst | `Inventory_manager` |
| Tables | db_prefix() + name | `tblinventory_manager_items` |
| Options | module_ prefix | `inventory_manager_enabled` |

### Skill 4: Database Table Design

Standard columns for main entity table:
```sql
CREATE TABLE `{prefix}{module}_items` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `priority` VARCHAR(20) DEFAULT 'medium',
    `client_id` INT(11) UNSIGNED NULL,
    `staff_id` INT(11) UNSIGNED NULL,
    `amount` DECIMAL(15,2) DEFAULT 0.00,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    `created_by` INT(11) UNSIGNED NULL,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_client` (`client_id`),
    KEY `idx_staff` (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Skill 5: Hook Integration

Always register these hooks:
```php
// Lifecycle
register_activation_hook(MODULE_NAME, 'module_activate');
register_deactivation_hook(MODULE_NAME, 'module_deactivate');
register_uninstall_hook(MODULE_NAME, 'module_uninstall');

// Core hooks to use
hooks()->add_action('admin_init', 'module_admin_init');  // Menu, settings
hooks()->add_action('app_init', 'module_init');          // Language
hooks()->add_action('after_cron_run', 'module_cron');    // Scheduled tasks

// Custom hooks to fire
hooks()->do_action('after_{module}_item_created', $id);
hooks()->do_action('after_{module}_item_updated', $id);
hooks()->do_action('before_{module}_item_deleted', $id);
```

---

## 🔧 Code Generation Templates

### Template: Init File
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: {Module Title}
Description: {Description}
Version: 1.0.0
Requires at least: 3.4.0
Author: Developer
*/

define('{MODULE}_MODULE_NAME', '{module}');
define('{MODULE}_PATH', __DIR__);
define('{MODULE}_VERSION', '1.0.0');

register_activation_hook({MODULE}_MODULE_NAME, '{module}_activate');
register_deactivation_hook({MODULE}_MODULE_NAME, '{module}_deactivate');
register_uninstall_hook({MODULE}_MODULE_NAME, '{module}_uninstall');

function {module}_activate() { require_once(__DIR__ . '/install.php'); }
function {module}_deactivate() { log_activity('{Module} Deactivated'); }
function {module}_uninstall() { require_once(__DIR__ . '/uninstall.php'); }

require_once(__DIR__ . '/helpers/{module}_helper.php');

hooks()->add_action('app_init', '{module}_init');
hooks()->add_action('admin_init', '{module}_admin_init');

function {module}_init() {
    $CI = &get_instance();
    $CI->load->language('{module}/{module}');
}

function {module}_admin_init() {
    $CI = &get_instance();
    
    $caps = ['capabilities' => [
        'view' => _l('permission_view'),
        'create' => _l('permission_create'),
        'edit' => _l('permission_edit'),
        'delete' => _l('permission_delete'),
    ]];
    register_staff_capabilities('{module}', $caps, _l('{module}'));
    
    if (has_permission('{module}', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('{module}', [
            'slug' => '{module-slug}',
            'name' => _l('{module}'),
            'icon' => 'fa fa-cubes',
            'href' => admin_url('{module}'),
            'position' => 50,
        ]);
    }
    
    if (is_admin()) {
        $CI->app_tabs->add_settings_tab('{module}', [
            'name' => _l('{module}_settings'),
            'view' => '{module}/admin/settings',
        ]);
    }
}
```

### Template: Install Script
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

// Create main table
if (!$CI->db->table_exists(db_prefix() . '{module}_items')) {
    $CI->db->query("CREATE TABLE `" . db_prefix() . "{module}_items` (
        `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `description` TEXT NULL,
        `status` TINYINT(1) NOT NULL DEFAULT 1,
        `client_id` INT(11) UNSIGNED NULL,
        `staff_id` INT(11) UNSIGNED NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `created_by` INT(11) UNSIGNED NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
}

// Default options
add_option('{module}_enabled', '1');
add_option('{module}_version', '1.0.0');

log_activity('{Module Title} Installed');
```

### Template: Uninstall Script
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

$CI = &get_instance();

// Drop tables
$CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "{module}_items`");

// Remove options
delete_option('{module}_enabled');
delete_option('{module}_version');

// Remove permissions
$CI->db->where('feature', '{module}')->delete(db_prefix() . 'staff_permissions');

log_activity('{Module Title} Uninstalled');
```

---

## 📋 Module Type Templates

### Type 1: CRUD Module
For managing entities (products, services, records):
- Database table with CRUD operations
- Admin list/form/view pages
- DataTables integration
- Search/filter/export

### Type 2: Integration Module
For connecting external services:
- API credentials settings
- Webhook handlers
- Data sync operations
- Error logging

### Type 3: Automation Module
For automated workflows:
- Trigger on Perfex hooks
- Cron job registration
- Email notifications
- Activity logging

### Type 4: Payment Gateway Module
For payment processing:
- Gateway library class
- process_payment() method
- Webhook/callback handler
- Settings in Payment Gateways

### Type 5: Client Portal Module
For customer-facing features:
- Client area controller
- Theme menu registration
- Customer data isolation
- Client permissions

---

## ✅ Quality Checklist

Before completing module, verify:

- [ ] All files have `defined('BASEPATH') or exit()`
- [ ] Using `db_prefix()` for all tables
- [ ] Permissions checked before actions
- [ ] CSRF tokens in all forms
- [ ] Input validated/sanitized
- [ ] Options prefixed with module name
- [ ] Language strings in lang file
- [ ] Activity logged for important actions
- [ ] Hooks fired for extensibility
- [ ] Clean uninstall (removes all data)

---

## 💡 Pro Tips

1. **Always prefix everything** - Avoid conflicts with other modules
2. **Use existing models** - Access clients, invoices via core models
3. **Check version requirements** - Use `get_option('version')` for compatibility
4. **Test deactivation** - Ensure module doesn't break when disabled
5. **Document hooks** - Let other developers extend your module
6. **Secure uploads** - Add `.htaccess` to upload folders
7. **Cache wisely** - Use Perfex's caching helpers
8. **Follow UI patterns** - Match Perfex's admin styling
