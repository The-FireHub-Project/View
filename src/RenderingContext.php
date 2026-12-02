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

use FireHub\Foundation\Security\Escaper;
use FireHub\View\Template\Name;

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
 * $context = new RenderingContext(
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
final readonly class RenderingContext {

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
     *
     * @return void
     */
    public function __construct (
        private Name $template,
        private Data $data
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