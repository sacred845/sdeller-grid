<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final class FilterParameter implements FilterParameterInterface
{
    public function __construct(
        private string $name,
        private FilterParameterType $type,
        private mixed $value,
        private mixed $defaultValue = null,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isUseDefault(): bool
    {
        return !\is_null($this->defaultValue);
    }

    public function getDefaultValue(): mixed
    {
        return $this->defaultValue;
    }

    public function getTypeValue(): FilterParameterType
    {
        return $this->type;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
