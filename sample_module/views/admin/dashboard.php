<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <!-- Page Header -->
                        <div class="tw-flex tw-justify-between tw-items-center tw-mb-6">
                            <h4 class="tw-font-semibold tw-text-lg tw-text-neutral-700">
                                <i class="fa fa-puzzle-piece tw-mr-2"></i><?php echo _l('sample_module_dashboard'); ?>
                            </h4>
                            <?php if (sample_module_can_create()): ?>
                            <a href="<?php echo sample_module_admin_url('create'); ?>" class="btn btn-primary">
                                <i class="fa fa-plus"></i> <?php echo _l('sample_module_add_new'); ?>
                            </a>
                            <?php endif; ?>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="widget" style="border-left:4px solid #84c529;">
                                    <div class="widget-body">
                                        <div class="widget-icon"><i class="fa fa-list text-success"></i></div>
                                        <div class="widget-content">
                                            <span class="widget-title"><?php echo _l('sample_module_total_items'); ?></span>
                                            <span class="widget-int"><?php echo $stats['total'] ?? 0; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="widget" style="border-left:4px solid #03a9f4;">
                                    <div class="widget-body">
                                        <div class="widget-icon"><i class="fa fa-check-circle text-info"></i></div>
                                        <div class="widget-content">
                                            <span class="widget-title"><?php echo _l('sample_module_active_items'); ?></span>
                                            <span class="widget-int"><?php echo $stats['active'] ?? 0; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="widget" style="border-left:4px solid #ff6f00;">
                                    <div class="widget-body">
                                        <div class="widget-icon"><i class="fa fa-calendar text-warning"></i></div>
                                        <div class="widget-content">
                                            <span class="widget-title"><?php echo _l('sample_module_this_month'); ?></span>
                                            <span class="widget-int"><?php echo $stats['this_month'] ?? 0; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="widget" style="border-left:4px solid #fc2d42;">
                                    <div class="widget-body">
                                        <div class="widget-icon"><i class="fa fa-dollar text-danger"></i></div>
                                        <div class="widget-content">
                                            <span class="widget-title"><?php echo _l('sample_module_amount'); ?></span>
                                            <span class="widget-int"><?php echo sample_module_format_amount($stats['total_amount'] ?? 0); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mtop20">
                            <!-- Recent Items -->
                            <div class="col-md-8">
                                <div class="panel_s">
                                    <div class="panel-heading">
                                        <h4 class="panel-title"><?php echo _l('sample_module_recent_items'); ?></h4>
                                    </div>
                                    <div class="panel-body">
                                        <?php if (!empty($recent_items)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th><?php echo _l('sample_module_th_name'); ?></th>
                                                        <th><?php echo _l('sample_module_th_status'); ?></th>
                                                        <th><?php echo _l('sample_module_th_priority'); ?></th>
                                                        <th><?php echo _l('sample_module_th_created'); ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($recent_items as $item): ?>
                                                    <tr>
                                                        <td><a href="<?php echo sample_module_admin_url('view/' . $item->id); ?>"><?php echo $item->name; ?></a></td>
                                                        <td><?php echo sample_module_status_badge($item->status); ?></td>
                                                        <td><?php echo sample_module_priority_badge($item->priority); ?></td>
                                                        <td><?php echo sample_module_format_datetime($item->created_at); ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <?php else: ?>
                                        <p class="text-muted"><?php echo _l('no_records_found'); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activities -->
                            <div class="col-md-4">
                                <div class="panel_s">
                                    <div class="panel-heading">
                                        <h4 class="panel-title"><?php echo _l('sample_module_recent_activities'); ?></h4>
                                    </div>
                                    <div class="panel-body" style="max-height:400px;overflow-y:auto;">
                                        <?php if (!empty($activities)): ?>
                                        <ul class="list-unstyled activity-feed">
                                            <?php foreach ($activities as $activity): ?>
                                            <li class="feed-item">
                                                <time class="date"><?php echo time_ago($activity->created_at); ?></time>
                                                <span class="text"><?php echo $activity->description; ?>
                                                    <?php if (!empty($activity->item_name)): ?>
                                                    - <strong><?php echo $activity->item_name; ?></strong>
                                                    <?php endif; ?>
                                                </span>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php else: ?>
                                        <p class="text-muted"><?php echo _l('sample_module_no_activities'); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
