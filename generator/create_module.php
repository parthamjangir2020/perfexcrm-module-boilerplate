<?php
/**
 * Perfex CRM Module Generator
 * 
 * CLI tool to generate new modules from templates
 * 
 * Usage:
 *   php create_module.php --name="my_module" --author="Your Name"
 * 
 * Options:
 *   --name          Module name in snake_case (required)
 *   --author        Author name (default: "Developer")
 *   --version       Initial version (default: "1.0.0")
 *   --description   Module description
 *   --with-client   Include client area
 *   --with-api      Include REST API
 */

// CLI only
if (php_sapi_name() !== 'cli') {
    die('This script must be run from the command line.');
}

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║     PERFEX CRM MODULE GENERATOR v1.0.0                      ║\n";
echo "║     Generate new modules in seconds!                        ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Parse arguments
$options = getopt('', [
    'name:',
    'author:',
    'version:',
    'description:',
    'with-client',
    'with-api',
    'help'
]);

// Show help
if (isset($options['help']) || empty($options['name'])) {
    echo "Usage: php create_module.php --name=\"module_name\" [options]\n\n";
    echo "Options:\n";
    echo "  --name          Module name in snake_case (required)\n";
    echo "  --author        Author name (default: Developer)\n";
    echo "  --version       Initial version (default: 1.0.0)\n";
    echo "  --description   Module description\n";
    echo "  --with-client   Include client area files\n";
    echo "  --with-api      Include REST API files\n";
    echo "  --help          Show this help message\n\n";
    exit(0);
}

// Configuration
$config = [
    'name'        => strtolower(preg_replace('/[^a-z0-9_]/', '_', $options['name'])),
    'author'      => $options['author'] ?? 'Developer',
    'version'     => $options['version'] ?? '1.0.0',
    'description' => $options['description'] ?? 'A custom Perfex CRM module',
    'with_client' => isset($options['with-client']),
    'with_api'    => isset($options['with-api']),
];

$config['class_name'] = str_replace(' ', '_', ucwords(str_replace('_', ' ', $config['name'])));
$config['const_name'] = strtoupper($config['name']);
$config['title'] = ucwords(str_replace('_', ' ', $config['name']));

echo "📦 Creating module: {$config['name']}\n";
echo "   Author: {$config['author']}\n";
echo "   Version: {$config['version']}\n\n";

// Determine output directory
$output_dir = __DIR__ . '/modules/' . $config['name'];
if (!is_dir($output_dir)) {
    mkdir($output_dir, 0755, true);
}

// Create directory structure
$directories = [
    '',
    '/controllers',
    '/models',
    '/views',
    '/views/admin',
    '/views/admin/partials',
    '/helpers',
    '/language',
    '/language/english',
    '/assets',
    '/assets/css',
    '/assets/js',
    '/assets/images',
];

if ($config['with_client']) {
    $directories[] = '/views/client';
}

if ($config['with_api']) {
    $directories[] = '/api';
}

foreach ($directories as $dir) {
    $path = $output_dir . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
        echo "📁 Created directory: {$config['name']}{$dir}\n";
    }
}

// Template replacements
$replacements = [
    '{{MODULE_NAME}}' => $config['name'],
    '{{MODULE_CONST}}' => $config['const_name'],
    '{{MODULE_CLASS}}' => $config['class_name'],
    '{{MODULE_TITLE}}' => $config['title'],
    '{{AUTHOR}}' => $config['author'],
    '{{VERSION}}' => $config['version'],
    '{{DESCRIPTION}}' => $config['description'],
    '{{YEAR}}' => date('Y'),
    '{{DATE}}' => date('Y-m-d'),
];

// Generate main init file
$init_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: {{MODULE_TITLE}}
Description: {{DESCRIPTION}}
Version: {{VERSION}}
Requires at least: 3.4.0
Author: {{AUTHOR}}
*/

define('{{MODULE_CONST}}_MODULE_NAME', '{{MODULE_NAME}}');
define('{{MODULE_CONST}}_PATH', __DIR__);
define('{{MODULE_CONST}}_URL', module_dir_url('{{MODULE_NAME}}'));
define('{{MODULE_CONST}}_VERSION', '{{VERSION}}');

register_activation_hook({{MODULE_CONST}}_MODULE_NAME, '{{MODULE_NAME}}_activate');
register_deactivation_hook({{MODULE_CONST}}_MODULE_NAME, '{{MODULE_NAME}}_deactivate');
register_uninstall_hook({{MODULE_CONST}}_MODULE_NAME, '{{MODULE_NAME}}_uninstall');

function {{MODULE_NAME}}_activate() {
    require_once(__DIR__ . '/install.php');
    log_activity('{{MODULE_TITLE}} [Activated]');
}

function {{MODULE_NAME}}_deactivate() {
    log_activity('{{MODULE_TITLE}} [Deactivated]');
}

function {{MODULE_NAME}}_uninstall() {
    require_once(__DIR__ . '/uninstall.php');
}

require_once(__DIR__ . '/helpers/{{MODULE_NAME}}_helper.php');

hooks()->add_action('app_init', '{{MODULE_NAME}}_init');
hooks()->add_action('admin_init', '{{MODULE_NAME}}_admin_init');

function {{MODULE_NAME}}_init() {
    $CI = &get_instance();
    $CI->load->language('{{MODULE_NAME}}/{{MODULE_NAME}}');
}

function {{MODULE_NAME}}_admin_init() {
    $CI = &get_instance();
    
    // Register permissions
    $capabilities = ['capabilities' => [
        'view' => _l('permission_view'),
        'create' => _l('permission_create'),
        'edit' => _l('permission_edit'),
        'delete' => _l('permission_delete'),
    ]];
    register_staff_capabilities('{{MODULE_NAME}}', $capabilities, _l('{{MODULE_NAME}}'));
    
    // Add menu
    if (has_permission('{{MODULE_NAME}}', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('{{MODULE_NAME}}', [
            'slug' => '{{MODULE_NAME}}',
            'name' => _l('{{MODULE_NAME}}'),
            'icon' => 'fa fa-cubes',
            'href' => admin_url('{{MODULE_NAME}}'),
            'position' => 50,
        ]);
    }
    
    // Settings tab
    if (is_admin()) {
        $CI->app_tabs->add_settings_tab('{{MODULE_NAME}}', [
            'name' => _l('{{MODULE_NAME}}_settings'),
            'view' => '{{MODULE_NAME}}/admin/settings',
            'position' => 50,
        ]);
    }
}
PHP;

file_put_contents($output_dir . '/' . $config['name'] . '.php', strtr($init_content, $replacements));
echo "✅ Created: {$config['name']}.php\n";

// Generate install.php
$install_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');
$CI = &get_instance();

if (!$CI->db->table_exists(db_prefix() . '{{MODULE_NAME}}_items')) {
    $CI->db->query("CREATE TABLE `" . db_prefix() . "{{MODULE_NAME}}_items` (
        `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `description` TEXT NULL,
        `status` TINYINT(1) NOT NULL DEFAULT 1,
        `client_id` INT(11) UNSIGNED NULL,
        `staff_id` INT(11) UNSIGNED NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
        `created_by` INT(11) UNSIGNED NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
}

add_option('{{MODULE_NAME}}_enabled', '1');
add_option('{{MODULE_NAME}}_db_version', '{{VERSION}}');
log_activity('{{MODULE_TITLE}} [Installed]');
PHP;

file_put_contents($output_dir . '/install.php', strtr($install_content, $replacements));
echo "✅ Created: install.php\n";

// Generate uninstall.php
$uninstall_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');
$CI = &get_instance();

$CI->db->query("DROP TABLE IF EXISTS `" . db_prefix() . "{{MODULE_NAME}}_items`");
delete_option('{{MODULE_NAME}}_enabled');
delete_option('{{MODULE_NAME}}_db_version');
$CI->db->where('feature', '{{MODULE_NAME}}')->delete(db_prefix() . 'staff_permissions');
log_activity('{{MODULE_TITLE}} [Uninstalled]');
PHP;

file_put_contents($output_dir . '/uninstall.php', strtr($uninstall_content, $replacements));
echo "✅ Created: uninstall.php\n";

// Generate helper
$helper_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('{{MODULE_NAME}}_admin_url')) {
    function {{MODULE_NAME}}_admin_url($path = '') {
        return admin_url({{MODULE_CONST}}_MODULE_NAME . ($path ? '/' . $path : ''));
    }
}

if (!function_exists('{{MODULE_NAME}}_option')) {
    function {{MODULE_NAME}}_option($name, $default = '') {
        $value = get_option({{MODULE_CONST}}_MODULE_NAME . '_' . $name);
        return ($value !== false && $value !== null) ? $value : $default;
    }
}
PHP;

file_put_contents($output_dir . '/helpers/' . $config['name'] . '_helper.php', strtr($helper_content, $replacements));
echo "✅ Created: helpers/{$config['name']}_helper.php\n";

// Generate model
$model_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class {{MODULE_CLASS}}_model extends App_Model
{
    private $table;
    
    public function __construct() {
        parent::__construct();
        $this->table = db_prefix() . '{{MODULE_NAME}}_items';
    }
    
    public function get($id = null) {
        if ($id) return $this->db->where('id', $id)->get($this->table)->row();
        return $this->db->get($this->table)->result();
    }
    
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = get_staff_user_id();
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
    
    public function delete($id) {
        return $this->db->where('id', $id)->delete($this->table);
    }
}
PHP;

file_put_contents($output_dir . '/models/' . $config['class_name'] . '_model.php', strtr($model_content, $replacements));
echo "✅ Created: models/{$config['class_name']}_model.php\n";

// Generate controller
$controller_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class {{MODULE_CLASS}} extends AdminController
{
    public function __construct() {
        parent::__construct();
        $this->load->model('{{MODULE_NAME}}/{{MODULE_NAME}}_model');
        $this->load->language('{{MODULE_NAME}}/{{MODULE_NAME}}');
    }
    
    public function index() {
        if (!has_permission('{{MODULE_NAME}}', '', 'view')) access_denied('{{MODULE_NAME}}');
        $data['title'] = _l('{{MODULE_NAME}}');
        $data['items'] = $this->{{MODULE_NAME}}_model->get();
        $this->load->view('{{MODULE_NAME}}/admin/dashboard', $data);
    }
}
PHP;

file_put_contents($output_dir . '/controllers/' . $config['class_name'] . '.php', strtr($controller_content, $replacements));
echo "✅ Created: controllers/{$config['class_name']}.php\n";

// Generate language file
$lang_content = <<<'PHP'
<?php
defined('BASEPATH') or exit('No direct script access allowed');

$lang['{{MODULE_NAME}}'] = '{{MODULE_TITLE}}';
$lang['{{MODULE_NAME}}_settings'] = '{{MODULE_TITLE}} Settings';
$lang['{{MODULE_NAME}}_dashboard'] = 'Dashboard';
$lang['{{MODULE_NAME}}_items'] = 'Items';
$lang['{{MODULE_NAME}}_add_new'] = 'Add New';
$lang['{{MODULE_NAME}}_name'] = 'Name';
$lang['{{MODULE_NAME}}_description'] = 'Description';
$lang['{{MODULE_NAME}}_status'] = 'Status';
$lang['{{MODULE_NAME}}_created'] = 'Created';
$lang['{{MODULE_NAME}}_actions'] = 'Actions';
PHP;

file_put_contents($output_dir . '/language/english/' . $config['name'] . '_lang.php', strtr($lang_content, $replacements));
echo "✅ Created: language/english/{$config['name']}_lang.php\n";

// Generate dashboard view
$view_content = <<<'PHP'
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="panel_s">
            <div class="panel-body">
                <h4><?php echo _l('{{MODULE_NAME}}_dashboard'); ?></h4>
                <p>Welcome to {{MODULE_TITLE}}!</p>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>
</html>
PHP;

file_put_contents($output_dir . '/views/admin/dashboard.php', strtr($view_content, $replacements));
echo "✅ Created: views/admin/dashboard.php\n";

// Generate settings view
$settings_content = <<<'PHP'
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
    <div class="col-md-6">
        <?php echo render_yes_no_option('{{MODULE_NAME}}_enabled', '{{MODULE_NAME}}_enabled'); ?>
    </div>
</div>
PHP;

file_put_contents($output_dir . '/views/admin/settings.php', strtr($settings_content, $replacements));
echo "✅ Created: views/admin/settings.php\n";

// Generate CSS
file_put_contents($output_dir . '/assets/css/' . $config['name'] . '.css', "/* {$config['title']} Styles */\n");
echo "✅ Created: assets/css/{$config['name']}.css\n";

// Generate JS
file_put_contents($output_dir . '/assets/js/' . $config['name'] . '.js', "// {$config['title']} JavaScript\n(function(\$) {\n    'use strict';\n    console.log('{$config['title']} loaded');\n})(jQuery);\n");
echo "✅ Created: assets/js/{$config['name']}.js\n";

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  ✨ MODULE CREATED SUCCESSFULLY!                            ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "📂 Location: {$output_dir}\n";
echo "\n";
echo "Next steps:\n";
echo "  1. Copy the module folder to your Perfex CRM /modules/ directory\n";
echo "  2. Activate the module from Setup → Modules\n";
echo "  3. Customize the module as needed\n";
echo "\n";
