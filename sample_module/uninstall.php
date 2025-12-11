<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Uninstallation Script
 * 
 * This file is executed when the module is completely removed.
 * Use this for:
 * - Dropping database tables
 * - Removing module options
 * - Cleaning up uploaded files
 * - Removing any scheduled tasks
 * 
 * WARNING: This action is irreversible!
 * All module data will be permanently deleted.
 * 
 * @package    Perfex CRM
 * @subpackage Sample Module
 * @since      1.0.0
 */

// ============================================================================
// GET CODEIGNITER INSTANCE
// ============================================================================

$CI = &get_instance();

// ============================================================================
// DROP DATABASE TABLES
// ============================================================================

/**
 * Drop tables in reverse order of dependencies
 * (tables with foreign keys should be dropped first)
 */

// Drop attachments table
if ($CI->db->table_exists(db_prefix() . 'sample_module_attachments')) {
    $CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "sample_module_attachments`");
}

// Drop activities table
if ($CI->db->table_exists(db_prefix() . 'sample_module_activities')) {
    $CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "sample_module_activities`");
}

// Drop settings table
if ($CI->db->table_exists(db_prefix() . 'sample_module_settings')) {
    $CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "sample_module_settings`");
}

// Drop main items table (last, as other tables reference it)
if ($CI->db->table_exists(db_prefix() . 'sample_module_items')) {
    $CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "sample_module_items`");
}

// ============================================================================
// REMOVE MODULE OPTIONS
// ============================================================================

/**
 * Remove all module options from the options table
 */
$module_options = [
    SAMPLE_MODULE_MODULE_NAME . '_enabled',
    SAMPLE_MODULE_MODULE_NAME . '_default_status',
    SAMPLE_MODULE_MODULE_NAME . '_items_per_page',
    SAMPLE_MODULE_MODULE_NAME . '_enable_client_area',
    SAMPLE_MODULE_MODULE_NAME . '_enable_notifications',
    SAMPLE_MODULE_MODULE_NAME . '_enable_email_alerts',
    SAMPLE_MODULE_MODULE_NAME . '_enable_activity_logging',
    SAMPLE_MODULE_MODULE_NAME . '_api_enabled',
    SAMPLE_MODULE_MODULE_NAME . '_api_key',
    SAMPLE_MODULE_MODULE_NAME . '_api_secret',
    SAMPLE_MODULE_MODULE_NAME . '_api_webhook_url',
    SAMPLE_MODULE_MODULE_NAME . '_dashboard_widget_enabled',
    SAMPLE_MODULE_MODULE_NAME . '_show_in_menu',
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_create',
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_update',
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_delete',
    SAMPLE_MODULE_MODULE_NAME . '_notification_email',
    SAMPLE_MODULE_MODULE_NAME . '_db_version',
    SAMPLE_MODULE_MODULE_NAME . '_installed_at',
];

foreach ($module_options as $option_name) {
    delete_option($option_name);
}

// ============================================================================
// REMOVE UPLOADED FILES
// ============================================================================

/**
 * Delete all uploaded files for this module
 */
$upload_path = FCPATH . 'uploads/' . SAMPLE_MODULE_MODULE_NAME;

if (is_dir($upload_path)) {
    // Helper function to recursively delete directory
    function sample_module_delete_directory($dir) {
        if (!is_dir($dir)) {
            return false;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            
            if (is_dir($path)) {
                sample_module_delete_directory($path);
            } else {
                @unlink($path);
            }
        }
        
        return @rmdir($dir);
    }
    
    sample_module_delete_directory($upload_path);
}

// ============================================================================
// REMOVE STAFF PERMISSIONS
// ============================================================================

/**
 * Remove all staff permissions related to this module
 */
$CI->db->where('feature', SAMPLE_MODULE_MODULE_NAME);
$CI->db->delete(db_prefix() . 'staff_permissions');

// ============================================================================
// CLEAN UP ACTIVITY LOG (Optional)
// ============================================================================

/**
 * Optionally remove activity log entries
 * Uncomment if you want to clean up activity logs
 */
/*
$CI->db->like('description', 'Sample Module');
$CI->db->delete(db_prefix() . 'activity_log');
*/

// ============================================================================
// LOG UNINSTALLATION
// ============================================================================

log_activity('Sample Module [Uninstalled] - All data has been removed');
