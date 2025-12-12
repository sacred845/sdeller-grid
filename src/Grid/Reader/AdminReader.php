<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid\Reader;

use sdeller\GridBundle\Grid\FilterInterface;
use sdeller\GridBundle\Grid\Paginator;
use sdeller\GridBundle\Grid\PaginatorInterface;
use sdeller\GridBundle\Grid\ReaderInterface;

class AdminReader implements ReaderInterface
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
        return $this->repository->getCountItemsForGrid($filter);
    }

    public function isNext(FilterInterface $filter, PaginatorInterface $paginator): bool
    {
        $nextPaginator = new Paginator(
            limit: $paginator->getLimit(),
            skip: $paginator->getSkip() + $paginator->getLimit(),
            sorts: $paginator->getSort()
        );

        return 0 !== \count($this->repository->getItemsForGrid($filter, $nextPaginator));
    }
}
