<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module Helper Functions
 * @package Perfex CRM
 * @subpackage Sample Module
 */

// ============================================================================
// URL HELPERS
// ============================================================================

if (!function_exists('sample_module_admin_url')) {
    function sample_module_admin_url($path = '') {
        return admin_url(SAMPLE_MODULE_MODULE_NAME . ($path ? '/' . $path : ''));
    }
}

if (!function_exists('sample_module_asset_url')) {
    function sample_module_asset_url($file) {
        return SAMPLE_MODULE_URL . 'assets/' . $file . '?v=' . SAMPLE_MODULE_VERSION;
    }
}

// ============================================================================
// PERMISSION HELPERS
// ============================================================================

if (!function_exists('sample_module_can_view')) {
    function sample_module_can_view() {
        return has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'view');
    }
}

if (!function_exists('sample_module_can_create')) {
    function sample_module_can_create() {
        return has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'create');
    }
}

if (!function_exists('sample_module_can_edit')) {
    function sample_module_can_edit() {
        return has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'edit');
    }
}

if (!function_exists('sample_module_can_delete')) {
    function sample_module_can_delete() {
        return has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'delete');
    }
}

// ============================================================================
// OPTION HELPERS
// ============================================================================

if (!function_exists('sample_module_option')) {
    function sample_module_option($name, $default = '') {
        $value = get_option(SAMPLE_MODULE_MODULE_NAME . '_' . $name);
        return ($value !== false && $value !== null) ? $value : $default;
    }
}

if (!function_exists('sample_module_is_enabled')) {
    function sample_module_is_enabled() {
        return sample_module_option('enabled', '1') === '1';
    }
}

// ============================================================================
// FORMATTING HELPERS
// ============================================================================

if (!function_exists('sample_module_format_amount')) {
    function sample_module_format_amount($amount) {
        return app_format_money($amount, get_base_currency());
    }
}

if (!function_exists('sample_module_format_date')) {
    function sample_module_format_date($date) {
        return _d($date);
    }
}

if (!function_exists('sample_module_format_datetime')) {
    function sample_module_format_datetime($datetime) {
        return _dt($datetime);
    }
}

// ============================================================================
// STATUS BADGE HELPER
// ============================================================================

if (!function_exists('sample_module_status_badge')) {
    function sample_module_status_badge($status) {
        $label_data = sample_module_get_status_label($status);
        return '<span class="label label-' . $label_data['class'] . '">' . $label_data['label'] . '</span>';
    }
}

if (!function_exists('sample_module_priority_badge')) {
    function sample_module_priority_badge($priority) {
        $label_data = sample_module_get_priority_label($priority);
        return '<span class="label label-' . $label_data['class'] . '">' . $label_data['label'] . '</span>';
    }
}

// ============================================================================
// NOTIFICATION HELPERS
// ============================================================================

if (!function_exists('sample_module_notify')) {
    function sample_module_notify($staff_ids, $message, $link = '') {
        $CI = &get_instance();
        if (!is_array($staff_ids)) $staff_ids = [$staff_ids];
        foreach ($staff_ids as $staff_id) {
            add_notification([
                'description' => $message,
                'touserid' => $staff_id,
                'link' => $link,
            ]);
        }
    }
}

if (!function_exists('sample_module_send_email')) {
    function sample_module_send_email($to, $subject, $message) {
        $CI = &get_instance();
        $CI->load->library('email');
        $CI->email->from(get_option('smtp_email'), get_option('companyname'));
        $CI->email->to($to);
        $CI->email->subject($subject);
        $CI->email->message($message);
        return $CI->email->send();
    }
}

// ============================================================================
// DATA HELPERS
// ============================================================================

if (!function_exists('sample_module_get_item')) {
    function sample_module_get_item($id) {
        $CI = &get_instance();
        $CI->load->model('sample_module/sample_module_model');
        return $CI->sample_module_model->get($id);
    }
}

if (!function_exists('sample_module_count_items')) {
    function sample_module_count_items($filters = []) {
        $CI = &get_instance();
        $CI->load->model('sample_module/sample_module_model');
        return count($CI->sample_module_model->get_all($filters));
    }
}

// ============================================================================
// LOGGING HELPER
// ============================================================================

if (!function_exists('sample_module_log')) {
    function sample_module_log($message, $data = []) {
        if (SAMPLE_MODULE_DEBUG_MODE) {
            $log_message = '[Sample Module] ' . $message;
            if (!empty($data)) {
                $log_message .= ' | Data: ' . json_encode($data);
            }
            log_message('debug', $log_message);
        }
    }
}

// ============================================================================
// AJAX RESPONSE HELPERS
// ============================================================================

if (!function_exists('sample_module_json_success')) {
    function sample_module_json_success($message = '', $data = []) {
        echo json_encode(array_merge(['success' => true, 'message' => $message], $data));
        exit;
    }
}

if (!function_exists('sample_module_json_error')) {
    function sample_module_json_error($message = '', $data = []) {
        echo json_encode(array_merge(['success' => false, 'message' => $message], $data));
        exit;
    }
}
