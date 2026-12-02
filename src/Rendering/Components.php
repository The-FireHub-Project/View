<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.2
 * @package View
 */

namespace FireHub\View\Rendering;

use FireHub\View\Component;
use Closure;

/**
 * ### Component rendering delegation
 *
 * Provides component rendering through a supplied rendering operation without depending directly on the presentation
 * renderer or the underlying template engine.
 *
 * Each component supplies its own template name, presentation data, and content slots.
 *
 * <code>
 * $components = new Components(
 *     static fn(Component $component):string => $component->slots()->default()
 * );
 *
 * $components->render(
 *     new Component(
 *         new \FireHub\View\Template\Name('components.button'),
 *         slots: ['default' => 'Save changes']
 *     )
 * ); // 'Save changes'
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Components {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param Closure(\FireHub\View\Component):string $renderer <p>
     * Operation responsible for rendering a presentation component.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Closure $renderer
    ) {}

    /**
     * ### Renders a presentation component
     *
     * Delegates component rendering to the supplied rendering operation.
     *
     * Exceptions thrown by the rendering operation are propagated without modification.
     *
     * <code>
     * $components = new Components(
     *     static fn(Component $component):string => $component->slots()->default()
     * );
     *
     * $component = new Component(
     *     new \FireHub\View\Template\Name('components.card'),
     *     slots: ['default' => 'Card content']
     * );
     *
     * $components->render($component); // 'Card content'
     * </code>
     *
     * @since 1.0.0
     *
     * @param \FireHub\View\Component $component <p>
     * Presentation component to render.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If the supplied rendering operation fails.
     *
     * @return string Rendered component content.
     */
    public function render (Component $component):string {

        return ($this->renderer)($component);

    }

}