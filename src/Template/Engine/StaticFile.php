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

namespace FireHub\View\Template\Engine;

use FireHub\View\Data;
use FireHub\View\Template\ {
    Engine, Source
};
use FireHub\View\Template\Exception\ {
    TemplateRenderingException, UnsupportedTemplateException
};
use FireHub\Runtime;
use Throwable;

/**
 * ### Static file template engine
 *
 * Renders static HTML template files by retrieving their contents directly from the underlying storage source.
 *
 * Unlike executable template engines, this engine does not execute PHP code, interpolate presentation data,
 * or perform any additional template processing.
 *
 * This engine does not require the underlying storage driver to expose a stream-compatible URL.
 * @since 1.0.0
 */
final readonly class StaticFile implements Engine {

    /**
     * ### Determines whether the template source is supported
     *
     * Supports static template sources with an .html or .htm file extension.
     *
     * <code>
     * $engine = new StaticFile();
     * $engine->supports($source);
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Source::path() To retrieve the template path.
     * @uses \FireHub\Runtime\Str\SB\Search::endsWith() To inspect the template file extension.
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Template source to inspect.
     * </p>
     *
     * @return bool True if the template source is supported, false otherwise.
     */
    public function supports (Source $source):bool {

        $path = $source->path()->value();

        return Runtime\Str\SB\Search::endsWith('.html', $path)
            || Runtime\Str\SB\Search::endsWith('.htm', $path);

    }

    /**
     * ### Renders a static template source
     *
     * Retrieves the template contents directly from the underlying storage source without executing code
     * or modifying the retrieved contents.
     *
     * Presentation data is accepted for compatibility with the template engine contract but is not used.
     *
     * <code>
     * $engine = new StaticFile();
     * $content = $engine->render($source, new Data());
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::supports() To determine whether the template source is supported.
     * @uses \FireHub\View\Template\Source::contents() To retrieve the template contents.
     * @uses \FireHub\View\Template\Source::name() To identify the template in exception context.
     *
     * @param \FireHub\View\Template\Source $source <p>
     * Template source to render.
     * </p>
     * @param \FireHub\View\Data<mixed> $data <p>
     * Presentation data associated with the template.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\UnsupportedTemplateException If the source is not supported.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If the template cannot be rendered.
     *
     * @return string Rendered template contents.
     */
    public function render (Source $source, Data $data):string {

        if (!$this->supports($source))
            throw new UnsupportedTemplateException(context: ['template' => $source->name()->value()]);

        try {

            return $source->contents();

        } catch (Throwable $exception) {

            throw new TemplateRenderingException(
                context: [
                    'template' => $source->name()->value()
                ],
                previous: $exception
            );

        }

    }

}