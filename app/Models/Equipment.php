<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipements';

    protected $fillable = [
        'reference',
        'name',
        'description',
        'category_id',
        'supplier_id',
        'purchase_price',
        'sale_price',
        'current_stock',
        'alert_threshold',
        'unit',
        'image_path',
        'is_active',
        'serial_number',
        'mac_address',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'sale_price'     => 'decimal:2',
        'is_active'      => 'boolean',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // Accessors
    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= $this->alert_threshold;
    }

    public function getIsOutOfStockAttribute(): bool
    {
        return $this->current_stock === 0;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->current_stock === 0) return 'rupture';
        if ($this->current_stock <= $this->alert_threshold) return 'bas';
        return 'normal';
    }

    public function getStockBadgeClassAttribute(): string
    {
        return match($this->stock_status) {
            'rupture' => 'badge-danger',
            'bas'     => 'badge-warning',
            default   => 'badge-success',
        };
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match($this->stock_status) {
            'rupture' => 'Rupture',
            'bas'     => 'Stock bas',
            default   => 'Normal',
        };
    }

    public function getTotalValueAttribute(): float
    {
        return (float)$this->purchase_price * $this->current_stock;
    }

    public function getFormattedPurchasePriceAttribute(): string
    {
        return number_format($this->purchase_price, 0, ',', ' ') . ' FCFA';
    }

    public function getFormattedSalePriceAttribute(): string
    {
        return $this->sale_price ? number_format($this->sale_price, 0, ',', ' ') . ' FCFA' : '—';
    }

    public function getStockPercentAttribute(): int
    {
        if ($this->alert_threshold == 0) return 100;
        return min(100, (int)(($this->current_stock / ($this->alert_threshold * 3)) * 100));
    }

    // Scopes
    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('current_stock', '<=', 'alert_threshold');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('reference', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('serial_number', 'like', "%{$search}%")
              ->orWhere('mac_address', 'like', "%{$search}%");
        });
    }

    // Generate unique reference
    public static function generateReference(): string
    {
        $year = date('Y');
        $last = static::where('reference', 'like', "CID-{$year}-%")
                      ->orderByDesc('id')->first();
        $num = $last ? (int)substr($last->reference, -4) + 1 : 1;
        return "CID-{$year}-" . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
