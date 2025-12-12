<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface PaginatorInterface
{
    public function getTotal(): int;

    public function setTotal(int $total): void;

    public function getLimit(): int;

    public function getSkip(): int;

    /**
     * @return GridSortDto[]
     */
    public function getSort(): array;

    public function isEmpty(): bool;

    public function isUseSort(): bool;

    public function getLang(): ?string;

    public function isNext(): bool;
}
