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

use FireHub\Core\Exception\RuntimeException;

/**
 * ### Template was not found exception
 *
 * Thrown when a requested template cannot be found in any registered template location.
 * @since 1.0.0
 */
final class TemplateNotFoundException extends RuntimeException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Template not found.';

}