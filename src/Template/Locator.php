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

namespace FireHub\View\Template;

use FireHub\Core\Boundary\IO\Storage\ {
    Disk, Path as PathContract
};
use FireHub\Foundation\IO\Storage\Path;
use FireHub\View\Template\Exception\InvalidTemplateExtensionException;
use FireHub\Runtime;

/**
 * ### Template locator
 *
 * Locates templates within a configured storage disk by translating logical template names into relative storage paths.
 *
 * Supports an optional base directory and a configurable template file extension.
 *
 * A locator does not execute templates or resolve templates across multiple storage locations.
 *
 * <code>
 * $locator = new Locator(
 *     $disk,
 *     new Path('resources/views'),
 *     'php'
 * );
 *
 * $source = $locator->locate(new Name('users.show'));
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Locator {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @uses \FireHub\Runtime\Str\SB\Regex::match() To validate the template file extension.
     *
     * @param \FireHub\Core\Boundary\IO\Storage\Disk $disk <p>
     * Storage disk containing templates.
     * </p>
     * @param null|\FireHub\Core\Boundary\IO\Storage\Path $directory [optional] <p>
     * Base template directory, or null to use the storage disk root.
     * </p>
     * @param non-empty-string $extension [optional] <p>
     * Template file extension without a leading dot.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\InvalidTemplateExtensionException If the template file extension is
     * invalid.
     *
     * @return void
     */
    public function __construct (
        private Disk $disk,
        private ?PathContract $directory = null,
        private string $extension = 'php'
    ) {

        if (!Runtime\Str\SB\Regex::match(
            '/\A[A-Za-z0-9_-]+(?:\.[A-Za-z0-9_-]+)*\z/',
            $extension
        )) throw new InvalidTemplateExtensionException;

    }

    /**
     * ### Locates a template
     *
     * Resolves the logical template name into a storage path and returns a reference to the template if it exists.
     *
     * <code>
     * $source = $locator->locate(
     *     new Name('users.profile.show')
     * );
     *
     * echo $source?->path()->value();
     * // resources/views/users/profile/show.php
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Locator::path() To resolve the logical template name into a storage path.
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::exists() To determine whether the template exists.
     *
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return null|\FireHub\View\Template\Source Located template source, or null if the template does not exist.
     */
    public function locate (Name $name):?Source {

        $path = $this->path($name);

        if (!$this->disk->exists($path))
            return null;

        return new Source(
            $name,
            $this->disk,
            $path
        );

    }

    /**
     * ### Resolves a template storage path
     *
     * Converts the dot-separated logical template name into a slash-separated storage path and appends the
     * configured file extension.
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Name::segments() To retrieve logical template name segments.
     * @uses \FireHub\Foundation\IO\Storage\Path::join() To resolve the template relative to the base directory.
     * @uses \FireHub\Foundation\IO\Storage\Path::value() To retrieve the resolved storage path.
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical template name.
     * </p>
     *
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return \FireHub\Foundation\IO\Storage\Path Resolved logical template storage path.
     */
    private function path (Name $name):Path {

        $path = new Path(
            $name->path().'.'.$this->extension
        );

        return $this->directory === null
            ? $path
            : new Path($this->directory->value())->join($path);

    }

}