<?php

namespace tests\olvlvl\ComposerAttributeCollector\CollectionRenderer;

use Acme81\Attribute\SampleNested;
use Acme81\Attribute\SampleNestedValue;
use Acme81\PSR4\Presentation\NestedUserSample;
use Acme85\Attribute\WithClosure;
use Acme85\PSR4\SampleWithClosure;
use InvalidArgumentException;
use olvlvl\ComposerAttributeCollector\CollectionRenderer\EmbeddedCollectionRenderer;
use olvlvl\ComposerAttributeCollector\TransientCollection;
use olvlvl\ComposerAttributeCollector\TransientTargetClass;
use olvlvl\ComposerAttributeCollector\TransientTargetProperty;
use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;

final class EmbeddedCollectionRendererTest extends TestCase
{
    #[RequiresPhp(">= 8.5.0")]
    public function testShouldFailOnClosureAsArgument()
    {
        $collector = new TransientCollection();
        $collector->addPropertyAttributes(WithClosure::class, [
            new TransientTargetProperty(WithClosure::class, [
                'name' => static function ($str) {
                    return strtoupper($str);
                }
            ], SampleWithClosure::class),
        ]);

        $this->expectExceptionMessageMatches("/PHP 8\\.5 Closures in constant expressions are not supported by the 'embedded' strategy/");

        EmbeddedCollectionRenderer::render($collector);
    }

    public function testShouldFailOnNonExportableObjectAsArgument(): void
    {
        $collector = new TransientCollection();
        $collector->addClassAttributes(NestedUserSample::class, [
            new TransientTargetClass(SampleNested::class, [
                'value' => new SampleNestedValue(1),
            ]),
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage(
            "Objects of class Acme81\\Attribute\\SampleNestedValue are not supported by the 'embedded' strategy"
        );

        EmbeddedCollectionRenderer::render($collector);
    }
}
