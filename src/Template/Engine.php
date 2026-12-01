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

use FireHub\View\Data;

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
     * ### Renders a template
     *
     * Interprets the template source using the provided presentation data and returns the rendered content.
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Template source to render.
     * </p>
     * @param \FireHub\View\Data<mixed> $data <p>
     * Presentation data available to the template.
     * </p>
     *
     * @return string Rendered template content.
     */
    public function render (Source $source, Data $data):string;

}