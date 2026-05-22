<?php

namespace App\Observers;

use App\Models\User;
use App\Models\ActivityLog;

class UserObserver
{
    public function created(User $user): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'créé',
            'model_type'  => 'Utilisateur',
            'model_name'  => $user->name,
            'description' => "L'utilisateur « {$user->name} » ({$user->role}) a été créé.",
        ]);
    }

    public function updated(User $user): void
    {
        if ($user->isDirty(['name', 'email', 'role', 'is_active'])) {
            ActivityLog::create([
                'user_id'     => auth()->id(),
                'action'      => 'modifié',
                'model_type'  => 'Utilisateur',
                'model_name'  => $user->name,
                'description' => "Le compte utilisateur « {$user->name} » a été modifié.",
            ]);
        }
    }

    public function deleted(User $user): void
    {
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'supprimé',
            'model_type'  => 'Utilisateur',
            'model_name'  => $user->name,
            'description' => "L'utilisateur « {$user->name} » a été supprimé.",
        ]);
    }
}
