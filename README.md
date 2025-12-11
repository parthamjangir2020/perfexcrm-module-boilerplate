# 🚀 Perfex CRM Module Development Boilerplate v3.4.0

> A comprehensive, production-ready boilerplate for rapid Perfex CRM module development.

[![Perfex CRM](https://img.shields.io/badge/Perfex%20CRM-3.4.0-blue.svg)](https://perfexcrm.com/)
[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D8.1-purple.svg)](https://php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.13-orange.svg)](https://codeigniter.com/)

## 📋 Table of Contents

- [Features](#-features)
- [Quick Start](#-quick-start)
- [Folder Structure](#-folder-structure)
- [Module Generator](#-module-generator)
- [Development Guide](#-development-guide)
- [Common Hooks](#-common-hooks)
- [Database Migrations](#-database-migrations)
- [Best Practices](#-best-practices)

## ✨ Features

- ✅ **Complete Module Structure** - All files and folders pre-configured
- ✅ **Module Generator** - CLI tool to create new modules in seconds
- ✅ **Admin & Client Areas** - Separate controllers and views for both
- ✅ **Settings Management** - Built-in settings page with tabs
- ✅ **Database Migrations** - Version-controlled database changes
- ✅ **Multi-language Support** - i18n ready with language file templates
- ✅ **AJAX Handlers** - Pre-built AJAX request handling
- ✅ **Asset Management** - Organized CSS/JS with versioning
- ✅ **REST API Ready** - API controller template included
- ✅ **License System Ready** - Envato license verification structure
- ✅ **Comprehensive Documentation** - Every file is well-documented
- ✅ **Common Hooks Library** - 50+ frequently used hooks documented
- ✅ **AI Agent SDK** - Claude, Copilot, and AI agent integration files
- ✅ **Self-Improvement Bot** - Automated code review with PR-Agent
- ✅ **Knowledge Base** - Deep Perfex CRM documentation for AI agents

## 🚀 Quick Start

### Option 1: Using the Module Generator (Recommended)

```bash
# Navigate to your Perfex CRM installation
cd /path/to/perfex_crm

# Copy the generator script
cp boilerplate/generator/create_module.php ./

# Generate a new module
php create_module.php --name="my_awesome_module" --author="Your Name" --version="1.0.0"
```

### Option 2: Manual Setup

1. Copy the `sample_module` folder to your Perfex CRM `modules/` directory
2. Rename the folder and all files that contain `sample_module` to your module name
3. Update the module info in the main init file
4. Activate the module from Perfex CRM admin panel

## 📁 Folder Structure

```
sample_module/
├── 📄 sample_module.php          # Main init file (REQUIRED)
├── 📄 install.php                # Installation script
├── 📄 uninstall.php              # Uninstallation script
├── 📄 config.php                 # Module configuration
│
├── 📁 controllers/               # Controller files
│   ├── 📄 Sample_module.php      # Admin controller
│   └── 📄 Sample_module_client.php # Client area controller
│
├── 📁 models/                    # Database models
│   └── 📄 Sample_module_model.php
│
├── 📁 views/                     # View files
│   ├── 📁 admin/                 # Admin area views
│   │   ├── 📄 dashboard.php
│   │   ├── 📄 settings.php
│   │   ├── 📄 list.php
│   │   ├── 📄 form.php
│   │   └── 📁 partials/
│   └── 📁 client/                # Client area views
│       └── 📄 index.php
│
├── 📁 libraries/                 # Custom libraries
│   ├── 📄 Sample_module_api.php
│   └── 📄 Sample_module_helper.php
│
├── 📁 helpers/                   # Helper functions
│   └── 📄 sample_module_helper.php
│
├── 📁 language/                  # Translation files
│   ├── 📁 english/
│   │   └── 📄 sample_module_lang.php
│   ├── 📁 spanish/
│   ├── 📁 french/
│   └── 📁 german/
│
├── 📁 assets/                    # Static assets
│   ├── 📁 css/
│   │   └── 📄 sample_module.css
│   ├── 📁 js/
│   │   ├── 📄 sample_module.js
│   │   └── 📄 sample_module_admin.js
│   └── 📁 images/
│
├── 📁 migrations/                # Database migrations
│   └── 📄 100_initial_setup.php
│
└── 📁 api/                       # REST API endpoints
    └── 📄 v1.php
```

## 🛠️ Module Generator

The boilerplate includes a powerful CLI generator:

```bash
# Basic usage
php create_module.php --name="inventory_manager"

# With all options
php create_module.php \
    --name="inventory_manager" \
    --author="John Doe" \
    --version="1.0.0" \
    --requires="3.4.0" \
    --description="Complete inventory management for Perfex CRM" \
    --with-client \
    --with-api \
    --with-settings \
    --with-dashboard
```

### Generator Options

| Option | Description | Default |
|--------|-------------|---------|
| `--name` | Module name (snake_case) | Required |
| `--author` | Author name | "Developer" |
| `--version` | Initial version | "1.0.0" |
| `--requires` | Min Perfex version | "3.4.0" |
| `--description` | Module description | Auto-generated |
| `--with-client` | Include client area | false |
| `--with-api` | Include REST API | false |
| `--with-settings` | Include settings page | true |
| `--with-dashboard` | Include dashboard | true |

## 📚 Development Guide

### 1. Module Initialization File

The main init file (`sample_module.php`) is the entry point:

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Sample Module
Description: Module description here
Version: 1.0.0
Requires at least: 3.4.0
Author: Your Name
Author URI: https://yourwebsite.com
*/

define('SAMPLE_MODULE_MODULE_NAME', 'sample_module');
define('SAMPLE_MODULE_PATH', __DIR__);
define('SAMPLE_MODULE_VERSION', '1.0.0');

// Register activation hook
register_activation_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_activate');

// Register deactivation hook  
register_deactivation_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_deactivate');

// Register uninstall hook
register_uninstall_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_uninstall');

// Include helper functions
require_once(__DIR__ . '/helpers/sample_module_helper.php');

// Initialize the module
hooks()->add_action('admin_init', 'sample_module_init_menu_items');
hooks()->add_action('app_init', 'sample_module_init');
```

### 2. Admin Menu Registration

```php
function sample_module_init_menu_items() 
{
    $CI = &get_instance();
    
    if (has_permission('sample_module', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('sample_module', [
            'slug'     => 'sample-module',
            'name'     => _l('sample_module'),
            'icon'     => 'fa fa-puzzle-piece',
            'href'     => admin_url('sample_module'),
            'position' => 50,
        ]);
    }
}
```

### 3. Settings Integration

```php
// Register settings tab
hooks()->add_action('admin_init', 'sample_module_settings_tab');

function sample_module_settings_tab()
{
    $CI = &get_instance();
    $CI->app_tabs->add_settings_tab('sample_module', [
        'name'     => _l('sample_module_settings'),
        'view'     => 'sample_module/admin/settings',
        'position' => 50,
    ]);
}
```

## 🪝 Common Hooks

### Action Hooks

```php
// Client hooks
hooks()->add_action('after_client_added', 'my_function');
hooks()->add_action('after_client_updated', 'my_function');
hooks()->add_action('after_client_deleted', 'my_function');

// Invoice hooks
hooks()->add_action('after_invoice_added', 'my_function');
hooks()->add_action('after_invoice_updated', 'my_function');
hooks()->add_action('invoice_viewed', 'my_function');
hooks()->add_action('invoice_paid', 'my_function');

// Lead hooks
hooks()->add_action('after_lead_added', 'my_function');
hooks()->add_action('lead_converted_to_customer', 'my_function');

// Project hooks
hooks()->add_action('after_project_added', 'my_function');
hooks()->add_action('after_project_status_changed', 'my_function');

// Task hooks
hooks()->add_action('after_task_added', 'my_function');
hooks()->add_action('task_status_changed', 'my_function');

// Staff hooks
hooks()->add_action('after_staff_added', 'my_function');
hooks()->add_action('after_staff_login', 'my_function');
```

### Filter Hooks

```php
// Modify data before saving
hooks()->add_filter('before_client_added', 'modify_client_data');
hooks()->add_filter('before_invoice_added', 'modify_invoice_data');

// Modify view data
hooks()->add_filter('invoice_html_pdf_data', 'modify_pdf_data');
hooks()->add_filter('clients_table_row_data', 'modify_table_row');
```

## 💾 Database Migrations

Migrations are version-controlled and run automatically:

```php
// migrations/100_initial_setup.php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_initial_setup extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
        ]);
        
        $this->dbforge->add_key('id', true);
        $this->dbforge->create_table('sample_module_items', true);
    }

    public function down()
    {
        $this->dbforge->drop_table('sample_module_items', true);
    }
}
```

## 🎯 Best Practices

### 1. Naming Conventions

- **Module folder**: `snake_case` (e.g., `my_module`)
- **Classes**: `PascalCase` with module prefix (e.g., `My_module_model`)
- **Functions**: `snake_case` with module prefix (e.g., `my_module_get_data()`)
- **Database tables**: Prefix with module name (e.g., `tblmy_module_items`)
- **Options**: Prefix with module name (e.g., `my_module_setting_name`)

### 2. Security

```php
// Always check permissions
if (!has_permission('sample_module', '', 'view')) {
    access_denied('sample_module');
}

// Sanitize inputs
$input = $this->input->post('data');
$clean = $this->security->xss_clean($input);

// Use CSRF tokens
echo form_hidden($this->security->get_csrf_token_name(), 
                 $this->security->get_csrf_hash());
```

### 3. Database Queries

```php
// Use Query Builder
$this->db->where('id', $id);
$result = $this->db->get('sample_module_items')->row();

// Never use raw user input in queries
// ❌ Bad: $this->db->query("SELECT * FROM items WHERE id = $id");
// ✅ Good: $this->db->query("SELECT * FROM items WHERE id = ?", [$id]);
```

### 4. Assets Loading

```php
// In your init file
function sample_module_load_assets()
{
    $CI = &get_instance();
    
    // CSS
    $CI->app_css->add('sample_module-css', 
        module_dir_url(SAMPLE_MODULE_MODULE_NAME, 'assets/css/sample_module.css'));
    
    // JS  
    $CI->app_scripts->add('sample_module-js',
        module_dir_url(SAMPLE_MODULE_MODULE_NAME, 'assets/js/sample_module.js'));
}

// Add to appropriate hook
hooks()->add_action('app_admin_head', 'sample_module_load_assets');
```

## 📞 Support

- **Documentation**: [docs.perfexcrm.com](https://docs.perfexcrm.com)
- **Community Forum**: [forum.perfexcrm.com](https://forum.perfexcrm.com)
- **CodeIgniter Docs**: [codeigniter.com/userguide3](https://codeigniter.com/userguide3)

## 📄 License

MIT License - Feel free to use this boilerplate for your commercial and personal projects.

---

**Built with ❤️ for the Perfex CRM Community**
