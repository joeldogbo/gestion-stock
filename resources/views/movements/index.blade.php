@extends('layouts.app')

@section('title', 'Mouvements')
@section('page-title', 'Mouvements de stock')

@section('content')

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-0" style="color: #000000;">Mouvements de stock</h5>
                <small style="color: #4a4a4a;">Historique des opérations d'entrée et sortie</small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('reports.export.movements') }}" class="btn"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 16px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease;">
                    <i class="fas fa-file-excel" style="margin-right: 6px;"></i> Export CSV
                </a>

                <a href="{{ route('movements.create') }}" class="btn"
                    style="background: #00AEEF; border: none; border-radius: 12px; padding: 8px 16px; color: white; font-weight: 600; transition: all 0.2s ease;">
                    <i class="fas fa-plus-circle" style="margin-right: 6px;"></i> Nouveau mouvement
                </a>
            </div>
        </div>

        {{-- STATS --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body text-center p-4">
                        <div
                            style="background: rgba(0, 174, 239, 0.1); width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                            <i class="fas fa-arrow-down" style="color: #00AEEF; font-size: 1.2rem;"></i>
                        </div>
                        <div style="color: #4a4a4a; font-size: 0.8rem; font-weight: 500;">Entrées</div>
                        <div class="fw-bold" style="color: #00AEEF; font-size: 1.75rem;">
                            {{ number_format($statsMonth['in']) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body text-center p-4">
                        <div
                            style="background: rgba(255, 106, 0, 0.1); width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                            <i class="fas fa-arrow-up" style="color: #FF6A00; font-size: 1.2rem;"></i>
                        </div>
                        <div style="color: #4a4a4a; font-size: 0.8rem; font-weight: 500;">Sorties</div>
                        <div class="fw-bold" style="color: #FF6A00; font-size: 1.75rem;">
                            {{ number_format($statsMonth['out']) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body text-center p-4">
                        <div
                            style="background: rgba(0, 174, 239, 0.1); width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                            <i class="fas fa-calculator" style="color: #00AEEF; font-size: 1.2rem;"></i>
                        </div>
                        <div style="color: #4a4a4a; font-size: 0.8rem; font-weight: 500;">Solde</div>
                        <div class="fw-bold" style="color: #000000; font-size: 1.75rem;">
                            {{ number_format($statsMonth['in'] - $statsMonth['out']) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body text-center p-4">
                        <div
                            style="background: rgba(255, 106, 0, 0.1); width: 48px; height: 48px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                            <i class="fas fa-chart-line" style="color: #FF6A00; font-size: 1.2rem;"></i>
                        </div>
                        <div style="color: #4a4a4a; font-size: 0.8rem; font-weight: 500;">Total mouvements</div>
                        <div class="fw-bold" style="color: #000000; font-size: 1.75rem;">
                            {{ number_format($statsMonth['total']) }}</div>
                    </div>
                </div>
            </div>

        </div>

        {{-- FILTRES --}}
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 20px; background: #FFFFFF;">
            <form method="GET">
                <div class="card-body p-4">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #333333;">
                                <i class="fas fa-tag" style="margin-right: 4px;"></i> Type
                            </label>
                            <select name="type" class="form-select"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 12px;">
                                <option value="">Tous</option>
                                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Entrées</option>
                                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Sorties</option>
                                <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Ajustements
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-semibold" style="color: #333333;">
                                <i class="fas fa-box" style="margin-right: 4px;"></i> Produit
                            </label>
                            <select name="equipment_id" class="form-select"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 12px;">
                                <option value="">Tous les produits</option>
                                @foreach ($products as $p)
                                    <option value="{{ $p->id }}" {{ request('equipment_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #333333;">
                                <i class="fas fa-calendar-alt" style="margin-right: 4px;"></i> Du
                            </label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 12px;">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-semibold" style="color: #333333;">
                                <i class="fas fa-calendar-alt" style="margin-right: 4px;"></i> Au
                            </label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 12px;">
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button class="btn w-100"
                                style="background: #00AEEF; border: none; border-radius: 12px; padding: 10px; color: white; font-weight: 600;">
                                <i class="fas fa-search" style="margin-right: 6px;"></i> Filtrer
                            </button>

                            <a href="{{ route('movements.index') }}" class="btn w-100"
                                style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px; color: #4a4a4a; font-weight: 500;">
                                <i class="fas fa-undo-alt"></i> Reset
                            </a>
                        </div>

                    </div>
                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF; overflow: hidden;">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">

                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-calendar-day"></i> Date</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-box"></i>
                                Produit</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-tag"></i>
                                Type</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-hashtag"></i> Qté</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-history"></i> Avant</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-chart-line"></i> Après</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-comment"></i> Motif</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-user"></i>
                                Opérateur</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-file-alt"></i> Document</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($movements as $mv)
                            <tr style="border-bottom: 1px solid #e9ecef;">

                                <td style="padding: 14px 16px;">
                                    <div style="font-weight: 500; color: #000000;">{{ $mv->created_at->format('d/m/Y') }}
                                    </div>
                                    <small style="color: #4a4a4a;"><i class="far fa-clock"></i>
                                        {{ $mv->created_at->format('H:i') }}</small>
                                </td>

                                <td style="padding: 14px 16px;">
                                    <div class="fw-semibold" style="color: #000000;">{{ $mv->equipment->name ?? '-' }}
                                    </div>
                                    <small style="color: #4a4a4a;">{{ $mv->equipment->reference ?? '' }}</small>
                                </td>

                                <td style="padding: 14px 16px;">
                                    @if ($mv->type === 'in')
                                        <span
                                            style="background: rgba(0, 174, 239, 0.1); color: #00AEEF; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-arrow-down" style="margin-right: 4px;"></i>
                                            {{ $mv->type_label }}
                                        </span>
                                    @elseif($mv->type === 'out')
                                        <span
                                            style="background: rgba(255, 106, 0, 0.1); color: #FF6A00; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-arrow-up" style="margin-right: 4px;"></i>
                                            {{ $mv->type_label }}
                                        </span>
                                    @else
                                        <span
                                            style="background: #e9ecef; color: #4a4a4a; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                                            <i class="fas fa-sliders-h"></i> {{ $mv->type_label }}
                                        </span>
                                    @endif
                                </td>

                                <td style="padding: 14px 16px;">
                                    <span class="fw-bold"
                                        style="color: {{ $mv->type === 'in' ? '#00AEEF' : ($mv->type === 'out' ? '#FF6A00' : '#4a4a4a') }};">
                                        {{ $mv->signed_quantity }}
                                    </span>
                                </td>

                                <td style="padding: 14px 16px; color: #4a4a4a;">{{ $mv->stock_before }}</td>
                                <td style="padding: 14px 16px; color: #4a4a4a;">{{ $mv->stock_after }}</td>

                                <td style="padding: 14px 16px;">
                                    <div style="max-width: 200px; white-space: normal; color: #333333;">
                                        {{ $mv->reason }}</div>
                                </td>

                                <td style="padding: 14px 16px;">
                                    <div style="color: #4a4a4a;">
                                        <i class="fas fa-user-circle"></i> {{ $mv->user->name ?? '-' }}
                                    </div>
                                </td>

                                <td style="padding: 14px 16px;">
                                    @if ($mv->reference_doc)
                                        <span
                                            style="background: #f8fafc; padding: 4px 8px; border-radius: 8px; font-size: 0.75rem;">
                                            <i class="fas fa-file-alt"></i> {{ $mv->reference_doc }}
                                        </span>
                                    @else
                                        <span style="color: #4a4a4a;">—</span>
                                    @endif
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5" style="color: #4a4a4a;">
                                    <i class="fas fa-inbox"
                                        style="font-size: 48px; opacity: 0.3; margin-bottom: 12px; display: block;"></i>
                                    Aucun mouvement trouvé
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($movements->hasPages())
                <div class="p-3" style="border-top: 1px solid #e9ecef;">
                    {{ $movements->links() }}
                </div>
            @endif

        </div>

    </div>

    <style>
        /* Hover effect sur les lignes du tableau */
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        /* Animation sur les boutons */
        .btn:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Style pour la pagination */
        .pagination .page-link {
            border-radius: 10px;
            margin: 0 2px;
            color: #00AEEF;
            border-color: #e9ecef;
        }

        .pagination .page-item.active .page-link {
            background-color: #00AEEF;
            border-color: #00AEEF;
        }

        /* Focus sur les champs de formulaire */
        select:focus,
        input:focus {
            outline: none;
            border-color: #00AEEF !important;
            box-shadow: 0 0 0 3px rgba(0, 174, 239, 0.1);
        }
    </style>

@endsection
