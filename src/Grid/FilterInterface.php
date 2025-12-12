<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface FilterInterface
{
    public function getParameter(string $name): ?FilterParameterInterface;

    /**
     * @return array<string,FilterParameterInterface>
     */
    public function getParameters(): array;

    public function isEmpty(): bool;

    public function hasParameter(string $name): bool;
}
