<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final class Filter implements FilterInterface
{
    /**
     * @var array<string, FilterParameterInterface>
     */
    private array $parameters = [];

    /**
     * @param FilterParameterInterface[] $parameters
     */
    public function __construct(array $parameters)
    {
        foreach ($parameters as $item) {
            $this->parameters[$item->getName()] = $item;
        }
    }

    public function getParameter(string $name): ?FilterParameterInterface
    {
        return $this->parameters[$name] ?? null;
    }

    /**
     * {@inheritDoc array<string,FilterParameterInterface>}.
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function isEmpty(): bool
    {
        return 0 === \count($this->parameters);
    }

    public function hasParameter(string $name): bool
    {
        return \array_key_exists($name, $this->parameters);
    }
}
