@extends('layouts.app')
@section('title', 'Fournisseurs')
@section('page-title', 'Fournisseurs')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">
                Fournisseurs</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-truck" style="color: #00AEEF; margin-right: 6px;"></i> Gestion des partenaires commerciaux
            </p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('suppliers.create') }}" class="btn btn-primary"
                style="background: #00AEEF; border: none; border-radius: 12px; padding: 10px 24px; color: white; font-weight: 600; transition: all 0.2s ease; text-decoration: none;">
                <i class="fas fa-plus-circle" style="margin-right: 8px;"></i> Nouveau fournisseur
            </a>
        @endif
    </div>

    <div class="card"
        style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                <thead style="background: #fafafc; border-bottom: 1px solid #f0f0f0;">
                    <tr>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-building" style="margin-right: 6px;"></i> Fournisseur</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-user" style="margin-right: 6px;"></i> Contact</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-phone" style="margin-right: 6px;"></i> Téléphone</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-envelope" style="margin-right: 6px;"></i> Email</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-boxes" style="margin-right: 6px;"></i> Produits</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-flag" style="margin-right: 6px;"></i> Statut</th>
                        <th
                            style="padding: 16px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-cogs" style="margin-right: 6px;"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $sup)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s ease;">
                            <td style="padding: 14px 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div
                                        style="width: 42px; height: 42px; border-radius: 14px; background: linear-gradient(135deg, rgba(0, 174, 239, 0.1), rgba(0, 174, 239, 0.05)); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; color: #00AEEF; flex-shrink: 0;">
                                        {{ $sup->initials }}
                                    </div>
                                    <div style="font-weight: 600; color: #000000;">{{ $sup->name }}</div>
                                </div>
                            </td>
                            <td style="padding: 14px 20px; color: #4a4a4a; font-size: 0.85rem;">
                                {{ $sup->contact_name ?? '—' }}</td>
                            <td style="padding: 14px 20px; color: #4a4a4a; font-size: 0.85rem;">{{ $sup->phone ?? '—' }}
                            </td>
                            <td style="padding: 14px 20px;">
                                @if ($sup->email)
                                    <a href="mailto:{{ $sup->email }}"
                                        style="color: #00AEEF; text-decoration: none; font-size: 0.85rem; transition: color 0.2s ease;">
                                        <i class="fas fa-envelope" style="margin-right: 4px;"></i> {{ $sup->email }}
                                    </a>
                                @else
                                    <span style="color: #adb5bd;">—</span>
                                @endif
                            </td>
                            <td style="padding: 14px 20px;">
                                <span
                                    style="background: #f5f5f5; color: #4a4a4a; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 500;">
                                    <i class="fas fa-box"></i> {{ $sup->equipements_count }} équipement(s)
                                </span>
                            </td>
                            <td style="padding: 14px 20px;">
                                @if ($sup->is_active)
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
                                @if (auth()->user()->isAdmin())
                                    <div style="display: flex; gap: 8px;">
                                        <a href="{{ route('suppliers.edit', $sup) }}"
                                            style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 14px; color: #4a4a4a; font-size: 0.7rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease;">
                                            <i class="fas fa-edit"></i> Éditer
                                        </a>
                                        @if ($sup->equipements_count == 0)
                                            <form method="POST" action="{{ route('suppliers.destroy', $sup) }}"
                                                onsubmit="return confirm('Supprimer ce fournisseur ?')"
                                                style="display: inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    style="background: white; border: 1.5px solid #dc3545; border-radius: 10px; padding: 6px 12px; color: #dc3545; font-size: 0.7rem; font-weight: 500; cursor: pointer; transition: all 0.2s ease;">
                                                    <i class="fas fa-trash-alt"></i> Supprimer
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 48px 20px; text-align: center;">
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 12px;">
                                    <i class="fas fa-truck" style="font-size: 48px; color: #e9ecef;"></i>
                                    <div style="color: #4a4a4a; font-size: 0.9rem;">Aucun fournisseur enregistré</div>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('suppliers.create') }}"
                                            style="color: #00AEEF; text-decoration: none; font-weight: 500;">
                                            <i class="fas fa-plus-circle"></i> Créer votre premier fournisseur
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($suppliers->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid #f0f0f0;">
                {{ $suppliers->links() }}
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

        .btn-ghost:hover,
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
