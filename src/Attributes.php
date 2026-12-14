<?php

namespace olvlvl\ComposerAttributeCollector;

use Closure;
use LogicException;

use function is_a;

final class Attributes
{
    /**
     * @var Closure():Collection|null
     */
    private static ?Closure $provider = null;
    private static ?Collection $collection = null;

    /**
     * Swaps the attributes provider and reset the state.
     */
    public static function with(Closure $provider): ?Closure
    {
        $previous = self::$provider;

        self::$provider = $provider;
        self::$collection = null;
        self::$forClassCache = [];

        return $previous;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $attribute
     *
     * @return TargetClass<T>[]
     */
    public static function findTargetClasses(string $attribute): array
    {
        return self::getCollection()->findTargetClasses($attribute);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $attribute
     *
     * @return TargetMethod<T>[]
     */
    public static function findTargetMethods(string $attribute): array
    {
        return self::getCollection()->findTargetMethods($attribute);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $attribute
     *
     * @return TargetProperty<T>[]
     */
    public static function findTargetProperties(string $attribute): array
    {
        return self::getCollection()->findTargetProperties($attribute);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $attribute
     *
     * @return TargetParameter<T>[]
     */
    public static function findTargetParameters(string $attribute): array
    {
        return self::getCollection()->findTargetParameters($attribute);
    }

    /**
     * @param callable(class-string $attribute, class-string $class):bool $predicate
     *
     * @return array<TargetClass<object>>
     */
    public static function filterTargetClasses(callable $predicate): array
    {
        return self::getCollection()->filterTargetClasses($predicate);
    }

    /**
     * @param callable(class-string $attribute, class-string $class, string $method):bool $predicate
     *
     * @return array<TargetMethod<object>>
     */
    public static function filterTargetMethods(callable $predicate): array
    {
        return self::getCollection()->filterTargetMethods($predicate);
    }

    /**
     * @param callable(class-string $attribute, class-string $class, string $property):bool $predicate
     *
     * @return array<TargetProperty<object>>
     */
    public static function filterTargetProperties(callable $predicate): array
    {
        return self::getCollection()->filterTargetProperties($predicate);
    }

    /**
     * @param callable(
     *     class-string $attribute,
     *     class-string $class,
     *     non-empty-string $method,
     *     non-empty-string $parameter
     * ):bool $predicate
     *
     * @return array<TargetParameter<object>>
     */
    public static function filterTargetParameters(callable $predicate): array
    {
        return self::getCollection()->filterTargetParameters($predicate);
    }

    /**
     * @param class-string $class
     *
     * @return Closure(class-string $attribute):bool
     */
    public static function predicateForAttributeInstanceOf(string $class): Closure
    {
        return fn(string $attribute): bool => is_a($attribute, $class, true);
    }

    /**
     * @var array<class-string, ForClass>
     */
    private static array $forClassCache = [];

    /**
     * @param class-string $class
     */
    public static function forClass(string $class): ForClass
    {
        return self::$forClassCache[$class] ??= self::computeForClass($class);
    }

    /**
     * @param class-string $class
     */
    private static function computeForClass(string $class): ForClass
    {
        $collection = self::getCollection();

        $classAttributes = [];

        foreach ($collection->filterTargetClasses(fn($a, $c): bool => $c === $class) as $targetClass) {
            $classAttributes[] = $targetClass->attribute;
        }

        $methodAttributes = [];

        foreach ($collection->filterTargetMethods(fn($a, $c): bool => $c === $class) as $targetMethod) {
            $methodAttributes[$targetMethod->name][] = $targetMethod->attribute;
        }

        $propertyAttributes = [];

        foreach ($collection->filterTargetProperties(fn($a, $c): bool => $c === $class) as $targetProperty) {
            $propertyAttributes[$targetProperty->name][] = $targetProperty->attribute;
        }

        return new ForClass(
            $classAttributes,
            $methodAttributes,
            $propertyAttributes,
        );
    }

    private static function getCollection(): Collection
    {
        return self::$collection ??= (
            self::$provider ?? throw new LogicException("provider not set yet")
        )();
    }
}
