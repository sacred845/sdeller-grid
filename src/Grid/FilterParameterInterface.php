<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface FilterParameterInterface
{
    public function getName(): string;

    public function isUseDefault(): bool;

    public function getDefaultValue(): mixed;

    public function getTypeValue(): FilterParameterType;

    public function getValue(): mixed;
}
