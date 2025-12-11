<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Installation Script
 * 
 * This file is executed when the module is activated.
 * Use this for:
 * - Creating database tables
 * - Adding default options/settings
 * - Setting up initial configuration
 * - Creating required directories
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
// CREATE DATABASE TABLES
// ============================================================================

/**
 * Main items table
 * Stores the primary records for this module
 */
if (!$CI->db->table_exists(db_prefix() . 'sample_module_items')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "sample_module_items` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(255) NOT NULL,
            `description` TEXT NULL,
            `status` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=active, 0=inactive',
            `client_id` INT(11) UNSIGNED NULL,
            `staff_id` INT(11) UNSIGNED NULL,
            `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
            `amount` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
            `custom_data` LONGTEXT NULL COMMENT 'JSON encoded custom fields',
            `sort_order` INT(11) NOT NULL DEFAULT 0,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
            `created_by` INT(11) UNSIGNED NULL,
            PRIMARY KEY (`id`),
            KEY `idx_status` (`status`),
            KEY `idx_client_id` (`client_id`),
            KEY `idx_staff_id` (`staff_id`),
            KEY `idx_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . " COLLATE=" . $CI->db->dbcollat . ";
    ");
}

/**
 * Settings/Configuration table
 * Stores additional settings specific to items
 */
if (!$CI->db->table_exists(db_prefix() . 'sample_module_settings')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "sample_module_settings` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `item_id` INT(11) UNSIGNED NOT NULL,
            `setting_key` VARCHAR(100) NOT NULL,
            `setting_value` TEXT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `idx_item_setting` (`item_id`, `setting_key`),
            CONSTRAINT `fk_sample_module_settings_item` 
                FOREIGN KEY (`item_id`) 
                REFERENCES `" . db_prefix() . "sample_module_items` (`id`) 
                ON DELETE CASCADE 
                ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . " COLLATE=" . $CI->db->dbcollat . ";
    ");
}

/**
 * Activity/Log table
 * Tracks all activities within the module
 */
if (!$CI->db->table_exists(db_prefix() . 'sample_module_activities')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "sample_module_activities` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `item_id` INT(11) UNSIGNED NULL,
            `action` VARCHAR(50) NOT NULL,
            `description` TEXT NULL,
            `old_value` TEXT NULL,
            `new_value` TEXT NULL,
            `staff_id` INT(11) UNSIGNED NULL,
            `ip_address` VARCHAR(45) NULL,
            `user_agent` VARCHAR(255) NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_item_id` (`item_id`),
            KEY `idx_action` (`action`),
            KEY `idx_staff_id` (`staff_id`),
            KEY `idx_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . " COLLATE=" . $CI->db->dbcollat . ";
    ");
}

/**
 * Attachments table
 * Stores file attachments related to items
 */
if (!$CI->db->table_exists(db_prefix() . 'sample_module_attachments')) {
    $CI->db->query("
        CREATE TABLE `" . db_prefix() . "sample_module_attachments` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `item_id` INT(11) UNSIGNED NOT NULL,
            `file_name` VARCHAR(255) NOT NULL,
            `file_type` VARCHAR(100) NULL,
            `file_size` INT(11) UNSIGNED NULL,
            `attachment_key` VARCHAR(32) NOT NULL,
            `external` ENUM('0', '1') NOT NULL DEFAULT '0',
            `external_link` TEXT NULL,
            `thumbnail_link` TEXT NULL,
            `visible_to_client` TINYINT(1) NOT NULL DEFAULT 0,
            `staff_id` INT(11) UNSIGNED NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_item_id` (`item_id`),
            KEY `idx_attachment_key` (`attachment_key`),
            CONSTRAINT `fk_sample_module_attachments_item` 
                FOREIGN KEY (`item_id`) 
                REFERENCES `" . db_prefix() . "sample_module_items` (`id`) 
                ON DELETE CASCADE 
                ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . " COLLATE=" . $CI->db->dbcollat . ";
    ");
}

// ============================================================================
// ADD DEFAULT OPTIONS
// ============================================================================

/**
 * General Settings
 */
$default_options = [
    // Basic Settings
    SAMPLE_MODULE_MODULE_NAME . '_enabled'                  => '1',
    SAMPLE_MODULE_MODULE_NAME . '_default_status'           => '1',
    SAMPLE_MODULE_MODULE_NAME . '_items_per_page'           => '25',
    
    // Feature Toggles
    SAMPLE_MODULE_MODULE_NAME . '_enable_client_area'       => '0',
    SAMPLE_MODULE_MODULE_NAME . '_enable_notifications'     => '1',
    SAMPLE_MODULE_MODULE_NAME . '_enable_email_alerts'      => '0',
    SAMPLE_MODULE_MODULE_NAME . '_enable_activity_logging'  => '1',
    
    // API Settings
    SAMPLE_MODULE_MODULE_NAME . '_api_enabled'              => '0',
    SAMPLE_MODULE_MODULE_NAME . '_api_key'                  => '',
    SAMPLE_MODULE_MODULE_NAME . '_api_secret'               => '',
    SAMPLE_MODULE_MODULE_NAME . '_api_webhook_url'          => '',
    
    // Display Settings
    SAMPLE_MODULE_MODULE_NAME . '_dashboard_widget_enabled' => '1',
    SAMPLE_MODULE_MODULE_NAME . '_show_in_menu'             => '1',
    
    // Notification Settings
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_create'         => '1',
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_update'         => '0',
    SAMPLE_MODULE_MODULE_NAME . '_notify_on_delete'         => '0',
    SAMPLE_MODULE_MODULE_NAME . '_notification_email'       => '',
    
    // Version tracking
    SAMPLE_MODULE_MODULE_NAME . '_db_version'               => SAMPLE_MODULE_VERSION,
    SAMPLE_MODULE_MODULE_NAME . '_installed_at'             => date('Y-m-d H:i:s'),
];

foreach ($default_options as $option_name => $option_value) {
    // Only add if option doesn't exist
    if (get_option($option_name) === false || get_option($option_name) === null) {
        add_option($option_name, $option_value);
    }
}

// ============================================================================
// CREATE UPLOAD DIRECTORIES
// ============================================================================

/**
 * Create module upload directory
 */
$upload_path = FCPATH . 'uploads/' . SAMPLE_MODULE_MODULE_NAME;

if (!is_dir($upload_path)) {
    mkdir($upload_path, 0755, true);
    
    // Create .htaccess for security
    $htaccess_content = "# Deny access to all files
<FilesMatch '.*'>
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Allow access to specific file types
<FilesMatch '\.(jpg|jpeg|png|gif|pdf|doc|docx|xls|xlsx)$'>
    Order Allow,Deny
    Allow from all
</FilesMatch>";
    
    file_put_contents($upload_path . '/.htaccess', $htaccess_content);
    
    // Create index.html to prevent directory listing
    file_put_contents($upload_path . '/index.html', '');
}

// ============================================================================
// ADD SAMPLE DATA (Optional - Remove in production)
// ============================================================================

/**
 * Uncomment below to add sample data for testing
 */
/*
$CI->db->insert(db_prefix() . 'sample_module_items', [
    'name'        => 'Sample Item 1',
    'description' => 'This is a sample item created during installation.',
    'status'      => 1,
    'priority'    => 'medium',
    'amount'      => 100.00,
    'created_by'  => get_staff_user_id(),
]);

$CI->db->insert(db_prefix() . 'sample_module_items', [
    'name'        => 'Sample Item 2',
    'description' => 'This is another sample item.',
    'status'      => 1,
    'priority'    => 'high',
    'amount'      => 250.00,
    'created_by'  => get_staff_user_id(),
]);
*/

// ============================================================================
// LOG INSTALLATION
// ============================================================================

log_activity('Sample Module [Installed] - Version ' . SAMPLE_MODULE_VERSION);
