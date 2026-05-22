@extends('layouts.app')
@section('title', 'Rapports')
@section('page-title', 'Rapports & Analyses')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Rapports
                & Analyses</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-chart-line" style="color: #00AEEF; margin-right: 6px;"></i> Vue globale de l'inventaire
                CIDATA
            </p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('reports.export.stock') }}" class="btn btn-ghost"
                style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 20px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease; text-decoration: none;">
                <i class="fas fa-file-excel" style="margin-right: 8px; color: #00AEEF;"></i> Export Stock CSV
            </a>
            <a href="{{ route('reports.export.movements') }}" class="btn btn-ghost"
                style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 20px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease; text-decoration: none;">
                <i class="fas fa-file-alt" style="margin-right: 8px; color: #FF6A00;"></i> Export Mouvements CSV
            </a>
        </div>
    </div>

    {{-- Stats globales --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">

        <div class="stat-card"
            style="background: #FFFFFF; border-radius: 24px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); transition: all 0.3s ease; cursor: pointer;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div
                    style="background: linear-gradient(135deg, rgba(0, 174, 239, 0.1), rgba(0, 174, 239, 0.05)); width: 56px; height: 56px; border-radius: 18px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-chart-line" style="color: #00AEEF; font-size: 1.5rem;"></i>
                </div>
                <i class="fas fa-arrow-trend-up" style="color: #00AEEF; font-size: 1.2rem; opacity: 0.6;"></i>
            </div>
            <div class="stat-label"
                style="color: #4a4a4a; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 500;">
                Valeur totale du stock</div>
            <div class="stat-value"
                style="font-size: 2.2rem; font-weight: 800; color: #00AEEF; margin-bottom: 4px; line-height: 1.2;">
                {{ number_format($totalValue / 1000000, 2) }}M</div>
            <div class="stat-sub" style="color: #4a4a4a; font-size: 0.75rem;">FCFA</div>
        </div>

        <div class="stat-card"
            style="background: #FFFFFF; border-radius: 24px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); transition: all 0.3s ease; cursor: pointer;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div
                    style="background: linear-gradient(135deg, rgba(255, 106, 0, 0.1), rgba(255, 106, 0, 0.05)); width: 56px; height: 56px; border-radius: 18px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="color: #FF6A00; font-size: 1.5rem;"></i>
                </div>
                <i class="fas fa-bell" style="color: #FF6A00; font-size: 1.2rem; opacity: 0.6;"></i>
            </div>
            <div class="stat-label"
                style="color: #4a4a4a; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 500;">
                Produits en alerte</div>
            <div class="stat-value"
                style="font-size: 2.2rem; font-weight: 800; color: #FF6A00; margin-bottom: 4px; line-height: 1.2;">
                {{ $alertProducts->count() }}</div>
            <div class="stat-sub" style="color: #4a4a4a; font-size: 0.75rem;">stock bas ou rupture</div>
        </div>

        <div class="stat-card"
            style="background: #FFFFFF; border-radius: 24px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); transition: all 0.3s ease; cursor: pointer;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <div
                    style="background: linear-gradient(135deg, rgba(0, 174, 239, 0.1), rgba(0, 174, 239, 0.05)); width: 56px; height: 56px; border-radius: 18px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="color: #00AEEF; font-size: 1.5rem;"></i>
                </div>
                <i class="fas fa-boxes" style="color: #00AEEF; font-size: 1.2rem; opacity: 0.6;"></i>
            </div>
            <div class="stat-label"
                style="color: #4a4a4a; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 500;">
                Produits en stock normal</div>
            <div class="stat-value"
                style="font-size: 2.2rem; font-weight: 800; color: #00AEEF; margin-bottom: 4px; line-height: 1.2;">
                {{ $allProducts->count() - $alertProducts->count() }}</div>
            <div class="stat-sub" style="color: #4a4a4a; font-size: 0.75rem;">sur {{ $allProducts->count() }} total</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px;">

        {{-- Top produits mouvementés --}}
        <div class="card"
            style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); overflow: hidden; transition: all 0.3s ease;">
            <div class="card-header" style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 24px;">
                <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                    <i class="fas fa-chart-bar" style="color: #00AEEF; margin-right: 10px;"></i> Top 10 — Produits les plus
                    mouvementés
                </div>
            </div>
            <div style="padding: 20px 24px;">
                @php $maxMv = $topProducts->max('movements_count') ?: 1; @endphp
                @foreach ($topProducts as $p)
                    <div style="margin-bottom: 20px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span
                                style="font-size: 0.85rem; color: #333333; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-box" style="color: #00AEEF; font-size: 0.7rem;"></i>
                                <span
                                    style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $p->name }}</span>
                            </span>
                            <span
                                style="font-size: 0.8rem; font-weight: 700; color: #00AEEF; background: rgba(0, 174, 239, 0.1); padding: 4px 10px; border-radius: 20px;">{{ $p->movements_count }}
                                mvts</span>
                        </div>
                        <div style="height: 6px; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                            <div
                                style="height: 100%; width: {{ round(($p->movements_count / $maxMv) * 100) }}%; background: linear-gradient(90deg, #00AEEF, #0095d4); border-radius: 10px; transition: width 0.3s ease;">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Valeur par catégorie --}}
        <div class="card"
            style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); overflow: hidden; transition: all 0.3s ease;">
            <div class="card-header" style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 24px;">
                <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                    <i class="fas fa-chart-pie" style="color: #FF6A00; margin-right: 10px;"></i> Valeur du stock par
                    catégorie
                </div>
            </div>
            <div style="padding: 20px 24px;">
                @php $maxVal = $valueByCategory->max('value') ?: 1; @endphp
                @foreach ($valueByCategory as $cat)
                    <div style="margin-bottom: 20px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="font-size: 0.85rem; color: #333333; display: flex; align-items: center; gap: 6px;">
                                <span style="font-size: 1rem;">{{ $cat['icon'] }}</span>
                                <span style="font-weight: 500;">{{ $cat['name'] }}</span>
                                <span style="color: #4a4a4a; font-size: 0.7rem;">({{ $cat['count'] }} produits)</span>
                            </span>
                            <span
                                style="font-size: 0.8rem; font-weight: 700; color: #FF6A00; background: rgba(255, 106, 0, 0.1); padding: 4px 10px; border-radius: 20px;">{{ number_format($cat['value'] / 1000, 0, ',', ' ') }}K
                                F</span>
                        </div>
                        <div style="height: 6px; background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                            <div
                                style="height: 100%; width: {{ round(($cat['value'] / $maxVal) * 100) }}%; background: linear-gradient(90deg, #FF6A00, #e55a00); border-radius: 10px; transition: width 0.3s ease;">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Activité mensuelle --}}
    <div class="card"
        style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); margin-bottom: 32px; overflow: hidden; transition: all 0.3s ease;">
        <div class="card-header" style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 24px;">
            <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                <i class="fas fa-calendar-alt" style="color: #00AEEF; margin-right: 10px;"></i> Activité mensuelle — 12
                derniers mois
            </div>
        </div>
        <div style="padding: 24px;">
            @php $maxMonth = max($monthlyMovements->max('in'), $monthlyMovements->max('out')) ?: 1; @endphp
            <div style="display: flex; align-items: flex-end; gap: 6px; height: 180px; margin-bottom: 16px;">
                @foreach ($monthlyMovements as $month)
                    <div style="flex: 1; display: flex; gap: 4px; align-items: flex-end; height: 100%;">
                        <div style="flex: 1; height: {{ max(4, round(($month['in'] / $maxMonth) * 100)) }}%; background: linear-gradient(180deg, #00AEEF, #0080b3); border-radius: 8px 8px 4px 4px; transition: height 0.3s ease; cursor: pointer;"
                            title="{{ $month['label'] }}: {{ $month['in'] }} entrées"></div>
                        <div style="flex: 1; height: {{ max(4, round(($month['out'] / $maxMonth) * 100)) }}%; background: linear-gradient(180deg, #FF6A00, #cc5500); border-radius: 8px 8px 4px 4px; transition: height 0.3s ease; cursor: pointer;"
                            title="{{ $month['label'] }}: {{ $month['out'] }} sorties"></div>
                    </div>
                @endforeach
            </div>
            <div style="display: flex; gap: 6px; margin-bottom: 20px;">
                @foreach ($monthlyMovements as $month)
                    <div style="flex: 1; text-align: center; font-size: 0.7rem; font-weight: 500; color: #4a4a4a;">
                        {{ $month['label'] }}</div>
                @endforeach
            </div>
            <div
                style="display: flex; justify-content: center; gap: 32px; padding-top: 8px; border-top: 1px solid #f0f0f0;">
                <span style="display: inline-flex; align-items: center; gap: 10px;">
                    <span
                        style="display: inline-block; width: 14px; height: 14px; background: #00AEEF; border-radius: 4px;"></span>
                    <span style="color: #4a4a4a; font-size: 0.8rem;">Entrées</span>
                </span>
                <span style="display: inline-flex; align-items: center; gap: 10px;">
                    <span
                        style="display: inline-block; width: 14px; height: 14px; background: #FF6A00; border-radius: 4px;"></span>
                    <span style="color: #4a4a4a; font-size: 0.8rem;">Sorties</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Alertes --}}
    @if ($alertProducts->count() > 0)
        <div class="card"
            style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); margin-bottom: 32px; overflow: hidden;">
            <div class="card-header"
                style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center;">
                <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                    <i class="fas fa-exclamation-triangle" style="color: #FF6A00; margin-right: 10px;"></i> Produits à
                    réapprovisionner
                </div>
                <span
                    style="background: #FF6A00; color: white; padding: 4px 14px; border-radius: 30px; font-size: 0.75rem; font-weight: 600;">{{ $alertProducts->count() }}
                    alerte(s)</span>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 900px;">
                    <thead style="background: #fafafc;">
                        <tr>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-box" style="margin-right: 6px;"></i> Produit</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-barcode" style="margin-right: 6px;"></i> Référence</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-folder-tree" style="margin-right: 6px;"></i> Catégorie</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-chart-line" style="margin-right: 6px;"></i> Stock actuel</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-flag-checkered" style="margin-right: 6px;"></i> Seuil</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-tag" style="margin-right: 6px;"></i> Statut</th>
                            <th
                                style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                                <i class="fas fa-cogs" style="margin-right: 6px;"></i> Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alertProducts as $p)
                            <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s ease;">
                                <td style="padding: 14px 20px; font-weight: 500; color: #000000;">{{ $p->name }}</td>
                                <td style="padding: 14px 20px;"><span
                                        style="font-family: monospace; background: #f5f5f5; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem;">{{ $p->reference }}</span>
                                </td>
                                <td style="padding: 14px 20px; color: #4a4a4a;">{{ $p->category->name ?? '—' }}</td>
                                <td
                                    style="padding: 14px 20px; font-weight: 700; color: {{ $p->current_stock == 0 ? '#dc3545' : '#FF6A00' }};">
                                    {{ $p->current_stock }} {{ $p->unit }}</td>
                                <td style="padding: 14px 20px; color: #4a4a4a;">{{ $p->alert_threshold }}
                                    {{ $p->unit }}</td>
                                <td style="padding: 14px 20px;">
                                    <span
                                        style="background: {{ $p->current_stock == 0 ? '#dc3545' : '#FF6A00' }}; color: white; padding: 4px 14px; border-radius: 30px; font-size: 0.7rem; font-weight: 600;">
                                        {{ $p->stock_status_label }}
                                    </span>
                                </td>
                                <td style="padding: 14px 20px;">
                                    <a href="{{ route('movements.create', ['equipment_id' => $p->id, 'type' => 'in']) }}"
                                        class="btn btn-sm"
                                        style="background: #00AEEF; border: none; border-radius: 10px; padding: 6px 16px; font-size: 0.7rem; color: white; text-decoration: none; font-weight: 500; transition: all 0.2s ease;">
                                        <i class="fas fa-arrow-down"></i> Réapprovisionner
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Rapport complet --}}
    <div class="card"
        style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04); overflow: hidden;">
        <div class="card-header"
            style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center;">
            <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                <i class="fas fa-database" style="color: #00AEEF; margin-right: 10px;"></i> Inventaire complet
            </div>
            <span style="font-size: 0.75rem; color: #4a4a4a; background: #f5f5f5; padding: 4px 14px; border-radius: 30px;">
                <i class="fas fa-boxes"></i> {{ $allProducts->count() }} produit(s) — Total :
                {{ number_format($totalValue, 0, ',', ' ') }} FCFA
            </span>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 1100px;">
                <thead style="background: #fafafc;">
                    <tr>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-box"></i> Produit</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-barcode"></i> Réf.</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-folder-tree"></i> Catégorie</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-truck"></i> Fournisseur</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-shopping-cart"></i> Prix achat</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-chart-line"></i> Stock</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-coins"></i> Valeur stock</th>
                        <th
                            style="padding: 14px 20px; text-align: left; color: #333333; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-flag"></i> Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($allProducts as $p)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s ease;">
                            <td style="padding: 14px 20px; font-weight: 500; color: #000000;">{{ $p->name }}</td>
                            <td style="padding: 14px 20px;"><span
                                    style="font-family: monospace; background: #f5f5f5; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem;">{{ $p->reference }}</span>
                            </td>
                            <td style="padding: 14px 20px; color: #4a4a4a;">{{ $p->category->name ?? '—' }}</td>
                            <td style="padding: 14px 20px; color: #4a4a4a;">{{ $p->supplier->name ?? '—' }}</td>
                            <td style="padding: 14px 20px; font-family: monospace; color: #00AEEF; font-weight: 500;">
                                {{ $p->formatted_purchase_price }}</td>
                            <td style="padding: 14px 20px; font-weight: 600; color: #333333;">{{ $p->current_stock }}
                                {{ $p->unit }}</td>
                            <td style="padding: 14px 20px; font-family: monospace; font-weight: 600; color: #000000;">
                                {{ number_format($p->total_value, 0, ',', ' ') }} F</td>
                            <td style="padding: 14px 20px;">
                                @if ($p->stock_status == 'rupture')
                                    <span
                                        style="background: #dc3545; color: white; padding: 4px 14px; border-radius: 30px; font-size: 0.7rem; font-weight: 600;">Rupture</span>
                                @elseif($p->stock_status == 'bas')
                                    <span
                                        style="background: #FF6A00; color: white; padding: 4px 14px; border-radius: 30px; font-size: 0.7rem; font-weight: 600;">Stock
                                        bas</span>
                                @else
                                    <span
                                        style="background: #00AEEF; color: white; padding: 4px 14px; border-radius: 30px; font-size: 0.7rem; font-weight: 600;">OK</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot style="background: #fafafc; border-top: 2px solid #e9ecef;">
                    <tr>
                        <td colspan="6" style="font-weight: 700; padding: 14px 20px; color: #333333;">TOTAL GÉNÉRAL
                        </td>
                        <td
                            style="font-family: monospace; font-size: 1rem; font-weight: 800; padding: 14px 20px; color: #00AEEF;">
                            {{ number_format($totalValue, 0, ',', ' ') }} FCFA</td>
                        <td style="padding: 14px 20px;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <style>
        /* Hover effects */
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        .btn-ghost:hover {
            background: #f8fafc !important;
            border-color: #00AEEF !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 174, 239, 0.15);
        }

        .btn-sm:hover {
            transform: translateY(-1px);
            background: #0095d4 !important;
            box-shadow: 0 4px 8px rgba(0, 174, 239, 0.3);
        }

        tbody tr:hover {
            background-color: #fafafc;
            transition: background-color 0.2s ease;
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #00AEEF;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0095d4;
        }
    </style>
@endsection
