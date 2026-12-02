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

namespace FireHub\View\Data\Exception;

use FireHub\Core\Exception\Runtime\OutOfBoundsException;

/**
 * ### a Requested presentation data key does not exist
 *
 * Indicates that a required presentation data value could not be retrieved because its key does not exist.
 * @since 1.0.0
 */
final class MissingKeyException extends OutOfBoundsException {

    /**
     * @inheritDoc
     *
     * @since 1.0.0
     */
    protected const string DEFAULT_MESSAGE = 'Presentation data key does not exist.';

}