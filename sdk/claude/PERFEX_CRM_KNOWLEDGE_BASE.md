# Perfex CRM 3.4.0 - Complete Knowledge Base for AI Agents

> Deep knowledge compiled from official docs, GitHub, Reddit, and community sources

## Table of Contents
1. [Platform Overview](#platform-overview)
2. [Database Schema](#database-schema)
3. [Core Helper Functions](#core-helper-functions)
4. [Module Architecture](#module-architecture)
5. [Common Patterns](#common-patterns)
6. [Payment Gateway Development](#payment-gateway-development)
7. [Client Area Development](#client-area-development)
8. [Troubleshooting Guide](#troubleshooting-guide)

---

## Platform Overview

### Technical Stack
- **Framework**: CodeIgniter 3.x (PHP MVC)
- **PHP Version**: 8.1+ (8.3/8.4 compatible in v3.4.0)
- **Database**: MySQL/MariaDB with `tbl` prefix
- **Frontend**: Bootstrap 3/4, jQuery, TinyMCE
- **License**: Commercial (CodeCanyon)

### Directory Structure
```
perfex_crm/
├── application/
│   ├── controllers/      # Core controllers
│   ├── models/           # Core models
│   ├── views/            # Core views
│   ├── helpers/
│   │   └── my_functions_helper.php  # Custom functions (update-safe)
│   ├── libraries/
│   │   └── gateways/     # Payment gateways
│   ├── language/         # Language files
│   └── config/
├── modules/              # Custom modules directory
├── assets/               # CSS, JS, images
├── uploads/              # User uploads
└── index.php             # Entry point (ENVIRONMENT setting)
```

---

## Database Schema

### Core Tables (with `tbl` prefix)

#### Clients/Customers
```sql
tblclients (
    userid INT PRIMARY KEY AUTO_INCREMENT,
    company VARCHAR(255),
    vat VARCHAR(50),
    phonenumber VARCHAR(30),
    country INT,
    city VARCHAR(100),
    zip VARCHAR(15),
    state VARCHAR(50),
    address VARCHAR(200),
    website VARCHAR(150),
    datecreated DATETIME,
    active TINYINT(1) DEFAULT 1,
    leadid INT,
    billing_street, billing_city, billing_state, billing_zip, billing_country,
    shipping_street, shipping_city, shipping_state, shipping_zip, shipping_country,
    longitude, latitude,
    default_language, default_currency,
    show_primary_contact TINYINT(1),
    stripe_id, registration_confirmed, addedfrom
)

tblcontacts (
    id INT PRIMARY KEY,
    userid INT (FK to tblclients),
    is_primary TINYINT(1),
    firstname, lastname, email, phonenumber,
    title, password, datecreated,
    active, last_ip, last_login, last_password_change,
    new_pass_key, new_pass_key_requested,
    email_verification_key, email_verified_at,
    profile_image, direction
)
```

#### Invoices
```sql
tblinvoices (
    id INT PRIMARY KEY,
    sent TINYINT(1),
    datesend DATETIME,
    clientid INT (FK),
    deleted_customer_name VARCHAR(100),
    number INT,
    prefix VARCHAR(50),
    number_format TINYINT(1),
    datecreated DATETIME,
    date DATE,
    duedate DATE,
    currency INT,
    subtotal DECIMAL(15,2),
    total_tax DECIMAL(15,2),
    total DECIMAL(15,2),
    adjustment DECIMAL(15,2),
    addedfrom INT,
    hash VARCHAR(32),
    status INT,
    clientnote TEXT,
    adminnote TEXT,
    last_overdue_reminder, last_due_reminder,
    cancel_overdue_reminders, allowed_payment_modes,
    token, subscription_id, recurring, recurring_type,
    custom_recurring, cycles, total_cycles, is_recurring_from,
    last_recurring_date, terms, sale_agent, billing_street...
)

tblinvoicepaymentrecords (
    id, invoiceid, amount, paymentmode, paymentmethod,
    transactionid, date, daterecorded, note
)
```

#### Leads
```sql
tblleads (
    id INT PRIMARY KEY,
    hash VARCHAR(65),
    name VARCHAR(128),
    title VARCHAR(100),
    company VARCHAR(128),
    description TEXT,
    country INT,
    zip, city, state, address, website,
    assigned INT (staff_id),
    dateadded DATETIME,
    from_form_id INT,
    status INT,
    source INT,
    lastcontact DATETIME,
    dateassigned DATETIME,
    last_status_change DATETIME,
    addedfrom INT,
    email, phonenumber,
    date_converted DATETIME,
    lost TINYINT(1),
    junk TINYINT(1),
    last_lead_status INT,
    is_imported_from_email_integration,
    email_integration_uid, is_public TINYINT(1),
    default_language, client_id
)
```

#### Projects
```sql
tblprojects (
    id INT PRIMARY KEY,
    name VARCHAR(191),
    description TEXT,
    status INT,
    clientid INT,
    billing_type TINYINT(1),
    start_date DATE,
    deadline DATE,
    project_created DATETIME,
    date_finished DATETIME,
    progress TINYINT(3),
    progress_from_tasks TINYINT(1),
    project_cost DECIMAL(15,2),
    project_rate_per_hour DECIMAL(15,2),
    estimated_hours DECIMAL(15,2),
    addedfrom INT,
    contact_notification, notify_contacts
)

tblproject_members (
    id, project_id INT, staff_id INT
)
```

#### Tasks
```sql
tbltasks (
    id INT PRIMARY KEY,
    name TEXT,
    description TEXT,
    priority TINYINT(1),
    dateadded DATETIME,
    startdate DATE,
    duedate DATE,
    datefinished DATETIME,
    addedfrom INT,
    is_added_from_contact TINYINT(1),
    status TINYINT(1),
    recurring_type, repeat_every, recurring, cycles, total_cycles,
    last_recurring_date, is_recurring_from,
    rel_id INT,
    rel_type VARCHAR(30),  -- 'project', 'invoice', 'customer', 'lead', etc.
    is_public TINYINT(1),
    billable TINYINT(1),
    billed TINYINT(1),
    invoice_id INT,
    hourly_rate DECIMAL(15,2),
    milestone INT,
    kanban_order INT,
    milestone_order INT,
    visible_to_client TINYINT(1),
    deadline_notified TINYINT(1)
)

tbltaskstimers (
    id, task_id INT, start_time INT, end_time INT,
    staff_id INT, hourly_rate DECIMAL, note TEXT
)
```

#### Staff
```sql
tblstaff (
    staffid INT PRIMARY KEY,
    email VARCHAR(100) UNIQUE,
    firstname, lastname,
    facebook, linkedin, phonenumber, skype,
    password VARCHAR(250),
    datecreated DATETIME,
    profile_image VARCHAR(191),
    last_ip, last_login, last_activity, last_password_change,
    new_pass_key, new_pass_key_requested,
    admin TINYINT(1),
    role INT,
    active TINYINT(1),
    default_language, direction, media_path_slug,
    is_not_staff TINYINT(1),
    hourly_rate DECIMAL,
    two_factor_auth_enabled, two_factor_auth_code...
)

tblstaff_permissions (
    id, staff_id INT, feature VARCHAR(40), capability VARCHAR(50)
)
```

#### Options (Settings)
```sql
tbloptions (
    id INT PRIMARY KEY,
    name VARCHAR(191) UNIQUE,
    value LONGTEXT,
    autoload TINYINT(1) DEFAULT 1
)
```

---

## Core Helper Functions

### Translation
```php
_l('language_key')           // Get translated string
_l('key_with_param', $param) // With parameter replacement
```

### Options/Settings
```php
get_option('option_name')              // Get option value
add_option('name', 'value', 1)         // Add option (autoload=1)
update_option('name', 'value')         // Update (creates if not exists since v2.3.3)
delete_option('name')                  // Delete option
```

### Database
```php
db_prefix()                            // Returns 'tbl' (or custom prefix)
$this->db->query("SELECT * FROM " . db_prefix() . "clients");
```

### URLs
```php
admin_url('controller/method')         // Admin area URL
site_url('path')                       // Site URL
base_url('path')                       // Base URL
module_dir_url('module_name', 'assets/file.css')  // Module asset URL
```

### Permissions
```php
is_admin()                             // Is current user admin?
is_staff_logged_in()                   // Is staff logged in?
is_client_logged_in()                  // Is client logged in?
get_staff_user_id()                    // Current staff ID
get_contact_user_id()                  // Current contact ID
get_client_user_id()                   // Current client ID

has_permission('feature', 'id', 'view|create|edit|delete')
staff_can_access_lead($lead_id)
staff_can_access_task($task_id)
```

### Data Retrieval
```php
get_client($client_id)                 // Get client object
get_staff($staff_id)                   // Get staff object
get_staff_full_name($staff_id)         // "Firstname Lastname"
get_company_name($client_id)           // Company name
get_invoice($invoice_id)               // Invoice object
get_project($project_id)               // Project object
get_lead($lead_id)                     // Lead object
get_task($task_id)                     // Task object
```

### Formatting
```php
_d($date)                              // Format date (user preference)
_dt($datetime)                         // Format datetime
app_format_money($amount, $currency)   // Format currency
app_format_number($number)             // Format number
format_seconds($seconds)               // Format time duration
```

### Activities & Logging
```php
log_activity($description)             // Log to activity log
```

### Notifications
```php
add_notification([
    'description' => 'notification_key',
    'touserid' => $staff_id,
    'link' => 'admin/controller/method/id',
    'additional_data' => serialize(['param' => $value])
]);

pusher_trigger_notification([$staff_id]);  // Real-time push
```

### Email
```php
send_mail_template('template_slug', $to_email, $staff_id, $contact_id, $data);
```

---

## Module Architecture

### Required Structure
```
modules/my_module/
├── my_module.php          # REQUIRED: Init file (same name as folder)
├── install.php            # Runs on activation
├── uninstall.php          # Runs on uninstall
├── controllers/
│   ├── My_module.php      # Admin controller (extends AdminController)
│   └── My_module_client.php  # Client controller (extends ClientsController)
├── models/
│   └── My_module_model.php   # Database model (extends App_Model)
├── views/
│   ├── admin/             # Admin views
│   └── client/            # Client views
├── helpers/
│   └── my_module_helper.php
├── libraries/
│   └── My_library.php
├── language/
│   ├── english/my_module_lang.php
│   ├── spanish/my_module_lang.php
│   └── ...
└── assets/
    ├── css/my_module.css
    └── js/my_module.js
```

### Init File Template (my_module.php)
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: My Module
Description: Module description here
Version: 1.0.0
Requires at least: 3.4.0
Author: Your Name
Author URI: https://yourwebsite.com
*/

define('MY_MODULE_MODULE_NAME', 'my_module');
define('MY_MODULE_PATH', __DIR__);
define('MY_MODULE_VERSION', '1.0.0');

// Lifecycle hooks
register_activation_hook(MY_MODULE_MODULE_NAME, 'my_module_activate');
register_deactivation_hook(MY_MODULE_MODULE_NAME, 'my_module_deactivate');
register_uninstall_hook(MY_MODULE_MODULE_NAME, 'my_module_uninstall');

function my_module_activate() {
    require_once(__DIR__ . '/install.php');
}

function my_module_deactivate() {
    // Optional cleanup
}

function my_module_uninstall() {
    require_once(__DIR__ . '/uninstall.php');
}

// Load helpers
require_once(__DIR__ . '/helpers/my_module_helper.php');

// Register hooks
hooks()->add_action('app_init', 'my_module_init');
hooks()->add_action('admin_init', 'my_module_admin_init');

function my_module_init() {
    $CI = &get_instance();
    $CI->load->language('my_module/my_module');
}

function my_module_admin_init() {
    $CI = &get_instance();
    
    // Register permissions
    $caps = ['capabilities' => [
        'view' => _l('permission_view'),
        'create' => _l('permission_create'),
        'edit' => _l('permission_edit'),
        'delete' => _l('permission_delete'),
    ]];
    register_staff_capabilities('my_module', $caps, _l('my_module'));
    
    // Add sidebar menu
    if (has_permission('my_module', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('my_module', [
            'slug' => 'my-module',
            'name' => _l('my_module'),
            'icon' => 'fa fa-puzzle-piece',
            'href' => admin_url('my_module'),
            'position' => 50,
        ]);
    }
    
    // Add settings tab (admin only)
    if (is_admin()) {
        $CI->app_tabs->add_settings_tab('my_module', [
            'name' => _l('my_module_settings'),
            'view' => 'my_module/admin/settings',
            'position' => 50,
        ]);
    }
}
```

---

## Common Patterns

### Controller Pattern (Admin)
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_module extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('my_module/my_module_model');
        $this->load->language('my_module/my_module');
    }
    
    public function index()
    {
        if (!has_permission('my_module', '', 'view')) {
            access_denied('my_module');
        }
        
        $data['title'] = _l('my_module_dashboard');
        $data['items'] = $this->my_module_model->get();
        
        $this->load->view('my_module/admin/dashboard', $data);
    }
    
    public function create()
    {
        if (!has_permission('my_module', '', 'create')) {
            access_denied('my_module');
        }
        
        if ($this->input->post()) {
            $data = $this->input->post();
            $id = $this->my_module_model->create($data);
            
            if ($id) {
                set_alert('success', _l('my_module_item_created'));
                redirect(admin_url('my_module/view/' . $id));
            }
        }
        
        $data['title'] = _l('my_module_create_item');
        $this->load->view('my_module/admin/form', $data);
    }
    
    // AJAX endpoint
    public function ajax_get_item()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        
        $id = $this->input->post('id');
        $item = $this->my_module_model->get($id);
        
        echo json_encode(['success' => true, 'data' => $item]);
    }
}
```

### Model Pattern
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_module_model extends App_Model
{
    private $table;
    
    public function __construct()
    {
        parent::__construct();
        $this->table = db_prefix() . 'my_module_items';
    }
    
    public function get($id = null)
    {
        if ($id) {
            return $this->db->where('id', $id)->get($this->table)->row();
        }
        return $this->db->get($this->table)->result();
    }
    
    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = get_staff_user_id();
        
        $this->db->insert($this->table, $data);
        $id = $this->db->insert_id();
        
        if ($id) {
            log_activity('New Item Created [ID: ' . $id . ']');
            hooks()->do_action('after_my_module_item_created', $id);
        }
        
        return $id;
    }
    
    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $this->db->where('id', $id)->update($this->table, $data);
        
        if ($this->db->affected_rows() > 0) {
            log_activity('Item Updated [ID: ' . $id . ']');
            hooks()->do_action('after_my_module_item_updated', $id);
            return true;
        }
        return false;
    }
    
    public function delete($id)
    {
        hooks()->do_action('before_my_module_item_deleted', $id);
        
        $this->db->where('id', $id)->delete($this->table);
        
        if ($this->db->affected_rows() > 0) {
            log_activity('Item Deleted [ID: ' . $id . ']');
            return true;
        }
        return false;
    }
}
```

---

## Payment Gateway Development

### Gateway Library Structure
```php
// modules/my_gateway/libraries/My_gateway_gateway.php

<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_gateway_gateway extends App_gateway
{
    public function __construct()
    {
        parent::__construct();
        
        $this->setId('my_gateway');
        $this->setName('My Payment Gateway');
        $this->setSettings([
            [
                'name' => 'api_key',
                'label' => 'API Key',
                'type' => 'input',
                'encrypted' => true,
            ],
            [
                'name' => 'api_secret',
                'label' => 'API Secret',
                'type' => 'input',
                'encrypted' => true,
            ],
            [
                'name' => 'test_mode',
                'label' => 'Test Mode',
                'type' => 'yes_no',
                'default_value' => 1,
            ],
        ]);
    }
    
    public function process_payment($data)
    {
        $invoice = $data['invoice'];
        $amount = $data['amount'];
        
        // Implement payment logic
        // Redirect to gateway or process directly
        
        redirect(site_url('my_gateway/complete/' . $invoice->id));
    }
}
```

### Register Gateway
```php
// In module init file
register_payment_gateway('my_gateway', 'my_module');
```

---

## Client Area Development

### Client Controller
```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_module_client extends ClientsController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('my_module/my_module_model');
    }
    
    public function index()
    {
        $client_id = get_client_user_id();
        
        $data['items'] = $this->my_module_model->get_by_client($client_id);
        $data['title'] = _l('my_module_client_items');
        
        $this->data($data);
        $this->view('my_module/client/index');
        $this->layout();
    }
}
```

### Add Client Menu
```php
hooks()->add_action('clients_init', function() {
    if (is_client_logged_in()) {
        add_theme_menu_item('my-module', [
            'name' => _l('my_module'),
            'href' => site_url('my_module'),
            'position' => 50,
        ]);
    }
});
```

---

## Troubleshooting Guide

### Enable Debug Mode
```php
// In index.php, change:
define('ENVIRONMENT', 'production');
// To:
define('ENVIRONMENT', 'development');
```

### Common Issues

| Issue | Solution |
|-------|----------|
| 404 after install | Check `.htaccess`, enable `mod_rewrite` |
| Payment modes not showing | Check currency match, gateway active |
| Staff not receiving emails | Verify email settings, check spam |
| Memory allocation error | Add `php_flag apc.cache_by_default Off` to `.htaccess` |
| CSRF token mismatch | Ensure forms include `<?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>` |
| Module not appearing | Check folder name matches init file name |
| Language strings not loading | Verify file in correct language folder |

### Security Checklist
- ✅ Always use `db_prefix()` for table names
- ✅ Use Query Builder for all database queries
- ✅ Check permissions before actions
- ✅ Validate all input data
- ✅ Use CSRF tokens in forms
- ✅ Add `defined('BASEPATH') or exit()` to all files
- ✅ Prefix options with module name
