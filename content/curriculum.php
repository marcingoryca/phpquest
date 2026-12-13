<?php

declare(strict_types=1);

$files = glob(__DIR__ . '/modules/*.php') ?: [];
sort($files, SORT_STRING);

$modules = [];
foreach ($files as $file) {
    $module = require $file;
    if (is_array($module) && isset($module['id'])) {
        $modules[] = $module;
    }
}

return [
    'modules' => $modules,
];
