<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final class GridFactory implements GridFactoryInterface
{
    /**
     * @param class-string<GridAbstract> $class
     */
    public function make(string $class, GridArgumentDto $dto): GridAbstract
    {
        return new $class($dto);
    }
}
