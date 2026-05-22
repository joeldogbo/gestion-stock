<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\ActivityLog;

class CategoryObserver
{
    public function created(Category $category): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'créé',
            'model_type'  => 'Catégorie',
            'model_name'  => $category->name,
            'description' => "La catégorie « {$category->name} » a été créée.",
        ]);
    }

    public function updated(Category $category): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'modifié',
            'model_type'  => 'Catégorie',
            'model_name'  => $category->name,
            'description' => "La catégorie « {$category->name} » a été modifiée.",
        ]);
    }

    public function deleted(Category $category): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'supprimé',
            'model_type'  => 'Catégorie',
            'model_name'  => $category->name,
            'description' => "La catégorie « {$category->name} » a été supprimée.",
        ]);
    }
}
