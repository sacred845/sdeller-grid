<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid\Reader;

use sdeller\GridBundle\Grid\FilterInterface;
use sdeller\GridBundle\Grid\PaginatorInterface;

interface AdminRepositoryInterface
{
    public function getCountItemsForGrid(FilterInterface $filter): int;

    public function getItemsForGrid(FilterInterface $filter, PaginatorInterface $paginator): mixed;

    public function getCountItemsForGridOnPage(FilterInterface $filter, PaginatorInterface $paginator): int;
}
