<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

use Doctrine\Common\Collections\ArrayCollection;

interface GridInterface
{
    public function fetch(): void;

    /**
     * @return ArrayCollection<int, mixed>
     */
    public function getResult(): ArrayCollection;

    public function getPaginator(): PaginatorInterface;

    public function getFilter(): FilterInterface;

    public function setReader(ReaderInterface $reader): void;
}
