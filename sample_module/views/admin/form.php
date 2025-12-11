<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo $title; ?></h4>
                    </div>
                    <div class="panel-body">
                        <?php echo form_open(sample_module_admin_url('save'), ['id' => 'sample-module-form']); ?>
                        <?php if (isset($item)): ?>
                        <input type="hidden" name="id" value="<?php echo $item->id; ?>">
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-12">
                                <?php echo render_input('name', 'sample_module_name', isset($item) ? $item->name : '', 'text', ['required' => true]); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <?php echo render_textarea('description', 'sample_module_description', isset($item) ? $item->description : '', [], [], '', 'tinymce'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status"><?php echo _l('sample_module_status'); ?></label>
                                    <select name="status" id="status" class="selectpicker" data-width="100%">
                                        <?php foreach ($statuses as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php echo (isset($item) && $item->status == $key) ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="priority"><?php echo _l('sample_module_priority'); ?></label>
                                    <select name="priority" id="priority" class="selectpicker" data-width="100%">
                                        <?php foreach ($priorities as $key => $label): ?>
                                        <option value="<?php echo $key; ?>" <?php echo (isset($item) && $item->priority == $key) ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_id"><?php echo _l('sample_module_client'); ?></label>
                                    <select name="client_id" id="client_id" class="selectpicker" data-width="100%" data-live-search="true" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <option value=""></option>
                                        <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['userid']; ?>" <?php echo (isset($item) && $item->client_id == $client['userid']) ? 'selected' : ''; ?>>
                                            <?php echo $client['company']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="staff_id"><?php echo _l('sample_module_staff'); ?></label>
                                    <select name="staff_id" id="staff_id" class="selectpicker" data-width="100%" data-live-search="true" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                        <option value=""></option>
                                        <?php foreach ($staff as $member): ?>
                                        <option value="<?php echo $member['staffid']; ?>" <?php echo (isset($item) && $item->staff_id == $member['staffid']) ? 'selected' : ''; ?>>
                                            <?php echo $member['firstname'] . ' ' . $member['lastname']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <?php echo render_input('amount', 'sample_module_amount', isset($item) ? $item->amount : '0.00', 'number', ['step' => '0.01', 'min' => '0']); ?>
                            </div>
                        </div>

                        <hr>
                        <div class="text-right">
                            <a href="<?php echo sample_module_admin_url('items'); ?>" class="btn btn-default"><?php echo _l('sample_module_cancel'); ?></a>
                            <button type="submit" class="btn btn-primary"><?php echo isset($item) ? _l('sample_module_update') : _l('sample_module_save'); ?></button>
                        </div>
                        <?php echo form_close(); ?>
                    </div>
                </div>

                <?php if (isset($item)): ?>
                <!-- Attachments Section -->
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo _l('sample_module_attachments'); ?></h4>
                    </div>
                    <div class="panel-body">
                        <div id="attachments-dropzone" class="dropzone" data-item-id="<?php echo $item->id; ?>"></div>
                        <div id="attachments-list" class="mtop15">
                            <?php if (!empty($attachments)): ?>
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
                                    <tr data-attachment-id="<?php echo $att->id; ?>">
                                        <td><i class="fa fa-file-o"></i> <?php echo $att->file_name; ?></td>
                                        <td><?php echo formatBytes($att->file_size); ?></td>
                                        <td><?php echo _dt($att->created_at); ?></td>
                                        <td>
                                            <a href="#" class="btn btn-danger btn-xs delete-attachment"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php else: ?>
                            <p class="text-muted"><?php echo _l('sample_module_no_attachments'); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Activities Section -->
                <div class="panel_s">
                    <div class="panel-heading">
                        <h4 class="panel-title"><?php echo _l('sample_module_activities'); ?></h4>
                    </div>
                    <div class="panel-body" style="max-height:300px;overflow-y:auto;">
                        <?php if (!empty($activities)): ?>
                        <ul class="list-unstyled">
                            <?php foreach ($activities as $act): ?>
                            <li class="mbot10">
                                <small class="text-muted"><?php echo _dt($act->created_at); ?></small><br>
                                <strong><?php echo $act->action; ?></strong>: <?php echo $act->description; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php else: ?>
                        <p class="text-muted"><?php echo _l('sample_module_no_activities'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
$(function() {
    appValidateForm($('#sample-module-form'), {name: 'required'});
    init_editor('.tinymce');
    
    // Delete attachment
    $('.delete-attachment').on('click', function(e) {
        e.preventDefault();
        var row = $(this).closest('tr');
        var id = row.data('attachment-id');
        if (confirm('<?php echo _l('sample_module_confirm_delete'); ?>')) {
            $.post(admin_url + 'sample_module/ajax_delete_attachment', {
                attachment_id: id,
                <?php echo $this->security->get_csrf_token_name(); ?>: '<?php echo $this->security->get_csrf_hash(); ?>'
            }, function(response) {
                response = JSON.parse(response);
                if (response.success) {
                    row.fadeOut(function() { $(this).remove(); });
                    alert_float('success', response.message);
                } else {
                    alert_float('danger', response.message);
                }
            });
        }
    });
});
</script>
</body>
</html>
