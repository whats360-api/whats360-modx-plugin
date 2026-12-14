<?php
/** Delete every log row. */
$ok = $service->clearLog();
return array('success' => $ok, 'message' => $ok ? $modx->lexicon('whats360.log_cleared') : 'Could not clear the log.');
