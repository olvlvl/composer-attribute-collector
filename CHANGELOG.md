# CHANGELOG

## v4.0.0

### New Requirements

- Bump PHP requirement from 8.2 to 8.4.

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

- Drop support for PHP 8.2 and 8.3.
- `TransientCollection::$classes`, `$methods`, `$parameters`, and `$properties` now use asymmetric visibility (`public private(set)`).
- Rename `ForClass::$methodsAttributes` to `ForClass::$methodAttributes`.

### Other Changes

- Bump `Plugin::VERSION_MAJOR` to `4`.
- Adopt PHP 8.3/8.4 features (`#[\Override]`, typed class constants, `array_all()`, `array_any()`, `array_find()`, unparenthesized `new Class()->method()`).
- Replace `Config::STRATEGY_*` constants with `Strategy` backed enum.
- Deduplicate attribute instantiation in `EmbeddedCollection`.
- Update `Dockerfile` default `PHP_TAG` to `8.4-cli-trixie`.
- Fix `Config::resolveInclude()` for multi-path PSR-4/PSR-0 entries and `exclude-from-classmap`.
- Fail fast in `EmbeddedCollectionRenderer` on non-exportable objects (missing `__set_state()`).
- Pass resolved autoloader path and cache directory to `collector.php` and route subprocess output through `IOInterface` without a 60s timeout.
- Fix cache invalidation in `MemoizeClassMapFilter`, `MemoizeAttributeCollector`, and `MemoizeClassMapGenerator`.
- Write `attributes.php` atomically via temporary file and `rename()`.
- Ignore PHP 8.5 `#[\NoDiscard]` and `#[\DelayedTargetValidation]` attributes, and remove `ContentFilter` `#[Attribute]` regex false positives.
- Pass `Config` to `collector.php` as JSON and add `Config::__unserialize()` to avoid `TypeError` when upgrading from v3 (the old in-memory `Plugin` still serializes `Config` with a string `$strategy`).



## v3.0.2

### New Requirements

None

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

Use `PHP_BINARY` instead of `/usr/bin/env php` for Windows compatibility.



## v3.0.0

### New Requirements

- Bump PHP requirement from 8.0 to 8.2.
- Bump Composer requirement from 2.3 to 2.9.8, following [security recommendation](https://blog.packagist.com/composer-2-9-8-and-2-2-28-fix-github-actions-token-disclosure-in-error-messages/).

### New features

- [#60](https://github.com/olvlvl/composer-attribute-collector/pull/60) Track per-file mtime in `MemoizeClassMapGenerator`.
- [#45](https://github.com/olvlvl/composer-attribute-collector/issues/45) The `exclude` directive now supports glob patterns, following Composer's `exclude-from-classmap` behavior.
- An alternative generation strategy for maximum compatibility.

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

- Fixed GitHub Action matrixes.
- Refactored the collector to separate the generation steps and their dependencies.



## v2.1.2

### New Requirements

None

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

Execute the collector with `/usr/bin/env php` instead of executing the script directly, because the
permission might be dropped by indelicate unarchivers. (fix #49)



## v2.1.1

### New Requirements

- composer-plugin-api v2.3

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

None



## v2.1.0

### New Requirements

None

### New features

- [#38](https://github.com/olvlvl/composer-attribute-collector/pull/38) Attributes are now collected from interfaces and traits as well as classes. (@olvlvl)

- [#37](https://github.com/olvlvl/composer-attribute-collector/pull/37) Parameter attributes are now collected. Use the method `findTargetParameters()` to find target parameters, and the method `filterTargetParameters()` to filter target parameters according to a predicate. (@staabm @olvlvl)

- [#39](https://github.com/olvlvl/composer-attribute-collector/pull/39) The `InheritsAttributes` attribute can be used on classes that inherit their attributes from traits, properties, or methods, but don't use attributes themselves, and were previously ignored by the collection process. (@olvlvl)

    ```php
    trait UrlTrait
    {
        #[UrlGetter]
        public function get_url(): string
        {
            return '/url';
        }
    }

    #[InheritsAttributes]
    class InheritedAttributeSample
    {
        use UrlTrait;
    }
    ```

- [#44](https://github.com/olvlvl/composer-attribute-collector/pull/44) The collector automatically scans `autoload` paths of the root `composer.json` for a zero-configuration experience. (@olvlvl)

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

[#35](https://github.com/olvlvl/composer-attribute-collector/pull/35) The collector runs as a command to avoid clashes between packages used by Composer and those used by the application, such as incompatible signatures between different versions of the PSR Logger. (@olvlvl)

Added use cases for [incompatible signature](https://github.com/olvlvl/composer-attribute-collector/pull/40), [Symfony](https://github.com/olvlvl/composer-attribute-collector/pull/43), and [Laravel](https://github.com/olvlvl/composer-attribute-collector/pull/42).



## v2.0.2

### New Requirements

None

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

- Fix PHP 8.4 deprecation notice "Implicitly marking parameter * as nullable is deprecated."
- Simplify attribute creation functions.



## v2.0.1

### New Requirements

None

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

- #26 Fix enum support on PHP < 8.2.0 (@mnavarrocarter)



## v2.0.0

### New Requirements

None

### New features

- The plugin now collects attributes on properties. `Attributes::findTargetProperties()` returns target properties, and `filterTargetProperties()` filters properties with a predicate.

### Deprecated Features

- The `ignore-paths` directive has been replaced by `exclude`.

### Backward Incompatible Changes

- The paths defined by the `include` and `exclude` directives are relative to the `composer.json` file. The `{vendor}` placeholder is replaced by the absolute path to the vendor directory.

### Other Changes

- The plugin no longer uses a file cache by default. To persist a cache between runs, set the environment variable `COMPOSER_ATTRIBUTE_COLLECTOR_USE_CACHE` to `1`, `yes`, or `true`.



## v1.2.0

### New Requirements

None

### New features

- [#11](https://github.com/olvlvl/composer-attribute-collector/pull/11) Attribute instantiation errors are decorated to help find origin (@withinboredom @olvlvl)
- [#12](https://github.com/olvlvl/composer-attribute-collector/pull/12) `Attributes::filterTargetClasses()` can filter target classes using a predicate (@olvlvl)
- [#12](https://github.com/olvlvl/composer-attribute-collector/pull/12) `Attributes::filterTargetMethods()` can filter target methods using a predicate. `Attributes::predicateForAttributeInstanceOf()` can be used to create a predicate to filter classes or methods targeted by an attribute class or subclass (@olvlvl)
- [#10](https://github.com/olvlvl/composer-attribute-collector/pull/10) 3 types of cache speed up generation by limiting updates to changed files (@xepozz @olvlvl)

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

None



## v1.1.0

### New Requirements

None

### New features

- File paths matching `symfony/cache/Traits` are ignored.
- The option `extra.composer-attribute-collection.ignore-paths` can be used to ignore paths.

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

None

<!--

## vX.x to vX.x

### New Requirements

None

### New features

None

### Deprecated Features

None

### Backward Incompatible Changes

None

### Other Changes

None

-->
