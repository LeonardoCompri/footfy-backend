<?php

namespace App\Repositories\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

trait BuildsListings
{
    protected function searchByName(Builder $query, array $filters): Builder
    {
        return $query->when(filled($filters['search'] ?? null), function (Builder $q) use ($filters) {
            $this->whereContains($q, $q->qualifyColumn('name'), $filters['search']);
        });
    }

    protected function whereContains(Builder $query, string $column, string $term, string $boolean = 'and'): Builder
    {
        $column = $query->getQuery()->getGrammar()->wrap($column);
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';

        return $query->whereRaw("{$column} like ? escape '!'", [$pattern], $boolean);
    }

    protected function sortListing(
        Builder $query,
        array $filters,
        bool $paginate,
        string $defaultSort = 'id',
        string $defaultOrder = 'asc',
    ): Builder {
        $sort = $filters['sort'] ?? null;
        $order = $filters['order'] ?? null;

        if (! $paginate && $sort === null && $order === null) {
            return $query;
        }

        $order ??= $sort === null ? $defaultOrder : 'asc';
        $sort ??= $defaultSort;
        $query->orderBy($query->qualifyColumn($sort), $order);

        if ($sort !== 'id') {
            $query->orderBy($query->qualifyColumn('id'));
        }

        return $query;
    }

    protected function getOrPaginate(Builder $query, array $filters, bool $paginate): Collection|LengthAwarePaginator
    {
        if (! $paginate) {
            return $query->get();
        }

        return $query->paginate(
            perPage: (int) ($filters['per_page'] ?? config('footfy.pagination.per_page')),
            page: (int) ($filters['page'] ?? 1),
        );
    }
}
