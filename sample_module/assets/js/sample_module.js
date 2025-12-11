/**
 * Sample Module - Main JavaScript
 * Perfex CRM Module Boilerplate
 * Version: 1.0.0
 */

(function($) {
    'use strict';

    // ========================================================================
    // NAMESPACE
    // ========================================================================
    window.SampleModule = window.SampleModule || {};

    // ========================================================================
    // CONFIGURATION
    // ========================================================================
    SampleModule.config = {
        moduleName: 'sample_module',
        ajaxUrl: typeof admin_url !== 'undefined' ? admin_url : '',
        csrfName: typeof csrfData !== 'undefined' ? csrfData.token_name : '',
        csrfHash: typeof csrfData !== 'undefined' ? csrfData.hash : ''
    };

    // ========================================================================
    // UTILITY FUNCTIONS
    // ========================================================================
    SampleModule.utils = {
        /**
         * Make AJAX request with CSRF token
         */
        ajax: function(endpoint, data, callback, method) {
            method = method || 'POST';
            data = data || {};
            
            // Add CSRF token
            if (SampleModule.config.csrfName && SampleModule.config.csrfHash) {
                data[SampleModule.config.csrfName] = SampleModule.config.csrfHash;
            }

            $.ajax({
                url: SampleModule.config.ajaxUrl + SampleModule.config.moduleName + '/' + endpoint,
                type: method,
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (typeof callback === 'function') {
                        callback(response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Sample Module AJAX Error:', error);
                    if (typeof alert_float === 'function') {
                        alert_float('danger', 'An error occurred. Please try again.');
                    }
                }
            });
        },

        /**
         * Show loading indicator
         */
        showLoading: function(element) {
            $(element).addClass('loading').append('<div class="sm-loader"></div>');
        },

        /**
         * Hide loading indicator
         */
        hideLoading: function(element) {
            $(element).removeClass('loading').find('.sm-loader').remove();
        },

        /**
         * Format currency
         */
        formatMoney: function(amount, symbol) {
            symbol = symbol || '$';
            return symbol + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        },

        /**
         * Format date
         */
        formatDate: function(dateString) {
            var date = new Date(dateString);
            return date.toLocaleDateString();
        },

        /**
         * Confirm dialog
         */
        confirm: function(message, callback) {
            if (confirm(message)) {
                if (typeof callback === 'function') {
                    callback();
                }
                return true;
            }
            return false;
        }
    };

    // ========================================================================
    // ITEMS MANAGEMENT
    // ========================================================================
    SampleModule.items = {
        /**
         * Get item by ID
         */
        get: function(id, callback) {
            SampleModule.utils.ajax('ajax_get_item', { id: id }, callback);
        },

        /**
         * Update item status
         */
        updateStatus: function(id, status, callback) {
            SampleModule.utils.ajax('ajax_update_status', { 
                id: id, 
                status: status 
            }, function(response) {
                if (response.success && typeof alert_float === 'function') {
                    alert_float('success', response.message);
                }
                if (typeof callback === 'function') {
                    callback(response);
                }
            });
        },

        /**
         * Delete item
         */
        delete: function(id, callback) {
            SampleModule.utils.confirm('Are you sure you want to delete this item?', function() {
                window.location.href = SampleModule.config.ajaxUrl + SampleModule.config.moduleName + '/delete/' + id;
            });
        },

        /**
         * Bulk action
         */
        bulkAction: function(ids, action, callback) {
            if (!ids || ids.length === 0) {
                alert_float('warning', 'No items selected');
                return;
            }
            
            SampleModule.utils.ajax('ajax_bulk_action', {
                ids: ids,
                action: action
            }, function(response) {
                if (response.success && typeof alert_float === 'function') {
                    alert_float('success', response.message);
                }
                if (typeof callback === 'function') {
                    callback(response);
                }
            });
        }
    };

    // ========================================================================
    // ATTACHMENTS
    // ========================================================================
    SampleModule.attachments = {
        /**
         * Delete attachment
         */
        delete: function(attachmentId, callback) {
            SampleModule.utils.confirm('Are you sure you want to delete this attachment?', function() {
                SampleModule.utils.ajax('ajax_delete_attachment', {
                    attachment_id: attachmentId
                }, function(response) {
                    if (response.success) {
                        $('[data-attachment-id="' + attachmentId + '"]').fadeOut(function() {
                            $(this).remove();
                        });
                        if (typeof alert_float === 'function') {
                            alert_float('success', response.message);
                        }
                    }
                    if (typeof callback === 'function') {
                        callback(response);
                    }
                });
            });
        }
    };

    // ========================================================================
    // SEARCH
    // ========================================================================
    SampleModule.search = {
        /**
         * Search items
         */
        query: function(searchTerm, callback, limit) {
            limit = limit || 10;
            $.get(SampleModule.config.ajaxUrl + SampleModule.config.moduleName + '/ajax_search', {
                q: searchTerm,
                limit: limit
            }, function(response) {
                if (typeof callback === 'function') {
                    callback(response);
                }
            }, 'json');
        },

        /**
         * Initialize autocomplete on input
         */
        initAutocomplete: function(selector, onSelect) {
            $(selector).on('keyup', function() {
                var input = $(this);
                var query = input.val();
                
                if (query.length < 2) return;
                
                SampleModule.search.query(query, function(results) {
                    // Implement your autocomplete UI here
                    console.log('Search results:', results);
                });
            });
        }
    };

    // ========================================================================
    // INITIALIZATION
    // ========================================================================
    SampleModule.init = function() {
        console.log('Sample Module initialized');
        
        // Initialize any components here
        
        // Bind delete buttons
        $(document).on('click', '.sample-module-delete', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            SampleModule.items.delete(id);
        });

        // Bind attachment delete buttons
        $(document).on('click', '.delete-attachment', function(e) {
            e.preventDefault();
            var id = $(this).closest('[data-attachment-id]').data('attachment-id');
            SampleModule.attachments.delete(id);
        });
    };

    // Auto-initialize when document is ready
    $(document).ready(function() {
        SampleModule.init();
    });

})(jQuery);
