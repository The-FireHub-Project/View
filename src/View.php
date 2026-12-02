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

namespace FireHub\View;

use FireHub\View\Template\Name;
use FireHub\Runtime;

/**
 * ### Represents a view
 *
 * Encapsulates a logical template name and the presentation data associated with it.
 *
 * A view describes content to be rendered without performing template resolution, rendering, or output emission.
 *
 * Presentation data is normalized into an immutable Data collection regardless of its original representation.
 * Existing Data collections are preserved without conversion.
 *
 * <code>
 * $view = new View(
 *     new Name('users.show'),
 *     ['name' => 'John']
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class View {

    /**
     * ### Presentation data
     * @since 1.0.0
     *
     * @var \FireHub\View\Data<mixed>
     */
    private Data $data;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\View\ViewModel::data() To retrieve structured presentation data.
     * @uses \FireHub\Runtime\DataIs::array() To normalize the presentation data.
     * @uses \FireHub\Runtime\ObjectModel\Metadata::properties() To normalize the presentation data.
     *
     * @param \FireHub\View\Template\Name $template <p>
     * Logical template name.
     * </p>
     * @param array<non-empty-string, mixed>|object $data [optional] <p>
     * Presentation data associated with the view.
     *
     * Existing Data collections are preserved without conversion.
     * View models provide their own normalized presentation data.
     * Arrays and other objects are converted into a Data collection.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If the key is invalid.
     * @throws \FireHub\Runtime\Exception\ClassDoesntExistException If the class doesn't exist.
     *
     * @return void
     */
    public function __construct (
        private Name $template,
        array|object $data = []
    ) {

        $this->data = match (true) {
            $data instanceof Data => $data,
            $data instanceof ViewModel => $data->data(),
            Runtime\DataIs::array($data) => new Data($data),
            default => new Data(Runtime\ObjectModel\Metadata::properties($data)) // @phpstan-ignore argument.type
        };

    }

    /**
     * ### Gets the logical template name
     *
     * <code>
     * $view = new View(new Name('home'), []);
     *
     * $view->template()->value(); // 'home'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Template\Name Logical template name.
     */
    public function template ():Name {

        return $this->template;

    }

    /**
     * ### Gets the presentation data
     *
     * <code>
     * $view = new View(
     *     new Name('users.show'),
     *     ['name' => 'John']
     * );
     *
     * $view->data()->get('name'); // 'John'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Data<mixed> Presentation data associated with the view.
     */
    public function data ():Data {

        return $this->data;

    }

}