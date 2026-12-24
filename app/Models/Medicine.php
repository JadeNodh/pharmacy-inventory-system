<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    // Medicines have no reorder level of their own, so one number covers them all
    public const LOW_STOCK_BELOW = 10;

    public const EXPIRING_WITHIN_DAYS = 30;

    protected $fillable = [
        'medicine_name',
        'category',
        'batch_number',
        'expiry_date',
        'quantity',
        'unit_price',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function scopeExpiring(Builder $query): void
    {
        $query->whereDate('expiry_date', '<=', today()->addDays(self::EXPIRING_WITHIN_DAYS));
    }

    public function scopeLowStock(Builder $query): void
    {
        $query->where('quantity', '<', self::LOW_STOCK_BELOW);
    }

    // instr matches the text as typed, where LIKE would treat % and _ as wildcards
    public function scopeSearch(Builder $query, string $text): void
    {
        $query->where(fn (Builder $q) => $q
            ->whereRaw('instr(lower(medicine_name), lower(?)) > 0', [$text])
            ->orWhereRaw('instr(lower(batch_number), lower(?)) > 0', [$text]));
    }

    // A medicine can still be used on its expiry date
    public function isExpired(): bool
    {
        return $this->expiry_date->lt(today());
    }

    public function isExpiringSoon(): bool
    {
        return ! $this->isExpired() && $this->expiry_date->lte(today()->addDays(self::EXPIRING_WITHIN_DAYS));
    }
}
