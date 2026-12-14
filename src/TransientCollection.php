<?php

namespace olvlvl\ComposerAttributeCollector;

/**
 * A collection of attributes used during the collection process.
 *
 * @internal
 */
final class TransientCollection
{
    /**
     * @var array<class-string, iterable<TransientTargetClass>>
     */
    public private(set) array $classes = [];

    /**
     * @var array<class-string, iterable<TransientTargetMethod>>
     */
    public private(set) array $methods = [];

    /**
     * @var array<class-string, iterable<TransientTargetParameter>>
     */
    public private(set) array $parameters = [];

    /**
     * @var array<class-string, iterable<TransientTargetProperty>>
     *     Where _key_ is a target class.
     */
    public private(set) array $properties = [];

    /**
     * @param class-string $class
     * @param iterable<TransientTargetClass> $targets
     *     The target class.
     */
    public function addClassAttributes(string $class, iterable $targets): void
    {
        $this->classes[$class] = $targets;
    }

    /**
     * @param class-string $class
     * @param iterable<TransientTargetMethod> $targets
     *     The target class.
     */
    public function addMethodAttributes(string $class, iterable $targets): void
    {
        $this->methods[$class] = $targets;
    }

    /**
     * @param class-string $class
     * @param iterable<TransientTargetParameter> $targets
     *     The target class.
     */
    public function addParameterAttributes(string $class, iterable $targets): void
    {
        $this->parameters[$class] = $targets;
    }

    /**
     * @param class-string $class
     * @param iterable<TransientTargetProperty> $targets
     *     The target class.
     */
    public function addPropertyAttributes(string $class, iterable $targets): void
    {
        $this->properties[$class] = $targets;
    }
}
