<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final readonly class GridSortDto
{
    public function __construct(
        public string $field,
        public bool $isreverse,
        public GridSortType $type,
    ) {
    }
}
