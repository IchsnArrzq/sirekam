<?php

namespace App\Repositories;

use App\DTOs\ListQueryData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Akses data Eloquent yang dipakai bersama oleh semua modul.
 *
 * @template TModel of Model
 */
abstract class BaseRepository
{
    /**
     * Kolom pencarian. Mendukung kolom relasi, contoh "patient.name".
     *
     * @var list<string>
     */
    protected array $searchable = [];

    /**
     * Whitelist kolom yang boleh dipakai untuk sorting dari UI.
     *
     * @var list<string>
     */
    protected array $sortable = [];

    /**
     * Relasi yang di-eager load pada listing.
     *
     * @var list<string>
     */
    protected array $with = [];

    /**
     * Relasi yang dihitung (withCount) pada listing.
     *
     * @var list<string>
     */
    protected array $withCount = [];

    protected string $defaultSort = 'created_at';

    protected string $defaultDirection = 'desc';

    /**
     * @return class-string<TModel>
     */
    abstract protected function model(): string;

    /**
     * @return Builder<TModel>
     */
    public function query(): Builder
    {
        return $this->model()::query();
    }

    /**
     * @return LengthAwarePaginator<int, TModel>
     */
    public function paginate(ListQueryData $params): LengthAwarePaginator
    {
        $query = $this->listQuery();

        $this->applySearch($query, $params->search);
        $this->applyFilters($query, $params);
        $this->applySort($query, $params->sortBy, $params->sortDirection);

        return $query->paginate($params->perPage);
    }

    /**
     * @return TModel
     */
    public function findOrFail(int|string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function create(array $attributes): Model
    {
        return $this->query()->create($attributes);
    }

    /**
     * @param  TModel  $model
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public function update(Model $model, array $attributes): Model
    {
        $model->update($attributes);

        return $model;
    }

    /**
     * @param  TModel  $model
     */
    public function delete(Model $model): void
    {
        $model->delete();
    }

    /**
     * Pencarian ringkas untuk komponen search-select.
     *
     * @return Collection<int, TModel>
     */
    public function search(string $term, int $limit = 20, ?string $orderBy = null): Collection
    {
        $query = $this->query();

        $this->applySearch($query, $term);

        return $query
            ->orderBy($orderBy ?? $this->defaultSort)
            ->limit($limit)
            ->get();
    }

    /**
     * Query dasar listing; override bila butuh select/withExists tambahan.
     *
     * @return Builder<TModel>
     */
    protected function listQuery(): Builder
    {
        return $this->query()->with($this->with)->withCount($this->withCount);
    }

    /**
     * Hook filter khusus modul.
     *
     * @param  Builder<TModel>  $query
     */
    protected function applyFilters(Builder $query, ListQueryData $params): void
    {
        //
    }

    /**
     * @param  Builder<TModel>  $query
     */
    protected function applySearch(Builder $query, string $term): void
    {
        $term = trim($term);

        if ($term === '' || $this->searchable === []) {
            return;
        }

        $query->where(function (Builder $query) use ($term): void {
            foreach ($this->searchable as $column) {
                if (str_contains($column, '.')) {
                    $query->orWhereHas(
                        Str::beforeLast($column, '.'),
                        fn (Builder $related) => $related->whereLike(Str::afterLast($column, '.'), "%{$term}%"),
                    );

                    continue;
                }

                $query->orWhereLike($query->qualifyColumn($column), "%{$term}%");
            }
        });
    }

    /**
     * @param  Builder<TModel>  $query
     */
    protected function applySort(Builder $query, ?string $column, string $direction): void
    {
        if ($column === null || ! in_array($column, $this->sortable, true)) {
            $column = $this->defaultSort;
            $direction = $this->defaultDirection;
        }

        // Tidak di-qualify agar alias agregat (mis. "doctors_count") tetap bisa dipakai.
        $query
            ->orderBy($column, $direction)
            ->orderBy($query->getModel()->getKeyName(), $direction);
    }
}
