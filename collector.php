#!/usr/bin/env php
<?php

namespace olvlvl\ComposerAttributeCollector;

use olvlvl\ComposerAttributeCollector\Logger\StdLogger;

$configFile = $argv[1]
    ?? throw new \Exception("Configuration file is missing");

$autoloadFile = $argv[2] ?? 'vendor/autoload.php';

if (!is_file($autoloadFile)) {
    $autoloadFile = 'vendor/autoload.php';
}

require $autoloadFile;

$rawConfig = file_get_contents($configFile)
    ?: throw new \Exception("Unable to read configuration file");

// During a Composer upgrade from v3, the old in-memory Plugin still passes a PHP-serialized Config
// while this script runs the newly installed code; fall back to unserialize() for that payload.
if (str_starts_with($rawConfig, '{')) {
    /** @var array<string, mixed> $data */
    $data = json_decode($rawConfig, true, flags: JSON_THROW_ON_ERROR);
    $config = Config::fromArray($data);
} else {
    /** @var Config $config */
    $config = unserialize($rawConfig, [
        'allowed_classes' => [
            Config::class,
            Strategy::class,
        ],
    ]);
}

$log = new StdLogger($config->isDebug);
$collector = new Collector($config, $log);
$collector->run();
