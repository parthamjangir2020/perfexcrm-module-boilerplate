<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Settings Tab Content -->
<div class="horizontal-scrollable-tabs panel-full-width-tabs">
    <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
    <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
    <div class="horizontal-tabs">
        <ul class="nav nav-tabs nav-tabs-horizontal" role="tablist">
            <li role="presentation" class="active">
                <a href="#general" aria-controls="general" role="tab" data-toggle="tab">
                    <i class="fa fa-cog"></i> <?php echo _l('sample_module_general_settings'); ?>
                </a>
            </li>
            <li role="presentation">
                <a href="#api" aria-controls="api" role="tab" data-toggle="tab">
                    <i class="fa fa-plug"></i> <?php echo _l('sample_module_api_settings'); ?>
                </a>
            </li>
            <li role="presentation">
                <a href="#notifications" aria-controls="notifications" role="tab" data-toggle="tab">
                    <i class="fa fa-bell"></i> <?php echo _l('notifications'); ?>
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="tab-content mtop20">
    <!-- General Settings Tab -->
    <div role="tabpanel" class="tab-pane active" id="general">
        <div class="row">
            <div class="col-md-6">
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_enabled', 'sample_module_enable_module'); ?>
                <hr>
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_enable_client_area', 'sample_module_enable_client_area'); ?>
                <hr>
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_dashboard_widget_enabled', 'sample_module_dashboard_widget'); ?>
            </div>
            <div class="col-md-6">
                <?php echo render_input('settings[' . SAMPLE_MODULE_MODULE_NAME . '_items_per_page]', 'sample_module_items_per_page', get_option(SAMPLE_MODULE_MODULE_NAME . '_items_per_page'), 'number', ['min' => 5, 'max' => 100]); ?>
            </div>
        </div>
    </div>

    <!-- API Settings Tab -->
    <div role="tabpanel" class="tab-pane" id="api">
        <div class="row">
            <div class="col-md-6">
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_api_enabled', 'sample_module_api_enabled'); ?>
                <hr>
                <?php echo render_input('settings[' . SAMPLE_MODULE_MODULE_NAME . '_api_key]', 'sample_module_api_key', get_option(SAMPLE_MODULE_MODULE_NAME . '_api_key')); ?>
                <?php echo render_input('settings[' . SAMPLE_MODULE_MODULE_NAME . '_api_secret]', 'sample_module_api_secret', get_option(SAMPLE_MODULE_MODULE_NAME . '_api_secret'), 'password'); ?>
                <?php echo render_input('settings[' . SAMPLE_MODULE_MODULE_NAME . '_api_webhook_url]', 'Webhook URL', get_option(SAMPLE_MODULE_MODULE_NAME . '_api_webhook_url'), 'url'); ?>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info">
                    <h4><i class="fa fa-info-circle"></i> API Documentation</h4>
                    <p>Use these credentials to access the module API.</p>
                    <p><strong>Base URL:</strong> <code><?php echo site_url('api/sample_module/v1'); ?></code></p>
                    <p><strong>Authentication:</strong> Bearer Token (API Key)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Tab -->
    <div role="tabpanel" class="tab-pane" id="notifications">
        <div class="row">
            <div class="col-md-6">
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_enable_notifications', 'sample_module_enable_notifications'); ?>
                <hr>
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_enable_email_alerts', 'sample_module_enable_email_alerts'); ?>
                <hr>
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_notify_on_create', 'sample_module_notify_on_create'); ?>
                <hr>
                <?php echo render_yes_no_option(SAMPLE_MODULE_MODULE_NAME . '_notify_on_update', 'sample_module_notify_on_update'); ?>
            </div>
            <div class="col-md-6">
                <?php echo render_input('settings[' . SAMPLE_MODULE_MODULE_NAME . '_notification_email]', 'Notification Email', get_option(SAMPLE_MODULE_MODULE_NAME . '_notification_email'), 'email'); ?>
            </div>
        </div>
    </div>
</div>
