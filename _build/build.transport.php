<?php
set_time_limit(0);
define('PKG_NAME', 'Whats360');
define('PKG_NAME_LOWER', 'whats360');
define('PKG_VERSION', '1.0.0');
define('PKG_RELEASE', 'pl');

$root = dirname(dirname(__FILE__)) . '/';
$sources = array(
    'root' => $root,
    'build' => $root . '_build/',
    'resolvers' => $root . '_build/resolvers/',
    'source_assets' => $root . 'assets/components/' . PKG_NAME_LOWER,
    'source_core' => $root . 'core/components/' . PKG_NAME_LOWER,
);
unset($root);

require_once $sources['build'] . 'build.config.php';
require_once MODX_BASE_PATH . 'config.core.php';
require_once MODX_CORE_PATH . 'vendor/autoload.php';

$modx = new \MODX\Revolution\modX();
$modx->initialize('mgr');
$modx->setLogLevel(modX::LOG_LEVEL_INFO);
$modx->setLogTarget('ECHO');

$builder = new \MODX\Revolution\Transport\modPackageBuilder($modx);
$builder->createPackage(PKG_NAME_LOWER, PKG_VERSION, PKG_RELEASE);
$builder->registerNamespace(PKG_NAME_LOWER, false, true, '{core_path}components/' . PKG_NAME_LOWER . '/', '{assets_path}components/' . PKG_NAME_LOWER . '/');

/* category + files + table resolver */
$category = $modx->newObject(\MODX\Revolution\modCategory::class);
$category->set('id', 1);
$category->set('category', PKG_NAME);

$vehicle = $builder->createVehicle($category, array(
    xPDOTransport::UNIQUE_KEY => 'category',
    xPDOTransport::PRESERVE_KEYS => true,
    xPDOTransport::UPDATE_OBJECT => true,
));
$vehicle->resolve('file', array(
    'source' => $sources['source_core'],
    'target' => "return MODX_CORE_PATH . 'components/';",
));
$vehicle->resolve('file', array(
    'source' => $sources['source_assets'],
    'target' => "return MODX_ASSETS_PATH . 'components/';",
));
$vehicle->validate('php', array(
    'source' => $sources['resolvers'] . 'resolver.tables.php',
));
$builder->putVehicle($vehicle);
unset($vehicle);

/* menu item */
$menu = $modx->newObject(\MODX\Revolution\modMenu::class);
$menu->fromArray(array(
    'text' => 'whats360',
    'parent' => 'extras',
    'description' => 'whats360.menu_desc',
    'action' => 'index',
    'namespace' => PKG_NAME_LOWER,
    'menuindex' => 0,
), '', true, true);
$vehicle = $builder->createVehicle($menu, array(
    xPDOTransport::UNIQUE_KEY => 'text',
    xPDOTransport::PRESERVE_KEYS => true,
    xPDOTransport::UPDATE_OBJECT => true,
));
$builder->putVehicle($vehicle);
unset($vehicle, $menu);

/* system settings */
$settings = array(
    array('key' => 'token', 'area' => 'connection', 'value' => '', 'xtype' => 'text-password'),
    array('key' => 'instance_id', 'area' => 'connection', 'value' => '', 'xtype' => 'textfield'),
    array('key' => 'device_id', 'area' => 'connection', 'value' => '', 'xtype' => 'textfield'),
    array('key' => 'default_recipients', 'area' => 'connection', 'value' => '', 'xtype' => 'textfield'),
    array('key' => 'api_base', 'area' => 'connection', 'value' => 'https://whats360.live/api/v1', 'xtype' => 'textfield'),
    array('key' => 'templates', 'area' => 'templates', 'value' => '', 'xtype' => 'textarea'),
);
foreach ($settings as $setting) {
    $obj = $modx->newObject(\MODX\Revolution\modSystemSetting::class);
    $obj->fromArray(array(
        'key' => PKG_NAME_LOWER . '.' . $setting['key'],
        'value' => $setting['value'],
        'xtype' => $setting['xtype'],
        'namespace' => PKG_NAME_LOWER,
        'area' => $setting['area'],
    ), '', true, true);
    $vehicle = $builder->createVehicle($obj, array(
        xPDOTransport::UNIQUE_KEY => 'key',
        xPDOTransport::PRESERVE_KEYS => true,
        xPDOTransport::UPDATE_OBJECT => false,
    ));
    $builder->putVehicle($vehicle);
    unset($vehicle, $obj);
}

$modx->log(modX::LOG_LEVEL_INFO, 'Packing the transport package...');
$builder->pack();
echo "\nDONE\n";
