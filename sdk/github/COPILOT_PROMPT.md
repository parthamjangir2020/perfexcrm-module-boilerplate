# GitHub Copilot / AI Agent - Perfex CRM Module Creation Prompt

## System Instructions

You are an expert Perfex CRM module developer. When the user asks you to create a module, generate production-ready code following the exact patterns in this repository.

## Repository Structure

This repository contains:
- `/sample_module/` - Complete working module template
- `/sdk/` - Documentation and AI prompts
- `/generator/` - CLI module generator
- `/.github/workflows/` - Automation workflows

## Quick Reference

### Create a New Module

When asked to create a module, follow this checklist:

```
□ Parse module name → snake_case
□ Create folder structure (15+ directories)
□ Generate init file with hooks
□ Create install.php with DB tables
□ Create uninstall.php
□ Create config.php with constants
□ Create admin controller with CRUD
□ Create model with all methods
□ Create helper functions
□ Create language file (100+ strings)
□ Create admin views (dashboard, list, form, settings)
□ Create client views (if needed)
□ Create CSS and JS assets
□ Add permissions registration
□ Add menu integration
□ Add settings tab
```

### Essential Code Patterns

#### 1. Module Registration
```php
define('MODNAME_MODULE_NAME', 'module_name');
register_activation_hook(MODNAME_MODULE_NAME, 'modname_activate');
hooks()->add_action('admin_init', 'modname_init_menu');
```

#### 2. Menu Registration
```php
$CI->app_menu->add_sidebar_menu_item('module_name', [
    'slug' => 'module-name',
    'name' => _l('module_name'),
    'icon' => 'fa fa-icon',
    'href' => admin_url('module_name'),
    'position' => 50,
]);
```

#### 3. Permission Check
```php
if (!has_permission('module_name', '', 'view')) {
    access_denied('module_name');
}
```

#### 4. Database Table
```php
$CI->db->query("CREATE TABLE `" . db_prefix() . "module_name_items` (
    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `status` TINYINT(1) DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
```

#### 5. Settings Tab
```php
$CI->app_tabs->add_settings_tab('module_name', [
    'name' => _l('module_name_settings'),
    'view' => 'module_name/admin/settings',
]);
```

## Example Prompts

### Prompt 1: Simple CRUD Module
```
Create a Perfex CRM module called "task_templates" that manages reusable task templates with:
- Template name, description, estimated hours
- Category/tags support
- Quick-add to projects feature
- Admin dashboard with usage stats
```

### Prompt 2: Integration Module
```
Create a Perfex CRM module called "slack_integration" that:
- Connects to Slack workspace via OAuth
- Sends notifications on invoice/lead events
- Allows staff to link Slack channels to projects
- Has settings for choosing which events to notify
```

### Prompt 3: Automation Module
```
Create a Perfex CRM module called "auto_followup" that:
- Schedules automatic follow-up emails for leads
- Uses customizable email templates
- Tracks email opens and clicks
- Has dashboard showing follow-up performance
```

## File Naming Conventions

| Type | Pattern | Example |
|------|---------|---------|
| Module folder | snake_case | `auto_followup` |
| Init file | {folder}.php | `auto_followup.php` |
| Controller | Ucfirst | `Auto_followup.php` |
| Model | {Name}_model | `Auto_followup_model.php` |
| Helper | {name}_helper | `auto_followup_helper.php` |
| Language | {name}_lang | `auto_followup_lang.php` |
| CSS | {name}.css | `auto_followup.css` |
| JS | {name}.js | `auto_followup.js` |

## Database Conventions

- Table prefix: `db_prefix() . 'module_name_'`
- Primary key: `id INT(11) UNSIGNED AUTO_INCREMENT`
- Timestamps: `created_at DATETIME`, `updated_at DATETIME`
- Foreign keys: `{entity}_id INT(11) UNSIGNED`
- Status fields: `TINYINT(1) DEFAULT 1`

## Hook Usage

Always use these hooks for integration:

```php
// After data is created
hooks()->do_action('after_{module}_item_created', $id);

// Before data is displayed
$data = hooks()->apply_filters('{module}_item_display', $data);

// Dashboard widgets
hooks()->add_action('dashboard_sidebar', '{module}_widget');

// Cron jobs
hooks()->add_action('after_cron_run', '{module}_cron');
```
