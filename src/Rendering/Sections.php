<?php declare(strict_types = 1);

/**
 * This file is part of the FireHub Project ecosystem
 *
 * @author Danijel Galić <danijel.galic@outlook.com>
 * @copyright 2026-present The FireHub Project - All rights reserved
 * @license https://opensource.org/license/Apache-2-0 Apache License, Version 2.0
 *
 * @php-version >=8.0
 * @package View
 */

namespace FireHub\View\Rendering;

use FireHub\View\Rendering\Section\Name;
use FireHub\View\Rendering\Exception\ {
    SectionAlreadyDefinedException, SectionCaptureException
};
use FireHub\Runtime;

/**
 * ### Rendering sections
 *
 * Maintains named content sections shared throughout a template layout hierarchy.
 *
 * Sections may be defined directly or captured through output buffering.
 *
 * Each section may be defined only once within an individual rendering operation.
 *
 * Section content is stored without modification or additional escaping.
 *
 * <code>
 * $sections = new Sections();
 *
 * $sections->set(new Name('title'), 'FireHub');
 *
 * $sections->get(new Name('title')); // 'FireHub'
 * </code>
 *
 * @since 1.0.0
 */
final class Sections {

    /**
     * ### Defined rendering sections
     * @since 1.0.0
     *
     * @var array<non-empty-string, string>
     */
    private array $sections = [];

    /**
     * ### Currently captured section name
     * @since 1.0.0
     */
    private ?Name $active = null;

    /**
     * ### Output buffer level associated with the active section
     * @since 1.0.0
     *
     * @var null|non-negative-int
     */
    private ?int $level = null;

    /**
     * ### Defines a rendering section
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::value() To retrieve the rendering section identifier.
     *
     * @param \FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     * @param string $content <p>
     * Rendered section content.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\SectionAlreadyDefinedException If the section is already defined.
     *
     * @return void
     */
    public function set (Name $name, string $content):void {

        $key = $name->value();

        if (isset($this->sections[$key]) || $this->active?->value() === $key)
            throw new SectionAlreadyDefinedException(context: ['section' => $key]);

        $this->sections[$key] = $content;

    }

    /**
     * ### Determines whether a rendering section is defined
     *
     * <code>
     * $sections = new Sections();
     * $name = new Name('sidebar');
     *
     * $sections->has($name); // false
     *
     * $sections->set($name, '<nav>Navigation</nav>');
     *
     * $sections->has($name); // true
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::value() To retrieve the rendering section identifier.
     *
     * @param \FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     *
     * @return bool True if the section is defined, false otherwise.
     */
    public function has (Name $name):bool {

        return isset($this->sections[$name->value()]);

    }

    /**
     * ### Gets rendered section content
     *
     * Returns the supplied default content when the requested section is not defined.
     *
     * <code>
     * $sections = new Sections();
     *
     * $sections->set(new Name('sidebar'), '<nav>Navigation</nav>');
     *
     * $sections->get(new Name('sidebar')); // '<nav>Navigation</nav>'
     * $sections->get(new Name('scripts')); // ''
     * $sections->get(new Name('title'), 'FireHub'); // 'FireHub'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::value() To retrieve the rendering section identifier.
     *
     * @param \FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     * @param string $default [optional] <p>
     * Default content returned when the section is not defined.
     * </p>
     *
     * @return string Rendered section content or the supplied default content.
     */
    public function get (Name $name, string $default = ''):string {

        return $this->sections[$name->value()] ?? $default;

    }

    /**
     * ### Starts capturing a rendering section
     *
     * Starts an output buffer associated with the supplied section name.
     *
     * Nested section capturing is not supported.
     *
     * <code>
     * $sections = new Sections();
     *
     * $sections->start(new Name('sidebar'));
     *
     * echo '<nav>Navigation</nav>';
     *
     * $sections->end();
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::has() To determine whether the section is already defined.
     * @uses \FireHub\View\Rendering\Section\Name::value() To retrieve the rendering section identifier.
     * @uses \FireHub\Runtime\Output\Buffer::start() To start capturing section content.
     * @uses \FireHub\Runtime\Output\Buffer::level() To retrieve the section output buffer level.
     *
     * @param \FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\SectionAlreadyDefinedException If the section is already defined.
     * @throws \FireHub\View\Rendering\Exception\SectionCaptureException If section capturing cannot be started.
     *
     * @return void
     */
    public function start (Name $name):void {

        if ($this->active !== null)
            throw new SectionCaptureException(
                message: 'Another rendering section is already being captured',
                context: [
                    'section' => $this->active->value(),
                    'requested' => $name->value()
                ]
            );

        if ($this->has($name))
            throw new SectionAlreadyDefinedException(context: ['section' => $name->value()]);

        if (!Runtime\Output\Buffer::start())
            throw new SectionCaptureException(context: ['section' => $name->value()]);

        $this->active = $name;
        $this->level = Runtime\Output\Buffer::level();

    }

    /**
     * ### Ends capturing a rendering section
     *
     * Retrieves the captured content and stores it under the active section name.
     *
     * <code>
     * $sections = new Sections();
     * $name = new Name('sidebar');
     *
     * $sections->start($name);
     *
     * echo '<nav>Navigation</nav>';
     *
     * $sections->end();
     *
     * $sections->get($name); // '<nav>Navigation</nav>'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::value() To retrieve the rendering section identifier.
     * @uses \FireHub\Runtime\Output\Buffer::level() To validate the active output buffer level.
     * @uses \FireHub\Runtime\Output\Buffer::getClean() To retrieve captured section content.
     *
     * @throws \FireHub\View\Rendering\Exception\SectionCaptureException If section capturing cannot be completed.
     *
     * @return void
     */
    public function end ():void {

        if ($this->active === null)
            throw new SectionCaptureException(message: 'No rendering section is being captured');

        $key = $this->active->value();

        if (Runtime\Output\Buffer::level() !== $this->level)
            throw new SectionCaptureException(
                message: 'Unexpected section output buffer state',
                context: ['section' => $key]
            );

        $content = Runtime\Output\Buffer::getClean();

        if ($content === false)
            throw new SectionCaptureException(context: ['section' => $key]);

        $this->sections[$key] = $content;

        $this->active = null;
        $this->level = null;

    }

    /**
     * ### Determines whether a rendering section is being captured
     *
     * <code>
     * $sections = new Sections();
     *
     * $sections->isCapturing(); // false
     *
     * $sections->start(new Name('sidebar'));
     *
     * $sections->isCapturing(); // true
     *
     * $sections->end();
     * </code>
     *
     * @since 1.0.0
     *
     * @return bool True if a section is being captured, false otherwise.
     */
    public function isCapturing ():bool {

        return $this->active !== null;

    }

    /**
     * ### Gets the currently captured rendering section name
     *
     * Returns the active section name without changing its capture state.
     *
     * <code>
     * $sections = new Sections();
     *
     * $sections->activeName(); // null
     *
     * $sections->start(new Name('sidebar'));
     *
     * $sections->activeName()?->value(); // 'sidebar'
     *
     * $sections->end();
     * </code>
     *
     * @since 1.0.0
     *
     * @return null|\FireHub\View\Rendering\Section\Name Active section name, or null if none is being captured.
     */
    public function activeName ():?Name {

        return $this->active;

    }

    /**
     * ### Gets all defined rendering sections
     *
     * <code>
     * $sections = new Sections();
     *
     * $sections->set(new Name('title'), 'FireHub');
     * $sections->set(new Name('sidebar'), '<nav>Navigation</nav>');
     *
     * $sections->all();
     * // ['title' => 'FireHub', 'sidebar' => '<nav>Navigation</nav>']
     * </code>
     *
     * @since 1.0.0
     *
     * @return array<non-empty-string, string> Defined rendering sections.
     */
    public function all ():array {

        return $this->sections;

    }

}