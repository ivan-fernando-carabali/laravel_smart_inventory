<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $fillable = [
        'name',
        'lote', // Lote
        'unit_measure',
        'expiration_date',
        'category_id',
    ];

    protected array $allowIncluded = ['category', 'inventories', 'entries', 'outputs'];
    protected array $allowFilter   = ['id', 'name', 'category_id', 'expiration_date'];
    protected array $allowSort     = ['id', 'name', 'category_id', 'expiration_date'];

    // ================== RELACIONES ==================
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'product_id');
    }

    public function entries()
    {
        return $this->hasMany(Entry::class, 'product_id');
    }

    public function outputs()
    {
        return $this->hasMany(Output::class, 'product_id');
    }

    // ================== SCOPES ==================
    public function scopeIncluded(Builder $query)
    {
        $relations = explode(',', request('included', ''));
        $relations = array_intersect($relations, $this->allowIncluded);

        if (!empty($relations)) {
            $query->with($relations);
        }
    }

    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter)) {
            return;
        }

        // Soporta tanto ?filter[name]=xxx como ?name=xxx
        $filters = request('filter', []) + request()->only($this->allowFilter);

        foreach ($filters as $field => $value) {
            if (in_array($field, $this->allowFilter)) {
                if (is_numeric($value)) {
                    $query->where($field, $value);
                } elseif ($this->isDate($value)) {
                    $query->whereDate($field, $value);
                } else {
                    $query->where($field, 'LIKE', '%' . $value . '%');
                }
            }
        }
    }

    public function scopeSort(Builder $query)
    {
        $sortFields = explode(',', request('sort', ''));
        foreach ($sortFields as $field) {
            $direction = str_starts_with($field, '-') ? 'desc' : 'asc';
            $field = ltrim($field, '-');

            if (in_array($field, $this->allowSort)) {
                $query->orderBy($field, $direction);
            }
        }
    }

    public function scopeGetOrPaginate(Builder $query)
    {
        $perPage = intval(request('perPage', 0));
        return $perPage > 0 ? $query->paginate($perPage) : $query->get();
    }

    // ================== HELPERS ==================
    protected function isDate($value): bool
    {
        return strtotime($value) !== false;
    }
}
