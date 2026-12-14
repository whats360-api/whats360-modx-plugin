<?php
/** Test the saved connection by asking the API for the device status. */
try {
    $client = $service->getClient();
} catch (Exception $e) {
    return array('success' => false, 'message' => $e->getMessage());
}

$start = microtime(true);
try {
    $result = $client->deviceStatus();
    $ms = (int)round((microtime(true) - $start) * 1000);
    $service->log('test', '', 'success', 'Connection test', 'HTTP ' . $client->lastHttpCode, $ms);
    return array(
        'success' => true,
        'message' => $modx->lexicon('whats360.test_ok'),
        'http' => $client->lastHttpCode,
        'duration_ms' => $ms,
        'result' => $result,
    );
} catch (Exception $e) {
    $ms = (int)round((microtime(true) - $start) * 1000);
    $service->log('test', '', 'failed', 'Connection test', $e->getMessage(), $ms);
    return array(
        'success' => false,
        'message' => $modx->lexicon('whats360.test_failed') . ' ' . $e->getMessage(),
        'http' => $client->lastHttpCode,
        'duration_ms' => $ms,
    );
}
