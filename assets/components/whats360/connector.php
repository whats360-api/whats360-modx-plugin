<?php
/**
 * Whats360 manager connector. Every request returns JSON.
 */
header('Content-Type: application/json; charset=utf-8');

$result = array('success' => false, 'message' => 'Unknown error.');
try {
    require_once dirname(__FILE__) . '/../../../config.core.php';
    require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
    require_once MODX_CORE_PATH . 'vendor/autoload.php';

    /** @var modX $modx */
    $modx = new \MODX\Revolution\modX();
    $modx->initialize('mgr');

    $corePath = $modx->getOption('whats360.core_path', null, $modx->getOption('core_path') . 'components/whats360/');
    require_once $corePath . 'src/Client.php';
    require_once $corePath . 'src/Service.php';
    $modx->lexicon->load('whats360:default');

    if (!$modx->user || !$modx->user->isAuthenticated('mgr')) {
        http_response_code(403);
        echo json_encode(array('success' => false, 'message' => 'Not authorised.'));
        exit;
    }

    $action = isset($_REQUEST['action']) ? preg_replace('/[^a-z\-]/', '', (string)$_REQUEST['action']) : '';
    $allowed = array('save', 'test', 'send', 'log', 'clear-log');
    if (!in_array($action, $allowed, true)) {
        http_response_code(400);
        echo json_encode(array('success' => false, 'message' => 'Unknown action.'));
        exit;
    }

    $service = new Whats360Service($modx);
    $file = $corePath . 'processors/mgr/' . $action . '.php';
    if (!file_exists($file)) {
        echo json_encode(array('success' => false, 'message' => 'Processor missing: ' . $action));
        exit;
    }

    $result = include $file;
    if (!is_array($result)) {
        $result = array('success' => false, 'message' => 'Processor returned no result.');
    }
} catch (Throwable $e) {
    $result = array('success' => false, 'message' => 'Connector error: ' . $e->getMessage());
}
echo json_encode($result);
exit;
