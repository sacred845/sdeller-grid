<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid\Reader;

use sdeller\GridBundle\Grid\FilterInterface;
use sdeller\GridBundle\Grid\PaginatorInterface;
use sdeller\GridBundle\Grid\ReaderInterface;

class SimpleReader implements ReaderInterface
{
    private AdminRepositoryInterface $repository;

    public function setRepository(AdminRepositoryInterface $repository): self
    {
        $this->repository = $repository;

        return $this;
    }

    public function getData(FilterInterface $filter, PaginatorInterface $paginator): ?array
    {
        return $this->repository->getItemsForGrid($filter, $paginator);
    }

    public function getTotal(FilterInterface $filter): int
    {
        return 0;
    }

    public function isNext(FilterInterface $filter, PaginatorInterface $paginator): bool
    {
        return false;
    }
}
