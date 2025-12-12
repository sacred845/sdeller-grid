<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface ArgumentInterface
{
    public function getSkip(): int;

    public function getLimit(): int;

    /**
     * @return GridSortDto[]
     */
    public function getSort(): array;

    /**
     * @return array<string,mixed>
     */
    public function getFilterData(): array;
}
