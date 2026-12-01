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

use FireHub\View\Template\Exception\TemplateNotFoundException;
use FireHub\Runtime;

/**
 * ### Template resolver
 *
 * Resolves logical template names across multiple template locators.
 *
 * Locators are evaluated in their registration order. The first locator containing the requested template determines
 * the resolved source.
 *
 * A resolver does not execute templates or render their contents.
 *
 * <code>
 * $resolver = new Resolver(
 *     $application_locator,
 *     $framework_locator
 * );
 *
 * $source = $resolver->resolve(new Name('errors.404'));
 * </code>
 *
 * @since 1.0.0
 */
final readonly class Resolver {

    /**
     * ### Template locators
     * @since 1.0.0
     *
     * @var non-empty-list<\FireHub\View\Template\Locator>
     */
    private array $locators;

    /**
     * ### Constructor
     * @since 1.0.0
     *
     * @param \FireHub\View\Template\Locator $locator <p>
     * Primary template locator.
     * </p>
     * @param \FireHub\View\Template\Locator ...$locators <p>
     * Additional template locators, evaluated in the provided order.
     * </p>
     *
     * @return void
     */
    public function __construct (Locator $locator, Locator ...$locators) {

        /** @var non-empty-list<\FireHub\View\Template\Locator> $locators */
        $locators = Runtime\Arr\Access::values([$locator, ...$locators]);

        $this->locators = $locators;

    }

    /**
     * ### Determines whether a template can be resolved
     *
     * Searches the registered locators without throwing an exception when the template is not found.
     *
     * <code>
     * if ($resolver->has(new Name('users.show'))) {
     *
     *     // Template is available.
     *
     * }
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Locator::locate() To locate the template.
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical name of the template.
     * </p>
     *
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return bool True if a matching template exists, false otherwise.
     */
    public function has (Name $name):bool {

        foreach ($this->locators as $locator)
            if ($locator->locate($name) !== null)
                return true;

        return false;

    }

    /**
     * ### Resolves a template
     *
     * Searches the registered locators in order and returns the first matching template source.
     *
     * <code>
     * $source = $resolver->resolve(
     *     new Name('users.profile.show')
     * );
     * </code>
     *
     * @since 1.0.0
     *
     * @uses \FireHub\View\Template\Locator::locate() To locate the template.
     *
     * @param \FireHub\View\Template\Name $name <p>
     * Logical name of the template to resolve.
     * </p>
     *
     * @throws \FireHub\View\Template\Exception\TemplateNotFoundException If no registered locator contains the
     * requested template.
     * @throws \FireHub\Foundation\IO\Storage\Exception\InvalidPathException If the storage path is invalid.
     * @throws \FireHub\Core\Exception\FireHubException If the condition is not met.
     * @throws \FireHub\Core\Type\Exception\ValueObjectException If the exception is not a FireHubException.
     *
     * @return \FireHub\View\Template\Source Resolved template source.
     */
    public function resolve (Name $name):Source {

        foreach ($this->locators as $locator) {

            $source = $locator->locate($name);

            if ($source !== null)
                return $source;

        }

        throw new TemplateNotFoundException;

    }

}