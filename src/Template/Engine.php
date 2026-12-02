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

namespace FireHub\View\Template;

use FireHub\View\RenderingContext;

/**
 * ### Template engine
 *
 * Defines a contract for rendering template sources using presentation data.
 *
 * A template engine is responsible for interpreting a template and producing rendered content without performing
 * template resolution or output emission.
 * @since 1.0.0
 */
interface Engine {

    /**
     * ### Determines whether the engine supports a template source
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Template source to evaluate.
     * </p>
     *
     * @return bool True if the template source is supported, false otherwise.
     */
    public function supports (Source $source):bool;

    /**
     * ### Renders a template source
     *
     * Processes the supplied template source within the current rendering context.
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Template source to render.
     * </p>
     * @param \FireHub\View\RenderingContext $context <p>
     * Execution environment associated with the rendering operation.
     * </p>
     *
     * @return string Rendered template content.
     */
    public function render (Source $source, RenderingContext $context):string;

}