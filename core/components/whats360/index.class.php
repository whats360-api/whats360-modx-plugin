<?php
/**
 * Base manager controller for the Whats360 component.
 */
abstract class Whats360ManagerController extends modExtraManagerController
{
    /** @var Whats360Service */
    public $service;

    public function initialize()
    {
        $corePath = $this->modx->getOption('whats360.core_path', null, $this->modx->getOption('core_path') . 'components/whats360/');
        require_once $corePath . 'src/Client.php';
        require_once $corePath . 'src/Service.php';
        $this->service = new Whats360Service($this->modx);

        $assetsUrl = $this->modx->getOption('whats360.assets_url', null, $this->modx->getOption('assets_url') . 'components/whats360/');
        $this->addCss($assetsUrl . 'css/mgr/whats360.css?v=1.0.0');
        $this->addJavascript($assetsUrl . 'js/mgr/whats360.js?v=1.0.0');
        $this->addHtml('<script type="text/javascript">
        Ext.onReady(function() {
            Whats360.config = ' . $this->modx->toJSON(array(
                'connector_url' => $assetsUrl . 'connector.php',
                'assets_url' => $assetsUrl,
            )) . ';
        });
        </script>');
        parent::initialize();
    }

    public function getLanguageTopics()
    {
        return array('whats360:default');
    }

    public function checkPermissions()
    {
        return true;
    }
}

class Whats360IndexManagerController extends Whats360ManagerController
{
    public function getPageTitle()
    {
        return $this->modx->lexicon('whats360');
    }

    public function getTemplateFile()
    {
        // Relative to the namespace templates path; MODX resolves it from
        // core/components/whats360/templates/.
        return 'home.tpl';
    }

    public function process(array $scriptProperties = array())
    {
        $templates = $this->service->getTemplates();
        $this->setPlaceholders(array(
            'token' => $this->service->getSetting('token'),
            'instance_id' => $this->service->getSetting('instance_id'),
            'device_id' => $this->service->getSetting('device_id'),
            'default_recipients' => $this->service->getSetting('default_recipients'),
            'tpl_order_new' => htmlspecialchars($templates['order_new'], ENT_QUOTES, 'UTF-8'),
            'tpl_order_status' => htmlspecialchars($templates['order_status'], ENT_QUOTES, 'UTF-8'),
            'tpl_custom' => htmlspecialchars($templates['custom'], ENT_QUOTES, 'UTF-8'),
            'connector_url' => $this->modx->getOption('assets_url') . 'components/whats360/connector.php',
            'has_token' => trim($this->service->getSetting('token')) !== '' ? '1' : '0',
        ));
        return parent::process($scriptProperties);
    }
}
