<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.3
 * @package View
 */

namespace FireHub\View\Template\Exception;

/**
 * ### Unsupported template exception
 *
 * Indicates that a template source cannot be rendered by the selected template engine.
 * @since 1.0.0
 */
final class UnsupportedTemplateException extends TemplateRenderingException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Unsupported template source.';

}