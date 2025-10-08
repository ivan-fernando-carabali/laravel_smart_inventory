<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = ['name', 'permission'];

    // Listas blancas para includes, filtros y ordenamiento
    protected array $allowIncluded = [];
    protected array $allowFilter   = ['id', 'name', 'permission'];
    protected array $allowSort     = ['id', 'name'];

    /* ================== SCOPES ================== */
    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);
        $relations = array_filter($relations, fn($rel) => $allowIncluded->contains($rel));

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {
        if (empty(request('filter'))) return;

        foreach (request('filter') as $filter => $value) {
            if (collect($this->allowFilter)->contains($filter)) {
                if (is_numeric($value)) {
                    $query->where($filter, $value);
                } elseif (strtotime($value)) {
                    $query->whereDate($filter, $value);
                } else {
                    $query->where($filter, 'LIKE', "%$value%");
                }
            }
        }
    }

    public function scopeSort(Builder $query)
    {
        if (empty(request('sort'))) return;

        $sortFields = explode(',', request('sort'));
        foreach ($sortFields as $sortField) {
            $direction = 'asc';
            if (str_starts_with($sortField, '-')) {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }
            if (collect($this->allowSort)->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        $perPage = intval(request('perPage'));
        return $perPage > 0 ? $query->paginate($perPage) : $query->get();
    }
}
