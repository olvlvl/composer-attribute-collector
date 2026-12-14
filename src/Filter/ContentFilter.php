<?php

namespace olvlvl\ComposerAttributeCollector\Filter;

use olvlvl\ComposerAttributeCollector\Filter;
use olvlvl\ComposerAttributeCollector\Logger;
use Override;

use function assert;
use function file_get_contents;
use function is_string;
use function str_contains;

final class ContentFilter implements Filter
{
    #[Override]
    public function filter(string $filepath, string $class, Logger $log): bool
    {
        $content = file_get_contents($filepath);

        assert(is_string($content));

        return str_contains($content, '#[');
    }
}
