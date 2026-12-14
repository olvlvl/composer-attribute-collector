<?php

namespace olvlvl\ComposerAttributeCollector\Factory;

use olvlvl\ComposerAttributeCollector\CollectionRenderer;
use olvlvl\ComposerAttributeCollector\CollectionRenderer\EmbeddedCollectionRenderer;
use olvlvl\ComposerAttributeCollector\CollectionRenderer\ReferenceCollectionRenderer;
use olvlvl\ComposerAttributeCollector\Config;
use olvlvl\ComposerAttributeCollector\Strategy;

/**
 * @internal
 */
final class CollectionRendererFactory
{
    /**
     * Returns the collection renderer to use according to the configuration.
     *
     * @return class-string<CollectionRenderer>
     */
    public static function from(Config $config): string
    {
        return match ($config->strategy) {
            Strategy::Embedded => EmbeddedCollectionRenderer::class,
            Strategy::Reference => ReferenceCollectionRenderer::class,
        };
    }
}
