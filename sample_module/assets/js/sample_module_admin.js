/**
 * Sample Module - Admin JavaScript
 * Additional admin-specific functionality
 */

(function ($) {
    'use strict';

    // ========================================================================
    // ADMIN-SPECIFIC FUNCTIONS
    // ========================================================================

    SampleModule.admin = {
        /**
         * Initialize DataTable with custom options
         */
        initItemsTable: function () {
            if ($('.table-sample-module-items').length === 0) return;

            var table = initDataTable('.table-sample-module-items',
                admin_url + 'sample_module/table',
                [0], // No sorting on checkbox column
                [0], // No search on checkbox column
                undefined,
                [1, 'desc'] // Default sort by ID desc
            );

            // Store reference
            SampleModule.admin.itemsTable = table;

            // Filter change handlers
            $('#status_filter, #priority_filter').on('change', function () {
                table.ajax.reload();
            });

            return table;
        },

        /**
         * Handle status quick change
         */
        initStatusDropdown: function () {
            $(document).on('click', '.status-change', function (e) {
                e.preventDefault();
                var itemId = $(this).data('id');
                var status = $(this).data('status');

                SampleModule.items.updateStatus(itemId, status, function (response) {
                    if (response.success && SampleModule.admin.itemsTable) {
                        SampleModule.admin.itemsTable.ajax.reload(null, false);
                    }
                });
            });
        },

        /**
         * Initialize file upload dropzone
         */
        initFileUpload: function () {
            var dropzone = $('#attachments-dropzone');
            if (dropzone.length === 0) return;

            var itemId = dropzone.data('item-id');

            var myDropzone = new Dropzone('#attachments-dropzone', {
                url: admin_url + 'sample_module/ajax_upload_attachment',
                paramName: 'attachment',
                maxFilesize: 10, // MB
                acceptedFiles: '.jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip',
                addRemoveLinks: true,
                dictDefaultMessage: '<i class="fa fa-cloud-upload fa-3x"></i><br>Drop files here or click to upload',
                params: {
                    item_id: itemId
                },
                init: function () {
                    this.on('success', function (file, response) {
                        try {
                            response = JSON.parse(response);
                            if (response.success) {
                                alert_float('success', 'File uploaded successfully');
                                // Reload page to show new attachment
                                setTimeout(function () {
                                    location.reload();
                                }, 1000);
                            } else {
                                alert_float('danger', response.message);
                            }
                        } catch (e) {
                            console.error('Upload response error', e);
                        }
                    });

                    this.on('error', function (file, message) {
                        alert_float('danger', message);
                    });
                }
            });
        },

        /**
         * Initialize form validation
         */
        initFormValidation: function () {
            var form = $('#sample-module-form');
            if (form.length === 0) return;

            appValidateForm(form, {
                name: {
                    required: true,
                    minlength: 3
                },
                amount: {
                    number: true,
                    min: 0
                }
            }, function (form) {
                form.submit();
            });
        },

        /**
         * Initialize TinyMCE editors
         */
        initEditors: function () {
            if ($('.tinymce').length > 0) {
                init_editor('.tinymce');
            }
        },

        /**
         * Initialize mass selection
         */
        initMassSelect: function () {
            // Select all checkbox
            $('#mass_select_all').on('change', function () {
                var checked = $(this).is(':checked');
                $('.mass_select').prop('checked', checked).trigger('change');
            });

            // Individual checkboxes
            $(document).on('change', '.mass_select', function () {
                var totalChecked = $('.mass_select:checked').length;
                var totalCheckboxes = $('.mass_select').length;

                // Update select all state
                $('#mass_select_all').prop('checked', totalChecked === totalCheckboxes);

                // Toggle bulk actions button
                if (totalChecked > 0) {
                    $('#bulk-actions-btn').fadeIn();
                } else {
                    $('#bulk-actions-btn').fadeOut();
                }
            });
        },

        /**
         * Initialize bulk actions
         */
        initBulkActions: function () {
            $('[data-bulk-action]').on('click', function (e) {
                e.preventDefault();
                var action = $(this).data('bulk-action');
                var ids = [];

                $('.mass_select:checked').each(function () {
                    ids.push($(this).val());
                });

                if (ids.length === 0) {
                    alert_float('warning', 'Please select at least one item');
                    return;
                }

                var confirmMsg = 'Are you sure you want to perform this action on ' + ids.length + ' item(s)?';
                if (action === 'delete') {
                    confirmMsg = 'Are you sure you want to DELETE ' + ids.length + ' item(s)? This cannot be undone!';
                }

                if (!confirm(confirmMsg)) {
                    return;
                }

                SampleModule.items.bulkAction(ids, action, function (response) {
                    if (response.success && SampleModule.admin.itemsTable) {
                        SampleModule.admin.itemsTable.ajax.reload(null, false);
                        $('.mass_select, #mass_select_all').prop('checked', false).trigger('change');
                    }
                });
            });
        },

        /**
         * Initialize chart widgets
         */
        initCharts: function () {
            // Example: Status distribution pie chart
            var ctx = document.getElementById('status-chart');
            if (ctx && typeof Chart !== 'undefined') {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Active', 'Inactive', 'Pending', 'Completed'],
                        datasets: [{
                            data: window.sampleModuleStats || [0, 0, 0, 0],
                            backgroundColor: ['#84c529', '#888888', '#ff9800', '#03a9f4']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }
        }
    };

    // ========================================================================
    // INITIALIZATION
    // ========================================================================

    $(document).ready(function () {
        SampleModule.admin.initItemsTable();
        SampleModule.admin.initStatusDropdown();
        SampleModule.admin.initFileUpload();
        SampleModule.admin.initFormValidation();
        SampleModule.admin.initEditors();
        SampleModule.admin.initMassSelect();
        SampleModule.admin.initBulkActions();
        SampleModule.admin.initCharts();
    });

})(jQuery);
