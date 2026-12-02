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

use FireHub\View\RenderingContext;
use FireHub\View\Template\ {
    Engine, Source
};
use FireHub\View\Template\Exception\ {
    TemplateRenderingException, UnsupportedTemplateException
};
use FireHub\Runtime;
use Throwable;

/**
 * ### Native PHP template engine
 *
 * Renders trusted PHP templates using native PHP execution and output buffering.
 *
 * Supports template sources that provide PHP stream-compatible locations and use the PHP file extension.
 *
 * Templates are executed within an isolated function scope without access to the template engine instance.
 *
 * This engine does not provide a security sandbox and must only execute trusted template sources.
 * @since 1.0.0
 */
final readonly class Native implements Engine {

    /**
     * {@inheritDoc}
     *
     * <code>
     * $engine = new Native();
     *
     * $engine->supports($source);
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Source::isStreamUrlAware() To determine whether the template source provides a
     * stream-compatible location.
     * @uses \FireHub\View\Template\Source::path() To retrieve the template path.
     */
    public function supports (Source $source):bool {

        return $source->isStreamUrlAware()
            && Runtime\Str\SB\Search::endsWith('.php', $source->path()->value());

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $engine = new Native();
     *
     * $content = $engine->render(
     *     $source,
     *     ['title' => 'Welcome to FireHub']
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @uses self::supports() To determine whether the template source is supported.
     * @uses self::execute() To execute the native PHP template.
     * @uses \FireHub\Runtime\Output\Buffer::level() To retrieve the current output buffering level.
     * @uses \FireHub\Runtime\Output\Buffer::start() To start output buffering.
     * @uses \FireHub\Runtime\Output\Buffer::getClean() To retrieve the rendered template contents.
     * @uses \FireHub\Runtime\Output\Buffer::endClean() To remove remaining output buffers.
     * @uses \FireHub\View\Template\Source::streamUrl() To retrieve the native template location.
     * @uses \FireHub\View\Template\Source::name() To retrieve the logical template name.
     *
     * @throws \FireHub\View\Template\Exception\UnsupportedTemplateException If the template source is not supported.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If the template fails to render.
     */
    public function render (Source $source, RenderingContext $context):string {

        if (!$this->supports($source))
            throw new UnsupportedTemplateException(
                context: [
                    'template' => $source->name()->value()
                ]
            );

        $level = Runtime\Output\Buffer::level();

        try {

            $url = $source->streamUrl();

            if (!Runtime\Output\Buffer::start())
                throw new TemplateRenderingException(
                    'Unable to start template output buffering.'
                );

            self::execute($url, $context);

            if (Runtime\Output\Buffer::level() !== $level + 1)
                throw new TemplateRenderingException(
                    message: 'Unexpected template output buffer state'
                );

            $content = Runtime\Output\Buffer::getClean();

            if ($content === false)
                throw new TemplateRenderingException(
                    'Unable to retrieve rendered template contents'
                );

            return $content;

        } catch (Throwable $exception) {

            throw new TemplateRenderingException(
                context: [
                    'template' => $source->name()->value()
                ],
                previous: $exception
            );

        } finally {

            while (Runtime\Output\Buffer::level() > $level)
                if (!Runtime\Output\Buffer::endClean())
                    break;

        }

    }

    /**
     * ### Executes a native PHP template
     *
     * Executes a trusted PHP template within a static function scope. Presentation data is exposed through the data
     * variable.
     * @since 1.0.0
     *
     * @uses \FireHub\View\RenderingContext::data() To expose presentation data to the template.
     *
     * @param non-empty-string $url <p>
     * Stream-compatible template location.
     * </p>
     * @param \FireHub\View\RenderingContext $context <p>
     * Current template rendering context.
     * </p>
     *
     * @return void
     */
    private static function execute (string $url, RenderingContext $context):void {

        $data = $context->data();

        require $url;

    }

}