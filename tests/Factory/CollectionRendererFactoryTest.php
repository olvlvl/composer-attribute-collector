<?php

namespace tests\olvlvl\ComposerAttributeCollector\Factory;

use olvlvl\ComposerAttributeCollector\CollectionRenderer\EmbeddedCollectionRenderer;
use olvlvl\ComposerAttributeCollector\CollectionRenderer\ReferenceCollectionRenderer;
use olvlvl\ComposerAttributeCollector\Config;
use olvlvl\ComposerAttributeCollector\Factory\CollectionRendererFactory;
use olvlvl\ComposerAttributeCollector\Strategy;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CollectionRendererFactoryTest extends TestCase
{
    #[DataProvider('provideRenderer')]
    public function testFrom(Strategy $strategy, string $expected): void
    {
        $config = self::makeConfig($strategy);

        $this->assertSame($expected, CollectionRendererFactory::from($config));
    }

    /**
     * @return array<string, array{ Strategy, class-string }>
     */
    public static function provideRenderer(): array
    {
        return [
            'embedded' => [ Strategy::Embedded, EmbeddedCollectionRenderer::class ],
            'reference' => [ Strategy::Reference, ReferenceCollectionRenderer::class ],
        ];
    }

    private static function makeConfig(Strategy $strategy): Config
    {
        return new Config(
            vendorDir: __DIR__,
            attributesFile: __DIR__ . '/attributes.php',
            include: [ __DIR__ ],
            exclude: [],
            useCache: false,
            isDebug: false,
            strategy: $strategy,
        );
    }
}
