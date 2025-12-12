<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final class Paginator implements PaginatorInterface
{
    private int $total = 0;

    private ?string $lang = null;

    /**
     * @param GridSortDto[] $sorts
     */
    public function __construct(
        private int $limit = 0,
        private int $skip = 0,
        private array $sorts = [],
    ) {
    }

    public static function makeFromGridRequest(ArgumentInterface $dto): self
    {
        return new self($dto->getLimit(), $dto->getSkip());
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function setTotal(int $total): void
    {
        $this->total = $total;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function getSkip(): int
    {
        return $this->skip;
    }

    public function isEmpty(): bool
    {
        return (0 === $this->limit) && (0 === $this->skip);
    }

    public function isUseSort(): bool
    {
        return 0 !== \count($this->sorts);
    }

    /**
     * @return GridSortDto[]
     */
    public function getSort(): array
    {
        return $this->sorts;
    }

    public function getLang(): ?string
    {
        return $this->lang;
    }

    public function setLang(?string $lang): void
    {
        $this->lang = $lang;
    }

    public function isNext(): bool
    {
        return $this->total > $this->limit;
    }
}
