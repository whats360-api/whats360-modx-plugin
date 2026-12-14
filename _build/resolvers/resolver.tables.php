<?php
/** @var xPDOTransport $transport */
/** @var array $options */
$modx = &$transport->xpdo;
$success = true;
switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
    case xPDOTransport::ACTION_UPGRADE:
        $table = $modx->getOption('table_prefix', null, 'modx_') . 'whats360_log';
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `createdon` INT(11) UNSIGNED NOT NULL DEFAULT 0,
            `event` VARCHAR(32) NOT NULL DEFAULT '',
            `recipient` VARCHAR(191) NOT NULL DEFAULT '',
            `status` VARCHAR(16) NOT NULL DEFAULT '',
            `message` TEXT,
            `response` TEXT,
            `duration_ms` INT(11) UNSIGNED NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            KEY `createdon` (`createdon`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if (!$modx->exec($sql)) {
            $modx->log(modX::LOG_LEVEL_ERROR, 'Could not create the whats360_log table.');
            $success = false;
        }
        break;
    case xPDOTransport::ACTION_UNINSTALL:
        $table = $modx->getOption('table_prefix', null, 'modx_') . 'whats360_log';
        $modx->exec("DROP TABLE IF EXISTS {$table}");
        break;
}
return $success;
