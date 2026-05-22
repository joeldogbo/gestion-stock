<?php

namespace App\Observers;

use App\Models\Equipment;
use App\Models\ActivityLog;

class EquipmentObserver
{
    public function created(Equipment $equipment): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'créé',
            'model_type'  => 'Équipement',
            'model_name'  => $equipment->name,
            'description' => "L'équipement « {$equipment->name} » (réf. {$equipment->reference}) a été créé.",
        ]);
    }

    public function updated(Equipment $equipment): void
    {
        // Éviter les logs lors des mises à jour automatiques de stock (via mouvement)
        if ($equipment->isDirty(['name', 'reference', 'category_id', 'supplier_id',
                                  'purchase_price', 'sale_price', 'alert_threshold',
                                  'unit', 'description', 'serial_number', 'mac_address', 'is_active'])) {
            ActivityLog::create([
                'user_id'     => auth()->id(),
                'action'      => 'modifié',
                'model_type'  => 'Équipement',
                'model_name'  => $equipment->name,
                'description' => "L'équipement « {$equipment->name} » a été modifié.",
            ]);
        }
    }

    public function deleted(Equipment $equipment): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'supprimé',
            'model_type'  => 'Équipement',
            'model_name'  => $equipment->name,
            'description' => "L'équipement « {$equipment->name} » (réf. {$equipment->reference}) a été supprimé.",
        ]);
    }
}
