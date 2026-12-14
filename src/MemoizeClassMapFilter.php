<?php

namespace olvlvl\ComposerAttributeCollector;

use Closure;

use function array_filter;
use function filemtime;
use function is_int;

use const ARRAY_FILTER_USE_KEY;

/**
 * @internal
 */
class MemoizeClassMapFilter
{
    private const string KEY = 'filtered';

    /**
     * @var array<class-string, array{ int, bool }>
     */
    private array $state;

    public function __construct(
        private readonly Datastore $datastore,
        private readonly Logger $io,
    ) {
        /** @phpstan-ignore-next-line */
        $this->state = $this->datastore->get(self::KEY);
    }

    /**
     * @param array<class-string, non-empty-string> $classMap
     *     Where _key_ is a class and _value_ its pathname.
     * @param Closure(class-string, non-empty-string): bool $filter
     *
     * @return array<class-string, non-empty-string>
     */
    public function filter(array $classMap, Closure $filter): array
    {
        $filtered = [];
        $classes = [];

        foreach ($classMap as $class => $pathname) {
            $classes[$class] = true;
            [ $timestamp, $keep ] = $this->state[$class] ?? [ 0, false ];

            $mtime = filemtime($pathname);

            assert(is_int($mtime));

            if ($timestamp !== $mtime) {
                if ($timestamp) {
                    $diff = $mtime - $timestamp;
                    $this->io->debug("Refresh filtered class '$class' in '$pathname' ($diff sec)");
                } else {
                    $this->io->debug("Filter '$class' in '$pathname'");
                }

                $keep = $filter($class, $pathname);
                $this->state[$class] = [ $mtime, $keep ];
            }

            if ($keep) {
                $filtered[$class] = $pathname;
            }
        }

        /**
         * Classes might have been removed, we need to filter entries according to the classes found.
         */
        $this->state = array_filter(
            $this->state,
            static fn(string $k): bool => $classes[$k] ?? false,
            ARRAY_FILTER_USE_KEY
        );

        $this->datastore->set(self::KEY, $this->state);

        return $filtered;
    }
}
