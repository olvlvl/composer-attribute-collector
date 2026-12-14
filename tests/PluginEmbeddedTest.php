<?php

namespace tests\olvlvl\ComposerAttributeCollector;

use olvlvl\ComposerAttributeCollector\Config;
use olvlvl\ComposerAttributeCollector\Plugin;
use olvlvl\ComposerAttributeCollector\Strategy;

/**
 * Test the pluging with {@link Strategy::Embedded}.
 */
final class PluginEmbeddedTest extends TestAbstract
{
    #[\Override]
    protected static function getStrategy(): Strategy
    {
        return Strategy::Embedded;
    }

    #[\Override]
    protected static function dump(Config $config): void
    {
        Plugin::dump($config);
    }
}
