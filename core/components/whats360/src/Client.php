<?php
/**
 * Whats360 API client for MODX.
 * Endpoints follow the official Whats360 API reference (https://whats360.live/api/v1).
 */
class Whats360ApiClient
{
    private $token;
    private $instanceId;
    private $baseUrl;
    private $timeout;
    public $lastHttpCode = 0;

    public function __construct($token, $instanceId = null, $baseUrl = 'https://whats360.live/api/v1', $timeout = 30)
    {
        if (trim((string)$token) === '') {
            throw new InvalidArgumentException('token is required');
        }
        $this->token = trim((string)$token);
        $this->instanceId = trim((string)$instanceId) !== '' ? trim((string)$instanceId) : null;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = (int)$timeout > 0 ? (int)$timeout : 30;
    }

    private function inst(array $extra = array())
    {
        if (!$this->instanceId) {
            throw new InvalidArgumentException('instance_id is required for this call');
        }
        return array_merge(array('instance_id' => $this->instanceId), $extra);
    }

    private function call($method, $path, array $params = array(), $body = null)
    {
        $params = array_filter($params, function ($v) { return $v !== null && $v !== ''; });
        $url = $this->baseUrl . $path . '?' . http_build_query(array_merge(array('token' => $this->token), $params));
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT => 'Whats360-MODX/1.0.0',
        ));
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }
        $raw = curl_exec($ch);
        $this->lastHttpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($raw === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Whats360 request failed: ' . $err);
        }
        curl_close($ch);
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $data = array('raw' => $raw);
        }
        if ($this->lastHttpCode >= 400 || (isset($data['success']) && $data['success'] === false)) {
            $msg = isset($data['error']) ? (is_string($data['error']) ? $data['error'] : json_encode($data['error'])) : ('HTTP ' . $this->lastHttpCode);
            throw new RuntimeException($msg, $this->lastHttpCode);
        }
        return $data;
    }

    public function sendText($jid, $msg) { return $this->call('GET', '/send-text', $this->inst(array('jid' => $jid, 'msg' => $msg))); }
    public function sendImage($jid, $url, $caption = null) { return $this->call('GET', '/send-image', $this->inst(array('jid' => $jid, 'imageurl' => $url, 'caption' => $caption))); }
    public function sendDoc($jid, $url, $caption = null) { return $this->call('GET', '/send-doc', $this->inst(array('jid' => $jid, 'docurl' => $url, 'caption' => $caption))); }
    public function deviceStatus() { return $this->call('GET', '/instances/status', $this->inst()); }
    public function listDevices() { return $this->call('GET', '/instances'); }
}
