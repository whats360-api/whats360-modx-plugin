<?php
/**
 * Shared helpers: settings, templates, message rendering and the send log.
 */
class Whats360Service
{
    /** @var modX */
    public $modx;
    private $corePath;

    public function __construct(modX $modx)
    {
        $this->modx = $modx;
        $this->corePath = $modx->getOption('whats360.core_path', null, $modx->getOption('core_path') . 'components/whats360/');
    }

    public function getCorePath() { return $this->corePath; }

    public function getSetting($key, $default = '')
    {
        $value = $this->modx->getOption('whats360.' . $key, null, $default);
        return $value === null ? $default : $value;
    }

    public function setSetting($key, $value)
    {
        $setting = $this->modx->getObject(\MODX\Revolution\modSystemSetting::class, array('key' => 'whats360.' . $key));
        if (!$setting) {
            $setting = $this->modx->newObject(\MODX\Revolution\modSystemSetting::class);
            $setting->set('key', 'whats360.' . $key);
            $setting->set('namespace', 'whats360');
            $setting->set('area', 'connection');
        }
        $setting->set('value', $value);
        return $setting->save();
    }

    public function getClient()
    {
        $token = $this->getSetting('token');
        if (trim($token) === '') {
            throw new RuntimeException('No API token is saved yet.');
        }
        return new Whats360ApiClient($token, $this->getSetting('instance_id'), $this->getSetting('api_base', 'https://whats360.live/api/v1'));
    }

    /** Turn 201030741766 or 201030741766@s.whatsapp.net into a WhatsApp jid. */
    public function toJid($number)
    {
        $number = trim($number);
        if (strpos($number, '@') !== false) {
            return $number;
        }
        $digits = preg_replace('/[^0-9]/', '', $number);
        return $digits . '@s.whatsapp.net';
    }

    public function getTemplates()
    {
        $raw = $this->getSetting('templates', '');
        $data = $raw ? json_decode($raw, true) : null;
        if (!is_array($data)) {
            $data = array();
        }
        foreach (array('order_new', 'order_status', 'custom') as $key) {
            if (!isset($data[$key])) {
                $data[$key] = $this->defaultTemplate($key);
            }
        }
        return $data;
    }

    public function defaultTemplate($key)
    {
        $defaults = array(
            'order_new' => "New order {order_id} on {site_name}: {total} {currency} from {customer_name}.",
            'order_status' => "Order {order_id} on {site_name} is now {status}.",
            'custom' => "{message}",
        );
        return isset($defaults[$key]) ? $defaults[$key] : '';
    }

    /** Replace {placeholder} tokens, leaving unknown ones untouched. */
    public function render($template, array $vars)
    {
        return preg_replace_callback('/\{([a-z0-9_]+)\}/i', function ($m) use ($vars) {
            return array_key_exists($m[1], $vars) ? (string)$vars[$m[1]] : $m[0];
        }, (string)$template);
    }

    public function log($event, $recipient, $status, $message, $response, $durationMs)
    {
        $table = $this->modx->getOption('table_prefix', null, 'modx_') . 'whats360_log';
        $stmt = $this->modx->prepare("INSERT INTO {$table} (createdon, event, recipient, status, message, response, duration_ms) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            return false;
        }
        $now = time();
        $stmt->bindParam(1, $now, PDO::PARAM_INT);
        $stmt->bindParam(2, $event);
        $stmt->bindParam(3, $recipient);
        $stmt->bindParam(4, $status);
        $stmt->bindParam(5, $message);
        $stmt->bindParam(6, $response);
        $stmt->bindParam(7, $durationMs, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getLog($limit = 50)
    {
        $table = $this->modx->getOption('table_prefix', null, 'modx_') . 'whats360_log';
        $limit = (int)$limit;
        if ($limit < 1 || $limit > 500) {
            $limit = 50;
        }
        $stmt = $this->modx->query("SELECT * FROM {$table} ORDER BY id DESC LIMIT {$limit}");
        $rows = array();
        if ($stmt) {
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function clearLog()
    {
        $table = $this->modx->getOption('table_prefix', null, 'modx_') . 'whats360_log';
        return (bool)$this->modx->exec("DELETE FROM {$table}");
    }
}
