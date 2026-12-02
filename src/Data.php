<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.5
 * @package View
 */

namespace FireHub\View;

use FireHub\Core\Boundary\Type\Enumerable;
use FireHub\View\Data\Exception\ {
    ImmutableDataException, InvalidKeyException, MissingKeyException
};
use FireHub\Runtime;
use ArrayAccess, Countable, Traversable;

/**
 * ### Immutable presentation data collection
 *
 * Provides controlled access to named presentation data values used during template rendering.
 *
 * Required values are retrieved explicitly, while optional values may be accessed using a supplied default.
 *
 * The collection supports array-style access, iteration, and counting without allowing its entries to be modified.
 * Stored objects retain their original mutability.
 *
 * <code>
 * $data = new Data([
 *     'name' => 'John',
 *     'age' => 35
 * ]);
 * </code>
 *
 * @since 1.0.0
 *
 * @template TValue
 *
 * @implements ArrayAccess<non-empty-string, TValue>
 * @implements \FireHub\Core\Boundary\Type\Enumerable<non-empty-string, TValue>
 */
final readonly class Data implements ArrayAccess, Countable, Enumerable {

    /**
     * ### Presentation data values
     * @since 1.0.0
     *
     * @var array<non-empty-string, TValue>
     */
    private array $values;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     *
     * @param array<non-empty-string, TValue> $values [optional] <p>
     * Named presentation data values.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If the key is invalid.
     *
     * @return void
     */
    public function __construct (array $values = []) {

        $validated = [];

        foreach ($values as $key => $value) {

            if (!self::isValidKey($key))
                throw new InvalidKeyException(
                    context: [
                        'key' => $key
                    ]
                );

            $validated[$key] = $value;

        }

        $this->values = $validated;

    }

    /**
     * ### Creates presentation data from a supported data source
     *
     * Existing presentation data instances are returned without modification.
     *
     * View models provide their own presentation data, arrays are converted directly, and other objects are
     * converted using their accessible properties.
     *
     * <code>
     * $data = Data::from([
     *     'name' => 'FireHub',
     *     'version' => 1
     * ]);
     *
     * $data->get('name'); // 'FireHub'
     *
     * $same = Data::from($data);
     *
     * $same === $data; // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\DataIs::array() To identify array data sources.
     * @uses \FireHub\Runtime\ObjectModel\Metadata::properties() To retrieve object properties.
     * @uses \FireHub\View\ViewModel::data() To retrieve view model presentation data.
     *
     * @param array<non-empty-string, mixed>|object $data $data <p>
     * Presentation data source.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If a presentation data key is invalid.
     * @throws \FireHub\Runtime\Exception\ClassDoesntExistException If the class doesn't exist.
     *
     * @return self<mixed> Normalized presentation data.
     */
    public static function from (array|object $data):self {

        return match (true) {
            $data instanceof self => $data,
            $data instanceof ViewModel => $data->data(),
            Runtime\DataIs::array($data) => new self($data),
            default => new self(Runtime\ObjectModel\Metadata::properties($data)) // @phpstan-ignore argument.type
        };

    }

    /**
     * ### Counts presentation data values
     *
     * <code>
     * $data = new Data(['name' => 'John', 'age' => 35]);
     *
     * count($data); // 2
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Arr\Inspection::count() To count the presentation data values.
     *
     * @return non-negative-int Number of presentation data values.
     */
    public function count ():int {

        return Runtime\Arr\Inspection::count($this->values);

    }

    /**
     * ### Determines whether a presentation data key exists
     *
     * A key containing a null value is considered present.
     *
     * <code>
     * $data = new Data(['name' => null]);
     *
     * $data->has('name'); // true
     * $data->has('age'); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     * @uses \FireHub\Runtime\Arr\Access::keyExists() To determine whether the key exists.
     *
     * @param non-empty-string $key <p>
     * Presentation data key.
     * </p>
     *
     * @return bool True if the key exists, false otherwise.
     */
    public function has (string $key):bool {

        return self::isValidKey($key) && Runtime\Arr\Access::keyExists($this->values, $key);

    }

    /**
     * ### Retrieves a required presentation data value
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * $data->get('name'); // 'John'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     *
     * @param non-empty-string $key <p>
     * Presentation data key.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If the key is invalid.
     * @throws \FireHub\View\Data\Exception\MissingKeyException If the key does not exist.
     *
     * @return TValue Presentation data value.
     */
    public function get (string $key):mixed {

        if (!self::isValidKey($key))
            throw new InvalidKeyException;

        if (!Runtime\Arr\Access::keyExists($this->values, $key))
            throw new MissingKeyException;

        return $this->values[$key]; // @phpstan-ignore offsetAccess.notFound

    }

    /**
     * ### Retrieves a presentation data value or a default
     *
     * The default is returned only when the key does not exist. Existing null values are preserved.
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * $data->getOr('name', 'Unknown'); // 'John'
     * $data->getOr('age', 0); // 0
     * </code>
     *
     * @since 1.0.0
     *
     * @template TDefault
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     * @uses \FireHub\View\Data::has() To determine whether the key exists.
     *
     * @param non-empty-string $key <p>
     * Presentation data key.
     * </p>
     * @param TDefault $default <p>
     * Default value returned when the key does not exist.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If the key is invalid.
     *
     * @return TValue|TDefault Presentation data value or the supplied default.
     */
    public function getOr (string $key, mixed $default):mixed {

        if (!self::isValidKey($key))
            throw new InvalidKeyException;

        return Runtime\Arr\Access::keyExists($this->values, $key)
            ? $this->values[$key] // @phpstan-ignore offsetAccess.notFound
            : $default;

    }

    /**
     * ### Retrieves all presentation data values
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * $data->all(); // ['name' => 'John']
     * </code>
     *
     * @since 1.0.0
     *
     * @return array<non-empty-string, TValue> All presentation data values.
     */
    public function all ():array {

        return $this->values;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $data = new Data(['name' => 'John', 'age' => 35]);
     *
     * foreach ($data as $key => $value) {
     *     // Process the presentation data value.
     * }
     * </code>
     *
     * @since 1.0.0
     */
    public function getIterator ():Traversable {

        yield from $this->values;

    }

    /**
     * ### Determines whether a non-null presentation data value exists
     *
     * Preserves the native PHP isset() behavior for array-style access.
     *
     * <code>
     * $data = new Data(['name' => null]);
     *
     * isset($data['name']); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     *
     * @param mixed $offset <p>
     * Presentation data key.
     * </p>
     *
     * @return bool True if the key exists and its value is not null, false otherwise.
     */
    public function offsetExists (mixed $offset):bool {

        return self::isValidKey($offset) && isset($this->values[$offset]);

    }

    /**
     * ### Retrieves a presentation data value using array-style access
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * $data['name']; // 'John'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Data::isValidKey() To determine whether the key is valid.
     * @uses \FireHub\View\Data::get() To retrieve the required presentation data value.
     *
     * @param mixed $offset <p>
     * Presentation data key.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If the key is invalid.
     * @throws \FireHub\View\Data\Exception\MissingKeyException If the key does not exist.
     *
     * @return TValue Presentation data value.
     */
    public function offsetGet (mixed $offset):mixed {

        if (!self::isValidKey($offset))
            throw new InvalidKeyException;

        return $this->get($offset);

    }

    /**
     * ### Prevents modification of presentation data values
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * $data['name'] = 'Peter'; // Throws ImmutableDataException.
     * </code>
     *
     * @since 1.0.0
     *
     * @param mixed $offset <p>
     * Presentation data key.
     * </p>
     * @param mixed $value <p>
     * Attempted presentation data value.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\ImmutableDataException Always.
     *
     * @return never
     */
    public function offsetSet (mixed $offset, mixed $value):never {

        throw new ImmutableDataException;

    }

    /**
     * ### Prevents removal of presentation data values
     *
     * <code>
     * $data = new Data(['name' => 'John']);
     *
     * unset($data['name']); // Throws ImmutableDataException.
     * </code>
     *
     * @since 1.0.0
     *
     * @param mixed $offset <p>
     * Presentation data key.
     * </p>
     *
     * @throws \FireHub\View\Data\Exception\ImmutableDataException Always.
     *
     * @return never
     */
    public function offsetUnset (mixed $offset):never {

        throw new ImmutableDataException;

    }

    /**
     * ### Determines whether a presentation data key is valid
     *
     * A valid key is a non-empty string that retains its string representation when used as a PHP array key.
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\DataIs::string() To determine whether the key is a string.
     *
     * @param mixed $key <p>
     * Presentation data key.
     * </p>
     *
     * @return bool True if the key is valid, false otherwise.
     *
     * @phpstan-assert-if-true non-empty-string $key
     */
    private static function isValidKey (mixed $key):bool {

        return $key !== ''
            && Runtime\DataIs::string($key)
            && (string)(int)$key !== $key;

    }

}