<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'model_type', 'model_name', 'description', 'is_read'
    ];

    protected $casts = ['is_read' => 'boolean'];

    /* ── Relations ── */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ── Accessors ── */
    public function getActionIconAttribute(): string
    {
        return match ($this->action) {
            'créé'      => 'fas fa-plus-circle',
            'modifié'   => 'fas fa-edit',
            'supprimé'  => 'fas fa-trash-alt',
            'connecté'  => 'fas fa-sign-in-alt',
            default     => 'fas fa-info-circle',
        };
    }

    public function getActionColorAttribute(): string
    {
        return match ($this->action) {
            'créé'      => '#00AEEF',
            'modifié'   => '#FF6A00',
            'supprimé'  => '#dc3545',
            'connecté'  => '#28a745',
            default     => '#4a4a4a',
        };
    }

    public function getModelIconAttribute(): string
    {
        return match ($this->model_type) {
            'Équipement'  => 'fas fa-boxes',
            'Catégorie'   => 'fas fa-folder-tree',
            'Fournisseur' => 'fas fa-truck',
            'Utilisateur' => 'fas fa-user',
            'Mouvement'   => 'fas fa-exchange-alt',
            default       => 'fas fa-cube',
        };
    }

    /* ── Scopes ── */

    /**
     * Filtre selon le rôle :
     * - admin       → tout
     * - superviseur → soi + commerciaux
     * - commercial  → soi uniquement
     */
    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isSuperviseur()) {
            $commercialIds = User::where('role', 'commercial')->pluck('id');
            return $query->where(function ($q) use ($user, $commercialIds) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('user_id', $commercialIds);
            });
        }

        // commercial ou tout autre rôle : uniquement ses propres actions
        return $query->where('user_id', $user->id);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
