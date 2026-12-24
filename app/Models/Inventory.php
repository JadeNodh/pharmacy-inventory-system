<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'item_code',
        'supplier_name',
        'stock_quantity',
        'reorder_level',
        'purchase_price',
    ];

    public function scopeLowStock(Builder $query): void
    {
        $query->whereColumn('stock_quantity', '<=', 'reorder_level');
    }

    public function scopeSearch(Builder $query, string $text): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereRaw('instr(lower(item_name), lower(?)) > 0', [$text])
            ->orWhereRaw('instr(lower(item_code), lower(?)) > 0', [$text]));
    }

    public function isLow(): bool
    {
        return $this->stock_quantity <= $this->reorder_level;
    }
}
