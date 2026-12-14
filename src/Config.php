<?php

namespace olvlvl\ComposerAttributeCollector;

use Composer\Factory;
use Composer\Package\PackageInterface;
use Composer\PartialComposer;
use Composer\Pcre\Preg;
use Composer\Util\Platform;
use InvalidArgumentException;
use JsonSerializable;
use Override;
use RuntimeException;

use function array_filter;
use function array_values;
use function dirname;
use function filter_var;
use function implode;
use function is_array;
use function is_string;
use function preg_quote;
use function realpath;
use function rtrim;
use function str_ends_with;
use function str_starts_with;
use function strlen;
use function strtr;

use const DIRECTORY_SEPARATOR;

/**
 * @internal
 */
final readonly class Config implements JsonSerializable
{
    public const string EXTRA = 'composer-attribute-collector';
    public const string EXTRA_INCLUDE = 'include';
    public const string EXTRA_EXCLUDE = 'exclude';
    public const string EXTRA_STRATEGY = 'strategy';
    public const string ENV_USE_CACHE = 'COMPOSER_ATTRIBUTE_COLLECTOR_USE_CACHE';
    public const string FILENAME = 'attributes.php';

    /**
     * If a path starts with this placeholder, it is replaced with the absolute path to the vendor directory.
     */
    public const string VENDOR_PLACEHOLDER = '{vendor}';

    public static function from(PartialComposer $composer, bool $isDebug = false): self
    {
        $vendorDir = self::resolveVendorDir($composer);
        $composerFile = Factory::getComposerFile();
        $rootDir = realpath(dirname($composerFile));

        if (!$rootDir) {
            throw new RuntimeException("Unable to determine root directory");
        }

        $rootDir .= DIRECTORY_SEPARATOR;
        $attributesFile = $vendorDir . DIRECTORY_SEPARATOR . self::FILENAME;

        $package = $composer->getPackage();
        /** @var array{ include?: non-empty-string[], exclude?: non-empty-string[], strategy?: string } $extra */
        $extra = $package->getExtra()[self::EXTRA] ?? [];

        $include = self::expandPaths(
            $extra[self::EXTRA_INCLUDE] ?? self::resolveInclude($package, $attributesFile),
            $vendorDir,
            $rootDir,
        );
        $exclude = self::expandPaths($extra[self::EXTRA_EXCLUDE] ?? [], $vendorDir, $rootDir);

        $strategyValue = $extra[self::EXTRA_STRATEGY] ?? Strategy::Embedded->value;
        $strategy = Strategy::tryFrom($strategyValue) ?? throw new InvalidArgumentException(
            "Invalid strategy '$strategyValue', expected '" . Strategy::Reference->value
            . "' or '" . Strategy::Embedded->value . "'",
        );

        $useCache = filter_var(Platform::getEnv(self::ENV_USE_CACHE), FILTER_VALIDATE_BOOL);

        return new self(
            $vendorDir,
            attributesFile: $attributesFile,
            include: $include,
            exclude: $exclude,
            useCache: $useCache,
            isDebug: $isDebug,
            strategy: $strategy,
            cacheDir: $rootDir . Plugin::CACHE_DIR,
        );
    }

    /**
     * @return non-empty-string
     */
    public static function resolveVendorDir(PartialComposer $composer): string
    {
        $vendorDir = $composer->getConfig()->get('vendor-dir');

        if (!is_string($vendorDir) || !$vendorDir) {
            throw new RuntimeException("Unable to determine vendor directory");
        }

        return $vendorDir;
    }

    /**
     * @param non-empty-string $attributesFile
     *
     * @return non-empty-string[]
     */
    public static function resolveInclude(PackageInterface $package, string $attributesFile): array
    {
        $include = [];

        foreach ($package->getAutoload() as $type => $entries) {
            if (!in_array($type, [ 'psr-4', 'psr-0', 'classmap', 'files' ], true)) {
                continue;
            }

            /** @var array<string|non-empty-string[]> $entries */
            foreach ($entries as $entry) {
                foreach ((array) $entry as $path) {
                    if ($path === '' || realpath($path) === $attributesFile) {
                        continue;
                    }

                    $include[] = $path;
                }
            }
        }

        return $include;
    }

    /**
     * @var non-empty-string|null
     */
    public ?string $excludeRegExp;

    /**
     * @param non-empty-string $attributesFile
     *     Absolute path to the `attributes.php` file.
     * @param non-empty-string[] $include
     *     Paths that should be included in the attribute collection.
     * @param non-empty-string[] $exclude
     *     Glob patterns for paths that should be excluded from the attribute collection.
     * @param bool $useCache
     *     Whether a cache should be used during the process.
     * @param bool $isDebug
     *     Whether debug messages should be logged.
     * @param Strategy $strategy
     *     The strategy for the attribute collection rendering
     * @param non-empty-string|null $cacheDir
     *     Absolute path to the cache directory, or null to resolve from cwd.
     */
    public function __construct(
        public string $vendorDir,
        public string $attributesFile,
        public array $include,
        public array $exclude,
        public bool $useCache,
        public bool $isDebug,
        public Strategy $strategy = Strategy::Embedded,
        public ?string $cacheDir = null,
    ) {
        $this->excludeRegExp = count($exclude) ? self::compileExclude($this->exclude) : null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $vendorDir = $data['vendorDir'] ?? null;
        if (!is_string($vendorDir) || $vendorDir === '') {
            throw new InvalidArgumentException("Missing or invalid 'vendorDir'");
        }

        $attributesFile = $data['attributesFile'] ?? null;
        if (!is_string($attributesFile) || $attributesFile === '') {
            throw new InvalidArgumentException("Missing or invalid 'attributesFile'");
        }

        /** @var non-empty-string[] $include */
        $include = is_array($data['include'] ?? null)
            ? array_values(array_filter(
                $data['include'],
                static fn (mixed $v): bool => is_string($v) && $v !== '',
            ))
            : [];

        /** @var non-empty-string[] $exclude */
        $exclude = is_array($data['exclude'] ?? null)
            ? array_values(array_filter(
                $data['exclude'],
                static fn (mixed $v): bool => is_string($v) && $v !== '',
            ))
            : [];

        $strategyValue = $data['strategy'] ?? null;
        $strategy = match (true) {
            $strategyValue instanceof Strategy => $strategyValue,
            is_string($strategyValue) => Strategy::tryFrom($strategyValue) ?? Strategy::Embedded,
            default => Strategy::Embedded,
        };

        $cacheDir = $data['cacheDir'] ?? null;
        if (!is_string($cacheDir) || $cacheDir === '') {
            $cacheDir = null;
        }

        return new self(
            vendorDir: $vendorDir,
            attributesFile: $attributesFile,
            include: $include,
            exclude: $exclude,
            useCache: (bool) ($data['useCache'] ?? false),
            isDebug: (bool) ($data['isDebug'] ?? false),
            strategy: $strategy,
            cacheDir: $cacheDir,
        );
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function jsonSerialize(): array
    {
        return [
            'vendorDir' => $this->vendorDir,
            'attributesFile' => $this->attributesFile,
            'include' => $this->include,
            'exclude' => $this->exclude,
            'useCache' => $this->useCache,
            'isDebug' => $this->isDebug,
            'strategy' => $this->strategy->value,
            'cacheDir' => $this->cacheDir,
        ];
    }

    /**
     * Supports unserializing payloads from older plugin versions during upgrades
     * (e.g. v3, where `$strategy` was a string and `$cacheDir` did not exist).
     *
     * @param array<string, mixed> $data
     */
    public function __unserialize(array $data): void
    {
        $config = self::fromArray($data);

        $this->vendorDir = $config->vendorDir;
        $this->attributesFile = $config->attributesFile;
        $this->include = $config->include;
        $this->exclude = $config->exclude;
        $this->useCache = $config->useCache;
        $this->isDebug = $config->isDebug;
        $this->strategy = $config->strategy;
        $this->cacheDir = $config->cacheDir;
        $this->excludeRegExp = $config->excludeRegExp;
    }

    /**
     * Compiles the `exclude` patterns into a regular expression, following Composer's
     * `exclude-from-classmap` behavior: `*` matches anything but `/`, `**` matches anything,
     * and a path matches everything under it.
     *
     * @param non-empty-string[] $exclude
     *
     * @return non-empty-string
     */
    private static function compileExclude(array $exclude): string
    {
        $patterns = [];

        foreach ($exclude as $path) {
            $path = strtr($path, '\\', '/');
            $path = preg_quote(rtrim($path, '/'));
            $path = Preg::replace('{/+}', '/', $path);
            $path = strtr($path, [ '\\*\\*' => '.+?', '\\*' => '[^/]+?' ]);

            $patterns[] = $path . '($|/)';
        }

        return '{(' . implode('|', $patterns) . ')}';
    }

    /**
     * @param non-empty-string[] $paths
     * @param non-empty-string $vendorDir
     * @param non-empty-string $rootDir
     *
     * @return non-empty-string[]
     */
    private static function expandPaths(array $paths, string $vendorDir, string $rootDir): array
    {
        if (str_ends_with($vendorDir, DIRECTORY_SEPARATOR)) {
            throw new InvalidArgumentException("vendorDir must not end with a directory separator, given: $vendorDir");
        }

        if (!str_ends_with($rootDir, DIRECTORY_SEPARATOR)) {
            throw new InvalidArgumentException("rootDir must end with a directory separator, given: $rootDir");
        }

        $expanded = [];

        foreach ($paths as $path) {
            if (str_starts_with($path, "./")) {
                $path = substr($path, 2);
            }

            if (str_starts_with($path, self::VENDOR_PLACEHOLDER)) {
                $path = $vendorDir . substr($path, strlen(self::VENDOR_PLACEHOLDER));
            } else {
                $path = $rootDir . $path;
            }

            $expanded[] = $path;
        }

        return $expanded;
    }
}
