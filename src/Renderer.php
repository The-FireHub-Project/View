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

use FireHub\View\Template\ {
    Engine, Resolver, Source
};
use FireHub\View\Template\Exception\UnsupportedTemplateException;

/**
 * ### View renderer
 *
 * Resolves logical view templates and renders their contents using a compatible template engine.
 *
 * Template engines are evaluated in their registration order. The first engine supporting the resolved template
 * source is responsible for rendering its contents.
 *
 * A renderer does not emit rendered output or construct HTTP responses.
 *
 * <code>
 * $renderer = new Renderer(
 *     $resolver,
 *     new Native()
 * );
 *
 * $content = $renderer->render(
 *     new View(
 *         new Name('users.show'),
 *         ['name' => 'John']
 *     )
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Renderer {

    /**
     * ### Registered template engines
     *
     * Template engines are maintained in their registration order.
     * @since 1.0.0
     *
     * @var non-empty-list<\FireHub\View\Template\Engine>
     */
    private array $engines;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Resolver $resolver <p>
     * Resolver responsible for locating logical view templates.
     * </p>
     * @param \FireHub\View\Template\Engine $engine <p>
     * Primary template engine.
     * </p>
     * @param \FireHub\View\Template\Engine ...$engines <p>
     * Additional template engines evaluated in the provided order.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Resolver $resolver,
        Engine $engine,
        Engine ...$engines
    ) {

        $registered = [$engine];

        foreach ($engines as $additional)
            $registered[] = $additional;

        $this->engines = $registered;

    }

    /**
     * ### Determines whether a view can be rendered
     *
     * A view can be rendered when its template can be resolved, and at least one registered engine supports the
     * resolved template source.
     *
     * This method does not execute the template.
     *
     * <code>
     * if ($renderer->supports($view)) {
     *
     *     $content = $renderer->render($view);
     *
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Resolver::has() To check whether the template can be resolved.
     * @uses \FireHub\View\Template\Resolver::resolve() To retrieve the matching template source.
     * @uses self::engine() To locate a compatible template engine.
     *
     * @param \FireHub\View\View $view <p>
     * View to inspect.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If no registered locator contains the
     * requested template.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return bool True if the view has a resolvable template and compatible engine, false otherwise.
     */
    public function supports (View $view):bool {

        if (!$this->resolver->has($view->template()))
            return false;

        $source = $this->resolver->resolve($view->template());

        return $this->engine($source) !== null;

    }

    /**
     * ### Renders a view
     *
     * Resolves the logical template associated with the view, selects the first compatible template engine, and
     * renders the template using the view presentation data.
     *
     * <code>
     * $content = $renderer->render(
     *     new View(
     *         new Name('users.show'),
     *         ['name' => 'John']
     *     )
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Resolver::resolve() To resolve the logical template name.
     * @uses self::engine() To select a compatible template engine.
     * @uses \FireHub\View\Template\Engine::render() To render the resolved template.
     * @uses \FireHub\View\Template\Source::name() To retrieve the resolved template name.
     * @uses \FireHub\View\Template\Source::path() To retrieve the resolved
     * @uses \FireHub\View\View::template() To retrieve the logical template name.
     * @uses \FireHub\View\View::data() To retrieve the presentation data.
     *
     * @param \FireHub\View\View $view <p>
     * View to render.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If no registered locator contains the
     * requested template.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered view contents.
     */
    public function render (View $view):string {

        $source = $this->resolver->resolve($view->template());

        $engine = $this->engine($source);

        if ($engine === null)
            throw new UnsupportedTemplateException(
                context: [
                    'template' => $source->name()->value(),
                    'path' => $source->path()->value()
                ]
            );

        return $engine->render(
            $source,
            new RenderingContext($source->name(), $view->data())
        );

    }

    /**
     * ### Finds a compatible template engine
     *
     * Returns the first registered engine that supports the specified template source.
     *
     * Returns null when no registered engine supports the source.
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Engine::supports() To inspect engine compatibility.
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Resolved template source.
     * </p>
     *
     * @return null|\FireHub\View\Template\Engine Compatible engine, or null if none is available.
     */
    private function engine (Source $source):?Engine {

        foreach ($this->engines as $engine)
            if ($engine->supports($source))
                return $engine;

        return null;

    }

}