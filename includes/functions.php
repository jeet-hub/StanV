<?php
define('BASE_PATH', realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR);

function loadData($file) {
    $path = BASE_PATH . 'data/' . $file;

    if (!file_exists($path)) {
        return [];
    }

    $json = file_get_contents($path);
    return json_decode($json, true) ?? [];
}
?>
