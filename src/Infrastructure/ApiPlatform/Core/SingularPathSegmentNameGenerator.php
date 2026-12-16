<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiPlatform\Core;

use ApiPlatform\Metadata\Operation\PathSegmentNameGeneratorInterface;
use Doctrine\Inflector\Inflector;
use Doctrine\Inflector\InflectorFactory;

final class SingularPathSegmentNameGenerator implements PathSegmentNameGeneratorInterface
{
    private readonly Inflector $inflector;

    public function __construct()
    {
        $this->inflector = InflectorFactory::create()->build();
    }

    public function getSegmentName(string $name, bool $collection = true): string
    {
        return $this->inflector->tableize($name);
    }
}
