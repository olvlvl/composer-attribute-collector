<?php

namespace tests\olvlvl\ComposerAttributeCollector;

use olvlvl\ComposerAttributeCollector\Collector;
use olvlvl\ComposerAttributeCollector\Config;
use olvlvl\ComposerAttributeCollector\Strategy;

/**
 * Test {@link Collector} with {@link Strategy::Reference}.
 */
final class CollectorReferenceTest extends TestAbstract
{
    #[\Override]
    protected static function getStrategy(): Strategy
    {
        return Strategy::Reference;
    }

    #[\Override]
    protected static function dump(Config $config): void
    {
        $collector = new Collector($config, new FakeLogger());
        $collector->run();
    }
}
