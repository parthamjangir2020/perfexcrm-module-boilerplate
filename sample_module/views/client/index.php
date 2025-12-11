<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="panel_s">
    <div class="panel-body">
        <!-- Header -->
        <div class="tw-flex tw-justify-between tw-items-center tw-mb-6">
            <h4 class="tw-font-bold"><?php echo _l('sample_module_my_items'); ?></h4>
            <?php if (get_option(SAMPLE_MODULE_MODULE_NAME . '_allow_client_submissions') === '1'): ?>
            <a href="<?php echo site_url(SAMPLE_MODULE_MODULE_NAME . '/submit'); ?>" class="btn btn-primary">
                <i class="fa fa-plus"></i> <?php echo _l('sample_module_submit_request'); ?>
            </a>
            <?php endif; ?>
        </div>

        <!-- Statistics Cards -->
        <div class="row mbot20">
            <div class="col-md-4">
                <div class="card text-center" style="border:1px solid #e0e0e0; padding:20px; border-radius:8px;">
                    <h2 class="tw-text-3xl tw-font-bold tw-text-blue-600"><?php echo $stats['total'] ?? 0; ?></h2>
                    <p class="text-muted"><?php echo _l('sample_module_total_items'); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center" style="border:1px solid #e0e0e0; padding:20px; border-radius:8px;">
                    <h2 class="tw-text-3xl tw-font-bold tw-text-green-600"><?php echo $stats['active'] ?? 0; ?></h2>
                    <p class="text-muted"><?php echo _l('sample_module_active_items'); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center" style="border:1px solid #e0e0e0; padding:20px; border-radius:8px;">
                    <h2 class="tw-text-3xl tw-font-bold tw-text-purple-600"><?php echo $stats['completed'] ?? 0; ?></h2>
                    <p class="text-muted"><?php echo _l('sample_module_status_completed'); ?></p>
                </div>
            </div>
        </div>

        <!-- Items List -->
        <?php if (!empty($items)): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo _l('sample_module_th_name'); ?></th>
                        <th><?php echo _l('sample_module_th_status'); ?></th>
                        <th><?php echo _l('sample_module_th_priority'); ?></th>
                        <th><?php echo _l('sample_module_th_created'); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo $item->id; ?></td>
                        <td><?php echo htmlspecialchars($item->name); ?></td>
                        <td><?php echo sample_module_status_badge($item->status); ?></td>
                        <td><?php echo sample_module_priority_badge($item->priority); ?></td>
                        <td><?php echo sample_module_format_date($item->created_at); ?></td>
                        <td>
                            <a href="<?php echo site_url(SAMPLE_MODULE_MODULE_NAME . '/view/' . $item->id); ?>" class="btn btn-default btn-sm">
                                <i class="fa fa-eye"></i> <?php echo _l('view'); ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> <?php echo _l('no_records_found'); ?>
        </div>
        <?php endif; ?>
    </div>
</div>
