<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'description', 'color'];

    public function equipements()
    {
        return $this->hasMany(Equipment::class);
    }

    public function getEquipementsCountAttribute(): int
    {
        return $this->equipements()->count();
    }

    public function getTotalStockValueAttribute(): float
    {
        return $this->equipements->sum(fn($e) => $e->purchase_price * $e->current_stock);
    }
}
