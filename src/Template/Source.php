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

namespace FireHub\View\Template;

use FireHub\Core\Boundary\IO\Storage\ {
    Disk, Path
};
use FireHub\Core\Boundary\IO\Stream\Readable;

/**
 * ### Template source
 *
 * Represents a reference to a template stored within a storage disk.
 *
 * Encapsulates the logical template name, its storage location, and the storage disk responsible for accessing the
 * template contents.
 *
 * A template source does not perform template resolution, rendering, or output emission.
 *
 * Template contents are retrieved on demand through the underlying storage disk.
 *
 * <code>
 * $source = new Source(
 *     new Name('users.show'),
 *     $disk,
 *     new Path('users/show.php')
 * );
 *
 * $contents = $source->contents();
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Source {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical template name.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Disk $disk <p>
     * Storage disk containing the template.
     * </p>
     * @param \FireHub\Core\Boundary\IO\Storage\Path $path <p>
     * Logical storage path of the template.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Name $name,
        private Disk $disk,
        private Path $path
    ) {}

    /**
     * ### Gets the logical template name
     *
     * <code>
     * $source->name()->value(); // 'pages.home'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Template\Name Logical template name.
     */
    public function name ():Name {

        return $this->name;

    }

    /**
     * ### Gets the logical storage path
     *
     * <code>
     * $source->path()->value(); // 'pages/home.php'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\Core\Boundary\IO\Storage\Path Logical storage path of the template.
     */
    public function path ():Path {

        return $this->path;

    }

    /**
     * ### Determines whether the template source exists
     *
     * <code>
     * if ($source->exists()) {
     *
     *     $contents = $source->contents();
     *
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::exists() To determine whether the stored template exists.
     *
     * @return bool True if the template exists, false otherwise.
     */
    public function exists ():bool {

        return $this->disk->exists($this->path);

    }

    /**
     * ### Gets the template contents
     *
     * Retrieves the complete template contents without executing the template.
     *
     * <code>
     * $contents = $source->contents();
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::get() To retrieve the stored template contents.
     *
     * @return string Template contents.
     */
    public function contents ():string {

        return $this->disk->get($this->path);

    }

    /**
     * ### Opens a readable template stream
     *
     * The returned stream is owned by the caller and must be closed after use.
     *
     * <code>
     * $stream = $source->readStream();
     *
     * try {
     *
     *     $contents = $stream->contents();
     *
     * } finally {
     *
     *     $stream->close();
     *
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::readStream() To open a readable template stream.
     *
     * @return \FireHub\Core\Boundary\IO\Stream\Readable Readable template stream.
     */
    public function readStream ():Readable {

        return $this->disk->readStream($this->path);

    }

    /**
     * ### Determines whether the template provides a stream URL
     *
     * <code>
     * if ($source->isStreamUrlAware()) {
     *
     *     $url = $source->streamUrl();
     *
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::isStreamUrlAware() To determine whether the underlying storage
     * disk supports PHP stream-compatible locations.
     *
     * @return bool True if stream URLs are supported, false otherwise.
     */
    public function isStreamUrlAware ():bool {

        return $this->disk->isStreamUrlAware();

    }

    /**
     * ### Gets the template stream URL
     *
     * Returns a PHP stream-compatible location for accessing the stored template.
     *
     * The returned location is intended for trusted template engines and does not represent a public HTTP URL.
     *
     * <code>
     * $url = $source->streamUrl();
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Core\Boundary\IO\Storage\Disk::streamUrl() To retrieve the template stream URL.
     *
     * @return non-empty-string PHP stream-compatible template location.
     */
    public function streamUrl ():string {

        return $this->disk->streamUrl($this->path);

    }

}