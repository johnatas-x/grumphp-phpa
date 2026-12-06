<?php

declare(strict_types=1);

namespace GrumphpPhpa;

use GrumPHP\Extension\ExtensionInterface;

/**
 * Registers the phpa task in GrumPHP.
 */
class ExtensionLoader implements ExtensionInterface
{
    /**
     * @return iterable<string>
     */
    public function imports(): iterable
    {
        yield __DIR__ . '/../Services.yaml';
    }
}
