<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module Items DataTable
 * 
 * This file handles the server-side DataTable processing
 * for the items list view.
 */

// Check permissions
if (!has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'view')) {
    ajax_access_denied();
}

// Get filter values
$status_filter = $this->ci->input->post('status_filter');
$priority_filter = $this->ci->input->post('priority_filter');

// Build base query
$aColumns = [
    'id',
    'name', 
    'status',
    'priority',
    'client_id',
    'amount',
    'created_at',
];

$sIndexColumn = 'id';
$sTable = db_prefix() . 'sample_module_items';

$join = [];
$where = [];

// Apply filters
if ($status_filter !== '' && $status_filter !== null) {
    array_push($where, 'AND status = ' . (int)$status_filter);
}

if ($priority_filter !== '' && $priority_filter !== null) {
    array_push($where, 'AND priority = "' . $this->ci->db->escape_str($priority_filter) . '"');
}

// Get data
$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'id',
    'name',
    'description',
    'status',
    'priority',
    'client_id',
    'staff_id',
    'amount',
    'created_at',
    'created_by'
]);

$output = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    
    // Checkbox for bulk selection
    $row[] = '<div class="checkbox"><input type="checkbox" class="mass_select" data-id="' . $aRow['id'] . '" value="' . $aRow['id'] . '"><label></label></div>';
    
    // ID
    $row[] = $aRow['id'];
    
    // Name with link
    $name = '<a href="' . admin_url(SAMPLE_MODULE_MODULE_NAME . '/view/' . $aRow['id']) . '">' . htmlspecialchars($aRow['name']) . '</a>';
    $row[] = $name;
    
    // Status badge
    $status_data = sample_module_get_status_label($aRow['status']);
    $row[] = '<span class="label label-' . $status_data['class'] . '">' . $status_data['label'] . '</span>';
    
    // Priority badge
    $priority_data = sample_module_get_priority_label($aRow['priority']);
    $row[] = '<span class="label label-' . $priority_data['class'] . '">' . $priority_data['label'] . '</span>';
    
    // Client
    if ($aRow['client_id']) {
        $client = get_client($aRow['client_id']);
        $row[] = $client ? '<a href="' . admin_url('clients/client/' . $aRow['client_id']) . '">' . $client->company . '</a>' : '-';
    } else {
        $row[] = '-';
    }
    
    // Amount
    $row[] = app_format_money($aRow['amount'], get_base_currency());
    
    // Created date
    $row[] = _dt($aRow['created_at']);
    
    // Actions
    $actions = '<div class="btn-group pull-right">';
    
    // View button
    $actions .= '<a href="' . admin_url(SAMPLE_MODULE_MODULE_NAME . '/view/' . $aRow['id']) . '" class="btn btn-default btn-icon" title="' . _l('view') . '"><i class="fa fa-eye"></i></a>';
    
    // Edit button
    if (has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'edit')) {
        $actions .= '<a href="' . admin_url(SAMPLE_MODULE_MODULE_NAME . '/edit/' . $aRow['id']) . '" class="btn btn-default btn-icon" title="' . _l('edit') . '"><i class="fa fa-pencil"></i></a>';
    }
    
    // Delete button
    if (has_permission(SAMPLE_MODULE_MODULE_NAME, '', 'delete')) {
        $actions .= '<a href="' . admin_url(SAMPLE_MODULE_MODULE_NAME . '/delete/' . $aRow['id']) . '" class="btn btn-danger btn-icon _delete" title="' . _l('delete') . '"><i class="fa fa-trash"></i></a>';
    }
    
    $actions .= '</div>';
    $row[] = $actions;
    
    // Add options for DataTables
    $row['DT_RowClass'] = 'has_row_options';
    
    $output['aaData'][] = $row;
}

echo json_encode($output);
