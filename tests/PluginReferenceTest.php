<?php

namespace tests\olvlvl\ComposerAttributeCollector;

use olvlvl\ComposerAttributeCollector\Config;
use olvlvl\ComposerAttributeCollector\Plugin;
use olvlvl\ComposerAttributeCollector\Strategy;

/**
 * Test the pluging with {@link Strategy::Reference}.
 */
final class PluginReferenceTest extends TestAbstract
{
    #[\Override]
    protected static function getStrategy(): Strategy
    {
        return Strategy::Reference;
    }

    #[\Override]
    protected static function dump(Config $config): void
    {
        Plugin::dump($config);
    }
}
