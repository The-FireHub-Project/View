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

namespace FireHub\View\Rendering\Section;

use FireHub\Core\Type\ValueObject;
use FireHub\View\Rendering\Section\Exception\InvalidSectionNameException;
use FireHub\Runtime;

/**
 * ### Rendering section name
 *
 * Represents an immutable logical identifier of a named rendering section.
 *
 * Section names must begin with an ASCII letter or underscore and may contain ASCII letters, digits, underscores,
 * hyphens, and periods.
 *
 * Section names are case-sensitive and are independent of template names and storage paths.
 *
 * <code>
 * $name = new Name('sidebar');
 *
 * $name->value(); // 'sidebar'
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
     * @uses \FireHub\Core\Type\ValueObject::guard() To validate the rendering section name.
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the rendering section name.
     *
     * @param non-empty-string $value <p>
     * Logical rendering section name.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Section\Exception\InvalidSectionNameException If the name is invalid.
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
            fn() => new InvalidSectionNameException
        );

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