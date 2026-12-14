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

$serializedConfig = file_get_contents($configFile)
    ?: throw new \Exception("Unable to read configuration file");

/** @var Config $config */
$config = unserialize($serializedConfig, [
    'allowed_classes' => [
        Config::class,
        Strategy::class,
    ],
]);

$log = new StdLogger($config->isDebug);
$collector = new Collector($config, $log);
$collector->run();
