@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">
                Utilisateurs</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-users" style="color: #00AEEF; margin-right: 6px;"></i> Gestion des comptes et accès au
                système
            </p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary"
            style="background: #00AEEF; border: none; border-radius: 12px; padding: 10px 24px; color: white; font-weight: 600; transition: all 0.2s ease; text-decoration: none;">
            <i class="fas fa-user-plus" style="margin-right: 8px;"></i> Nouvel utilisateur
        </a>
    </div>

    <div class="card"
        style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                <thead style="background: #fafafc; border-bottom: 1px solid #f0f0f0;">
                    <tr>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-user" style="margin-right: 6px;"></i> Utilisateur</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-envelope" style="margin-right: 6px;"></i> Email</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-user-tag" style="margin-right: 6px;"></i> Rôle</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-exchange-alt" style="margin-right: 6px;"></i> Mouvements</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-flag" style="margin-right: 6px;"></i> Statut</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-calendar-alt" style="margin-right: 6px;"></i> Créé le</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-cogs" style="margin-right: 6px;"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s ease;">
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div
                                        style="width: 40px; height: 40px; border-radius: 40px; background: linear-gradient(135deg, rgba(0, 174, 239, 0.1), rgba(0, 174, 239, 0.05)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; color: #00AEEF; flex-shrink: 0;">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div style="font-weight: 600; color: #000000;">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td style="padding: 14px 20px;">
                                <a href="mailto:{{ $user->email }}"
                                    style="color: #00AEEF; text-decoration: none; font-size: 0.85rem; transition: color 0.2s ease;">
                                    <i class="fas fa-envelope" style="margin-right: 4px;"></i> {{ $user->email }}
                                </a>
                            </td>
                            <td style="padding: 14px 20px;">
                                @if ($user->role == 'admin')
                                    <span
                                        style="background: rgba(0, 174, 239, 0.1); color: #00AEEF; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-crown"></i> Administrateur
                                    </span>
                                @elseif($user->role == 'superviseur')
                                    <span
                                        style="background: rgba(255, 106, 0, 0.1); color: #FF6A00; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-chart-line"></i> Superviseur
                                    </span>
                                @else
                                    <span
                                        style="background: #f5f5f5; color: #4a4a4a; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-boxes"></i> Commercial
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 14px 20px;">
                                <span style="color: #4a4a4a; font-size: 0.85rem;">
                                    <i class="fas fa-history"></i> {{ $user->movements_count }} opération(s)
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                @if ($user->is_active)
                                    <span
                                        style="background: rgba(0, 174, 239, 0.1); color: #00AEEF; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-check-circle"></i> Actif
                                    </span>
                                @else
                                    <span
                                        style="background: #f5f5f5; color: #dc3545; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                        <i class="fas fa-times-circle"></i> Inactif
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; flex-direction: column;">
                                    <span
                                        style="font-size: 0.75rem; color: #333333;">{{ $user->created_at->format('d/m/Y') }}</span>
                                    <span
                                        style="font-size: 0.65rem; color: #adb5bd;">{{ $user->created_at->format('H:i') }}</span>
                                </div>
                            </td>
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('users.edit', $user) }}"
                                        style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 14px; color: #4a4a4a; font-size: 0.7rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease;">
                                        <i class="fas fa-edit"></i> Éditer
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                                            onsubmit="return confirm('Supprimer cet utilisateur ?')"
                                            style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                style="background: white; border: 1.5px solid #dc3545; border-radius: 10px; padding: 6px 12px; color: #dc3545; font-size: 0.7rem; font-weight: 500; cursor: pointer; transition: all 0.2s ease;">
                                                <i class="fas fa-trash-alt"></i> Supprimer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 48px 20px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                    <i class="fas fa-users" style="font-size: 48px; color: #e9ecef;"></i>
                                    <div style="color: #4a4a4a; font-size: 0.9rem;">Aucun utilisateur enregistré</div>
                                    <a href="{{ route('users.create') }}"
                                        style="color: #00AEEF; text-decoration: none; font-weight: 500;">
                                        <i class="fas fa-user-plus"></i> Créer votre premier utilisateur
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid #f0f0f0;">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>

    <style>
        /* Hover effects */
        tbody tr:hover {
            background-color: #fafafc;
            transition: background-color 0.2s ease;
        }

        .btn-primary:hover {
            background: #0095d4 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 174, 239, 0.3);
        }

        a[style*="border: 1.5px solid #e9ecef"]:hover {
            background: #f8fafc !important;
            border-color: #00AEEF !important;
            transform: translateY(-1px);
        }

        button[style*="border: 1.5px solid #dc3545"]:hover {
            background: #dc3545 !important;
            color: white !important;
            transform: translateY(-1px);
        }

        a[href*="mailto"]:hover {
            color: #FF6A00 !important;
            text-decoration: underline !important;
        }

        /* Pagination style */
        .pagination .page-link {
            border-radius: 8px;
            margin: 0 2px;
            color: #00AEEF;
            border-color: #e9ecef;
        }

        .pagination .page-item.active .page-link {
            background-color: #00AEEF;
            border-color: #00AEEF;
            color: white;
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00AEEF;
            border-radius: 10px;
        }
    </style>
@endsection
