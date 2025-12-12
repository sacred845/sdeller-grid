<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

use Doctrine\Common\Collections\ArrayCollection;

abstract class GridAbstract implements GridInterface
{
    protected ReaderInterface $reader;
    protected FilterInterface $filter;

    protected PaginatorInterface $paginator;

    /**
     * @var ArrayCollection<int, mixed>
     */
    protected ArrayCollection $result;

    public function __construct(GridArgumentDto $dto)
    {
        $this->makePaginator($dto);
        $this->makeFilter($dto);
    }

    abstract public function fetch(): void;

    /**
     * @return FilterParameter[]
     */
    abstract protected function loadFilterParameters(GridArgumentDto $dto): array;

    public function setReader(ReaderInterface $reader): void
    {
        $this->reader = $reader;
    }

    /**
     * @return ArrayCollection<int, mixed>
     */
    public function getResult(): ArrayCollection
    {
        return $this->result;
    }

    public function getPaginator(): PaginatorInterface
    {
        return $this->paginator;
    }

    public function getFilter(): FilterInterface
    {
        return $this->filter;
    }

    protected function makePaginator(GridArgumentDto $dto): void
    {
        $this->paginator = new Paginator(
            $dto->getLimit(),
            $dto->getSkip()
        );
    }

    final protected function makeFilter(GridArgumentDto $dto): void
    {
        $parameters = $this->loadFilterParameters($dto);
        $this->filter = new Filter($parameters);
    }
}
