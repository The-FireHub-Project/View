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

namespace FireHub\View\Rendering\Exception;

use FireHub\View\Template\Exception\TemplateRenderingException;

/**
 * ### Section already defined exception
 *
 * Thrown when an already defined rendering section is defined again.
 * @since 1.0.0
 */
final class SectionAlreadyDefinedException extends TemplateRenderingException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Rendering section has already been defined.';

}