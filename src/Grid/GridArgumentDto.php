<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final class GridArgumentDto
{
    /**
     * @param array<string,mixed> $filter
     * @param GridSortDto[]       $sorts
     */
    public function __construct(
        private array $filter,
        private int $limit,
        private int $skip,
        private array $sorts,
    ) {
    }

    public static function makeEmpty(): self
    {
        return new self(
            [],
            0,
            0,
            []
        );
    }

    public static function createFromRequest(ArgumentInterface $argument): self
    {
        $sort = [];
        if (0 !== \count($argument->getSort())) {
            $sort = $argument->getSort();
        }

        return new self(
            $argument->getFilterData(),
            $argument->getLimit(),
            $argument->getSkip(),
            $sort
        );
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function getSkip(): int
    {
        return $this->skip;
    }

    /**
     * @return GridSortDto[]
     */
    public function getSort(): array
    {
        return $this->sorts;
    }

    /**
     * @return array<string,mixed>
     */
    public function getFilter(): array
    {
        return $this->filter;
    }

    public function addToFilter(string $name, mixed $data): void
    {
        $this->filter[$name] = $data;
    }
}
