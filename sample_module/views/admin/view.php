<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8">
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo $item->name; ?></h4>
                    </div>
                    <div class="panel-body">
                        <!-- Item Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_status'); ?></td>
                                        <td><?php echo sample_module_status_badge($item->status); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_priority'); ?></td>
                                        <td><?php echo sample_module_priority_badge($item->priority); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_amount'); ?></td>
                                        <td><?php echo sample_module_format_amount($item->amount); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_created_at'); ?></td>
                                        <td><?php echo sample_module_format_datetime($item->created_at); ?></td>
                                    </tr>
                                    <?php if ($item->updated_at): ?>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_updated_at'); ?></td>
                                        <td><?php echo sample_module_format_datetime($item->updated_at); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_created_by'); ?></td>
                                        <td><?php echo get_staff_full_name($item->created_by); ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <?php if ($item->client_id): ?>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_client'); ?></td>
                                        <td>
                                            <?php 
                                            $client = get_client($item->client_id);
                                            if ($client): ?>
                                            <a href="<?php echo admin_url('clients/client/' . $item->client_id); ?>">
                                                <?php echo $client->company; ?>
                                            </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($item->staff_id): ?>
                                    <tr>
                                        <td class="bold"><?php echo _l('sample_module_staff'); ?></td>
                                        <td>
                                            <a href="<?php echo admin_url('staff/profile/' . $item->staff_id); ?>">
                                                <?php echo get_staff_full_name($item->staff_id); ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>

                        <!-- Description -->
                        <?php if (!empty($item->description)): ?>
                        <hr>
                        <h5><?php echo _l('sample_module_description'); ?></h5>
                        <div class="description-content">
                            <?php echo $item->description; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="panel-footer text-right">
                        <a href="<?php echo sample_module_admin_url('items'); ?>" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> <?php echo _l('sample_module_back'); ?>
                        </a>
                        <?php if (sample_module_can_edit()): ?>
                        <a href="<?php echo sample_module_admin_url('edit/' . $item->id); ?>" class="btn btn-primary">
                            <i class="fa fa-pencil"></i> <?php echo _l('edit'); ?>
                        </a>
                        <?php endif; ?>
                        <?php if (sample_module_can_delete()): ?>
                        <a href="<?php echo sample_module_admin_url('delete/' . $item->id); ?>" class="btn btn-danger _delete">
                            <i class="fa fa-trash"></i> <?php echo _l('delete'); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Attachments -->
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo _l('sample_module_attachments'); ?></h4>
                    </div>
                    <div class="panel-body">
                        <?php if (!empty($attachments)): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th><?php echo _l('sample_module_file_name'); ?></th>
                                        <th><?php echo _l('sample_module_file_size'); ?></th>
                                        <th><?php echo _l('sample_module_uploaded_at'); ?></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attachments as $att): ?>
                                    <tr>
                                        <td><i class="fa fa-file-o"></i> <?php echo $att->file_name; ?></td>
                                        <td><?php echo formatBytes($att->file_size); ?></td>
                                        <td><?php echo _dt($att->created_at); ?></td>
                                        <td class="text-right">
                                            <a href="<?php echo site_url('download/file/' . $att->attachment_key); ?>" class="btn btn-default btn-xs">
                                                <i class="fa fa-download"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted"><?php echo _l('sample_module_no_attachments'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Activity Timeline -->
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo _l('sample_module_activities'); ?></h4>
                    </div>
                    <div class="panel-body" style="max-height:500px;overflow-y:auto;">
                        <?php if (!empty($activities)): ?>
                        <ul class="list-unstyled activity-feed">
                            <?php foreach ($activities as $activity): ?>
                            <li class="feed-item">
                                <time class="date"><?php echo time_ago($activity->created_at); ?></time>
                                <span class="text">
                                    <strong><?php echo ucfirst($activity->action); ?></strong><br>
                                    <?php echo $activity->description; ?>
                                    <?php if ($activity->staff_id): ?>
                                    <br><small class="text-muted">by <?php echo get_staff_full_name($activity->staff_id); ?></small>
                                    <?php endif; ?>
                                </span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php else: ?>
                        <p class="text-muted text-center"><?php echo _l('sample_module_no_activities'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
