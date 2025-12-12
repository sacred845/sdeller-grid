<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

final readonly class DateTypePeriod
{
    public function __construct(
        public ?\DateTimeInterface $from,
        public ?\DateTimeInterface $to,
    ) {
    }

    /**
     * @param array<\DateTimeInterface|null> $data
     */
    public static function createFromArray(array $data): self
    {
        return new self(
            from: $data[0] ?? null,
            to: $data[1] ?? null,
        );
    }
}
