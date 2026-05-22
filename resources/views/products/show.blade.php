@extends('layouts.app')
@section('title', $product->name)
@section('page-title', 'Fiche équipement')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">
                {{ $product->name }}</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <span
                    style="font-family: monospace; background: #f8fafc; padding: 4px 8px; border-radius: 8px; font-size: 0.8rem;">{{ $product->reference }}</span>
                <span style="margin: 0 8px;">·</span>
                <span><i class="fas fa-folder-tree" style="color: #00AEEF;"></i> {{ $product->category->name ?? '—' }}</span>
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'in']) }}" class="btn btn-ghost"
                style="background: white; border: 1.5px solid #00AEEF; border-radius: 12px; padding: 8px 18px; color: #00AEEF; font-weight: 600; transition: all 0.2s ease;">
                <i class="fas fa-arrow-down" style="margin-right: 6px;"></i> Entrée
            </a>
            <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'out']) }}" class="btn btn-ghost"
                style="background: white; border: 1.5px solid #FF6A00; border-radius: 12px; padding: 8px 18px; color: #FF6A00; font-weight: 600; transition: all 0.2s ease;">
                <i class="fas fa-arrow-up" style="margin-right: 6px;"></i> Sortie
            </a>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary"
                style="background: #00AEEF; border: none; border-radius: 12px; padding: 8px 20px; color: white; font-weight: 600; transition: all 0.2s ease;">
                <i class="fas fa-edit" style="margin-right: 6px;"></i> Modifier
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-ghost"
                style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 18px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease;">
                <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Retour
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 360px; gap: 28px;">

        {{-- Section principale --}}
        <div style="display: flex; flex-direction: column; gap: 28px;">

            {{-- Infos équipement --}}
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #e9ecef; padding: 18px 24px;">
                    <div class="card-title" style="font-weight: 700; color: #000000;">
                        <i class="fas fa-info-circle" style="color: #00AEEF; margin-right: 8px;"></i> Informations équipement
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; padding: 24px;">

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-barcode" style="margin-right: 4px;"></i> Référence
                        </div>
                        <div style="font-weight: 600; color: #333333; font-family: monospace;">{{ $product->reference }}
                        </div>
                    </div>

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-folder-tree" style="margin-right: 4px;"></i> Catégorie
                        </div>
                        <div style="font-weight: 500; color: #333333;">{{ $product->category->icon ?? '📦' }}
                            {{ $product->category->name ?? '—' }}</div>
                    </div>

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-shopping-cart" style="margin-right: 4px;"></i> Prix d'achat
                        </div>
                        <div style="font-weight: 600; color: #00AEEF; font-family: monospace; font-size: 1.1rem;">
                            {{ $product->formatted_purchase_price }}</div>
                    </div>

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-tag" style="margin-right: 4px;"></i> Prix de vente
                        </div>
                        <div style="font-weight: 600; color: #FF6A00; font-family: monospace; font-size: 1.1rem;">
                            {{ $product->formatted_sale_price ?: '—' }}</div>
                    </div>

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-truck" style="margin-right: 4px;"></i> Fournisseur
                        </div>
                        <div style="font-weight: 500; color: #333333;">{{ $product->supplier->name ?? '—' }}</div>
                    </div>

                    <div>
                        <div
                            style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-ruler" style="margin-right: 4px;"></i> Unité
                        </div>
                        <div style="font-weight: 500; color: #333333;">{{ $product->unit }}</div>
                    </div>

                    @if($product->serial_number)
                    <div>
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-hashtag" style="margin-right: 4px;"></i> Numéro de série
                        </div>
                        <div style="font-weight: 600; color: #333333; font-family: monospace;">{{ $product->serial_number }}</div>
                    </div>
                    @endif

                    @if($product->mac_address)
                    <div>
                        <div style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 6px;">
                            <i class="fas fa-network-wired" style="margin-right: 4px;"></i> Adresse MAC
                        </div>
                        <div style="font-weight: 600; color: #333333; font-family: monospace;">{{ $product->mac_address }}</div>
                    </div>
                    @endif

                    @if ($product->description)
                        <div style="grid-column: span 2;">
                            <div
                                style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; color: #4a4a4a; margin-bottom: 8px;">
                                <i class="fas fa-align-left" style="margin-right: 4px;"></i> Description
                            </div>
                            <div style="color: #4a4a4a; line-height: 1.6;">{{ $product->description }}</div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Historique des mouvements --}}
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header"
                    style="background: white; border-bottom: 1px solid #e9ecef; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center;">
                    <div class="card-title" style="font-weight: 700; color: #000000;">
                        <i class="fas fa-history" style="color: #00AEEF; margin-right: 8px;"></i> Historique des mouvements
                    </div>
                    <span
                        style="font-size: 0.7rem; color: #4a4a4a; background: #f8fafc; padding: 4px 10px; border-radius: 20px;">
                        <i class="fas fa-chart-line"></i> {{ $movements->total() }} mouvement(s)
                    </span>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                        <thead style="background: #f8fafc;">
                            <tr>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-calendar-day"></i> Date</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-tag"></i> Type</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-hashtag"></i> Quantité</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-history"></i> Avant</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-chart-line"></i> Après</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-comment"></i> Motif</th>
                                <th
                                    style="padding: 14px 16px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                    <i class="fas fa-user"></i> Opérateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $mv)
                                <tr style="border-bottom: 1px solid #e9ecef;">
                                    <td style="padding: 12px 16px;">
                                        <div style="font-weight: 500; color: #333333;">
                                            {{ $mv->created_at->format('d/m/Y') }}</div>
                                        <small style="color: #4a4a4a;"><i class="far fa-clock"></i>
                                            {{ $mv->created_at->format('H:i') }}</small>
                                    </td>
                                    <td style="padding: 12px 16px;">
                                        @if ($mv->type == 'in')
                                            <span
                                                style="background: rgba(0, 174, 239, 0.1); color: #00AEEF; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                                <i class="fas fa-arrow-down"></i> {{ $mv->type_label }}
                                            </span>
                                        @elseif($mv->type == 'out')
                                            <span
                                                style="background: rgba(255, 106, 0, 0.1); color: #FF6A00; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                                <i class="fas fa-arrow-up"></i> {{ $mv->type_label }}
                                            </span>
                                        @else
                                            <span
                                                style="background: #e9ecef; color: #4a4a4a; padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                                                <i class="fas fa-sliders-h"></i> {{ $mv->type_label }}
                                            </span>
                                        @endif
                                    </td>
                                    <td
                                        style="padding: 12px 16px; font-weight: 600; color: {{ $mv->type == 'in' ? '#00AEEF' : '#FF6A00' }};">
                                        {{ $mv->signed_quantity }}
                                    </td>
                                    <td style="padding: 12px 16px; color: #4a4a4a;">{{ $mv->stock_before }}</td>
                                    <td style="padding: 12px 16px; color: #4a4a4a;">{{ $mv->stock_after }}</td>
                                    <td style="padding: 12px 16px; color: #4a4a4a; max-width: 200px;">{{ $mv->reason }}
                                    </td>
                                    <td style="padding: 12px 16px; color: #4a4a4a;">
                                        <i class="fas fa-user-circle"></i> {{ $mv->user->name ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 48px; text-align: center; color: #4a4a4a;">
                                        <i class="fas fa-inbox"
                                            style="font-size: 48px; opacity: 0.3; margin-bottom: 12px; display: block;"></i>
                                        Aucun mouvement enregistré
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($movements->hasPages())
                    <div style="padding: 16px 20px; border-top: 1px solid #e9ecef;">
                        {{ $movements->links() }}
                    </div>
                @endif
            </div>

        </div>

        {{-- Sidebar --}}
        <div style="display: flex; flex-direction: column; gap: 24px;">

            {{-- Niveau de stock --}}
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); text-align: center; padding: 24px;">
                <div class="card-title" style="font-weight: 700; color: #000000; margin-bottom: 16px;">
                    <i class="fas fa-chart-line" style="color: #00AEEF; margin-right: 6px;"></i> Niveau de stock
                </div>
                <div
                    style="font-size: 3.5rem; font-weight: 700; margin-bottom: 8px; color: 
                {{ $product->stock_status == 'rupture' ? '#dc3545' : ($product->stock_status == 'bas' ? '#FF6A00' : '#00AEEF') }}">
                    {{ $product->current_stock }}
                </div>
                <div style="font-size: 0.75rem; color: #4a4a4a; margin-bottom: 12px;">{{ $product->unit }}(s) en stock
                </div>
                <div style="display: inline-block;">
                    @if ($product->stock_status == 'rupture')
                        <span
                            style="background: #dc3545; color: white; padding: 4px 16px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                            <i class="fas fa-times-circle"></i> Rupture
                        </span>
                    @elseif($product->stock_status == 'bas')
                        <span
                            style="background: #FF6A00; color: white; padding: 4px 16px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                            <i class="fas fa-exclamation-triangle"></i> Stock bas
                        </span>
                    @else
                        <span
                            style="background: #00AEEF; color: white; padding: 4px 16px; border-radius: 20px; font-size: 0.7rem; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> Stock OK
                        </span>
                    @endif
                </div>

                <div style="margin-top: 20px;">
                    <div style="height: 8px; background: #e9ecef; border-radius: 4px; overflow: hidden;">
                        <div
                            style="height: 100%; border-radius: 4px; transition: width 0.3s ease; width: {{ $product->stock_percent }}%; background-color: 
                        {{ $product->stock_status == 'rupture' ? '#dc3545' : ($product->stock_status == 'bas' ? '#FF6A00' : '#00AEEF') }}">
                        </div>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; font-size: 0.65rem; color: #4a4a4a; margin-top: 6px;">
                        <span>0</span>
                        <span><i class="fas fa-flag-checkered"></i> Seuil : {{ $product->alert_threshold }}</span>
                    </div>
                </div>
            </div>

            {{-- Valeur du stock --}}
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); text-align: center; padding: 24px;">
                <div class="card-title" style="font-weight: 700; color: #000000; margin-bottom: 12px;">
                    <i class="fas fa-coins" style="color: #FF6A00; margin-right: 6px;"></i> Valeur du stock
                </div>
                <div style="font-size: 1.8rem; font-weight: 700; color: #00AEEF; font-family: monospace;">
                    {{ number_format($product->total_value, 0, ',', ' ') }} FCFA
                </div>
                <div style="font-size: 0.7rem; color: #4a4a4a; margin-top: 8px;">
                    {{ $product->current_stock }} × {{ $product->formatted_purchase_price }}
                </div>
            </div>

            {{-- Actions --}}
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'in']) }}"
                    class="btn btn-primary"
                    style="background: #00AEEF; border: none; border-radius: 14px; padding: 14px; color: white; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                    <i class="fas fa-arrow-down" style="margin-right: 8px;"></i> Entrée de stock
                </a>
                <a href="{{ route('movements.create', ['equipment_id' => $product->id, 'type' => 'out']) }}"
                    class="btn btn-ghost"
                    style="background: white; border: 1.5px solid #FF6A00; border-radius: 14px; padding: 14px; color: #FF6A00; font-weight: 600; text-align: center; transition: all 0.2s ease;">
                    <i class="fas fa-arrow-up" style="margin-right: 8px;"></i> Sortie de stock
                </a>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                        onsubmit="return confirm('Supprimer définitivement cet équipement ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-full py-3"
                            style="background: white; border: 1.5px solid #dc3545; border-radius: 14px; padding: 14px; color: #dc3545; font-weight: 600; width: 100%; cursor: pointer; transition: all 0.2s ease;">
                            <i class="fas fa-trash-alt" style="margin-right: 8px;"></i> Supprimer l'équipement
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>

    <style>
        /* Hover effects */
        .btn-primary:hover,
        .btn-ghost:hover,
        .btn-danger:hover {
            transform: translateY(-2px);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #0095d4 !important;
            box-shadow: 0 6px 14px rgba(0, 174, 239, 0.3);
        }

        .btn-ghost:hover {
            background: #f8fafc !important;
            transform: translateY(-2px);
        }

        .btn-danger:hover {
            background: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
        }

        /* Card hover */
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        /* Table hover */
        tbody tr:hover {
            background-color: #f8fafc;
            transition: background-color 0.2s ease;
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
    </style>
@endsection
