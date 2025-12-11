<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
 * =============================================================================
 * Module Name: Sample Module
 * Description: A comprehensive boilerplate module for Perfex CRM 3.4.0
 * Version: 1.0.0
 * Requires at least: 3.4.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * =============================================================================
 * 
 * @package    Perfex CRM
 * @subpackage Sample Module
 * @since      1.0.0
 * @version    1.0.0
 * @author     Your Name
 * @copyright  Copyright (c) 2024, Your Company
 * @license    https://opensource.org/licenses/MIT MIT License
 * 
 * =============================================================================
 * CHANGELOG:
 * 
 * 1.0.0 - Initial release
 *   - Module structure setup
 *   - Admin area implementation
 *   - Settings page
 *   - Database tables
 * =============================================================================
 */

// ============================================================================
// MODULE CONSTANTS
// ============================================================================

/**
 * Module name constant - Used throughout the module
 */
define('SAMPLE_MODULE_MODULE_NAME', 'sample_module');

/**
 * Module path constant - Absolute path to module directory
 */
define('SAMPLE_MODULE_PATH', __DIR__);

/**
 * Module URL - URL to module assets
 */
define('SAMPLE_MODULE_URL', module_dir_url(SAMPLE_MODULE_MODULE_NAME));

/**
 * Module version - Current version number
 */
define('SAMPLE_MODULE_VERSION', '1.0.0');

/**
 * Minimum Perfex CRM version required
 */
define('SAMPLE_MODULE_MIN_VERSION', '3.4.0');

/**
 * Database table prefix for this module
 */
define('SAMPLE_MODULE_TABLE_PREFIX', 'tblsample_module_');

// ============================================================================
// LIFECYCLE HOOKS
// ============================================================================

/**
 * Module Activation Hook
 * 
 * Called when the module is activated.
 * Use this for:
 * - Creating database tables
 * - Adding default options
 * - Setting up initial configuration
 */
register_activation_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_activate');

function sample_module_activate()
{
    $CI = &get_instance();
    
    // Load the install file
    require_once(SAMPLE_MODULE_PATH . '/install.php');
    
    // Log the activation
    log_activity('Sample Module [Activated]');
    
    return true;
}

/**
 * Module Deactivation Hook
 * 
 * Called when the module is deactivated.
 * Use this for:
 * - Cleaning up temporary data
 * - Disabling scheduled tasks
 * - Note: Don't remove database tables here (use uninstall for that)
 */
register_deactivation_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_deactivate');

function sample_module_deactivate()
{
    log_activity('Sample Module [Deactivated]');
    
    return true;
}

/**
 * Module Uninstall Hook
 * 
 * Called when the module is completely removed.
 * Use this for:
 * - Removing database tables
 * - Deleting module options
 * - Cleaning up all module data
 */
register_uninstall_hook(SAMPLE_MODULE_MODULE_NAME, 'sample_module_uninstall');

function sample_module_uninstall()
{
    $CI = &get_instance();
    
    // Load the uninstall file
    require_once(SAMPLE_MODULE_PATH . '/uninstall.php');
    
    log_activity('Sample Module [Uninstalled]');
    
    return true;
}

// ============================================================================
// INCLUDE REQUIRED FILES
// ============================================================================

/**
 * Load helper functions
 */
if (file_exists(SAMPLE_MODULE_PATH . '/helpers/sample_module_helper.php')) {
    require_once(SAMPLE_MODULE_PATH . '/helpers/sample_module_helper.php');
}

/**
 * Load configuration
 */
if (file_exists(SAMPLE_MODULE_PATH . '/config.php')) {
    require_once(SAMPLE_MODULE_PATH . '/config.php');
}

// ============================================================================
// VERSION CHECK
// ============================================================================

/**
 * Check if Perfex CRM version meets minimum requirements
 */
if (!sample_module_check_version()) {
    // Version requirements not met, show admin notice
    hooks()->add_action('admin_notices', function() {
        echo '<div class="alert alert-danger">';
        echo _l('sample_module_version_error', SAMPLE_MODULE_MIN_VERSION);
        echo '</div>';
    });
    return; // Stop module initialization
}

// ============================================================================
// INITIALIZATION
// ============================================================================

/**
 * Initialize module on app_init hook
 */
hooks()->add_action('app_init', 'sample_module_init');

/**
 * Main module initialization function
 * Called on every page load when module is active
 */
function sample_module_init()
{
    $CI = &get_instance();
    
    // Load language files
    $CI->load->language(SAMPLE_MODULE_MODULE_NAME . '/' . SAMPLE_MODULE_MODULE_NAME);
    
    // Register permissions
    sample_module_register_permissions();
    
    // Register menu items
    sample_module_register_menu_items();
    
    // Register settings tab
    sample_module_register_settings_tab();
    
    // Load assets
    sample_module_load_assets();
    
    // Register custom hooks
    sample_module_register_hooks();
}

// ============================================================================
// PERMISSIONS
// ============================================================================

/**
 * Register module permissions
 * 
 * These permissions will appear in the staff permissions section
 */
function sample_module_register_permissions()
{
    $capabilities = [];
    
    $capabilities['capabilities'] = [
        'view'   => _l('permission_view') . ' (' . _l('permission_global') . ')',
        'create' => _l('permission_create'),
        'edit'   => _l('permission_edit'),
        'delete' => _l('permission_delete'),
    ];
    
    register_staff_capabilities(SAMPLE_MODULE_MODULE_NAME, $capabilities, _l('sample_module'));
}

// ============================================================================
// ADMIN MENU
// ============================================================================

/**
 * Register admin menu items
 */
function sample_module_register_menu_items()
{
    $CI = &get_instance();
    
    // Check if user has permission to view module
    if (!has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'view')) {
        return;
    }
    
    // Add main menu item
    $CI->app_menu->add_sidebar_menu_item(SAMPLE_MODULE_MODULE_NAME, [
        'slug'     => 'sample-module-menu',
        'name'     => _l('sample_module'),
        'icon'     => 'fa fa-puzzle-piece',
        'href'     => admin_url(SAMPLE_MODULE_MODULE_NAME),
        'position' => 50,
    ]);
    
    // Add submenu items (optional)
    $CI->app_menu->add_sidebar_children_item(SAMPLE_MODULE_MODULE_NAME, [
        'slug'     => 'sample-module-dashboard',
        'name'     => _l('sample_module_dashboard'),
        'href'     => admin_url(SAMPLE_MODULE_MODULE_NAME),
        'position' => 1,
    ]);
    
    $CI->app_menu->add_sidebar_children_item(SAMPLE_MODULE_MODULE_NAME, [
        'slug'     => 'sample-module-items',
        'name'     => _l('sample_module_items'),
        'href'     => admin_url(SAMPLE_MODULE_MODULE_NAME . '/items'),
        'position' => 2,
    ]);
    
    $CI->app_menu->add_sidebar_children_item(SAMPLE_MODULE_MODULE_NAME, [
        'slug'     => 'sample-module-settings',
        'name'     => _l('sample_module_settings'),
        'href'     => admin_url('settings?group=' . SAMPLE_MODULE_MODULE_NAME),
        'position' => 99,
    ]);
}

// ============================================================================
// SETTINGS TAB
// ============================================================================

/**
 * Register settings tab in Perfex CRM settings
 */
function sample_module_register_settings_tab()
{
    $CI = &get_instance();
    
    // Only add settings tab for administrators
    if (!is_admin()) {
        return;
    }
    
    $CI->app_tabs->add_settings_tab(SAMPLE_MODULE_MODULE_NAME, [
        'name'     => _l('sample_module_settings'),
        'view'     => SAMPLE_MODULE_MODULE_NAME . '/admin/settings',
        'position' => 50,
        'icon'     => 'fa fa-puzzle-piece',
    ]);
}

// ============================================================================
// ASSETS
// ============================================================================

/**
 * Load CSS and JavaScript assets
 */
function sample_module_load_assets()
{
    $CI = &get_instance();
    
    // Only load in admin area
    if (!is_admin_logged_in()) {
        return;
    }
    
    // Check if we're on module pages
    $uri = $CI->uri->uri_string();
    $is_module_page = strpos($uri, SAMPLE_MODULE_MODULE_NAME) !== false 
                      || (isset($_GET['group']) && $_GET['group'] === SAMPLE_MODULE_MODULE_NAME);
    
    if ($is_module_page) {
        // Add CSS
        $CI->app_css->add(
            SAMPLE_MODULE_MODULE_NAME . '-css',
            SAMPLE_MODULE_URL . 'assets/css/sample_module.css?v=' . SAMPLE_MODULE_VERSION
        );
        
        // Add JavaScript
        $CI->app_scripts->add(
            SAMPLE_MODULE_MODULE_NAME . '-js',
            SAMPLE_MODULE_URL . 'assets/js/sample_module.js?v=' . SAMPLE_MODULE_VERSION
        );
        
        // Add admin-specific JavaScript
        $CI->app_scripts->add(
            SAMPLE_MODULE_MODULE_NAME . '-admin-js',
            SAMPLE_MODULE_URL . 'assets/js/sample_module_admin.js?v=' . SAMPLE_MODULE_VERSION
        );
    }
}

// ============================================================================
// CUSTOM HOOKS
// ============================================================================

/**
 * Register custom hooks for integration with Perfex CRM
 */
function sample_module_register_hooks()
{
    // ========================================================================
    // CLIENT HOOKS
    // ========================================================================
    
    // After a client is added
    hooks()->add_action('after_client_added', 'sample_module_after_client_added');
    
    // After a client is updated
    hooks()->add_action('after_client_updated', 'sample_module_after_client_updated');
    
    // ========================================================================
    // INVOICE HOOKS
    // ========================================================================
    
    // After invoice is added
    hooks()->add_action('after_invoice_added', 'sample_module_after_invoice_added');
    
    // When invoice is paid
    hooks()->add_action('invoice_paid', 'sample_module_on_invoice_paid');
    
    // ========================================================================
    // LEAD HOOKS
    // ========================================================================
    
    // After lead is added
    hooks()->add_action('after_lead_added', 'sample_module_after_lead_added');
    
    // When lead is converted to customer
    hooks()->add_action('lead_converted_to_customer', 'sample_module_on_lead_converted');
    
    // ========================================================================
    // PROJECT HOOKS
    // ========================================================================
    
    // After project is added
    hooks()->add_action('after_project_added', 'sample_module_after_project_added');
    
    // ========================================================================
    // TASK HOOKS
    // ========================================================================
    
    // After task is added
    hooks()->add_action('after_task_added', 'sample_module_after_task_added');
    
    // When task status changes
    hooks()->add_action('task_status_changed', 'sample_module_on_task_status_changed');
    
    // ========================================================================
    // FILTER HOOKS (Modify data)
    // ========================================================================
    
    // Modify client data before adding
    hooks()->add_filter('before_client_added', 'sample_module_filter_client_data');
    
    // Modify PDF invoice data
    hooks()->add_filter('invoice_html_pdf_data', 'sample_module_filter_invoice_pdf');
    
    // ========================================================================
    // DASHBOARD WIDGETS
    // ========================================================================
    
    // Add custom dashboard widget
    hooks()->add_action('dashboard_sidebar', 'sample_module_dashboard_widget');
    
    // ========================================================================
    // CRON JOB
    // ========================================================================
    
    // Add cron job handler
    hooks()->add_action('after_cron_run', 'sample_module_cron_handler');
}

// ============================================================================
// HOOK CALLBACK FUNCTIONS
// ============================================================================

/**
 * Callback: After client is added
 * 
 * @param int $client_id The ID of the newly added client
 */
function sample_module_after_client_added($client_id)
{
    // Your logic here
    // Example: Send welcome email, create related records, etc.
}

/**
 * Callback: After client is updated
 * 
 * @param int $client_id The ID of the updated client
 */
function sample_module_after_client_updated($client_id)
{
    // Your logic here
}

/**
 * Callback: After invoice is added
 * 
 * @param int $invoice_id The ID of the newly added invoice
 */
function sample_module_after_invoice_added($invoice_id)
{
    // Your logic here
}

/**
 * Callback: When invoice is paid
 * 
 * @param int $invoice_id The ID of the paid invoice
 */
function sample_module_on_invoice_paid($invoice_id)
{
    // Your logic here
    // Example: Trigger fulfillment, update inventory, etc.
}

/**
 * Callback: After lead is added
 * 
 * @param int $lead_id The ID of the newly added lead
 */
function sample_module_after_lead_added($lead_id)
{
    // Your logic here
}

/**
 * Callback: When lead is converted to customer
 * 
 * @param array $data Contains lead_id and client_id
 */
function sample_module_on_lead_converted($data)
{
    $lead_id = $data['lead_id'];
    $client_id = $data['client_id'];
    // Your logic here
}

/**
 * Callback: After project is added
 * 
 * @param int $project_id The ID of the newly added project
 */
function sample_module_after_project_added($project_id)
{
    // Your logic here
}

/**
 * Callback: After task is added
 * 
 * @param int $task_id The ID of the newly added task
 */
function sample_module_after_task_added($task_id)
{
    // Your logic here
}

/**
 * Callback: When task status changes
 * 
 * @param array $data Contains task_id, old_status, new_status
 */
function sample_module_on_task_status_changed($data)
{
    // Your logic here
}

/**
 * Filter: Modify client data before adding
 * 
 * @param array $data Client data array
 * @return array Modified client data
 */
function sample_module_filter_client_data($data)
{
    // Modify $data as needed
    return $data;
}

/**
 * Filter: Modify invoice PDF data
 * 
 * @param array $data PDF data array
 * @return array Modified PDF data
 */
function sample_module_filter_invoice_pdf($data)
{
    // Modify $data as needed
    return $data;
}

/**
 * Dashboard widget callback
 */
function sample_module_dashboard_widget()
{
    if (!has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'view')) {
        return;
    }
    
    $CI = &get_instance();
    
    // Load the dashboard widget view
    echo $CI->load->view(SAMPLE_MODULE_MODULE_NAME . '/admin/partials/dashboard_widget', [], true);
}

/**
 * Cron job handler
 * Called automatically by Perfex CRM cron
 */
function sample_module_cron_handler()
{
    // Your scheduled tasks here
    // Example: Clean up old data, send scheduled notifications, etc.
}

// ============================================================================
// CLIENT AREA
// ============================================================================

/**
 * Register client area pages (if your module has client-facing features)
 */
hooks()->add_action('clients_init', 'sample_module_clients_init');

function sample_module_clients_init()
{
    // Check if client area features are enabled
    if (get_option(SAMPLE_MODULE_MODULE_NAME . '_enable_client_area') !== '1') {
        return;
    }
    
    // Add client area routes/pages here if needed
}

// ============================================================================
// REST API
// ============================================================================

/**
 * Register REST API endpoints
 */
hooks()->add_action('rest_api_init', 'sample_module_register_api_routes');

function sample_module_register_api_routes()
{
    // Your API routes here
    // This requires additional API configuration in Perfex CRM
}
