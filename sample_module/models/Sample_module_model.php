<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sample Module - Database Model
 * @package Perfex CRM
 * @subpackage Sample Module
 */
class Sample_module_model extends App_Model
{
    private $table;
    private $activities_table;
    private $attachments_table;

    public function __construct()
    {
        parent::__construct();
        $this->table = db_prefix() . 'sample_module_items';
        $this->activities_table = db_prefix() . 'sample_module_activities';
        $this->attachments_table = db_prefix() . 'sample_module_attachments';
    }

    // CRUD Operations
    public function get($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function get_all($filters = [])
    {
        if (!empty($filters['status'])) $this->db->where('status', $filters['status']);
        if (!empty($filters['priority'])) $this->db->where('priority', $filters['priority']);
        if (!empty($filters['client_id'])) $this->db->where('client_id', $filters['client_id']);
        if (!empty($filters['search'])) {
            $this->db->group_start()->like('name', $filters['search'])->or_like('description', $filters['search'])->group_end();
        }
        $this->db->order_by($filters['order_by'] ?? 'created_at', $filters['order_dir'] ?? 'DESC');
        if (!empty($filters['limit'])) $this->db->limit($filters['limit'], $filters['offset'] ?? 0);
        return $this->db->get($this->table)->result();
    }

    public function create($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = $data['created_by'] ?? get_staff_user_id();
        $this->db->insert($this->table, $data);
        $id = $this->db->insert_id();
        if ($id) {
            $this->add_activity($id, 'created', 'Item created: ' . $data['name']);
            hooks()->do_action('after_sample_module_item_created', $id);
            log_activity('Sample Module Item Created [ID: ' . $id . ']');
        }
        return $id;
    }

    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        $success = $this->db->update($this->table, $data);
        if ($success) {
            hooks()->do_action('after_sample_module_item_updated', $id);
            log_activity('Sample Module Item Updated [ID: ' . $id . ']');
        }
        return $success;
    }

    public function delete($id)
    {
        $item = $this->get($id);
        if (!$item) return false;
        $this->delete_all_attachments($id);
        $this->db->where('id', $id)->delete($this->table);
        hooks()->do_action('after_sample_module_item_deleted', $id);
        log_activity('Sample Module Item Deleted [ID: ' . $id . ']');
        return true;
    }

    public function bulk_action($ids, $action)
    {
        if (empty($ids)) return false;
        switch ($action) {
            case 'delete': foreach ($ids as $id) $this->delete($id); return true;
            case 'activate': $this->db->where_in('id', $ids)->update($this->table, ['status' => 1]); return true;
            case 'deactivate': $this->db->where_in('id', $ids)->update($this->table, ['status' => 0]); return true;
        }
        return false;
    }

    public function search($query, $limit = 10)
    {
        return $this->db->select('id, name, status')->like('name', $query)->or_like('description', $query)->limit($limit)->get($this->table)->result();
    }

    // Statistics
    public function get_dashboard_stats()
    {
        return [
            'total' => $this->db->count_all($this->table),
            'active' => $this->db->where('status', 1)->count_all_results($this->table),
            'this_month' => $this->db->where('MONTH(created_at)', date('m'))->where('YEAR(created_at)', date('Y'))->count_all_results($this->table),
        ];
    }

    public function get_recent_items($limit = 10)
    {
        return $this->db->order_by('created_at', 'DESC')->limit($limit)->get($this->table)->result();
    }

    public function get_client_items($client_id)
    {
        return $this->db->where('client_id', $client_id)->order_by('created_at', 'DESC')->get($this->table)->result();
    }

    public function get_client_stats($client_id)
    {
        return [
            'total' => $this->db->where('client_id', $client_id)->count_all_results($this->table),
            'active' => $this->db->where(['client_id' => $client_id, 'status' => 1])->count_all_results($this->table),
        ];
    }

    // Activities
    public function add_activity($item_id, $action, $description, $old = null, $new = null)
    {
        $this->db->insert($this->activities_table, [
            'item_id' => $item_id, 'action' => $action, 'description' => $description,
            'old_value' => $old, 'new_value' => $new, 'staff_id' => get_staff_user_id(),
            'ip_address' => $this->input->ip_address(), 'created_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->db->insert_id();
    }

    public function get_activities($item_id, $limit = 50)
    {
        return $this->db->where('item_id', $item_id)->order_by('created_at', 'DESC')->limit($limit)->get($this->activities_table)->result();
    }

    public function get_recent_activities($limit = 20)
    {
        return $this->db->select($this->activities_table.'.*, '.$this->table.'.name as item_name')
            ->join($this->table, $this->table.'.id = '.$this->activities_table.'.item_id', 'left')
            ->order_by($this->activities_table.'.created_at', 'DESC')->limit($limit)->get($this->activities_table)->result();
    }

    // Attachments
    public function handle_file_upload($item_id)
    {
        $path = FCPATH . 'uploads/' . SAMPLE_MODULE_MODULE_NAME . '/';
        if (!is_dir($path)) mkdir($path, 0755, true);
        $this->load->library('upload', ['upload_path' => $path, 'allowed_types' => '*', 'encrypt_name' => true]);
        if (!$this->upload->do_upload('attachment')) return ['success' => false, 'message' => $this->upload->display_errors('','')];
        $data = $this->upload->data();
        $this->db->insert($this->attachments_table, [
            'item_id' => $item_id, 'file_name' => $data['file_name'], 'file_type' => $data['file_type'],
            'file_size' => $data['file_size'] * 1024, 'attachment_key' => app_generate_hash(),
            'staff_id' => get_staff_user_id(), 'created_at' => date('Y-m-d H:i:s'),
        ]);
        return ['success' => true, 'attachment_id' => $this->db->insert_id()];
    }

    public function get_attachments($item_id) { return $this->db->where('item_id', $item_id)->get($this->attachments_table)->result(); }
    public function get_attachment($id) { return $this->db->where('id', $id)->get($this->attachments_table)->row(); }
    public function get_client_attachments($item_id) { return $this->db->where(['item_id' => $item_id, 'visible_to_client' => 1])->get($this->attachments_table)->result(); }

    public function delete_attachment($id)
    {
        $att = $this->get_attachment($id);
        if (!$att) return false;
        @unlink(FCPATH . 'uploads/' . SAMPLE_MODULE_MODULE_NAME . '/' . $att->file_name);
        return $this->db->where('id', $id)->delete($this->attachments_table);
    }

    public function delete_all_attachments($item_id)
    {
        foreach ($this->get_attachments($item_id) as $att) $this->delete_attachment($att->id);
    }
}
