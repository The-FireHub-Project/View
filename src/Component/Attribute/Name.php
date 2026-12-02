<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5s
 * @package View
 */

namespace FireHub\View\Component\Attribute;

use FireHub\Core\Type\ValueObject;
use FireHub\View\Component\Attribute\Exception\InvalidAttributeNameException;
use FireHub\Runtime;

/**
 * ### Component attribute name
 *
 * Represents an immutable identifier of an HTML component attribute.
 *
 * Attribute names must begin with an ASCII letter or underscore and may contain ASCII letters, digits, underscores,
 * hyphens, periods, and colons.
 *
 * Attribute names are preserved in their original representation.
 *
 * <code>
 * $name = new Name('data-user-id');
 *
 * $name->value(); // 'data-user-id'
 * </code>
 *
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\ValueObject<non-empty-string>
 */
final readonly class Name extends ValueObject {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() To validate the component attribute name.
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the attribute name format.
     *
     * @param non-empty-string $value <p>
     * Component attribute name.
     * </p>
     *
     * @throws \FireHub\View\Component\Attribute\Exception\InvalidAttributeNameException If the name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (
        private string $value
    ) {

        $this->guard(
            fn():bool => Runtime\Str\SB\Regex::match(
                '/\A[A-Za-z_][A-Za-z0-9_.:-]*\z/',
                $value
            ),
            fn() => new InvalidAttributeNameException
        );

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $name = new Name('class');
     *
     * $name->value(); // 'class'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}