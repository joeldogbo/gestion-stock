<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'user_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'reason',
        'reference_doc',
        'unit_price',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
    ];

    // Relations
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'in' => 'Entrée',
            'out' => 'Sortie',
            'adjustment' => 'Ajustement',
            default => 'Inconnu',
        };
    }

    public function getTypeBadgeAttribute(): string
    {
        return match($this->type) {
            'in' => 'badge-success',
            'out' => 'badge-danger',
            'adjustment' => 'badge-info',
            default => 'badge-secondary',
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'in' => '↑',
            'out' => '↓',
            'adjustment' => '⇄',
            default => '?',
        };
    }

    public function getSignedQuantityAttribute(): string
    {
        return match($this->type) {
            'in' => '+' . $this->quantity,
            'out' => '-' . $this->quantity,
            default => '±' . $this->quantity,
        };
    }

    public function getTotalValueAttribute(): ?float
    {
        return $this->unit_price ? $this->unit_price * $this->quantity : null;
    }
}
