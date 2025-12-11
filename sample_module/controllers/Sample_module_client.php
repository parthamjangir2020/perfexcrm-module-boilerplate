<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Client Area Controller
 * 
 * Handles all client portal requests for this module.
 * 
 * @package    Perfex CRM
 * @subpackage Sample Module
 * @since      1.0.0
 */
class Sample_module_client extends ClientsController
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
        
        // Check if client area is enabled
        if (get_option($this->module_name . '_enable_client_area') !== '1') {
            show_404();
        }
        
        // Load model
        $this->load->model('sample_module/sample_module_model');
        
        // Load language
        $this->load->language($this->module_name . '/' . $this->module_name);
        
        // Load helper
        $this->load->helper($this->module_name . '/' . $this->module_name);
    }
    
    // ========================================================================
    // CLIENT AREA PAGES
    // ========================================================================
    
    /**
     * Client area index page
     * Shows items related to the logged-in client
     */
    public function index()
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            redirect(site_url('authentication/login'));
        }
        
        // Get client's items
        $data['items'] = $this->sample_module_model->get_client_items($client_id);
        
        // Get statistics
        $data['stats'] = $this->sample_module_model->get_client_stats($client_id);
        
        // Page data
        $data['title'] = _l('sample_module');
        $data['bodyclass'] = 'sample-module-client';
        
        $this->data($data);
        $this->view($this->module_name . '/client/index');
        $this->layout();
    }
    
    /**
     * View single item
     * 
     * @param int $id Item ID
     */
    public function view($id)
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            redirect(site_url('authentication/login'));
        }
        
        // Get item and verify ownership
        $item = $this->sample_module_model->get($id);
        
        if (!$item || $item->client_id != $client_id) {
            show_404();
        }
        
        // Get attachments visible to client
        $data['attachments'] = $this->sample_module_model->get_client_attachments($id);
        
        $data['item'] = $item;
        $data['title'] = $item->name;
        
        $this->data($data);
        $this->view($this->module_name . '/client/view');
        $this->layout();
    }
    
    /**
     * Submit new item request (if enabled)
     */
    public function submit()
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            redirect(site_url('authentication/login'));
        }
        
        // Check if client submissions are allowed
        if (get_option($this->module_name . '_allow_client_submissions') !== '1') {
            show_404();
        }
        
        if ($this->input->post()) {
            // Process submission
            $data = [
                'name'        => $this->input->post('name', true),
                'description' => $this->input->post('description', true),
                'client_id'   => $client_id,
                'status'      => SAMPLE_MODULE_STATUS_PENDING, // Pending by default
                'priority'    => $this->input->post('priority') ?: SAMPLE_MODULE_PRIORITY_MEDIUM,
            ];
            
            $insert_id = $this->sample_module_model->create($data);
            
            if ($insert_id) {
                // Handle file upload if any
                if (!empty($_FILES['attachment']['name'])) {
                    $this->sample_module_model->handle_file_upload($insert_id, true); // Client upload
                }
                
                set_alert('success', _l('sample_module_request_submitted'));
                redirect(site_url($this->module_name . '/view/' . $insert_id));
            } else {
                set_alert('danger', _l('sample_module_request_failed'));
            }
        }
        
        $data['title'] = _l('sample_module_submit_request');
        $data['priorities'] = sample_module_get_priorities();
        
        $this->data($data);
        $this->view($this->module_name . '/client/submit');
        $this->layout();
    }
    
    // ========================================================================
    // AJAX HANDLERS (Client Area)
    // ========================================================================
    
    /**
     * AJAX: Get item details for client
     */
    public function ajax_get_item()
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $id = $this->input->post('id');
        $item = $this->sample_module_model->get($id);
        
        // Verify ownership
        if (!$item || $item->client_id != $client_id) {
            echo json_encode(['success' => false, 'message' => 'Not found']);
            return;
        }
        
        echo json_encode(['success' => true, 'data' => $item]);
    }
    
    /**
     * AJAX: Add comment to item
     */
    public function ajax_add_comment()
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $item_id = $this->input->post('item_id');
        $comment = $this->input->post('comment', true);
        
        // Verify ownership
        $item = $this->sample_module_model->get($item_id);
        if (!$item || $item->client_id != $client_id) {
            echo json_encode(['success' => false, 'message' => 'Not found']);
            return;
        }
        
        // Add comment as activity
        $this->sample_module_model->add_activity($item_id, 'client_comment', $comment, null, $client_id);
        
        echo json_encode(['success' => true, 'message' => _l('sample_module_comment_added')]);
    }
    
    /**
     * Download attachment (with permission check)
     * 
     * @param int $attachment_id
     */
    public function download_attachment($attachment_id)
    {
        $client_id = get_client_user_id();
        
        if (!$client_id) {
            redirect(site_url('authentication/login'));
        }
        
        $attachment = $this->sample_module_model->get_attachment($attachment_id);
        
        if (!$attachment || !$attachment->visible_to_client) {
            show_404();
        }
        
        // Verify client owns the item
        $item = $this->sample_module_model->get($attachment->item_id);
        if (!$item || $item->client_id != $client_id) {
            show_404();
        }
        
        // Serve the file
        $file_path = FCPATH . 'uploads/' . $this->module_name . '/' . $attachment->file_name;
        
        if (file_exists($file_path)) {
            force_download($file_path, null);
        } else {
            show_404();
        }
    }
}
