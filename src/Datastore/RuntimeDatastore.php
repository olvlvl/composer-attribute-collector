<?php

namespace olvlvl\ComposerAttributeCollector\Datastore;

use olvlvl\ComposerAttributeCollector\Datastore;
use Override;

/**
 * @internal
 */
final class RuntimeDatastore implements Datastore
{
    /**
     * @var array<string, array<int|string, mixed>>
     */
    private array $datastore = [];

    #[Override]
    public function get(string $key): array
    {
        return $this->datastore[$key] ?? [];
    }

    #[Override]
    public function set(string $key, array $data): void
    {
        $this->datastore[$key] = $data;
    }
}
