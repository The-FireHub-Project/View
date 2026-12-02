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

use FireHub\View\Component\Slots;
use FireHub\View\Template\Name;

/**
 * ### Presentation component
 *
 * Represents an immutable definition of a reusable presentation component.
 *
 * A component combines a logical template name, presentation data, and named content slots.
 *
 * Components are independent of the underlying template engine, rendering execution, and output format.
 *
 * <code>
 * $component = new Component(
 *     new Name('components.card'),
 *     [
 *         'title' => 'User profile'
 *     ],
 *     [
 *         'default' => '<p>User information</p>',
 *         'footer' => '<button>Save</button>'
 *     ]
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Component {

    /**
     * ### Component presentation data
     * @since 1.0.0
     *
     * @var \FireHub\View\Data<mixed>
     */
    private Data $data;

    /**
     * ### Component content slots
     * @since 1.0.0
     */
    private Slots $slots;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Name $template <p>
     * Logical component template name.
     * </p>
     * @param array<non-empty-string, mixed>|object $data $data [optional] <p>
     * Component presentation data source.
     * </p>
     * @param array<array-key, mixed>|\FireHub\View\Component\Slots $slots [optional] <p>
     * Named component content slots.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If a presentation data key is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If a slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotContentException If slot content is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (
        private Name $template,
        array|object $data = [],
        array|Slots $slots = []
    ) {

        $this->data = Data::from($data);

        $this->slots = $slots instanceof Slots
            ? $slots
            : new Slots($slots);

    }

    /**
     * ### Gets the component template name
     *
     * <code>
     * $component = new Component(new Name('components.card'));
     *
     * $component->template()->value(); // 'components.card'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Template\Name Logical component template name.
     */
    public function template ():Name {

        return $this->template;

    }

    /**
     * ### Gets component presentation data
     *
     * <code>
     * $component = new Component(
     *     new Name('components.card'),
     *     ['title' => 'User profile']
     * );
     *
     * $component->data()->get('title'); // 'User profile'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Data<mixed> Component presentation data.
     */
    public function data ():Data {

        return $this->data;

    }

    /**
     * ### Gets component content slots
     *
     * <code>
     * $component = new Component(
     *     new Name('components.button'),
     *     slots: ['default' => 'Save changes']
     * );
     *
     * $component->slots()->default(); // 'Save changes'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Component\Slots Component content slots.
     */
    public function slots ():Slots {

        return $this->slots;

    }

}