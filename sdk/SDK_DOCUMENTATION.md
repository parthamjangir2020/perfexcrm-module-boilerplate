# Perfex CRM Module Development Kit (SDK)

> AI-Powered Module Development for Perfex CRM 3.4.0

This SDK enables AI agents (Claude, GitHub Copilot, etc.) to create new Perfex CRM modules automatically based on task prompts.

## 📋 Table of Contents

1. [Overview](#overview)
2. [Module Structure Reference](#module-structure-reference)
3. [AI Agent Instructions](#ai-agent-instructions)
4. [Prompt Templates](#prompt-templates)
5. [Code Patterns](#code-patterns)
6. [Hooks Reference](#hooks-reference)

---

## Overview

This SDK provides:
- **Module templates** ready for AI customization
- **Prompt templates** for describing new modules
- **Code patterns** that AI agents can follow
- **Hooks reference** for Perfex CRM integration

## AI Agent Instructions

When creating a new Perfex CRM module, follow these steps:

### Step 1: Understand Requirements
Parse the user's request to identify:
- Module name (snake_case)
- Main features needed
- Database tables required
- Admin/Client area needs
- External API integrations

### Step 2: Create Module Structure
```
{module_name}/
├── {module_name}.php          # Main init file
├── install.php                # Database setup
├── uninstall.php              # Cleanup
├── config.php                 # Configuration
├── controllers/
│   ├── {Module_name}.php      # Admin controller
│   └── {Module_name}_client.php
├── models/
│   └── {Module_name}_model.php
├── views/
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── list.php
│   │   ├── form.php
│   │   └── settings.php
│   └── client/
├── helpers/
│   └── {module_name}_helper.php
├── language/
│   └── english/
│       └── {module_name}_lang.php
└── assets/
    ├── css/
    └── js/
```

### Step 3: Follow Naming Conventions
- **Module folder**: `snake_case` (e.g., `inventory_manager`)
- **Init file**: Same name as folder (e.g., `inventory_manager.php`)
- **Constants**: `{MODULE_NAME}_` prefix (e.g., `INVENTORY_MANAGER_VERSION`)
- **Functions**: `{module_name}_` prefix (e.g., `inventory_manager_get_items()`)
- **Database tables**: `tbl{module_name}_` prefix (e.g., `tblinventory_manager_items`)
- **Options**: `{module_name}_` prefix (e.g., `inventory_manager_enabled`)

---

## Prompt Templates

### Template 1: Basic Module
```
Create a Perfex CRM module called "{module_name}" that:
- Manages {entity_name} records with CRUD operations
- Has admin dashboard with statistics
- Includes {features_list}
- Database fields: {field_list}
```

### Template 2: Integration Module
```
Create a Perfex CRM module called "{module_name}" that:
- Integrates with {external_service} API
- Syncs {data_type} between Perfex and {service}
- Provides webhook endpoints for {events}
- Stores API credentials securely
```

### Template 3: Automation Module
```
Create a Perfex CRM module called "{module_name}" that:
- Triggers on {perfex_hook} events
- Automatically {action_description}
- Sends notifications to {recipients}
- Logs all activities for audit
```

---

## Code Patterns

### Pattern 1: Main Init File
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: {Module Name}
Description: {Description}
Version: 1.0.0
Requires at least: 3.4.0
Author: {Author}
*/

define('{MODULE}_MODULE_NAME', '{module_name}');
define('{MODULE}_PATH', __DIR__);
define('{MODULE}_VERSION', '1.0.0');

register_activation_hook({MODULE}_MODULE_NAME, '{module_name}_activate');
register_deactivation_hook({MODULE}_MODULE_NAME, '{module_name}_deactivate');

require_once(__DIR__ . '/helpers/{module_name}_helper.php');

hooks()->add_action('admin_init', '{module_name}_init_menu');
hooks()->add_action('app_init', '{module_name}_init');

function {module_name}_init() {
    $CI = &get_instance();
    $CI->load->language('{module_name}/{module_name}');
}

function {module_name}_init_menu() {
    $CI = &get_instance();
    if (has_permission('{module_name}', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('{module_name}', [
            'slug' => '{module-name}',
            'name' => _l('{module_name}'),
            'icon' => 'fa fa-{icon}',
            'href' => admin_url('{module_name}'),
            'position' => 50,
        ]);
    }
}
```

### Pattern 2: Database Migration
```php
<?php
// install.php
$CI = &get_instance();

if (!$CI->db->table_exists(db_prefix() . '{module_name}_items')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "{module_name}_items` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(255) NOT NULL,
            `description` TEXT NULL,
            `status` TINYINT(1) NOT NULL DEFAULT 1,
            `client_id` INT(11) UNSIGNED NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `created_by` INT(11) UNSIGNED NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}

// Add default options
add_option('{module_name}_enabled', '1');
```

### Pattern 3: CRUD Model
```php
<?php
class {Module_name}_model extends App_Model
{
    private $table;
    
    public function __construct() {
        parent::__construct();
        $this->table = db_prefix() . '{module_name}_items';
    }
    
    public function get($id = null) {
        if ($id) return $this->db->where('id', $id)->get($this->table)->row();
        return $this->db->get($this->table)->result();
    }
    
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = get_staff_user_id();
        $this->db->insert($this->table, $data);
        $id = $this->db->insert_id();
        if ($id) hooks()->do_action('after_{module_name}_item_created', $id);
        return $id;
    }
    
    public function update($id, $data) {
        $this->db->where('id', $id)->update($this->table, $data);
        hooks()->do_action('after_{module_name}_item_updated', $id);
        return $this->db->affected_rows() > 0;
    }
    
    public function delete($id) {
        $this->db->where('id', $id)->delete($this->table);
        hooks()->do_action('after_{module_name}_item_deleted', $id);
        return $this->db->affected_rows() > 0;
    }
}
```

---

## Hooks Reference

### Most Common Action Hooks
```php
// Client/Customer hooks
'after_client_added'           // $client_id
'after_client_updated'         // $client_id
'after_client_deleted'         // $client_id
'client_profile_tab_content'   // $client

// Invoice hooks
'after_invoice_added'          // $invoice_id
'after_invoice_updated'        // $invoice_id
'invoice_paid'                 // $invoice_id
'invoice_viewed'               // $invoice

// Lead hooks
'after_lead_added'             // $lead_id
'lead_converted_to_customer'   // ['lead_id', 'client_id']

// Project hooks
'after_project_added'          // $project_id
'after_project_status_changed' // ['project_id', 'status']

// Task hooks
'after_task_added'             // $task_id
'task_status_changed'          // ['task_id', 'status']

// Staff hooks
'after_staff_added'            // $staff_id
'after_staff_login'            // $staff_id

// General hooks
'admin_init'                   // Admin area init
'app_init'                     // Global init
'after_cron_run'               // Cron execution
'dashboard_sidebar'            // Dashboard widgets
```

### Common Filter Hooks
```php
// Modify data before saving
'before_client_added'          // $data
'before_invoice_added'         // $data

// Modify output
'invoice_html_pdf_data'        // $data
'clients_table_row_data'       // $row

// Modify views
'admin_head'                   // void - add CSS
'after_body_start'             // void - add HTML
```

---

## Example: Create a Module via AI

### User Prompt:
```
Create a Perfex CRM module called "product_catalog" that:
- Manages products with name, SKU, price, stock quantity
- Has categories for organizing products
- Shows product catalog in client area
- Tracks stock levels with low stock alerts
```

### AI Should Generate:
1. `product_catalog/product_catalog.php` - Main init
2. `product_catalog/install.php` - Creates `tblproduct_catalog_products` and `tblproduct_catalog_categories`
3. `product_catalog/controllers/Product_catalog.php` - Admin CRUD
4. `product_catalog/models/Product_catalog_model.php` - Database operations
5. `product_catalog/views/admin/` - Dashboard, list, form views
6. `product_catalog/language/english/product_catalog_lang.php` - Translations
7. All helper functions and assets

---

## Quick Reference Card

| Item | Pattern |
|------|---------|
| Module folder | `snake_case` |
| Init file | `{folder_name}.php` |
| Controller class | `class {Module_name} extends AdminController` |
| Model class | `class {Module_name}_model extends App_Model` |
| Table name | `db_prefix() . '{module_name}_items'` |
| Option name | `'{module_name}_setting'` |
| Permission | `has_permission('{module_name}', '', 'view')` |
| Language key | `_l('{module_name}_key')` |
| Admin URL | `admin_url('{module_name}/action')` |
| Asset URL | `module_dir_url('{module_name}', 'assets/...')` |
