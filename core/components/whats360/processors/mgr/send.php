<?php
/** Send a text, image or document message. */
$type = isset($_POST['type']) ? (string)$_POST['type'] : 'text';
$recipientsRaw = isset($_POST['recipients']) ? trim((string)$_POST['recipients']) : '';
if ($recipientsRaw === '') {
    $recipientsRaw = $service->getSetting('default_recipients');
}
$recipients = array_filter(array_map('trim', preg_split('/[\s,;]+/', $recipientsRaw)));
if (empty($recipients)) {
    return array('success' => false, 'message' => $modx->lexicon('whats360.error_no_recipient'));
}

$templateKey = isset($_POST['template']) ? (string)$_POST['template'] : 'custom';
$templates = $service->getTemplates();
$body = isset($_POST['message']) ? (string)$_POST['message'] : '';
if ($body === '' && isset($templates[$templateKey])) {
    $body = $templates[$templateKey];
}
$vars = array(
    'site_name' => $modx->getOption('site_name'),
    'message' => isset($_POST['message']) ? (string)$_POST['message'] : '',
);
$message = $service->render($body, $vars);

$mediaUrl = isset($_POST['media_url']) ? trim((string)$_POST['media_url']) : '';
$caption = isset($_POST['caption']) ? (string)$_POST['caption'] : '';

try {
    $client = $service->getClient();
} catch (Exception $e) {
    return array('success' => false, 'message' => $e->getMessage());
}

$sent = 0;
$failed = 0;
$details = array();
foreach ($recipients as $recipient) {
    $jid = $service->toJid($recipient);
    $start = microtime(true);
    try {
        if ($type === 'image' && $mediaUrl !== '') {
            $response = $client->sendImage($jid, $mediaUrl, $caption !== '' ? $service->render($caption, $vars) : null);
            $logged = 'image: ' . $mediaUrl;
        } elseif ($type === 'document' && $mediaUrl !== '') {
            $response = $client->sendDoc($jid, $mediaUrl, $caption !== '' ? $service->render($caption, $vars) : null);
            $logged = 'document: ' . $mediaUrl;
        } else {
            $response = $client->sendText($jid, $message);
            $logged = $message;
        }
        $ms = (int)round((microtime(true) - $start) * 1000);
        $providerId = '';
        $idKeys = array('message_id', 'id', 'msg_id', 'messageId');
        $sources = array($response);
        if (is_array($response) && isset($response['response']) && is_array($response['response'])) {
            $sources[] = $response['response'];
        }
        foreach ($sources as $source) {
            if (!is_array($source)) {
                continue;
            }
            foreach ($idKeys as $idKey) {
                if (isset($source[$idKey]) && is_scalar($source[$idKey])) {
                    $providerId = (string)$source[$idKey];
                    break 2;
                }
            }
        }
        $service->log($type, $jid, 'success', $logged, 'HTTP ' . $client->lastHttpCode . ($providerId !== '' ? ' id=' . $providerId : ''), $ms);
        $sent++;
        $details[] = array('recipient' => $jid, 'status' => 'success', 'http' => $client->lastHttpCode, 'id' => $providerId);
    } catch (Exception $e) {
        $ms = (int)round((microtime(true) - $start) * 1000);
        $service->log($type, $jid, 'failed', isset($logged) ? $logged : $message, $e->getMessage(), $ms);
        $failed++;
        $details[] = array('recipient' => $jid, 'status' => 'failed', 'error' => $e->getMessage());
    }
}

return array(
    'success' => $sent > 0,
    'message' => sprintf($modx->lexicon('whats360.send_result'), $sent, $failed),
    'sent' => $sent,
    'failed' => $failed,
    'details' => $details,
);
