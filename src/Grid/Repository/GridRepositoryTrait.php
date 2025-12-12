<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid\Repository;

use sdeller\GridBundle\Grid\Accuracy;
use sdeller\GridBundle\Grid\DateTypePeriod;
use sdeller\GridBundle\Grid\FilterInterface;
use sdeller\GridBundle\Grid\GridSortDto;
use sdeller\GridBundle\Grid\GridSortType;
use sdeller\GridBundle\Grid\PaginatorInterface;
use Doctrine\ORM\Query\Expr;
use Doctrine\ORM\QueryBuilder;

trait GridRepositoryTrait
{
    public function getCountItemsForGrid(FilterInterface $filter): int
    {
        $qb = $this->createQueryBuilder('t');
        $qb->select('count(t)');

        if (!$filter->isEmpty()) {
            $this->applyFilter($qb, $filter);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function getCountItemsForGridOnPage(FilterInterface $filter, PaginatorInterface $paginator): int
    {
        $data = $this->getItemsForGrid($filter, $paginator);
        if (null === $data) {
            return 0;
        }

        return \count($data);
    }

    public function getItemsForGrid(FilterInterface $filter, PaginatorInterface $paginator): mixed
    {
        $qb = $this->createQueryBuilder('t');

        $this->joinTable($qb, $filter, $paginator);

        if (!$paginator->isEmpty()) {
            $this->applyPaginator($qb, $paginator);
        }

        if ($paginator->isUseSort()) {
            $this->applySort($qb, $paginator);
        }

        if (!$filter->isEmpty()) {
            $this->applyFilter($qb, $filter);
        }

        $this->excludeDeleted($qb);

        $this->selectFields($qb);

        return $qb->getQuery()->getResult();
    }

    protected function selectFields(QueryBuilder $qb): void
    {
    }

    protected function applyPaginator(QueryBuilder $qb, PaginatorInterface $paginator): void
    {
        $qb->setMaxResults($paginator->getLimit())
            ->setFirstResult($paginator->getSkip());
    }

    protected function applySort(QueryBuilder $qb, PaginatorInterface $paginator): void
    {
        /** @var GridSortDto $sort */
        foreach ($paginator->getSort() as $sort) {
            $sortType = ($sort->isreverse) ? 'DESC' : 'ASC';
            if (GridSortType::Translate === $sort->type) {
                $sortField = \sprintf('tr.%s', $sort->field);
            } else {
                $sortField = \sprintf('t.%s', $sort->field);
            }
            $qb->addOrderBy($sortField, $sortType);
        }
    }

    protected function applyFilter(QueryBuilder $qb, FilterInterface $filter): void
    {
        foreach ($filter->getParameters() as $name => $parameter) {
            $value = $parameter->getValue();

            if ((null === $value) && $parameter->isUseDefault()) {
                $value = $parameter->getDefaultValue();
            }

            if (null === $value) {
                continue;
            }

            $typeMethod = \ucwords($parameter->getTypeValue()->value);
            $method = $name.$typeMethod;
            $fieldName = \sprintf('t.%s', $name);

            if (!method_exists($this, $method)) {
                $method = 'default'.$typeMethod;
            }

            $this->$method($qb, $fieldName, $value);
        }

        $this->applyCustomFilter($qb, $filter);
    }

    protected function joinTable(QueryBuilder $qb, FilterInterface $filter, PaginatorInterface $paginator): void
    {
    }

    protected function excludeDeleted(QueryBuilder $qb): void
    {
    }

    protected function applyCustomFilter(QueryBuilder $qb, FilterInterface $filter): void
    {
    }

    protected function defaultString(QueryBuilder $qb, string $field, string $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $qb->andWhere(\sprintf('lower(%s) = :%s', $field, $fieldKey))
            ->setParameter($fieldKey, \mb_strtolower($value, 'UTF-8'));
    }

    protected function nameTrString(QueryBuilder $qb, string $field, string $value): void
    {
        $value = \str_replace(['_', '%'], ['\_', '\%'], $value);
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $qb->andWhere(\sprintf('lower(tr.name) LIKE :%s', $fieldKey))
            ->setParameter($fieldKey, \mb_strtolower($value, 'UTF-8').'%');
    }

    protected function defaultInt(QueryBuilder $qb, string $field, int $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $qb->andWhere(\sprintf('%s = :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultBool(QueryBuilder $qb, string $field, bool $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $qb->andWhere(\sprintf('%s = :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    /**
     * @param bool[] $value
     */
    protected function defaultBoolArray(QueryBuilder $qb, string $field, array $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $parameters = array_map(static fn ($item): string => ($item) ? 't' : 'f', $value);

        $qb->andWhere(\sprintf('%s IN (:%s)', $field, $fieldKey))
            ->setParameter($fieldKey, $parameters);
    }

    protected function defaultDateTimeFrom(QueryBuilder $qb, string $field, \DateTimeInterface $value): void
    {
        $prefix = '_from';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s >= :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultDateTimeTo(QueryBuilder $qb, string $field, \DateTimeInterface $value): void
    {
        $prefix = '_to';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s <= :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultDateTimeNotFrom(QueryBuilder $qb, string $field, \DateTimeInterface $value): void
    {
        $prefix = '_not_from';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s < :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultDateTimeNotTo(QueryBuilder $qb, string $field, \DateTimeInterface $value): void
    {
        $prefix = '_not_to';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s > :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultFromInt(QueryBuilder $qb, string $field, int $value): void
    {
        $prefix = '_from';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s >= :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultToInt(QueryBuilder $qb, string $field, int $value): void
    {
        $prefix = '_to';
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        if (\str_contains($field, $prefix)) {
            $field = \substr($field, 0, (int) \strpos($field, $prefix));
        }
        $qb->andWhere(\sprintf('%s <= :%s', $field, $fieldKey))
            ->setParameter($fieldKey, $value);
    }

    protected function defaultExistField(QueryBuilder $qb, string $field, mixed $value): void
    {
        $field = \str_replace('exist_', '', $field);
        $qb->andWhere(\sprintf('%s IS NOT NULL', $field));
    }

    protected function defaultNotExistField(QueryBuilder $qb, string $field, mixed $value): void
    {
        $field = \str_replace('not_exist_', '', $field);
        $qb->andWhere(\sprintf('%s IS NULL', $field));
    }

    /**
     * @param string[] $value
     */
    protected function defaultStringArray(QueryBuilder $qb, string $field, array $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $parameters = array_map(static fn (string $item): string => \mb_strtolower($item, 'UTF-8'), $value);

        $qb->andWhere(\sprintf('lower(%s) IN (:%s)', $field, $fieldKey))
            ->setParameter($fieldKey, $parameters);
    }

    /**
     * @param int[] $value
     */
    protected function defaultIntArray(QueryBuilder $qb, string $field, array $value): void
    {
        $fieldKey = $this->convertToKey($field);
        $parameters = array_map(static fn ($item): int => (int) $item, $value);

        $qb->andWhere(\sprintf('%s IN (:%s)', $field, $fieldKey))
            ->setParameter($fieldKey, $parameters);
    }

    /**
     * @param int[] $value
     */
    protected function defaultNotIntArray(QueryBuilder $qb, string $field, array $value): void
    {
        $fieldKey = $this->convertToKey($field);
        $parameters = array_map(static fn ($item): int => (int) $item, $value);

        $qb->andWhere(\sprintf('%s NOT IN (:%s)', $field, $fieldKey))
            ->setParameter($fieldKey, $parameters);
    }

    protected function convertToKey(string $key): string
    {
        return \sprintf('val_%s', \str_replace(['.', '(', ')'], '_', $key));
    }

    /**
     * @param int[] $value
     */
    protected function defaultPrefixNotIntArray(QueryBuilder $qb, string $field, array $value): void
    {
        $fieldKey = \sprintf('val_%s', \str_replace('.', '_', $field));
        $parameters = array_map(static fn ($item): int => (int) $item, $value);

        $field = \str_replace('_not', '', $field);

        $qb->andWhere(\sprintf('%s NOT IN (:%s)', $field, $fieldKey))
            ->setParameter($fieldKey, $parameters);
    }

    protected function defaultDateTimePeriod(QueryBuilder $qb, string $field, DateTypePeriod $value): void
    {
        if (null !== $value->from) {
            $fieldKeyFrom = \sprintf('val_%s_from', \str_replace('.', '_', $field));
            $qb->andWhere(\sprintf('%s >= :%s', $field, $fieldKeyFrom))
                ->setParameter($fieldKeyFrom, $value->from);
        }

        if (null !== $value->to) {
            $fieldKeyTo = \sprintf('val_%s_to', \str_replace('.', '_', $field));
            $qb->andWhere(\sprintf('%s <= :%s', $field, $fieldKeyTo))
                ->setParameter($fieldKeyTo, $value->to);
        }
    }

    /**
     * @param string[] $value
     */
    protected function applyAccuracyArray(
        QueryBuilder $qb,
        string $field,
        array $value,
        Accuracy $accuracy,
        ?QueryBuilder $qbParameter = null,
    ): void {
        if (null === $qbParameter) {
            $qbParameter = $qb;
        }

        $parameters = array_map(
            static fn (string $item): string => \mb_strtolower(\str_replace(['_', '%'], ['\_', '\%'], $item), 'UTF-8'),
            $value
        );
        $fieldKey = \sprintf('val_%s_%s', \str_replace('.', '_', $field), $accuracy->value);

        switch ($accuracy) {
            case Accuracy::Exact:
                $qb->andWhere(\sprintf('lower(%s) IN (:%s)', $field, $fieldKey));
                $qbParameter->setParameter($fieldKey, $parameters);
                break;
            case Accuracy::StartsWith:
                $where = [];
                foreach ($parameters as $key => $item) {
                    $where[] = \sprintf('lower(%s) LIKE :%s_%d', $field, $fieldKey, $key);
                    $qbParameter->setParameter(\sprintf('%s_%d', $fieldKey, $key), $item.'%');
                }
                $qb->andWhere('('.\implode(') OR (', $where).')');
                break;
            case Accuracy::Includes:
                $where = [];
                foreach ($parameters as $key => $item) {
                    $where[] = \sprintf('lower(%s) LIKE :%s_%d', $field, $fieldKey, $key);
                    $qbParameter->setParameter(\sprintf('%s_%d', $fieldKey, $key), '%'.$item.'%');
                }
                $qb->andWhere('('.\implode(') OR (', $where).')');
                break;
        }
    }

    /**
     * @param string[] $value
     */
    protected function applyNotAccuracyArray(
        QueryBuilder $qb,
        string $field,
        array $value,
        Accuracy $accuracy,
        ?QueryBuilder $qbParameter = null,
    ): void {
        if (null === $qbParameter) {
            $qbParameter = $qb;
        }

        $parameters = array_map(
            static fn (string $item): string => \mb_strtolower(\str_replace(['_', '%'], ['\_', '\%'], $item), 'UTF-8'),
            $value
        );
        $fieldKey = \sprintf('val_not_%s_%s', \str_replace('.', '_', $field), $accuracy->value);

        switch ($accuracy) {
            case Accuracy::Exact:
                $qb->andWhere(\sprintf('lower(%s) NOT IN (:%s)', $field, $fieldKey));
                $qbParameter->setParameter($fieldKey, $parameters);
                break;
            case Accuracy::StartsWith:
                $where = [];
                foreach ($parameters as $key => $item) {
                    $where[] = \sprintf('lower(%s) NOT LIKE :%s_%d', $field, $fieldKey, $key);
                    $qbParameter->setParameter(\sprintf('%s_%d', $fieldKey, $key), $item.'%');
                }
                $qb->andWhere('('.\implode(') AND (', $where).')');
                break;
            case Accuracy::Includes:
                $where = [];
                foreach ($parameters as $key => $item) {
                    $where[] = \sprintf('lower(%s) NOT LIKE :%s_%d', $field, $fieldKey, $key);
                    $qbParameter->setParameter(\sprintf('%s_%d', $fieldKey, $key), '%'.$item.'%');
                }
                $qb->andWhere('('.\implode(') AND (', $where).')');
                break;
        }
    }

    protected function applyAccuracy(QueryBuilder $qb, string $field, string $value, Accuracy $accuracy): void
    {
        $value = str_replace(['_', '%'], ['\_', '\%'], $value);
        $fieldKey = \sprintf('val_%s_%s', \str_replace('.', '_', $field), $accuracy->value);

        switch ($accuracy) {
            case Accuracy::Exact:
                $qb->andWhere(\sprintf('lower(%s) = :%s', $field, $fieldKey))
                    ->setParameter($fieldKey, mb_strtolower($value, 'UTF-8'));
                break;
            case Accuracy::StartsWith:
                $qb->andWhere(\sprintf('lower(%s) like :%s', $field, $fieldKey))
                    ->setParameter($fieldKey, mb_strtolower($value, 'UTF-8').'%');
                break;
            case Accuracy::Includes:
                $qb->andWhere(\sprintf('lower(%s) like :%s', $field, $fieldKey))
                    ->setParameter($fieldKey, '%'.mb_strtolower($value, 'UTF-8').'%');
                break;
        }
    }
}
