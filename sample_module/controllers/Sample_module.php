<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Admin Controller
 * 
 * Handles all admin area requests for this module.
 * 
 * @package    Perfex CRM
 * @subpackage Sample Module
 * @since      1.0.0
 */
class Sample_module extends AdminController
{
    /**
     * Module name constant
     * @var string
     */
    private $module_name = SAMPLE_MODULE_MODULE_NAME;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        
        // Load model
        $this->load->model('sample_module/sample_module_model');
        
        // Load language
        $this->load->language($this->module_name . '/' . $this->module_name);
        
        // Load helper
        $this->load->helper($this->module_name . '/' . $this->module_name);
    }
    
    // ========================================================================
    // MAIN PAGES
    // ========================================================================
    
    /**
     * Dashboard / Index page
     */
    public function index()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            access_denied($this->module_name);
        }
        
        // Get dashboard statistics
        $data['stats'] = $this->sample_module_model->get_dashboard_stats();
        
        // Get recent items
        $data['recent_items'] = $this->sample_module_model->get_recent_items(10);
        
        // Get activities
        $data['activities'] = $this->sample_module_model->get_recent_activities(20);
        
        // Page title
        $data['title'] = _l('sample_module_dashboard');
        
        // Breadcrumb
        $data['bodyclass'] = 'sample-module-dashboard';
        
        $this->load->view($this->module_name . '/admin/dashboard', $data);
    }
    
    /**
     * Items list page
     */
    public function items()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            access_denied($this->module_name);
        }
        
        $data['title'] = _l('sample_module_items');
        $data['statuses'] = sample_module_get_statuses();
        $data['priorities'] = sample_module_get_priorities();
        
        $this->load->view($this->module_name . '/admin/list', $data);
    }
    
    /**
     * Create new item page
     */
    public function create()
    {
        if (!has_permission($this->module_name, '', 'create')) {
            access_denied($this->module_name);
        }
        
        $data['title'] = _l('sample_module_create_item');
        $data['statuses'] = sample_module_get_statuses();
        $data['priorities'] = sample_module_get_priorities();
        $data['clients'] = $this->clients_model->get();
        $data['staff'] = $this->staff_model->get();
        
        $this->load->view($this->module_name . '/admin/form', $data);
    }
    
    /**
     * Edit item page
     * 
     * @param int $id Item ID
     */
    public function edit($id)
    {
        if (!has_permission($this->module_name, '', 'edit')) {
            access_denied($this->module_name);
        }
        
        $item = $this->sample_module_model->get($id);
        
        if (!$item) {
            set_alert('warning', _l('sample_module_item_not_found'));
            redirect(admin_url($this->module_name . '/items'));
        }
        
        $data['item'] = $item;
        $data['title'] = _l('sample_module_edit_item') . ' - ' . $item->name;
        $data['statuses'] = sample_module_get_statuses();
        $data['priorities'] = sample_module_get_priorities();
        $data['clients'] = $this->clients_model->get();
        $data['staff'] = $this->staff_model->get();
        $data['attachments'] = $this->sample_module_model->get_attachments($id);
        $data['activities'] = $this->sample_module_model->get_activities($id);
        
        $this->load->view($this->module_name . '/admin/form', $data);
    }
    
    /**
     * View item page
     * 
     * @param int $id Item ID
     */
    public function view($id)
    {
        if (!has_permission($this->module_name, '', 'view')) {
            access_denied($this->module_name);
        }
        
        $item = $this->sample_module_model->get($id);
        
        if (!$item) {
            set_alert('warning', _l('sample_module_item_not_found'));
            redirect(admin_url($this->module_name . '/items'));
        }
        
        $data['item'] = $item;
        $data['title'] = $item->name;
        $data['attachments'] = $this->sample_module_model->get_attachments($id);
        $data['activities'] = $this->sample_module_model->get_activities($id);
        
        $this->load->view($this->module_name . '/admin/view', $data);
    }
    
    // ========================================================================
    // CRUD OPERATIONS (Form Processing)
    // ========================================================================
    
    /**
     * Save item (Create/Update)
     */
    public function save()
    {
        // Get item ID (if updating)
        $id = $this->input->post('id');
        
        // Check permissions
        if ($id) {
            if (!has_permission($this->module_name, '', 'edit')) {
                access_denied($this->module_name);
            }
        } else {
            if (!has_permission($this->module_name, '', 'create')) {
                access_denied($this->module_name);
            }
        }
        
        // Validate CSRF
        if (!$this->security->verify_csrf_token_name()) {
            set_alert('danger', _l('csrf_token_invalid'));
            redirect(admin_url($this->module_name));
        }
        
        // Prepare data
        $data = [
            'name'        => $this->input->post('name', true),
            'description' => $this->input->post('description', true),
            'status'      => $this->input->post('status'),
            'priority'    => $this->input->post('priority'),
            'client_id'   => $this->input->post('client_id') ?: null,
            'staff_id'    => $this->input->post('staff_id') ?: null,
            'amount'      => $this->input->post('amount') ?: 0,
        ];
        
        // Custom data (JSON)
        $custom_fields = $this->input->post('custom_fields');
        if ($custom_fields && is_array($custom_fields)) {
            $data['custom_data'] = json_encode($custom_fields);
        }
        
        // Save
        if ($id) {
            // Update
            $success = $this->sample_module_model->update($id, $data);
            
            if ($success) {
                set_alert('success', _l('sample_module_item_updated'));
            } else {
                set_alert('danger', _l('sample_module_item_update_failed'));
            }
            
            redirect(admin_url($this->module_name . '/edit/' . $id));
        } else {
            // Create
            $data['created_by'] = get_staff_user_id();
            
            $insert_id = $this->sample_module_model->create($data);
            
            if ($insert_id) {
                set_alert('success', _l('sample_module_item_created'));
                redirect(admin_url($this->module_name . '/edit/' . $insert_id));
            } else {
                set_alert('danger', _l('sample_module_item_create_failed'));
                redirect(admin_url($this->module_name . '/create'));
            }
        }
    }
    
    /**
     * Delete item
     * 
     * @param int $id Item ID
     */
    public function delete($id)
    {
        if (!has_permission($this->module_name, '', 'delete')) {
            access_denied($this->module_name);
        }
        
        if (!$id) {
            redirect(admin_url($this->module_name . '/items'));
        }
        
        $success = $this->sample_module_model->delete($id);
        
        if ($success) {
            set_alert('success', _l('sample_module_item_deleted'));
        } else {
            set_alert('danger', _l('sample_module_item_delete_failed'));
        }
        
        redirect(admin_url($this->module_name . '/items'));
    }
    
    // ========================================================================
    // AJAX HANDLERS
    // ========================================================================
    
    /**
     * DataTables AJAX handler for items list
     */
    public function table()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            ajax_access_denied();
        }
        
        $this->app->get_table_data($this->module_name . '/items_table');
    }
    
    /**
     * AJAX: Get item details
     */
    public function ajax_get_item()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        
        $id = $this->input->post('id');
        $item = $this->sample_module_model->get($id);
        
        if ($item) {
            echo json_encode(['success' => true, 'data' => $item]);
        } else {
            echo json_encode(['success' => false, 'message' => _l('sample_module_item_not_found')]);
        }
    }
    
    /**
     * AJAX: Update item status
     */
    public function ajax_update_status()
    {
        if (!has_permission($this->module_name, '', 'edit')) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        $success = $this->sample_module_model->update($id, ['status' => $status]);
        
        if ($success) {
            echo json_encode([
                'success' => true, 
                'message' => _l('sample_module_status_updated')
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => _l('sample_module_status_update_failed')
            ]);
        }
    }
    
    /**
     * AJAX: Bulk actions
     */
    public function ajax_bulk_action()
    {
        if (!has_permission($this->module_name, '', 'edit')) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        
        $ids = $this->input->post('ids');
        $action = $this->input->post('action');
        
        if (!is_array($ids) || empty($ids)) {
            echo json_encode(['success' => false, 'message' => _l('sample_module_no_items_selected')]);
            return;
        }
        
        $result = $this->sample_module_model->bulk_action($ids, $action);
        
        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => _l('sample_module_bulk_action_success')
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => _l('sample_module_bulk_action_failed')
            ]);
        }
    }
    
    /**
     * AJAX: Upload attachment
     */
    public function ajax_upload_attachment()
    {
        if (!has_permission($this->module_name, '', 'edit')) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        
        $item_id = $this->input->post('item_id');
        
        if (!$item_id) {
            echo json_encode(['success' => false, 'message' => _l('sample_module_item_id_required')]);
            return;
        }
        
        $result = $this->sample_module_model->handle_file_upload($item_id);
        
        echo json_encode($result);
    }
    
    /**
     * AJAX: Delete attachment
     */
    public function ajax_delete_attachment()
    {
        if (!has_permission($this->module_name, '', 'delete')) {
            echo json_encode(['success' => false, 'message' => _l('access_denied')]);
            return;
        }
        
        $attachment_id = $this->input->post('attachment_id');
        
        $result = $this->sample_module_model->delete_attachment($attachment_id);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => _l('sample_module_attachment_deleted')]);
        } else {
            echo json_encode(['success' => false, 'message' => _l('sample_module_attachment_delete_failed')]);
        }
    }
    
    /**
     * AJAX: Search items (for autocomplete)
     */
    public function ajax_search()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            echo json_encode([]);
            return;
        }
        
        $query = $this->input->get('q');
        $limit = $this->input->get('limit') ?: 10;
        
        $results = $this->sample_module_model->search($query, $limit);
        
        echo json_encode($results);
    }
    
    // ========================================================================
    // EXPORT & REPORTS
    // ========================================================================
    
    /**
     * Export items to CSV
     */
    public function export_csv()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            access_denied($this->module_name);
        }
        
        $filters = [
            'status'   => $this->input->get('status'),
            'priority' => $this->input->get('priority'),
            'from'     => $this->input->get('from'),
            'to'       => $this->input->get('to'),
        ];
        
        $items = $this->sample_module_model->get_all($filters);
        
        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $this->module_name . '_export_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, [
            'ID',
            'Name',
            'Description',
            'Status',
            'Priority',
            'Amount',
            'Created At',
            'Created By'
        ]);
        
        // Data rows
        foreach ($items as $item) {
            fputcsv($output, [
                $item->id,
                $item->name,
                strip_tags($item->description),
                sample_module_get_status_label($item->status)['label'],
                sample_module_get_priority_label($item->priority)['label'],
                $item->amount,
                $item->created_at,
                get_staff_full_name($item->created_by)
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Export items to PDF
     */
    public function export_pdf()
    {
        if (!has_permission($this->module_name, '', 'view')) {
            access_denied($this->module_name);
        }
        
        $filters = [
            'status'   => $this->input->get('status'),
            'priority' => $this->input->get('priority'),
            'from'     => $this->input->get('from'),
            'to'       => $this->input->get('to'),
        ];
        
        $items = $this->sample_module_model->get_all($filters);
        
        $data['items'] = $items;
        $data['title'] = _l('sample_module_export_report');
        
        // Use Perfex CRM's PDF library
        $this->load->library('pdf');
        
        $html = $this->load->view($this->module_name . '/admin/partials/export_pdf', $data, true);
        
        $this->pdf->load_html($html);
        $this->pdf->render();
        $this->pdf->stream($this->module_name . '_export_' . date('Y-m-d') . '.pdf');
    }
}
