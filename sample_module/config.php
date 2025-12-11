<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Configuration File
 * 
 * This file contains all configuration constants and settings
 * that can be customized for your module.
 * 
 * @package    Perfex CRM
 * @subpackage Sample Module
 * @since      1.0.0
 */

// ============================================================================
// MODULE METADATA
// ============================================================================

/**
 * Module author information
 */
define('SAMPLE_MODULE_AUTHOR', 'Your Name');
define('SAMPLE_MODULE_AUTHOR_URI', 'https://yourwebsite.com');
define('SAMPLE_MODULE_AUTHOR_EMAIL', 'your.email@example.com');

/**
 * Module support and documentation URLs
 */
define('SAMPLE_MODULE_DOCS_URL', 'https://yourwebsite.com/docs/sample-module');
define('SAMPLE_MODULE_SUPPORT_URL', 'https://yourwebsite.com/support');
define('SAMPLE_MODULE_CHANGELOG_URL', 'https://yourwebsite.com/changelog/sample-module');

// ============================================================================
// FEATURE FLAGS
// ============================================================================

/**
 * Enable/disable features during development
 */
define('SAMPLE_MODULE_DEBUG_MODE', ENVIRONMENT !== 'production');
define('SAMPLE_MODULE_ENABLE_API', true);
define('SAMPLE_MODULE_ENABLE_CLIENT_AREA', true);
define('SAMPLE_MODULE_ENABLE_WEBHOOKS', true);
define('SAMPLE_MODULE_ENABLE_CRON', true);

// ============================================================================
// LIMITS AND DEFAULTS
// ============================================================================

/**
 * Pagination defaults
 */
define('SAMPLE_MODULE_DEFAULT_PER_PAGE', 25);
define('SAMPLE_MODULE_MAX_PER_PAGE', 100);

/**
 * File upload limits
 */
define('SAMPLE_MODULE_MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB in bytes
define('SAMPLE_MODULE_ALLOWED_FILE_TYPES', 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,csv,txt,zip');
define('SAMPLE_MODULE_MAX_FILES_PER_ITEM', 10);

/**
 * Cache settings
 */
define('SAMPLE_MODULE_CACHE_ENABLED', true);
define('SAMPLE_MODULE_CACHE_TTL', 3600); // 1 hour in seconds

// ============================================================================
// STATUS CONSTANTS
// ============================================================================

/**
 * Item status codes
 */
define('SAMPLE_MODULE_STATUS_INACTIVE', 0);
define('SAMPLE_MODULE_STATUS_ACTIVE', 1);
define('SAMPLE_MODULE_STATUS_PENDING', 2);
define('SAMPLE_MODULE_STATUS_COMPLETED', 3);
define('SAMPLE_MODULE_STATUS_CANCELLED', 4);
define('SAMPLE_MODULE_STATUS_ARCHIVED', 5);

/**
 * Priority constants
 */
define('SAMPLE_MODULE_PRIORITY_LOW', 'low');
define('SAMPLE_MODULE_PRIORITY_MEDIUM', 'medium');
define('SAMPLE_MODULE_PRIORITY_HIGH', 'high');
define('SAMPLE_MODULE_PRIORITY_URGENT', 'urgent');

// ============================================================================
// STATUS AND PRIORITY ARRAYS (For dropdowns and labels)
// ============================================================================

/**
 * Get status options array
 * 
 * @return array
 */
function sample_module_get_statuses()
{
    return [
        SAMPLE_MODULE_STATUS_INACTIVE  => _l('sample_module_status_inactive'),
        SAMPLE_MODULE_STATUS_ACTIVE    => _l('sample_module_status_active'),
        SAMPLE_MODULE_STATUS_PENDING   => _l('sample_module_status_pending'),
        SAMPLE_MODULE_STATUS_COMPLETED => _l('sample_module_status_completed'),
        SAMPLE_MODULE_STATUS_CANCELLED => _l('sample_module_status_cancelled'),
        SAMPLE_MODULE_STATUS_ARCHIVED  => _l('sample_module_status_archived'),
    ];
}

/**
 * Get status label with color class
 * 
 * @param int $status
 * @return array ['label' => string, 'class' => string]
 */
function sample_module_get_status_label($status)
{
    $labels = [
        SAMPLE_MODULE_STATUS_INACTIVE  => ['label' => _l('sample_module_status_inactive'),  'class' => 'default'],
        SAMPLE_MODULE_STATUS_ACTIVE    => ['label' => _l('sample_module_status_active'),    'class' => 'success'],
        SAMPLE_MODULE_STATUS_PENDING   => ['label' => _l('sample_module_status_pending'),   'class' => 'warning'],
        SAMPLE_MODULE_STATUS_COMPLETED => ['label' => _l('sample_module_status_completed'), 'class' => 'primary'],
        SAMPLE_MODULE_STATUS_CANCELLED => ['label' => _l('sample_module_status_cancelled'), 'class' => 'danger'],
        SAMPLE_MODULE_STATUS_ARCHIVED  => ['label' => _l('sample_module_status_archived'),  'class' => 'info'],
    ];
    
    return $labels[$status] ?? ['label' => _l('sample_module_status_unknown'), 'class' => 'default'];
}

/**
 * Get priority options array
 * 
 * @return array
 */
function sample_module_get_priorities()
{
    return [
        SAMPLE_MODULE_PRIORITY_LOW    => _l('sample_module_priority_low'),
        SAMPLE_MODULE_PRIORITY_MEDIUM => _l('sample_module_priority_medium'),
        SAMPLE_MODULE_PRIORITY_HIGH   => _l('sample_module_priority_high'),
        SAMPLE_MODULE_PRIORITY_URGENT => _l('sample_module_priority_urgent'),
    ];
}

/**
 * Get priority label with color class
 * 
 * @param string $priority
 * @return array ['label' => string, 'class' => string]
 */
function sample_module_get_priority_label($priority)
{
    $labels = [
        SAMPLE_MODULE_PRIORITY_LOW    => ['label' => _l('sample_module_priority_low'),    'class' => 'default'],
        SAMPLE_MODULE_PRIORITY_MEDIUM => ['label' => _l('sample_module_priority_medium'), 'class' => 'info'],
        SAMPLE_MODULE_PRIORITY_HIGH   => ['label' => _l('sample_module_priority_high'),   'class' => 'warning'],
        SAMPLE_MODULE_PRIORITY_URGENT => ['label' => _l('sample_module_priority_urgent'), 'class' => 'danger'],
    ];
    
    return $labels[$priority] ?? ['label' => _l('sample_module_priority_unknown'), 'class' => 'default'];
}

// ============================================================================
// API CONFIGURATION
// ============================================================================

/**
 * API settings
 */
define('SAMPLE_MODULE_API_VERSION', 'v1');
define('SAMPLE_MODULE_API_RATE_LIMIT', 100); // Requests per minute
define('SAMPLE_MODULE_API_TIMEOUT', 30); // Seconds

// ============================================================================
// NOTIFICATION TEMPLATES
// ============================================================================

/**
 * Email template slugs
 */
define('SAMPLE_MODULE_EMAIL_TEMPLATE_NEW_ITEM', 'sample_module_new_item');
define('SAMPLE_MODULE_EMAIL_TEMPLATE_ITEM_UPDATED', 'sample_module_item_updated');
define('SAMPLE_MODULE_EMAIL_TEMPLATE_ITEM_COMPLETED', 'sample_module_item_completed');
define('SAMPLE_MODULE_EMAIL_TEMPLATE_ITEM_DELETED', 'sample_module_item_deleted');

// ============================================================================
// PERMISSION KEYS
// ============================================================================

/**
 * Permission feature name
 */
define('SAMPLE_MODULE_PERMISSION_FEATURE', SAMPLE_MODULE_MODULE_NAME);

/**
 * Individual permission capabilities
 */
define('SAMPLE_MODULE_PERMISSION_VIEW', 'view');
define('SAMPLE_MODULE_PERMISSION_CREATE', 'create');
define('SAMPLE_MODULE_PERMISSION_EDIT', 'edit');
define('SAMPLE_MODULE_PERMISSION_DELETE', 'delete');

// ============================================================================
// VERSION COMPATIBILITY
// ============================================================================

/**
 * Helper function to check version compatibility
 * 
 * @return bool
 */
function sample_module_check_version()
{
    $current_version = get_current_db_version();
    $min_version = SAMPLE_MODULE_MIN_VERSION;
    
    return version_compare($current_version, $min_version, '>=');
}
