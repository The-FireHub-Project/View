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

namespace FireHub\View\Component;

use FireHub\Core\Boundary\Type\Enumerable;
use FireHub\View\Component\Slot\Name;
use FireHub\View\Component\Slot\Exception\ {
    InvalidSlotContentException, InvalidSlotNameException, MissingSlotException
};
use FireHub\Runtime;
use Countable, Traversable;

/**
 * ### Immutable component slot collection
 *
 * Maintains named content supplied to an individual component.
 *
 * Each slot contains prepared content independent of the underlying template engine and output format.
 *
 * Slot content is preserved without modification, interpretation, or automatic escaping.
 *
 * <code>
 * $slots = new Slots([
 *     'default' => '<p>Component content</p>',
 *     'header' => '<h2>Component header</h2>',
 *     'footer' => '<p>Component footer</p>'
 * ]);
 *
 * $slots->default(); // '<p>Component content</p>'
 * $slots->get('header'); // '<h2>Component header</h2>'
 * </code>
 *
 * @since 1.0.0
 *
 * @implements \FireHub\Core\Boundary\Type\Enumerable<non-empty-string, string>
 */
final readonly class Slots implements Countable, Enumerable {

    /**
     * ### Component slot contents
     * @since 1.0.0
     *
     * @var array<non-empty-string, string>
     */
    private array $values;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\DataIs::string() To validate slot names and contents.
     *
     * @param array<array-key, mixed> $values [optional] <p>
     * Named component slot contents.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If a slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotContentException If slot content is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function __construct (array $values = []) {

        $validated = [];

        foreach ($values as $key => $value) {

            if ($key === '' || !Runtime\DataIs::string($key))
                throw new InvalidSlotNameException(
                    context: ['slot' => $key]
                );

            $name = new Name($key);

            if (!Runtime\DataIs::string($value))
                throw new InvalidSlotContentException(
                    context: ['slot' => $name->value()]
                );

            $validated[$name->value()] = $value;

        }

        $this->values = $validated;

    }

    /**
     * ### Counts component slots
     *
     * Includes slots containing empty content.
     *
     * <code>
     * $slots = new Slots([
     *     'default' => 'Content',
     *     'footer' => ''
     * ]);
     *
     * count($slots); // 2
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::count() To count component slots.
     *
     * @return non-negative-int Number of component slots.
     */
    public function count ():int {

        return Runtime\Arr\Inspection::count($this->values);

    }

    /**
     * ### Determines whether a component slot exists
     *
     * A slot containing empty content is considered present.
     *
     * <code>
     * $slots = new Slots(['header' => '']);
     *
     * $slots->has('header'); // true
     * $slots->has(new Name('footer')); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::normalizeName() To normalize the slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If the slot name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return bool True if the slot exists, false otherwise.
     */
    public function has (string|Name $name):bool {

        return isset($this->values[self::normalizeName($name)->value()]);

    }

    /**
     * ### Gets required component slot content
     *
     * <code>
     * $slots = new Slots(['header' => 'Component header']);
     *
     * $slots->get('header'); // 'Component header'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::normalizeName() To normalize the slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If the slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\MissingSlotException If the slot does not exist.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Component slot content.
     */
    public function get (string|Name $name):string {

        $key = self::normalizeName($name)->value();

        return $this->values[$key] ?? throw new MissingSlotException(
            context: ['slot' => $key]
        );

    }

    /**
     * ### Gets component slot content or a default
     *
     * Existing empty content is preserved.
     *
     * <code>
     * $slots = new Slots(['header' => '']);
     *
     * $slots->getOr('header', 'Default header'); // ''
     * $slots->getOr('footer', 'Default footer'); // 'Default footer'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::normalizeName() To normalize the slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name.
     * </p>
     * @param string $default [optional] <p>
     * Default content returned when the slot does not exist.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If the slot name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Component slot content or the supplied default.
     */
    public function getOr (string|Name $name, string $default = ''):string {

        return $this->values[self::normalizeName($name)->value()] ?? $default;

    }

    /**
     * ### Determines whether the default component slot exists
     *
     * <code>
     * $slots = new Slots(['default' => 'Component content']);
     *
     * $slots->hasDefault(); // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Component\Slot\Name::DEFAULT To identify the default slot.
     *
     * @return bool True if the default slot exists, false otherwise.
     */
    public function hasDefault ():bool {

        return isset($this->values[Name::DEFAULT]);

    }

    /**
     * ### Gets default component slot content
     *
     * Returns fallback content when the default slot does not exist.
     *
     * <code>
     * $slots = new Slots(['default' => 'Component content']);
     *
     * $slots->default(); // 'Component content'
     *
     * $empty = new Slots;
     *
     * $empty->default('Fallback content'); // 'Fallback content'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Component\Slot\Name::DEFAULT To identify the default slot.
     *
     * @param string $default [optional] <p>
     * Fallback content returned when the default slot does not exist.
     * </p>
     *
     * @return string Default component slot content or fallback content.
     */
    public function default (string $default = ''):string {

        return $this->values[Name::DEFAULT] ?? $default;

    }

    /**
     * ### Returns a collection with a component slot
     *
     * Adds a new slot or replaces an existing slot without modifying the original collection.
     *
     * <code>
     * $slots = new Slots(['default' => 'Content']);
     *
     * $updated = $slots->with('footer', 'Footer content');
     *
     * $slots->has('footer'); // false
     * $updated->has('footer'); // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::normalizeName() To normalize the slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name.
     * </p>
     * @param string $content <p>
     * Prepared component slot content.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If a slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotContentException If slot content is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return self Updated component slot collection.
     */
    public function with (string|Name $name, string $content):self {

        $values = $this->values;

        $values[self::normalizeName($name)->value()] = $content;

        return new self($values);

    }

    /**
     * ### Returns a collection without a component slot
     *
     * Removing an undefined slot leaves the collection unchanged.
     *
     * <code>
     * $slots = new Slots([
     *     'default' => 'Content',
     *     'footer' => 'Footer'
     * ]);
     *
     * $updated = $slots->without('footer');
     *
     * $updated->has('footer'); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::normalizeName() To normalize the slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name to remove.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If a slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotContentException If slot content is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return self Updated component slot collection.
     */
    public function without (string|Name $name):self {

        $key = self::normalizeName($name)->value();

        if (!isset($this->values[$key]))
            return $this;

        $values = $this->values;

        unset($values[$key]);

        return new self($values);

    }

    /**
     * ### Gets all component slot contents
     *
     * <code>
     * $slots = new Slots([
     *     'default' => 'Content',
     *     'footer' => 'Footer'
     * ]);
     *
     * $slots->all(); // ['default' => 'Content', 'footer' => 'Footer']
     * </code>
     *
     * @since 1.0.0
     *
     * @return array<non-empty-string, string> Named component slot contents.
     */
    public function all ():array {

        return $this->values;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $slots = new Slots(['default' => 'Content']);
     *
     * foreach ($slots as $name => $content) {
     *     // Process the component slot.
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @return Traversable<non-empty-string, string>
     */
    public function getIterator ():Traversable {

        yield from $this->values;

    }

    /**
     * ### Normalizes a component slot name
     * @since 1.0.0
     *
     * @uses \FireHub\View\Component\Slot\Name::__construct() To initialize a slot name.
     *
     * @param non-empty-string|\FireHub\View\Component\Slot\Name $name <p>
     * Component slot name.
     * </p>
     *
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If the slot name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return \FireHub\View\Component\Slot\Name Normalized component slot name.
     */
    private static function normalizeName (string|Name $name):Name {

        return $name instanceof Name ? $name : new Name($name);

    }

}