<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Sample Module Dashboard Widget -->
<div class="widget" id="sample-module-widget" data-name="<?php echo _l('sample_module'); ?>">
    <div class="widget-dragger"></div>
    <div class="panel_s">
        <div class="panel-body padding-10">
            <p class="widget-title padding-bottom-10">
                <i class="fa fa-puzzle-piece" aria-hidden="true"></i> <?php echo _l('sample_module'); ?>
                <a href="<?php echo sample_module_admin_url(); ?>" class="pull-right">
                    <i class="fa fa-angle-double-right"></i>
                </a>
            </p>
            <?php 
            $CI = &get_instance();
            $CI->load->model('sample_module/sample_module_model');
            $stats = $CI->sample_module_model->get_dashboard_stats();
            ?>
            <div class="row text-center">
                <div class="col-xs-4">
                    <span class="text-dark tw-font-semibold tw-text-xl"><?php echo $stats['total'] ?? 0; ?></span>
                    <br><small class="text-muted"><?php echo _l('sample_module_total_items'); ?></small>
                </div>
                <div class="col-xs-4">
                    <span class="text-success tw-font-semibold tw-text-xl"><?php echo $stats['active'] ?? 0; ?></span>
                    <br><small class="text-muted"><?php echo _l('sample_module_active_items'); ?></small>
                </div>
                <div class="col-xs-4">
                    <span class="text-info tw-font-semibold tw-text-xl"><?php echo $stats['this_month'] ?? 0; ?></span>
                    <br><small class="text-muted"><?php echo _l('sample_module_this_month'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>
