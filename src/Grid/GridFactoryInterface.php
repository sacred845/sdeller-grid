<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface GridFactoryInterface
{
    /**
     * @param class-string<GridAbstract> $class
     */
    public function make(string $class, GridArgumentDto $dto): GridAbstract;
}
