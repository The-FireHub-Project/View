<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.0
 * @package View
 */

namespace FireHub\View\Rendering;

use FireHub\View\Rendering\Exception\LayoutAlreadyDefinedException;
use FireHub\View\Template\Name;

/**
 * ### Template layout state
 *
 * Maintains the parent layout selected during an individual template rendering operation.
 *
 * A template may define at most one parent layout.
 *
 * This component stores layout information without performing template resolution or rendering.
 * @since 1.0.0
 */
final class Layout {

    /**
     * ### Selected parent layout
     * @since 1.0.0
     */
    private ?Name $name = null;

    /**
     * ### Defines the parent layout
     *
     * <code>
     * $layout = new Layout();
     *
     * $layout->define(new Name('layouts.main'));
     * </code>
     *
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical name of the parent layout.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\LayoutAlreadyDefinedException If a layout is already defined.
     *
     * @return void
     */
    public function define (Name $name):void {

        if ($this->name !== null)
            throw new LayoutAlreadyDefinedException(
                context: [
                    'current' => $this->name->value(),
                    'requested' => $name->value()
                ]
            );

        $this->name = $name;

    }

    /**
     * ### Determines whether a parent layout is defined
     *
     * <code>
     * $layout = new Layout();
     *
     * $layout->has(); // false
     *
     * $layout->define(new Name('layouts.main'));
     *
     * $layout->has(); // true
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if a parent layout is defined, false otherwise.
     */
    public function has ():bool {

        return $this->name !== null;

    }

    /**
     * ### Gets the selected parent layout
     *
     * <code>
     * $layout = new Layout();
     *
     * $layout->name(); // null
     *
     * $layout->define(new Name('layouts.main'));
     *
     * $layout->name()?->value(); // 'layouts.main'
     * </code>
     *
     * @since 1.0.0
     *
     * @return null|\FireHub\View\Template\Name Selected parent layout, or null if none is defined.
     */
    public function name ():null|Name {

        return $this->name;

    }

}