<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <!-- Page Header -->
                        <div class="tw-flex tw-justify-between tw-items-center tw-mb-4">
                            <h4 class="tw-font-semibold"><?php echo _l('sample_module_items'); ?></h4>
                            <div>
                                <?php if (sample_module_can_create()): ?>
                                <a href="<?php echo sample_module_admin_url('create'); ?>" class="btn btn-primary">
                                    <i class="fa fa-plus"></i> <?php echo _l('sample_module_add_new'); ?>
                                </a>
                                <?php endif; ?>
                                <a href="<?php echo sample_module_admin_url('export_csv'); ?>" class="btn btn-default">
                                    <i class="fa fa-download"></i> <?php echo _l('sample_module_export_csv'); ?>
                                </a>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="row mbot15">
                            <div class="col-md-3">
                                <select name="status_filter" id="status_filter" class="selectpicker" data-width="100%" data-none-selected-text="<?php echo _l('sample_module_filter_by_status'); ?>">
                                    <option value=""><?php echo _l('sample_module_filter_by_status'); ?></option>
                                    <?php foreach ($statuses as $key => $label): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="priority_filter" id="priority_filter" class="selectpicker" data-width="100%" data-none-selected-text="<?php echo _l('sample_module_filter_by_priority'); ?>">
                                    <option value=""><?php echo _l('sample_module_filter_by_priority'); ?></option>
                                    <?php foreach ($priorities as $key => $label): ?>
                                    <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group" id="bulk-actions-btn" style="display:none;">
                                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                        <?php echo _l('sample_module_bulk_actions'); ?> <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu">
                                        <li><a href="#" data-bulk-action="activate"><?php echo _l('sample_module_status_active'); ?></a></li>
                                        <li><a href="#" data-bulk-action="deactivate"><?php echo _l('sample_module_status_inactive'); ?></a></li>
                                        <li><a href="#" data-bulk-action="archive"><?php echo _l('sample_module_status_archived'); ?></a></li>
                                        <li class="divider"></li>
                                        <li><a href="#" data-bulk-action="delete" class="text-danger"><?php echo _l('sample_module_delete'); ?></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="table-responsive">
                            <?php
                            $table_data = [
                                ['name' => '<span class="hide">#</span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all"><label></label></div>', 'th_attrs' => ['class' => 'mass_select_all']],
                                _l('sample_module_th_id'),
                                _l('sample_module_th_name'),
                                _l('sample_module_th_status'),
                                _l('sample_module_th_priority'),
                                _l('sample_module_th_client'),
                                _l('sample_module_th_amount'),
                                _l('sample_module_th_created'),
                                _l('sample_module_th_actions'),
                            ];
                            render_datatable($table_data, 'sample-module-items');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
$(function() {
    var table = initDataTable('.table-sample-module-items', admin_url + 'sample_module/table', [], [], undefined, [1, 'desc']);
    
    // Filter handlers
    $('#status_filter, #priority_filter').on('change', function() {
        table.ajax.reload();
    });
    
    // Mass select
    $(document).on('change', '.mass_select_all, .mass_select', function() {
        var checked = $('input.mass_select:checked').length;
        if (checked > 0) {
            $('#bulk-actions-btn').show();
        } else {
            $('#bulk-actions-btn').hide();
        }
    });
    
    // Bulk actions
    $('[data-bulk-action]').on('click', function(e) {
        e.preventDefault();
        var action = $(this).data('bulk-action');
        var ids = [];
        $('input.mass_select:checked').each(function() {
            ids.push($(this).val());
        });
        
        if (ids.length === 0) {
            alert_float('warning', '<?php echo _l('sample_module_no_items_selected'); ?>');
            return;
        }
        
        if (action === 'delete' && !confirm('<?php echo _l('sample_module_confirm_bulk_delete'); ?>')) {
            return;
        }
        
        $.post(admin_url + 'sample_module/ajax_bulk_action', {
            ids: ids,
            action: action,
            <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
        }, function(response) {
            response = JSON.parse(response);
            if (response.success) {
                alert_float('success', response.message);
                table.ajax.reload();
            } else {
                alert_float('danger', response.message);
            }
        });
    });
});
</script>
</body>
</html>
