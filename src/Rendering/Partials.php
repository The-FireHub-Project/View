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

use FireHub\View\Data;
use FireHub\View\Template\Name;
use Closure;

/**
 * ### Partial template rendering
 *
 * Provides a rendering operation for including another template within the current rendering hierarchy.
 *
 * Partial rendering is delegated to the active renderer through a rendering callback.
 *
 * The callback retains the current rendering operation, including shared sections and template dependency tracking.
 *
 * Partials produce rendered content without performing output emission.
 *
 * <code>
 * $partials = new Partials(
 *     fn(Name $name, Data $data):string => $renderer->render(
 *         new View($name, $data)
 *     )
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Partials {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param Closure(\FireHub\View\Template\Name, \FireHub\View\Data<mixed>):string $renderer <p>
     * Rendering callback responsible for processing partial templates.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Closure $renderer
    ) {}

    /**
     * ### Renders a partial template
     *
     * Executes the registered rendering callback and returns the resulting content.
     *
     * <code>
     * $content = $partials->render(
     *     new Name('partials.header'),
     *     new Data(['title' => 'FireHub'])
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical name of the partial template.
     * </p>
     * @param \FireHub\View\Data<mixed> $data <p>
     * Presentation data made available to the partial template.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If partial rendering fails.
     *
     * @return string Rendered partial template content.
     */
    public function render (Name $name, Data $data):string {

        return ($this->renderer)($name, $data);

    }

}