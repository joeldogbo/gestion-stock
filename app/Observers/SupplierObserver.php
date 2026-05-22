<?php

namespace App\Observers;

use App\Models\Supplier;
use App\Models\ActivityLog;

class SupplierObserver
{
    public function created(Supplier $supplier): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'créé',
            'model_type'  => 'Fournisseur',
            'model_name'  => $supplier->name,
            'description' => "Le fournisseur « {$supplier->name} » a été créé.",
        ]);
    }

    public function updated(Supplier $supplier): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'modifié',
            'model_type'  => 'Fournisseur',
            'model_name'  => $supplier->name,
            'description' => "Le fournisseur « {$supplier->name} » a été modifié.",
        ]);
    }

    public function deleted(Supplier $supplier): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'supprimé',
            'model_type'  => 'Fournisseur',
            'model_name'  => $supplier->name,
            'description' => "Le fournisseur « {$supplier->name} » a été supprimé.",
        ]);
    }
}
