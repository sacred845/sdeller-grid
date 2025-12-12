<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

interface ReaderInterface
{
    /**
     * @return mixed[]|null
     */
    public function getData(FilterInterface $filter, PaginatorInterface $paginator): ?array;

    public function getTotal(FilterInterface $filter): int;

    public function isNext(FilterInterface $filter, PaginatorInterface $paginator): bool;
}
