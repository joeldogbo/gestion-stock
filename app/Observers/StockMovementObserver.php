<?php

namespace App\Observers;

use App\Models\StockMovement;
use App\Models\ActivityLog;

class StockMovementObserver
{
    public function created(StockMovement $movement): void
    {
        $equipmentName = $movement->equipment->name ?? '—';
        $typeLabel     = match ($movement->type) {
            'in'         => 'Entrée',
            'out'        => 'Sortie',
            'adjustment' => 'Ajustement',
            default      => $movement->type,
        };

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'créé',
            'model_type'  => 'Mouvement',
            'model_name'  => $equipmentName,
            'description' => "{$typeLabel} de stock de {$movement->quantity} unité(s) sur « {$equipmentName} ».",
        ]);
    }
}
