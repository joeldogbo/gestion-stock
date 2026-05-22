@extends('layouts.app')
@section('title', 'Équipements')
@section('page-title', 'Équipements')

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h5 class="fw-bold mb-0" style="color: #000000;">Équipements</h5>
                <small style="color: #4a4a4a;">
                    <i class="fas fa-boxes"></i> {{ $products->total() }} équipement(s) — Valeur totale :
                    <strong style="color: #00AEEF;">{{ number_format($totalValue, 0, ',', ' ') }} FCFA</strong>
                </small>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.export.excel') }}"
                    class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 14px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease;">
                    <i class="fas fa-file-excel" style="font-size: 12px;"></i> Export CSV
                </a>
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1"
                    style="background: #00AEEF; border: none; border-radius: 10px; padding: 6px 14px; color: white; font-weight: 500; transition: all 0.2s ease;">
                    <i class="fas fa-plus-circle" style="font-size: 12px;"></i> Nouvel équipement
                </a>
            </div>
        </div>

        {{-- FILTRES --}}
        <div class="card mb-4"
            style="border-radius: 16px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
            <div class="card-body" style="padding: 16px 20px;">
                <form method="GET" action="{{ route('products.index') }}"
                    class="d-flex flex-wrap align-items-center gap-2">
                    <div class="position-relative" style="width: 220px;">
                        <i class="fas fa-search position-absolute"
                            style="left: 12px; top: 50%; transform: translateY(-50%); font-size: 12px; color: #4a4a4a;"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher..."
                            class="form-control form-control-sm"
                            style="padding-left: 32px; border: 1.5px solid #e9ecef; border-radius: 10px;">
                    </div>

                    <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()"
                        style="border: 1.5px solid #e9ecef; border-radius: 10px; width: auto; min-width: 160px;">
                        <option value="">📂 Toutes catégories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->icon }} {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="stock_filter" class="form-select form-select-sm" onchange="this.form.submit()"
                        style="border: 1.5px solid #e9ecef; border-radius: 10px; width: auto; min-width: 130px;">
                        <option value="">📊 Tous les stocks</option>
                        <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>⚠ Stock bas
                        </option>
                        <option value="ok" {{ request('stock_filter') == 'ok' ? 'selected' : '' }}>✓ Stock OK</option>
                    </select>

                    <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()"
                        style="border: 1.5px solid #e9ecef; border-radius: 10px; width: auto; min-width: 130px;">
                        <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>🔤 Trier : Nom
                        </option>
                        <option value="reference" {{ request('sort') == 'reference' ? 'selected' : '' }}>🔢 Trier :
                            Référence</option>
                        <option value="current_stock" {{ request('sort') == 'current_stock' ? 'selected' : '' }}>📦 Trier :
                            Stock</option>
                        <option value="purchase_price"{{ request('sort') == 'purchase_price' ? 'selected' : '' }}>💰 Trier
                            : Prix</option>
                    </select>

                    <button type="submit" class="btn btn-sm"
                        style="background: #00AEEF; border: none; border-radius: 10px; padding: 6px 16px; color: white; font-weight: 500;">
                        <i class="fas fa-filter"></i> Filtrer
                    </button>
                    @if (request()->hasAny(['search', 'category_id', 'stock_filter', 'sort']))
                        <a href="{{ route('products.index') }}" class="btn btn-sm"
                            style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 16px; color: #4a4a4a;">
                            <i class="fas fa-undo-alt"></i> Réinitialiser
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- ALERTE STOCK BAS --}}
        @if ($lowCount > 0)
            <div class="alert alert-warning d-flex align-items-center justify-content-between mb-4"
                style="background: #FFF8F0; border: none; border-left: 4px solid #FF6A00; border-radius: 12px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-exclamation-triangle" style="color: #FF6A00;"></i>
                    <strong style="color: #FF6A00;">{{ $lowCount }} équipement(s)</strong>
                    <span style="color: #4a4a4a;">ont atteint ou dépassé leur seuil d'alerte et nécessitent un
                        réapprovisionnement.</span>
                </div>
                <a href="{{ route('products.index', ['stock_filter' => 'low']) }}" class="fw-bold"
                    style="color: #FF6A00; text-decoration: none;">
                    Voir <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @endif

        {{-- TABLEAU équipements --}}
        <div class="card shadow-sm" style="border-radius: 20px; border: none; background: #FFFFFF; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="min-width: 1000px;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-barcode"></i>
                                Référence</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-box"></i>
                                Équipement</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-folder-tree"></i> Catégorie</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-shopping-cart"></i> Prix achat</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i
                                    class="fas fa-chart-line"></i> Stock</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-coins"></i>
                                Valeur</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-flag"></i>
                                Statut</th>
                            <th style="padding: 14px 16px; color: #333333; font-weight: 600;"><i class="fas fa-cogs"></i>
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr style="border-bottom: 1px solid #e9ecef;">
                                <td style="padding: 14px 16px;">
                                    <span
                                        style="font-family: monospace; font-size: 0.85rem; color: #4a4a4a; background: #f8fafc; padding: 4px 8px; border-radius: 8px;">{{ $product->reference }}</span>
                                </td>
                                <td style="padding: 14px 16px;">
                                    <div class="fw-semibold" style="color: #000000;">{{ $product->name }}</div>
                                    @if ($product->supplier)
                                        <small style="color: #4a4a4a;"><i class="fas fa-truck"></i>
                                            {{ $product->supplier->name }}</small>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px;">
                                    <span
                                        style="background: #f8fafc; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; color: #4a4a4a;">
                                        {{ $product->category->icon ?? '📦' }} {{ $product->category->name ?? '—' }}
                                    </span>
                                </td>
                                <td style="padding: 14px 16px;">
                                    <span
                                        style="font-weight: 500; color: #00AEEF;">{{ $product->formatted_purchase_price }}</span>
                                </td>
                                <td style="padding: 14px 16px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="flex-grow-1" style="max-width: 100px;">
                                            <div
                                                style="height: 6px; background: #e9ecef; border-radius: 3px; overflow: hidden;">
                                                <div class="stock-bar-fill {{ $product->stock_status }}"
                                                    style="width: {{ $product->stock_percent }}%; height: 100%; 
                                                    background: {{ $product->stock_status == 'rupture' ? '#dc3545' : ($product->stock_status == 'bas' ? '#FF6A00' : '#00AEEF') }};">
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="fw-semibold"
                                                style="color: {{ $product->stock_status == 'rupture' ? '#dc3545' : ($product->stock_status == 'bas' ? '#FF6A00' : '#000000') }};">
                                                {{ $product->current_stock }}
                                            </span>
                                            <small style="color: #4a4a4a;">{{ $product->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 14px 16px;">
                                    <span
                                        style="font-weight: 500; color: #000000;">{{ number_format($product->total_value, 0, ',', ' ') }}
                                        F</span>
                                </td>
                                <td style="padding: 14px 16px;">
                                    @if ($product->stock_status == 'rupture')
                                        <span
                                            style="background: #dc3545; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                            <i class="fas fa-times-circle"></i> Rupture
                                        </span>
                                    @elseif($product->stock_status == 'bas')
                                        <span
                                            style="background: #FF6A00; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                            <i class="fas fa-exclamation-triangle"></i> Stock bas
                                        </span>
                                    @else
                                        <span
                                            style="background: #00AEEF; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                            <i class="fas fa-check-circle"></i> OK
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px;">
                                    <div class="d-flex gap-1 flex-wrap">
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm"
                                            style="background: white; border: 1.5px solid #e9ecef; border-radius: 8px; padding: 4px 10px; color: #4a4a4a;"
                                            title="Détail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm"
                                            style="background: white; border: 1.5px solid #e9ecef; border-radius: 8px; padding: 4px 10px; color: #4a4a4a;"
                                            title="Éditer">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if (auth()->user()->isAdmin() || auth()->user()->isCommercial())
                                            <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'in']) }}"
                                                class="btn btn-sm"
                                                style="background: #00AEEF; border: none; border-radius: 8px; padding: 4px 10px; color: white;"
                                                title="Ajouter du stock">
                                                <i class="fas fa-plus"></i>
                                            </a>
                                        @endif
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                                onsubmit="return confirm('Supprimer « {{ $product->name }} » ?')"
                                                style="display: inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm"
                                                    style="background: white; border: 1.5px solid #dc3545; border-radius: 8px; padding: 4px 10px; color: #dc3545;"
                                                    title="Supprimer">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5" style="color: #4a4a4a;">
                                    <i class="fas fa-inbox"
                                        style="font-size: 48px; opacity: 0.3; margin-bottom: 12px; display: block;"></i>
                                    Aucun équipement trouvé
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($products->hasPages())
                <div class="p-3" style="border-top: 1px solid #e9ecef;">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Hover effect sur les lignes */
        .table-hover tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
        }

        /* Boutons hover */
        .btn-primary:hover,
        .btn-outline-secondary:hover,
        .btn-sm:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #0095d4 !important;
            box-shadow: 0 4px 8px rgba(0, 174, 239, 0.2);
        }

        /* Animation de la barre de stock */
        .stock-bar-fill {
            transition: width 0.3s ease;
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

        /* Focus sur les champs */
        input:focus,
        select:focus {
            outline: none;
            border-color: #00AEEF !important;
            box-shadow: 0 0 0 3px rgba(0, 174, 239, 0.1);
        }
    </style>
@endsection
