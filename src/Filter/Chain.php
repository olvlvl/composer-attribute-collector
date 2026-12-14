<?php

namespace olvlvl\ComposerAttributeCollector\Filter;

use olvlvl\ComposerAttributeCollector\Filter;
use olvlvl\ComposerAttributeCollector\Logger;
use Override;

use function array_all;

/**
 * @internal
 */
final readonly class Chain implements Filter
{
    /**
     * @param list<Filter> $filters
     */
    public function __construct(
        private array $filters
    ) {
    }

    #[Override]
    public function filter(string $filepath, string $class, Logger $log): bool
    {
        return array_all(
            $this->filters,
            static fn(Filter $filter): bool => $filter->filter($filepath, $class, $log),
        );
    }
}
