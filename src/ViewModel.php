<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=7.4
 * @package View
 */

namespace FireHub\View;

/**
 * ### Presentation view model
 *
 * Defines a structured representation of presentation data intended for use within a view.
 *
 * A view model prepares, transforms, and organizes data according to presentation requirements without
 * performing template resolution, rendering, or output emission.
 *
 * Implementations may expose calculated values, formatted values, and other presentation-specific information.
 *
 * A view model should not contain domain business logic or perform infrastructure operations.
 * @since 1.0.0
 */
interface ViewModel {

    /**
     * ### Gets the presentation data
     *
     * Converts the view model into a normalized presentation data collection suitable for template rendering.
     * @since 1.0.0
     *
     * @return \FireHub\View\Data<mixed> Normalized presentation data.
     */
    public function data ():Data;

}