@extends('layouts.app')
@section('title', 'Modifier — ' . $product->name)
@section('page-title', "Modifier l' équipement")

@section('content')
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-0" style="color: #000000;">Modifier : {{ $product->name }}</h5>
                <small class="text-muted ref-code" style="color: #4a4a4a;">
                    <i class="fas fa-barcode" style="margin-right: 4px;"></i> {{ $product->reference }}
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary btn-sm"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 14px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease;">
                    <i class="fas fa-eye" style="margin-right: 4px;"></i> Voir le détail
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 6px 14px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease;">
                    <i class="fas fa-arrow-left" style="margin-right: 4px;"></i> Retour
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- INFORMATIONS GÉNÉRALES --}}
            <div class="card mb-4 shadow-sm"
                style="border-radius: 20px; border: none; background: #FFFFFF; overflow: hidden;">
                <div class="card-header fw-bold"
                    style="background: white; border-bottom: 1px solid #e9ecef; padding: 16px 24px; color: #000000;">
                    <i class="fas fa-info-circle" style="color: #00AEEF; margin-right: 8px;"></i> Informations générales
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-barcode" style="color: #00AEEF; margin-right: 6px;"></i> Référence <span
                                    style="color: #FF6A00;">*</span>
                            </label>
                            <input type="text" name="reference" value="{{ old('reference', $product->reference) }}"
                                class="form-control" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; transition: all 0.2s ease;">
                            @error('reference')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-folder-tree" style="color: #00AEEF; margin-right: 6px;"></i> Catégorie
                                <span style="color: #FF6A00;">*</span>
                            </label>
                            <select name="category_id" class="form-select" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->icon }} {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-tag" style="color: #00AEEF; margin-right: 6px;"></i> Nom de l'équipement <span
                                    style="color: #FF6A00;">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                class="form-control" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                            @error('name')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-align-left" style="color: #00AEEF; margin-right: 6px;"></i> Description
                            </label>
                            <textarea name="description" rows="3" class="form-control"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; resize: vertical;">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-truck" style="color: #00AEEF; margin-right: 6px;"></i> Fournisseur
                            </label>
                            <select name="supplier_id" class="form-select"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                                <option value="">-- Aucun --</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}"
                                        {{ old('supplier_id', $product->supplier_id) == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-hashtag" style="color: #00AEEF; margin-right: 6px;"></i> Numéro de série
                            </label>
                            <input type="text" name="serial_number"
                                value="{{ old('serial_number', $product->serial_number) }}"
                                class="form-control" placeholder="Ex: SN-2025-ABCDEF"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                            @error('serial_number')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-network-wired" style="color: #00AEEF; margin-right: 6px;"></i> Adresse MAC
                            </label>
                            <input type="text" name="mac_address"
                                value="{{ old('mac_address', $product->mac_address) }}"
                                class="form-control" placeholder="Ex: AA:BB:CC:DD:EE:FF"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                            @error('mac_address')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- PRIX & SEUIL --}}
            <div class="card mb-4 shadow-sm"
                style="border-radius: 20px; border: none; background: #FFFFFF; overflow: hidden;">
                <div class="card-header fw-bold"
                    style="background: white; border-bottom: 1px solid #e9ecef; padding: 16px 24px; color: #000000;">
                    <i class="fas fa-chart-line" style="color: #FF6A00; margin-right: 8px;"></i> Prix & Seuil
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="alert alert-info mb-4" role="alert"
                        style="font-size: 0.85rem; background: #FFF8F0; border: none; border-left: 4px solid #FF6A00; border-radius: 12px; color: #4a4a4a;">
                        <i class="fas fa-info-circle" style="color: #FF6A00; margin-right: 8px;"></i>
                        Pour modifier le stock, utilisez un
                        <a href="{{ route('movements.create', ['equipment_id' => $product->id]) }}" class="fw-bold"
                            style="color: #00AEEF; text-decoration: none;">
                            <i class="fas fa-exchange-alt"></i> mouvement de stock
                        </a>.
                    </div>

                    <div class="row g-4">

                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-shopping-cart" style="color: #00AEEF; margin-right: 6px;"></i> Prix
                                d'achat <span style="color: #FF6A00;">*</span>
                            </label>
                            <div
                                style="display: flex; align-items: center; border: 1.5px solid #e9ecef; border-radius: 12px; overflow: hidden;">
                                <span
                                    style="background: white; padding: 12px 14px; color: #4a4a4a; font-weight: 500; border-right: 1px solid #e9ecef;">FCFA</span>
                                <input type="number" name="purchase_price"
                                    value="{{ old('purchase_price', $product->purchase_price) }}" class="form-control"
                                    min="0" step="1" required
                                    style="border: none; flex: 1; padding: 12px 14px; outline: none;">
                            </div>
                            @error('purchase_price')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-tag" style="color: #FF6A00; margin-right: 6px;"></i> Prix de vente
                            </label>
                            <div
                                style="display: flex; align-items: center; border: 1.5px solid #e9ecef; border-radius: 12px; overflow: hidden;">
                                <span
                                    style="background: white; padding: 12px 14px; color: #4a4a4a; font-weight: 500; border-right: 1px solid #e9ecef;">FCFA</span>
                                <input type="number" name="sale_price"
                                    value="{{ old('sale_price', $product->sale_price) }}" class="form-control"
                                    min="0" step="1"
                                    style="border: none; flex: 1; padding: 12px 14px; outline: none;">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-exclamation-triangle" style="color: #FF6A00; margin-right: 6px;"></i>
                                Seuil d'alerte <span style="color: #FF6A00;">*</span>
                            </label>
                            <input type="number" name="alert_threshold"
                                value="{{ old('alert_threshold', $product->alert_threshold) }}" class="form-control"
                                min="0" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                            <small class="text-muted" style="color: #4a4a4a !important; margin-top: 6px; display: block;">
                                <i class="fas fa-bell"></i> Alerte déclenchée si stock ≤ seuil
                            </small>
                            @error('alert_threshold')
                                <div class="text-danger small mt-1"><i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #333333; margin-bottom: 8px;">
                                <i class="fas fa-ruler" style="color: #00AEEF; margin-right: 6px;"></i> Unité de mesure
                            </label>
                            <select name="unit" class="form-select"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px;">
                                @foreach (['unité', 'boîte', 'pack', 'ramette', 'bobine', 'kg', 'litre'] as $u)
                                    <option value="{{ $u }}"
                                        {{ old('unit', $product->unit) == $u ? 'selected' : '' }}>
                                        @if ($u == 'unité')
                                            📦
                                        @elseif($u == 'boîte')
                                            📦
                                        @elseif($u == 'pack')
                                            📦
                                        @elseif($u == 'ramette')
                                            📄
                                        @elseif($u == 'bobine')
                                            🧵
                                        @elseif($u == 'kg')
                                            ⚖️
                                        @else
                                            💧
                                        @endif
                                        {{ ucfirst($u) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>

            {{-- BOUTONS --}}
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary"
                    style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px 28px; color: white; font-weight: 600; transition: all 0.2s ease;">
                    <i class="fas fa-save" style="margin-right: 8px;"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 24px; color: #4a4a4a; font-weight: 500; text-decoration: none; transition: all 0.2s ease;">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>

        </form>
    </div>

    <style>
        /* Focus styles */
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #00AEEF !important;
            box-shadow: 0 0 0 3px rgba(0, 174, 239, 0.1);
        }

        /* Button hover */
        .btn-primary:hover {
            background: #0095d4 !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 174, 239, 0.3);
        }

        .btn-outline-secondary:hover {
            background: #f8fafc !important;
            border-color: #00AEEF !important;
            transform: translateY(-1px);
        }

        /* Card hover */
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        /* Input group focus */
        .form-group:focus-within .form-group div {
            border-color: #00AEEF;
        }

        /* Alert link hover */
        .alert a:hover {
            text-decoration: underline !important;
        }
    </style>
@endsection
