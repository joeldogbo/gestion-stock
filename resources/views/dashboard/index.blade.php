@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')

    <div class="container-fluid">

        {{-- ===== STATS ===== --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body d-flex align-items-center p-4">
                        <div
                            style="background: #00AEEF; border-radius: 14px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-boxes" style="font-size: 24px; color: white;"></i>
                        </div>
                        <div>
                            <div style="color: #4a4a4a; font-size: 13px; font-weight: 500;">Produits actifs</div>
                            <div style="color: #000000; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                {{ $stats['total_products'] }}</div>
                            <small style="color: #4a4a4a;">{{ $stats['total_categories'] }} catégories</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body d-flex align-items-center p-4">
                        <div
                            style="background: #FF6A00; border-radius: 14px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 24px; color: white;"></i>
                        </div>
                        <div>
                            <div style="color: #4a4a4a; font-size: 13px; font-weight: 500;">Stock bas</div>
                            <div style="color: #000000; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                {{ $stats['low_stock_count'] }}</div>
                            <small
                                style="color: {{ $stats['low_stock_count'] > 0 ? '#FF6A00' : '#4a4a4a' }}; font-weight: 500;">
                                {{ $stats['low_stock_count'] > 0 ? '⚠️ Réapprovisionnement requis' : '✓ Tout est OK' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body d-flex align-items-center p-4">
                        <div
                            style="background: #00AEEF; border-radius: 14px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-chart-line" style="font-size: 24px; color: white;"></i>
                        </div>
                        <div>
                            <div style="color: #4a4a4a; font-size: 13px; font-weight: 500;">Valeur stock</div>
                            <div style="color: #000000; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                {{ number_format($stats['total_stock_value'] / 1000000, 2) }}M
                            </div>
                            <small style="color: #4a4a4a;">FCFA</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0" style="border-radius: 20px; background: #FFFFFF;">
                    <div class="card-body d-flex align-items-center p-4">
                        <div
                            style="background: #FF6A00; border-radius: 14px; width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                            <i class="fas fa-exchange-alt" style="font-size: 24px; color: white;"></i>
                        </div>
                        <div>
                            <div style="color: #4a4a4a; font-size: 13px; font-weight: 500;">Mouvements</div>
                            <div style="color: #000000; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                {{ $stats['movements_today'] }}</div>
                            <small style="color: #4a4a4a;">
                                <span style="color: #00AEEF;"><i class="fas fa-arrow-up" style="font-size: 10px;"></i>
                                    {{ $stats['movements_in_today'] }}</span> /
                                <span style="color: #FF6A00;"><i class="fas fa-arrow-down" style="font-size: 10px;"></i>
                                    {{ $stats['movements_out_today'] }}</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            {{-- LEFT --}}
            <div class="col-lg-8">

                {{-- ALERTES --}}
                @if ($lowStockProducts->count() > 0)
                    <div class="card shadow-sm mb-4" style="border-radius: 20px; border: none;">
                        <div class="card-header bg-white fw-bold"
                            style="border-radius: 20px 20px 0 0; border-bottom: 1px solid #e9ecef; color: #FF6A00;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> Produits à réapprovisionner
                        </div>

                        <div class="card-body">

                            @foreach ($lowStockProducts as $product)
                                <div class="d-flex justify-content-between align-items-center border-bottom py-3"
                                    style="border-color: #e9ecef;">

                                    <div>
                                        <div class="fw-semibold" style="color: #000000;">{{ $product->name }}</div>
                                        <small style="color: #4a4a4a;">
                                            <i class="fas fa-tag" style="font-size: 10px;"></i> {{ $product->reference }} •
                                            <i class="fas fa-folder" style="font-size: 10px;"></i>
                                            {{ $product->category->name }}
                                        </small>
                                    </div>

                                    <div class="text-end">
                                        <div class="fw-bold" style="color: #FF6A00;">
                                            {{ $product->current_stock }}
                                            <small style="color: #4a4a4a;">/ {{ $product->alert_threshold }}</small>
                                        </div>

                                        <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'in']) }}"
                                            class="btn btn-sm mt-1"
                                            style="background: #00AEEF; border: none; border-radius: 10px; color: white; padding: 6px 16px; font-weight: 500;">
                                            <i class="fas fa-arrow-down" style="margin-right: 4px;"></i> Réapprovisionner
                                        </a>
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>
                @endif


                {{-- MOUVEMENTS --}}
                <div class="card shadow-sm" style="border-radius: 20px; border: none;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center"
                        style="border-radius: 20px 20px 0 0; border-bottom: 1px solid #e9ecef;">
                        <span class="fw-bold" style="color: #000000;">
                            <i class="fas fa-history" style="margin-right: 8px;"></i> Derniers mouvements
                        </span>
                        <a href="{{ route('movements.index') }}" class="btn btn-sm"
                            style="background: white; border: 1.5px solid #00AEEF; border-radius: 10px; color: #00AEEF; font-weight: 500;">
                            Voir tout <i class="fas fa-arrow-right" style="margin-left: 4px;"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">

                        @forelse($recentMovements as $mv)
                            <div class="d-flex justify-content-between align-items-center border-bottom p-3"
                                style="border-color: #e9ecef;">

                                <div>
                                    <div class="fw-semibold" style="color: #000000;">
                                        {{ $mv->equipment->name ?? '—' }}
                                    </div>
                                    <small style="color: #4a4a4a;">
                                        <i class="fas fa-comment" style="font-size: 10px;"></i> {{ $mv->reason }} •
                                        <i class="fas fa-user" style="font-size: 10px;"></i> {{ $mv->user->name ?? '' }}
                                    </small>
                                </div>

                                <div class="text-end">
                                    <span class="badge px-3 py-1"
                                        style="background: {{ $mv->type === 'in' ? '#00AEEF' : '#FF6A00' }}; border-radius: 20px; font-weight: 500;">
                                        @if ($mv->type === 'in')
                                            <i class="fas fa-arrow-up" style="margin-right: 4px;"></i>
                                            +{{ $mv->signed_quantity }}
                                        @else
                                            <i class="fas fa-arrow-down" style="margin-right: 4px;"></i>
                                            -{{ $mv->signed_quantity }}
                                        @endif
                                    </span>
                                    <div class="small mt-1" style="color: #4a4a4a;">
                                        <i class="far fa-clock" style="font-size: 10px;"></i>
                                        {{ $mv->created_at->diffForHumans() }}
                                    </div>
                                </div>

                            </div>
                        @empty
                            <div class="text-center py-4" style="color: #4a4a4a;">
                                <i class="fas fa-inbox"
                                    style="font-size: 32px; margin-bottom: 8px; opacity: 0.5;"></i><br>
                                Aucun mouvement enregistré
                            </div>
                        @endforelse

                    </div>
                </div>

            </div>

            {{-- RIGHT --}}
            <div class="col-lg-4">

                {{-- CATEGORIES --}}
                <div class="card shadow-sm mb-4" style="border-radius: 20px; border: none;">
                    <div class="card-header bg-white fw-bold"
                        style="border-radius: 20px 20px 0 0; border-bottom: 1px solid #e9ecef; color: #000000;">
                        <i class="fas fa-chart-pie" style="margin-right: 8px;"></i> Répartition par catégorie
                    </div>
                    <div class="card-body">

                        @php $total = $categoryStats->sum('count'); @endphp

                        @foreach ($categoryStats->take(5) as $cat)
                            @php $pct = $total ? round(($cat['count']/$total)*100) : 0; @endphp

                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span style="color: #333333;">
                                        <i class="fas fa-folder-open" style="font-size: 10px; margin-right: 4px;"></i>
                                        {{ $cat['name'] }}
                                    </span>
                                    <span style="color: #00AEEF; font-weight: 600;">{{ $pct }}%</span>
                                </div>

                                <div class="progress" style="height: 8px; background: #e9ecef; border-radius: 10px;">
                                    <div class="progress-bar"
                                        style="width: {{ $pct }}%; background: #00AEEF; border-radius: 10px;">
                                    </div>
                                </div>
                                <div class="text-end small mt-1" style="color: #4a4a4a;">
                                    <i class="fas fa-box" style="font-size: 10px;"></i> {{ $cat['count'] }}
                                    produit{{ $cat['count'] > 1 ? 's' : '' }}
                                </div>
                            </div>
                        @endforeach

                        @if ($categoryStats->count() > 5)
                            <div class="text-center mt-2">
                                <small style="color: #4a4a4a;">
                                    <i class="fas fa-ellipsis-h"></i> +{{ $categoryStats->count() - 5 }} autres catégories
                                </small>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- ACTIONS RAPIDES --}}
                <div class="card shadow-sm" style="border-radius: 20px; border: none;">
                    <div class="card-header bg-white fw-bold"
                        style="border-radius: 20px 20px 0 0; border-bottom: 1px solid #e9ecef; color: #000000;">
                        <i class="fas fa-bolt" style="margin-right: 8px;"></i> Actions rapides
                    </div>

                    <div class="card-body d-grid gap-2 p-4">

                        <a href="{{ route('products.create') }}" class="btn"
                            style="background: white; border: 1.5px solid #00AEEF; border-radius: 12px; padding: 12px; color: #00AEEF; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                            <i class="fas fa-plus-circle" style="margin-right: 8px;"></i> Nouveau produit
                        </a>

                        <a href="{{ route('movements.create', ['type' => 'in']) }}" class="btn"
                            style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px; color: white; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                            <i class="fas fa-download" style="margin-right: 8px;"></i> Entrée de stock
                        </a>

                        <a href="{{ route('movements.create', ['type' => 'out']) }}" class="btn"
                            style="background: #FF6A00; border: none; border-radius: 12px; padding: 12px; color: white; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                            <i class="fas fa-upload" style="margin-right: 8px;"></i> Sortie de stock
                        </a>

                        <a href="{{ route('reports.export.stock') }}" class="btn"
                            style="background: white; border: 1.5px solid #4a4a4a; border-radius: 12px; padding: 12px; color: #4a4a4a; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                            <i class="fas fa-file-excel" style="margin-right: 8px;"></i> Exporter les données
                        </a>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('styles')
    <style>
        /* Styles additionnels pour le tableau de bord */
        .progress-bar {
            transition: width 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        .badge i {
            font-size: 11px;
        }
    </style>
@endpush

@push('scripts')
    <!-- Font Awesome 6 (gratuit) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush
