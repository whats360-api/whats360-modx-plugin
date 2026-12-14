<?php
/** Return the newest log rows. */
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 50;
$rows = $service->getLog($limit);
foreach ($rows as $i => $row) {
    $rows[$i]['when'] = date('Y-m-d H:i:s', (int)$row['createdon']);
}
return array('success' => true, 'total' => count($rows), 'results' => $rows);
