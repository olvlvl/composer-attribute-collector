<?php

namespace olvlvl\ComposerAttributeCollector;

/**
 * @internal
 */
enum Strategy: string
{
    /**
     * Use {@link self::Reference} to generate a reference representation of the collected attributes.
     * Getting attributes this way ensures maximum compatibility, but requires reflection.
     */
    case Reference = 'reference';

    /**
     * Use {@link self::Embedded} to generate an embedded representation of the collected attributes,
     * with their arguments. Getting attributes this way requires no reflection, but fails with closure in constant
     * expressions.
     */
    case Embedded = 'embedded';
}
