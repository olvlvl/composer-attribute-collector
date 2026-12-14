<?php

/*
 * (c) Olivier Laviale <olivier.laviale@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace tests\olvlvl\ComposerAttributeCollector\Filter;

use olvlvl\ComposerAttributeCollector\Filter;
use olvlvl\ComposerAttributeCollector\Logger;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use tests\olvlvl\ComposerAttributeCollector\FakeLogger;

final class ChainTest extends TestCase
{
    private const string FILEPATH = "vendor/symfony/cache/Traits/RedisCluster5Proxy.php";
    private const string CLASSNAME = "RedisCluster5Proxy";

    private Logger $log;
    private Filter $ok;
    private Filter $ko;
    private Filter&MockObject $no;

    protected function setUp(): void
    {
        parent::setUp();

        $this->log = new FakeLogger();

        $this->ok = $this->createFilterStub(true);
        $this->ko = $this->createFilterStub(false);

        $no = $this->no = $this->createMock(Filter::class);
        $no->expects($this->never())->method('filter');
    }

    private function createFilterStub(bool $result): Filter
    {
        $stub = $this->createStub(Filter::class);
        $stub->method('filter')->willReturnCallback(
            function (string $filepath, string $class, Logger $log) use ($result): bool {
                $this->assertSame(self::FILEPATH, $filepath);
                $this->assertSame(self::CLASSNAME, $class);
                $this->assertSame($this->log, $log);

                return $result;
            }
        );

        return $stub;
    }

    public function testFilter_OkIfNoFalse()
    {
        $chain = new Filter\Chain([ $this->ok, $this->ok ]);

        $actual = $chain->filter(self::FILEPATH, self::CLASSNAME, $this->log);

        $this->assertTrue($actual);
    }

    public function testFilter_False()
    {
        $chain = new Filter\Chain([ $this->ko ]);

        $actual = $chain->filter(self::FILEPATH, self::CLASSNAME, $this->log);

        $this->assertFalse($actual);
    }

    public function testFilter_FalseBefore()
    {
        $chain = new Filter\Chain([ $this->ko, $this->no ]);

        $actual = $chain->filter(self::FILEPATH, self::CLASSNAME, $this->log);

        $this->assertFalse($actual);
    }

    public function testFilter_FalseAfter()
    {
        $chain = new Filter\Chain([ $this->ok, $this->ko, $this->no ]);

        $actual = $chain->filter(self::FILEPATH, self::CLASSNAME, $this->log);

        $this->assertFalse($actual);
    }
}
