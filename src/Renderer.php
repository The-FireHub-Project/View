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

use FireHub\View\Template\ {
    Engine, Name, Resolver, Source
};
use FireHub\View\Rendering\ {
    Components, Context, Mode, Partials, Sections
};
use FireHub\View\Component\Slots;
use FireHub\View\Template\Exception\UnsupportedTemplateException;
use FireHub\View\Rendering\Exception\ {
    CircularLayoutException, ComponentRenderingException, PartialRenderingException, SectionCaptureException
};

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
     * @uses self::renderTemplate() To render the template and its parent layout hierarchy.
     * @uses \FireHub\View\View::template() To retrieve the logical template name.
     * @uses \FireHub\View\View::data() To retrieve the presentation data.
     *
     * @param \FireHub\View\View $view <p>
     * View to render.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\CircularLayoutException If a circular dependency is detected.
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If the template cannot be resolved.
     * @throws \FireHub\View\Template\Exception\UnsupportedTemplateException If no compatible engine exists.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If template rendering fails.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered view contents.
     */
    public function render (View $view):string {

        return $this->renderTemplate(
            $view->template(),
            $view->data(),
            new Sections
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

    /**
     * ### Renders a template within the current rendering hierarchy
     *
     * Resolves the current template, selects a compatible engine, and executes its rendering operation.
     *
     * Regular view templates may declare a parent layout, while partial and component templates cannot.
     *
     * Partials inherit the current rendering sections, whereas components receive independent rendering sections and
     * explicitly supplied content slots.
     *
     * Template dependency tracking is preserved across all rendering modes to prevent circular dependencies.
     *
     * @since 1.0.0
     *
     * @uses self::engine() To locate a compatible template engine.
     * @uses self::renderTemplate() To render nested templates and parent layouts.
     * @uses \FireHub\View\Rendering\Context::layoutName() To retrieve the selected parent layout.
     * @uses \FireHub\View\Rendering\Mode::allowsLayout() To determine whether a parent layout is allowed.
     * @uses \FireHub\View\Rendering\Sections::activeName() To validate the section capture state.
     * @uses \FireHub\View\Template\Engine::render() To render the template.
     * @uses \FireHub\View\Template\Resolver::resolve() To resolve the template source.
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical name of the template to render.
     * </p>
     * @param \FireHub\View\Data<mixed> $data <p>
     * Presentation data associated with the current template.
     * </p>
     * @param \FireHub\View\Rendering\Sections $sections <p>
     * Named rendering sections associated with the current rendering hierarchy.
     * </p>
     * @param string $content [optional] <p>
     * Previously rendered child template content.
     * </p>
     * @param array<non-empty-string, true> $visited [optional] <p>
     * Logical template names already visited within the current rendering branch.
     * </p>
     * @param \FireHub\View\Rendering\Mode $mode [optional] <p>
     * Rendering mode associated with the current template.
     * </p>
     * @param null|\FireHub\View\Component\Slots $slots [optional] <p>
     * Content slots associated with the current component.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\CircularLayoutException If a circular layout dependency is detected.
     * @throws \FireHub\View\Rendering\Exception\ComponentRenderingException If component rendering constraints are violated.
     * @throws \FireHub\View\Rendering\Exception\PartialRenderingException If partial rendering constraints are violated.
     * @throws \FireHub\View\Rendering\Exception\SectionCaptureException If the section capture state is invalid.
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If the template cannot be resolved.
     * @throws \FireHub\View\Template\Exception\UnsupportedTemplateException If no compatible engine exists.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If template rendering fails.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered template content.
     */
    private function renderTemplate (Name $name, Data $data, Sections $sections, string $content = '', array $visited = [], Mode $mode = Mode::VIEW, ?Slots $slots = null):string {

        $key = 'template:'.$name->value();

        if (isset($visited[$key]))
            throw match ($mode) {
                Mode::VIEW => new CircularLayoutException(
                    context: ['template' => $name->value()]
                ),
                Mode::PARTIAL => new PartialRenderingException(
                    message: 'Circular partial template dependency detected.',
                    context: ['template' => $name->value()]
                ),
                Mode::COMPONENT => new ComponentRenderingException(
                    message: 'Circular component template dependency detected.',
                    context: ['template' => $name->value()]
                )
            };

        $visited[$key] = true;

        $source = $this->resolver->resolve($name);

        $engine = $this->engine($source)
            ?? throw new UnsupportedTemplateException(
                context: [
                    'template' => $name->value(),
                    'path' => $source->path()->value()
                ]
            );

        $partials = new Partials(
            fn(Name $partial_name, Data $partial_data):string => $this->renderTemplate(
                $partial_name,
                $partial_data,
                $sections,
                visited: $visited,
                mode: Mode::PARTIAL
            )
        );

        $components = new Components(
            fn(Component $component):string => $this->renderTemplate(
                $component->template(),
                $component->data(),
                new Sections,
                visited: $visited,
                mode: Mode::COMPONENT,
                slots: $component->slots()
            )
        );

        $context = new Context(
            $source->name(),
            $data,
            content: $content,
            sections: $sections,
            partials: $partials,
            components: $components,
            slots: $slots
        );

        $active_before = $sections->activeName()?->value();

        $rendered = $engine->render($source, $context);

        $active_after = $sections->activeName()?->value();

        if ($active_before !== $active_after)
            throw new SectionCaptureException(
                message: 'Unexpected rendering section capture state.',
                context: ['template' => $name->value()]
            );

        $layout = $context->layoutName();

        if ($layout === null)
            return $rendered;

        if (!$mode->allowsLayout())
            throw match ($mode) {
                Mode::PARTIAL => new PartialRenderingException(
                    message: 'Partial templates cannot declare a parent layout.',
                    context: [
                        'template' => $name->value(),
                        'layout' => $layout->value()
                    ]
                ),
                Mode::COMPONENT => new ComponentRenderingException(
                    message: 'Component templates cannot declare a parent layout.',
                    context: [
                        'template' => $name->value(),
                        'layout' => $layout->value()
                    ]
                ),
                Mode::VIEW => new CircularLayoutException(
                    context: ['template' => $name->value()]
                )
            };

        return $this->renderTemplate(
            $layout,
            $data,
            $sections,
            $rendered,
            $visited
        );

    }

}