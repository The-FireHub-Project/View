<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.1
 * @package View
 */

namespace FireHub\View\Rendering;

/**
 * ### Template rendering mode
 *
 * Identifies the purpose of an individual template rendering operation and its associated rendering constraints.
 * @since 1.0.0
 */
enum Mode {

    /**
     * ### View rendering
     *
     * Represents a regular view or layout template.
     * @since 1.0.0
     */
    case VIEW;

    /**
     * ### Partial rendering
     *
     * Represents a reusable template within an existing rendering hierarchy.
     * @since 1.0.0
     */
    case PARTIAL;

    /**
     * ### Component rendering
     *
     * Represents an independently composed presentation component.
     * @since 1.0.0
     */
    case COMPONENT;

    /**
     * ### Determines whether the rendering mode allows a parent layout
     *
     * <code>
     * Mode::VIEW->allowsLayout(); // true
     * Mode::PARTIAL->allowsLayout(); // false
     * Mode::COMPONENT->allowsLayout(); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if a parent layout is allowed, false otherwise.
     */
    public function allowsLayout ():bool {

        return $this === self::VIEW;

    }

}