<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5
 * @package View
 */

namespace FireHub\View\Component\Slot;

use FireHub\Core\Type\ValueObject;
use FireHub\View\Component\Slot\Exception\InvalidSlotNameException;
use FireHub\Runtime;

/**
 * ### Component slot name
 *
 * Represents an immutable logical identifier of a named component slot.
 *
 * Slot names must begin with an ASCII letter or underscore and may contain ASCII letters, digits, underscores,
 * hyphens, and periods.
 *
 * Slot names are case-sensitive and independent of template names and rendering section names.
 *
 * The default slot represents the primary content supplied to a component.
 *
 * <code>
 * $name = new Name('header');
 *
 * $name->value(); // 'header'
 *
 * $default = new Name(Name::DEFAULT);
 *
 * $default->isDefault(); // true
 * </code>
 *
 * @since 1.0.0
 *
 * @extends \FireHub\Core\Type\ValueObject<non-empty-string>
 */
final readonly class Name extends ValueObject {

    /**
     * ### Default component slot name
     * @since 1.0.0
     */
    public const string DEFAULT = 'default';

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Type\ValueObject::guard() To validate the component slot name.
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the component slot name format.
     *
     * @param non-empty-string $value <p>
     * Logical component slot name.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If the name is invalid.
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
                '/\A[A-Za-z_][A-Za-z0-9_.-]*\z/',
                $value
            ),
            fn() => new InvalidSlotNameException
        );

    }

    /**
     * ### Determines whether the name identifies the default component slot
     *
     * <code>
     * $name = new Name('default');
     *
     * $name->isDefault(); // true
     *
     * $name = new Name('header');
     *
     * $name->isDefault(); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if the name identifies the default slot, false otherwise.
     */
    public function isDefault ():bool {

        return $this->value === self::DEFAULT;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $name = new Name('sidebar');
     *
     * $name->value(); // 'sidebar'
     * </code>
     *
     * @since 1.0.0
     */
    public function value ():string {

        return $this->value;

    }

}