<?php
/** Save connection settings and message templates. */
$fields = array('token', 'instance_id', 'device_id', 'default_recipients');
$saved = array();
foreach ($fields as $field) {
    if (isset($_POST[$field])) {
        $value = trim((string)$_POST[$field]);
        $service->setSetting($field, $value);
        $saved[] = $field;
    }
}

$tplKeys = array('order_new', 'order_status', 'custom');
$templates = $service->getTemplates();
$templatesChanged = false;
foreach ($tplKeys as $key) {
    $postKey = 'tpl_' . $key;
    if (isset($_POST[$postKey])) {
        $templates[$key] = (string)$_POST[$postKey];
        $templatesChanged = true;
    }
}
if ($templatesChanged) {
    $service->setSetting('templates', json_encode($templates));
}

$modx->cacheManager->refresh(array('system_settings' => array()));

return array(
    'success' => true,
    'message' => $modx->lexicon('whats360.settings_saved'),
    'saved' => $saved,
    'templates_saved' => $templatesChanged,
);
