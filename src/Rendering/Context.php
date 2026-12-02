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

namespace FireHub\View\Rendering;

use FireHub\View\Data;
use FireHub\View\Template\Name;
use FireHub\View\Rendering\Section\Name as SectionName;
use FireHub\View\ {
    Component\Slots, Component
};
use FireHub\Foundation\Security\Escaper;
use FireHub\View\Rendering\Exception\ {
    ComponentRenderingException, PartialRenderingException
};

/**
 * ### Template rendering context
 *
 * Represents the execution environment associated with an individual template rendering operation.
 *
 * Provides access to the logical template name, normalized presentation data, and context-specific output escaping
 * operations.
 *
 * Each rendering operation receives its own rendering context.
 *
 * <code>
 * $context = new Context(
 *     new Name('users.show'),
 *     new Data(['name' => 'John'])
 * );
 *
 * $context->data()->get('name'); // 'John'
 * $context->template()->value(); // 'users.show'
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Context {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Name $template <p>
     * Logical name of the template being rendered.
     * </p>
     * @param \FireHub\View\Data<mixed> $data <p>
     * Presentation data associated with the current rendering operation.
     * </p>
     * @param \FireHub\View\Rendering\Layout $layout [optional] <p>
     * Layout state associated with the current template.
     * </p>
     * @param string $content [optional] <p>
     * Previously rendered child template content.
     * </p>
     * @param \FireHub\View\Rendering\Sections $sections [optional] <p>
     * Named rendering sections shared throughout the current layout hierarchy.
     * </p>
     * @param null|\FireHub\View\Rendering\Partials $partials [optional] <p>
     * Partial rendering operation supplied by the active renderer.
     * </p>
     * @param null|\FireHub\View\Rendering\Components $components [optional] <p>
     * Component rendering operation supplied by the active renderer.
     * </p>
     * @param null|\FireHub\View\Component\Slots $slots [optional] <p>
     * Content slots associated with the current component, if applicable.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Name $template,
        private Data $data,
        private Layout $layout = new Layout,
        private string $content = '',
        private Sections $sections = new Sections,
        private ?Partials $partials = null,
        private ?Components $components = null,
        private ?Slots $slots = null
    ) {}

    /**
     * ### Gets the current template name
     *
     * <code>
     * $context->template()->value(); // 'users.show'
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
     * ### Gets the current presentation data
     *
     * <code>
     * $context->data()->get('name'); // 'John'
     * </code>
     *
     * @since 1.0.0
     *
     * @return \FireHub\View\Data<mixed> Presentation data.
     */
    public function data ():Data {

        return $this->data;

    }

    /**
     * ### Defines the parent template layout
     *
     * Selects the parent layout to be rendered after the current template has been rendered.
     *
     * <code>
     * $context->layout('layouts.main');
     *
     * // Alternatively, using a logical template name.
     * $context->layout(new Name('layouts.main'));
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Layout::define() To define the parent layout.
     *
     * @param non-empty-string|\FireHub\View\Template\Name $name <p>
     * Logical name of the parent layout.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\LayoutAlreadyDefinedException If a layout is already defined.
     * @throws \FireHub\View\Template\Exception\InvalidTemplateNameException If the template name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function layout (string|Name $name):void {

        $this->layout->define($name instanceof Name ? $name : new Name($name));

    }

    /**
     * ### Gets the selected parent layout
     *
     * <code>
     * $context->layout('layouts.main');
     *
     * $context->layoutName()?->value(); // 'layouts.main'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Layout::name() To retrieve the selected parent layout.
     *
     * @return null|\FireHub\View\Template\Name Selected parent layout, or null if none is defined.
     */
    public function layoutName ():?Name {

        return $this->layout->name();

    }

    /**
     * ### Gets the rendered child template content
     *
     * Returns previously rendered child template content without applying additional escaping.
     *
     * The returned content is intended for insertion into the parent layout as rendered markup.
     *
     * <code>
     * echo $context->content();
     * </code>
     *
     * @since 1.0.0
     *
     * @return string Rendered child template content.
     */
    public function content ():string {

        return $this->content;

    }

    /**
     * ### Defines a rendering section
     *
     * Stores rendered section content without applying additional escaping.
     *
     * <code>
     * $context->setSection('title', 'FireHub');
     *
     * $context->setSection(new SectionName('sidebar'), '<nav>Navigation</nav>');
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Sections::set() To define a rendering section.
     *
     * @param non-empty-string|\FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     * @param string $content <p>
     * Rendered section content.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\SectionAlreadyDefinedException If the section is already defined.
     * @throws \FireHub\View\Rendering\Section\Exception\InvalidSectionNameException If the name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function setSection (string|SectionName $name, string $content):void {

        $this->sections->set(
            $name instanceof SectionName ? $name : new SectionName($name),
            $content
        );

    }

    /**
     * ### Determines whether a rendering section is defined
     *
     * <code>
     * $context->hasSection('sidebar');
     *
     * $context->hasSection(new SectionName('sidebar'));
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Sections::has() To determine whether the section is defined.
     *
     * @param non-empty-string|\FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Section\Exception\InvalidSectionNameException If the name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return bool True if the section is defined, false otherwise.
     */
    public function hasSection (string|SectionName $name):bool {

        return $this->sections->has(
            $name instanceof SectionName ? $name : new SectionName($name)
        );

    }

    /**
     * ### Gets rendered section content
     *
     * Returns section content without applying additional escaping.
     *
     * Returns the supplied default content when the requested section is not defined.
     *
     * <code>
     * echo $context->section('sidebar');
     *
     * echo $context->section(new SectionName('title'), 'FireHub');
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::__construct() To normalize the rendering section name.
     * @uses \FireHub\View\Rendering\Sections::get() To retrieve rendered section content.
     *
     * @param non-empty-string|\FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     * @param string $default [optional] <p>
     * Default content returned when the section is not defined.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Section\Exception\InvalidSectionNameException If the name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered section content or the supplied default content.
     */
    public function section (string|SectionName $name, string $default = ''):string {

        return $this->sections->get(
            $name instanceof SectionName ? $name : new SectionName($name),
            $default
        );

    }

    /**
     * ### Starts capturing a rendering section
     *
     * <code>
     * $context->startSection('sidebar');
     *
     * echo '<nav>Navigation</nav>';
     *
     * $context->endSection();
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Section\Name::__construct() To normalize the rendering section name.
     * @uses \FireHub\View\Rendering\Sections::start() To start capturing section content.
     *
     * @param non-empty-string|\FireHub\View\Rendering\Section\Name $name <p>
     * Rendering section name.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\SectionAlreadyDefinedException If the section is already defined.
     * @throws \FireHub\View\Rendering\Exception\SectionCaptureException If section capturing cannot be started.
     * @throws \FireHub\View\Rendering\Section\Exception\InvalidSectionNameException If the name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return void
     */
    public function startSection (string|SectionName $name):void {

        $this->sections->start(
            $name instanceof SectionName ? $name : new SectionName($name)
        );

    }

    /**
     * ### Ends capturing a rendering section
     *
     * <code>
     * $context->startSection('scripts');
     *
     * echo '<script src="/assets/main.js"></script>';
     *
     * $context->endSection();
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Sections::end() To complete section capturing.
     *
     * @throws \FireHub\View\Rendering\Exception\SectionCaptureException If section capturing cannot be completed.
     *
     * @return void
     */
    public function endSection ():void {

        $this->sections->end();

    }

    /**
     * ### Renders a partial template
     *
     * Renders another template within the current rendering hierarchy.
     *
     * When presentation data is omitted, the partial receives the current presentation data collection.
     *
     * Explicit presentation data is normalized into a separate collection and does not automatically inherit values
     * from the parent template.
     *
     * Partial content is returned as rendered markup without additional escaping.
     *
     * <code>
     * echo $context->partial('partials.header');
     *
     * echo $context->partial('partials.user', [
     *     'name' => 'John',
     *     'age' => 35
     * ]);
     *
     * echo $context->partial(
     *     new Name('partials.footer'),
     *     new Data(['year' => 2026])
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Partials::render() To render the partial template.
     * @uses \FireHub\View\Data::from() To normalize presentation data.
     *
     * @param non-empty-string|\FireHub\View\Template\Name $name <p>
     * Logical name of the partial template.
     * </p>
     * @param null|array<non-empty-string, mixed>|object $data [optional] <p>
     * Presentation data for the partial.
     *
     * A null value inherits the current presentation data. Explicit arrays and objects replace that data.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\PartialRenderingException If partial rendering is unavailable.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If partial rendering fails.
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If an explicit presentation data key is invalid.
     * @throws \FireHub\View\Template\Exception\InvalidTemplateNameException If the template name is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered partial template content.
     */
    public function partial (string|Name $name, array|object|null $data = null):string {

        if ($this->partials === null)
            throw new PartialRenderingException(
                message: 'Partial rendering is not available in the current rendering context.'
            );

        $name = $name instanceof Name ? $name : new Name($name);

        $partial_data = $data === null
            ? $this->data
            : Data::from($data);

        return $this->partials->render($name, $partial_data);

    }

    /**
     * ### Renders a presentation component
     *
     * Renders a reusable component using its own template, presentation data, and content slots.
     *
     * Components do not inherit the current template's presentation data.
     *
     * An existing Component instance is used without modification. When a template name is provided, a new component
     * is initialized using the supplied presentation data and slots.
     *
     * Rendered content is returned without additional escaping.
     *
     * <code>
     * echo $context->component(
     *     'components.card',
     *     ['title' => 'User profile'],
     *     [
     *         'default' => '<p>User information</p>',
     *         'footer' => '<button>Save</button>'
     *     ]
     * );
     *
     * echo $context->component(
     *     new Component(
     *         new Name('components.button'),
     *         slots: ['default' => 'Save']
     *     )
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Rendering\Components::render() To render the presentation component.
     *
     * @param non-empty-string|\FireHub\View\Template\Name|\FireHub\View\Component $component <p>
     * Existing component definition or logical component template name.
     * </p>
     * @param array<non-empty-string, mixed>|object $data [optional] <p>
     * Presentation data used when creating a component from a template name.
     * </p>
     * @param array<array-key, mixed>|\FireHub\View\Component\Slots $slots [optional] <p>
     * Component content slots used when creating a component from a template name.
     * </p>
     *
     * @throws \FireHub\View\Rendering\Exception\ComponentRenderingException If component rendering is unavailable
     * or arguments conflict with an existing component definition.
     * @throws \FireHub\View\Template\Exception\InvalidTemplateNameException If the template name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotNameException If a slot name is invalid.
     * @throws \FireHub\View\Component\Slot\Exception\InvalidSlotContentException If slot content is invalid.
     * @throws \FireHub\View\Data\Exception\InvalidKeyException If a presentation data key is invalid.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If component rendering fails.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return string Rendered component content.
     */
    public function component (string|Name|Component $component, array|object $data = [], array|Slots $slots = []):string {

        if ($this->components === null)
            throw new ComponentRenderingException(
                message: 'Component rendering is not available in the current rendering context.'
            );

        if ($component instanceof Component) {

            if ($data !== [] || $slots !== [])
                throw new ComponentRenderingException(
                    message: 'Presentation data and slots cannot be supplied with an existing component.'
                );

            return $this->components->render($component);

        }

        $name = $component instanceof Name
            ? $component
            : new Name($component);

        return $this->components->render(
            new Component($name, $data, $slots)
        );

    }

    /**
     * ### Gets the current component content slots
     *
     * Returns the slots associated with the current component rendering context.
     *
     * Regular view and layout contexts receive an empty slot collection unless component slots were explicitly
     * supplied when constructing the context.
     *
     * <code>
     * $slots = $context->slots();
     *
     * echo $slots->default();
     *
     * echo $slots->getOr('footer', 'Default footer');
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Component\Slots::__construct() To initialize an empty slot collection when needed.
     *
     * @return \FireHub\View\Component\Slots Current component slots.
     */
    public function slots ():Slots {

        return $this->slots ?? new Slots;

    }

    /**
     * ### Escapes HTML text content
     *
     * <code>
     * $context->html('<strong>FireHub</strong>');
     * // '&lt;strong&gt;FireHub&lt;/strong&gt;'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Foundation\Security\Escaper::html() To escape HTML text content.
     *
     * @param string $value <p>
     * UTF-8 string to escape.
     * </p>
     *
     * @return string Escaped HTML text.
     */
    public function html (string $value):string {

        return Escaper::html($value);

    }

    /**
     * ### Escapes a quoted HTML attribute value
     *
     * This method does not validate URL schemes or escape executable JavaScript and CSS attribute contexts.
     *
     * <code>
     * $context->attribute('FireHub "Framework"');
     * // 'FireHub &quot;Framework&quot;'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Foundation\Security\Escaper::attribute() To escape a quoted HTML attribute value.
     *
     * @param string $value <p>
     * UTF-8 attribute value to escape.
     * </p>
     *
     * @return string Escaped HTML attribute value without surrounding quotes.
     */
    public function attribute (string $value):string {

        return Escaper::attribute($value);

    }

    /**
     * ### Escapes a JavaScript string literal
     *
     * Returns a complete JavaScript-compatible string literal including surrounding double quotes.
     *
     * <code>
     * $context->javascript('<script>');
     * // '"\u003Cscript\u003E"'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Foundation\Security\Escaper::javascript() To escape a JavaScript string literal.
     *
     * @param string $value <p>
     * UTF-8 string to escape.
     * </p>
     *
     * @throws \FireHub\Runtime\Exception\JsonEncodeException If the string cannot be encoded.
     *
     * @return non-empty-string Escaped JavaScript string literal including surrounding quotes.
     */
    public function javascript (string $value):string {

        return Escaper::javascript($value);

    }

    /**
     * ### Escapes an individual URL component
     *
     * Encodes an individual URL component rather than a complete URL.
     *
     * <code>
     * $context->urlComponent('FireHub Project');
     * // 'FireHub%20Project'
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\Foundation\Security\Escaper::urlComponent() To escape an individual URL component.
     *
     * @param string $value <p>
     * URL component to escape.
     * </p>
     *
     * @return string Percent-encoded URL component.
     */
    public function urlComponent (string $value):string {

        return Escaper::urlComponent($value);

    }

}