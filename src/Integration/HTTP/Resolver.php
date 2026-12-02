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

namespace FireHub\View\Integration\HTTP;

use FireHub\View\ {
    Renderer, View
};
use FireHub\Adapter\HTTP\Body\ {
    Factory\Str as StrFactory, Factory as BodyFactory
};
use FireHub\Adapter\HTTP\ {
    ExecutionContext, Response
};
use FireHub\Adapter\HTTP\Response\ {
    Factory\Html as HtmlFactory, Factory as ResponseFactory
};
use FireHub\Adapter\HTTP\Response\Resolver as ResponseResolver;
use FireHub\Adapter\HTTP\Response\Resolver\Exception\UnsupportedResultException;
use FireHub\Runtime;

/**
 * ### HTTP response resolver for views
 *
 * Resolves view instances into HTTP responses by rendering their templates and delegating HTTP body and
 * response creation to configurable factories.
 *
 * The resolver is independent of the concrete HTTP body storage representation and response media type.
 *
 * By default, rendered content is returned as an HTML response backed by a string-based HTTP body.
 *
 * The configured response factory must be compatible with the content produced by the renderer.
 *
 * This resolver does not perform content negotiation or automatic content format conversion.
 *
 * <code>
 * $resolver = new Resolver($renderer);
 *
 * $resolver = new Resolver(
 *     renderer: $renderer,
 *     body_factory: new \FireHub\Adapter\HTTP\Body\Factory\Stream,
 *     response_factory: new \FireHub\Adapter\HTTP\Response\Factory\Text
 * );
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Resolver implements ResponseResolver {

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Renderer $renderer <p>
     * Renderer responsible for rendering views.
     * </p>
     * @param \FireHub\Adapter\HTTP\Body\Factory $body_factory [optional] <p>
     * Factory responsible for creating HTTP bodies from rendered content.
     *
     * Defaults to a string-based HTTP body factory.
     * </p>
     * @param \FireHub\Adapter\HTTP\Response\Factory $response_factory [optional] <p>
     * Factory responsible for creating HTTP responses from prepared HTTP bodies.
     *
     * Defaults to an HTML HTTP response factory.
     * </p>
     *
     * @return void
     */
    public function __construct (
        private Renderer $renderer,
        private BodyFactory $body_factory = new StrFactory,
        private ResponseFactory $response_factory = new HtmlFactory
    ) {}

    /**
     * {@inheritDoc}
     *
     * <code>
     * $resolver->supports($view); // true
     * $resolver->supports('Hello FireHub!'); // false
     * $resolver->supports(null); // false
     * </code>
     *
     * @since 1.0.0
     *
     * @phpstan-assert-if-true \FireHub\View\View $result
     */
    public function supports (mixed $result):bool {

        return $result instanceof View;

    }

    /**
     * {@inheritDoc}
     *
     * <code>
     * $view = new View(
     *     new \FireHub\View\Template\Name('hello'),
     *     ['name' => 'FireHub']
     * );
     *
     * $response = $resolver->resolve($view, $context);
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Integration\HTTP\Resolver::supports() To validate the supplied result.
     * @uses \FireHub\View\Renderer::render() To render the supplied view.
     * @uses \FireHub\Adapter\HTTP\Body\Factory::create() To create the HTTP body.
     * @uses \FireHub\Adapter\HTTP\Response\Factory::create() To create the HTTP response.
     * @uses \FireHub\Runtime\Data::getDebugType() To provide debug information in case of unsupported result.
     *
     * @throws \FireHub\Adapter\HTTP\Response\Resolver\Exception\UnsupportedResultException
     * If the supplied result is not a view.
     * @throws \FireHub\View\Rendering\Exception\CircularLayoutException If a circular dependency is detected.
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If the template cannot be resolved.
     * @throws \FireHub\View\Template\Exception\UnsupportedTemplateException If no compatible engine exists.
     * @throws \FireHub\View\Template\Exception\TemplateRenderingException If template rendering fails.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     */
    public function resolve (mixed $result, ExecutionContext $context):Response {

        if (!$this->supports($result))
            throw new UnsupportedResultException(
                context: [
                    'type' => Runtime\Data::getDebugType($result)
                ]
            );

        $content = $this->renderer->render($result);

        $body = $this->body_factory->create($content);

        return $this->response_factory->create($body);

    }

}