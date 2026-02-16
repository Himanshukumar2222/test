<?php

require __DIR__ . '/../app/Services/Tools/Contracts.php';
require __DIR__ . '/../app/Services/Tools/ToolServiceRegistry.php';

function env(string $key, $default = null) {
    return $default;
}

$config = require __DIR__ . '/../config/tools.php';

$categories = $config['categories'] ?? [];
if (count($categories) !== 14) {
    fwrite(STDERR, 'Expected 14 categories, got ' . count($categories) . PHP_EOL);
    exit(1);
}

$definitions = $config['definitions'] ?? [];
if (count($definitions) < 60) {
    fwrite(STDERR, 'Expected at least 60 tool definitions for full matrix.' . PHP_EOL);
    exit(1);
}

$supported = App\Services\Tools\ToolServiceRegistry::supportedSlugs();
$missing = [];
foreach ($definitions as $tool) {
    if (!in_array($tool['slug'], $supported, true)) {
        $missing[] = $tool['slug'];
    }
}

if ($missing) {
    fwrite(STDERR, 'Unsupported slugs: ' . implode(', ', $missing) . PHP_EOL);
    exit(1);
}

echo 'Smoke checks passed: categories=' . count($categories) . ', tools=' . count($definitions) . PHP_EOL;
