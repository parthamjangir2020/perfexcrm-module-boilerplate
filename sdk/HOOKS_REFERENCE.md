# Perfex CRM 3.4.0 - Complete Hooks Reference

This document lists all action and filter hooks available in Perfex CRM 3.4.0 that you can use in your modules.

## Table of Contents
1. [Client/Customer Hooks](#clientcustomer-hooks)
2. [Invoice Hooks](#invoice-hooks)
3. [Lead Hooks](#lead-hooks)
4. [Project Hooks](#project-hooks)
5. [Task Hooks](#task-hooks)
6. [Staff Hooks](#staff-hooks)
7. [Estimate Hooks](#estimate-hooks)
8. [Proposal Hooks](#proposal-hooks)
9. [Contract Hooks](#contract-hooks)
10. [Ticket Hooks](#ticket-hooks)
11. [Payment Hooks](#payment-hooks)
12. [Admin Hooks](#admin-hooks)
13. [Filter Hooks](#filter-hooks)

---

## Client/Customer Hooks

### Action Hooks
```php
// After client is added
hooks()->add_action('after_client_added', function($client_id) {
    // Your code here
});

// After client is updated
hooks()->add_action('after_client_updated', function($client_id) {
    // Your code here
});

// After client is deleted
hooks()->add_action('after_client_deleted', function($client_id) {
    // Your code here
});

// When client logs in
hooks()->add_action('after_contact_login', function($contact_id) {
    // Your code here
});

// Client profile views
hooks()->add_action('client_profile_tab_content', function($client) {
    // Add custom tab content
});

hooks()->add_action('clients_table_additional_buttons', function() {
    echo '<a href="#" class="btn btn-default">Custom Button</a>';
});
```

---

## Invoice Hooks

### Action Hooks
```php
// After invoice is added
hooks()->add_action('after_invoice_added', function($invoice_id) {
    // Your code here
});

// After invoice is updated
hooks()->add_action('after_invoice_updated', function($invoice_id) {
    // Your code here
});

// After invoice is sent
hooks()->add_action('invoice_sent', function($invoice_id) {
    // Your code here
});

// When invoice is viewed (by client)
hooks()->add_action('invoice_viewed', function($invoice) {
    // Your code - $invoice is the full invoice object
});

// When invoice is paid
hooks()->add_action('invoice_paid', function($invoice_id) {
    // Your code here - great for triggering fulfillment
});

// Before invoice PDF is generated
hooks()->add_action('before_invoice_pdf', function($invoice_id) {
    // Your code here
});
```

---

## Lead Hooks

### Action Hooks
```php
// After lead is added
hooks()->add_action('after_lead_added', function($lead_id) {
    // Your code here
});

// After lead is updated
hooks()->add_action('after_lead_updated', function($lead_id) {
    // Your code here
});

// After lead is deleted
hooks()->add_action('after_lead_deleted', function($lead_id) {
    // Your code here
});

// When lead status changes
hooks()->add_action('lead_status_changed', function($data) {
    $lead_id = $data['lead_id'];
    $old_status = $data['old_status'];
    $new_status = $data['status'];
});

// When lead is converted to customer
hooks()->add_action('lead_converted_to_customer', function($data) {
    $lead_id = $data['lead_id'];
    $client_id = $data['client_id'];
});

// When web form lead is created
hooks()->add_action('after_web_to_lead_form_submitted', function($data) {
    // Your code here
});
```

---

## Project Hooks

### Action Hooks
```php
// After project is added
hooks()->add_action('after_project_added', function($project_id) {
    // Your code here
});

// After project is updated
hooks()->add_action('after_project_updated', function($project_id) {
    // Your code here
});

// After project is deleted
hooks()->add_action('after_project_deleted', function($project_id) {
    // Your code here
});

// When project status changes
hooks()->add_action('after_project_status_changed', function($data) {
    $project_id = $data['project_id'];
    $new_status = $data['status'];
});

// Project member added
hooks()->add_action('after_add_project_member', function($data) {
    $project_id = $data['project_id'];
    $staff_id = $data['staff_id'];
});
```

---

## Task Hooks

### Action Hooks
```php
// After task is added
hooks()->add_action('after_task_added', function($task_id) {
    // Your code here
});

// After task is updated
hooks()->add_action('after_task_updated', function($task_id) {
    // Your code here
});

// After task is deleted
hooks()->add_action('after_task_deleted', function($task_id) {
    // Your code here
});

// When task status changes
hooks()->add_action('task_status_changed', function($data) {
    $task_id = $data['task_id'];
    $status = $data['status'];
});

// When task timer starts
hooks()->add_action('after_task_timer_started', function($data) {
    // Your code here
});

// When task timer stops
hooks()->add_action('after_task_timer_stopped', function($data) {
    // Your code here
});
```

---

## Staff Hooks

### Action Hooks
```php
// After staff is added
hooks()->add_action('after_staff_added', function($staff_id) {
    // Your code here
});

// After staff is updated
hooks()->add_action('after_staff_updated', function($staff_id) {
    // Your code here
});

// After staff logs in
hooks()->add_action('after_staff_login', function($staff_id) {
    // Your code here
});

// After staff logout
hooks()->add_action('after_staff_logout', function($staff_id) {
    // Your code here
});
```

---

## Estimate Hooks

### Action Hooks
```php
hooks()->add_action('after_estimate_added', function($estimate_id) {});
hooks()->add_action('after_estimate_updated', function($estimate_id) {});
hooks()->add_action('estimate_sent', function($estimate_id) {});
hooks()->add_action('estimate_accepted', function($estimate_id) {});
hooks()->add_action('estimate_declined', function($estimate_id) {});
hooks()->add_action('estimate_converted_to_invoice', function($data) {
    $estimate_id = $data['estimate_id'];
    $invoice_id = $data['invoice_id'];
});
```

---

## Proposal Hooks

### Action Hooks
```php
hooks()->add_action('after_proposal_added', function($proposal_id) {});
hooks()->add_action('after_proposal_updated', function($proposal_id) {});
hooks()->add_action('proposal_sent', function($proposal_id) {});
hooks()->add_action('proposal_accepted', function($proposal_id) {});
hooks()->add_action('proposal_declined', function($proposal_id) {});
hooks()->add_action('proposal_converted_to_estimate', function($data) {});
hooks()->add_action('proposal_converted_to_invoice', function($data) {});
```

---

## Contract Hooks

### Action Hooks
```php
hooks()->add_action('after_contract_added', function($contract_id) {});
hooks()->add_action('after_contract_updated', function($contract_id) {});
hooks()->add_action('contract_signed', function($contract_id) {});
hooks()->add_action('contract_accepted', function($contract_id) {});
```

---

## Ticket Hooks

### Action Hooks
```php
hooks()->add_action('after_ticket_added', function($ticket_id) {});
hooks()->add_action('after_ticket_reply', function($reply_id) {});
hooks()->add_action('ticket_status_changed', function($data) {
    $ticket_id = $data['ticket_id'];
    $status = $data['status'];
});
hooks()->add_action('after_ticket_assigned', function($data) {
    $ticket_id = $data['ticket_id'];
    $staff_id = $data['staff_id'];
});
```

---

## Payment Hooks

### Action Hooks
```php
hooks()->add_action('after_payment_added', function($payment_id) {});
hooks()->add_action('after_payment_deleted', function($payment_id) {});
hooks()->add_action('payment_recorded', function($invoice_id) {});
```

---

## Admin Hooks

### Action Hooks
```php
// Admin area initialization
hooks()->add_action('admin_init', function() {
    // Register menus, settings, etc.
});

// General app initialization
hooks()->add_action('app_init', function() {
    // Runs on every page load
});

// Dashboard widgets
hooks()->add_action('dashboard_sidebar', function() {
    echo '<div class="widget">Custom Widget</div>';
});

// Add CSS to admin head
hooks()->add_action('app_admin_head', function() {
    echo '<link rel="stylesheet" href="...">';
});

// Add JS before body close
hooks()->add_action('app_admin_footer', function() {
    echo '<script src="..."></script>';
});

// Cron job handler
hooks()->add_action('after_cron_run', function() {
    // Runs after cron execution
});
```

---

## Filter Hooks

### Data Modification Filters
```php
// Modify client data before adding
hooks()->add_filter('before_client_added', function($data) {
    $data['custom_field'] = 'value';
    return $data;
});

// Modify invoice data before adding
hooks()->add_filter('before_invoice_added', function($data) {
    return $data;
});

// Modify invoice PDF data
hooks()->add_filter('invoice_html_pdf_data', function($data) {
    return $data;
});

// Modify table row data
hooks()->add_filter('clients_table_row_data', function($row, $aRow) {
    return $row;
}, 10, 2);

// Modify menu items
hooks()->add_filter('admin_menu_items', function($items) {
    return $items;
});

// Modify email template
hooks()->add_filter('email_template_html', function($html, $template, $merge_fields) {
    return $html;
}, 10, 3);
```

---

## Usage Examples

### Example 1: Send Slack notification on new lead
```php
hooks()->add_action('after_lead_added', 'notify_slack_new_lead');

function notify_slack_new_lead($lead_id) {
    $CI = &get_instance();
    $lead = $CI->leads_model->get($lead_id);
    
    $message = "New lead: {$lead->name} - {$lead->email}";
    
    // Your Slack API call here
    send_slack_message($message);
}
```

### Example 2: Auto-assign task on project creation
```php
hooks()->add_action('after_project_added', 'auto_create_kickoff_task');

function auto_create_kickoff_task($project_id) {
    $CI = &get_instance();
    $CI->load->model('tasks_model');
    
    $task_data = [
        'name' => 'Project Kickoff',
        'rel_id' => $project_id,
        'rel_type' => 'project',
        'duedate' => date('Y-m-d', strtotime('+3 days')),
    ];
    
    $CI->tasks_model->add($task_data);
}
```

### Example 3: Custom dashboard widget
```php
hooks()->add_action('dashboard_sidebar', 'my_custom_widget');

function my_custom_widget() {
    $CI = &get_instance();
    
    echo '<div class="widget" style="margin-bottom:20px;">
        <div class="widget-body">
            <h4 class="widget-title">My Widget</h4>
            <p>Widget content here</p>
        </div>
    </div>';
}
```
