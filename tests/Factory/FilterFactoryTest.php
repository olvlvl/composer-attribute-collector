<?php

namespace tests\olvlvl\ComposerAttributeCollector\Factory;

use Acme\Attribute\Route;
use Acme\PSR4\EventA;
use Acme\PSR4\Presentation\ArticleController;
use olvlvl\ComposerAttributeCollector\Factory\FilterFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use tests\olvlvl\ComposerAttributeCollector\FakeLogger;

final class FilterFactoryTest extends TestCase
{
    #[DataProvider('provideCreate')]
    public function testCreate(string $filepath, string $class, bool $expected): void
    {
        $filter = FilterFactory::create();

        // @phpstan-ignore argument.type
        $actual = $filter->filter($filepath, $class, new FakeLogger());

        $this->assertSame($expected, $actual);
    }

    /**
     * @return list<array{ string, string, bool }>
     */
    public static function provideCreate(): array
    {
        $articleControllerFile = __DIR__ . '/../Acme/PSR4/Presentation/ArticleController.php';

        return [
            [ $articleControllerFile, ArticleController::class, true ],
            [ __DIR__ . '/../Acme/PSR4/EventA.php', EventA::class, false ],
            [ __DIR__ . '/../Acme/Attribute/Route.php', Route::class, false ],
            [ $articleControllerFile, 'NonExistentClass', false ],
        ];
    }
}
