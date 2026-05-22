@extends('layouts.app')
@section('title', 'Nouvel équipement')
@section('page-title', 'Nouvel équipement')

@section('content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Nouveau
                équipement</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">Remplissez les informations de l'équipement</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-ghost"
            style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 20px; color: #4a4a4a; text-decoration: none; font-weight: 500; transition: all 0.2s ease;">
            <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Retour
        </a>
    </div>

    <div style="max-width: 780px;">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="card"
                style="margin-bottom: 24px; border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #e9ecef; padding: 18px 24px;">
                    <div class="card-title" style="font-weight: 700; color: #000000;">
                        <i class="fas fa-info-circle" style="color: #00AEEF; margin-right: 8px;"></i> Informations générales
                    </div>
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="form-row"
                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-barcode" style="color: #00AEEF; margin-right: 6px;"></i> Référence <span
                                    style="color: #FF6A00;">*</span>
                            </label>
                            <input type="text" name="reference" value="{{ old('reference', $nextRef) }}" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem; transition: all 0.2s ease;">
                            @error('reference')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-folder-tree" style="color: #00AEEF; margin-right: 6px;"></i> Catégorie
                                <span style="color: #FF6A00;">*</span>
                            </label>
                            <select name="category_id" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem; background: white;">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->icon }}
                                        {{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column; margin-bottom: 20px;">
                        <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                            <i class="fas fa-tag" style="color: #00AEEF; margin-right: 6px;"></i> Nom de l'équipement <span
                                style="color: #FF6A00;">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Ex: Ordinateur portable Dell Inspiron 15" required
                            style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem;">
                        @error('name')
                            <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                    class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column; margin-bottom: 20px;">
                        <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                            <i class="fas fa-align-left" style="color: #00AEEF; margin-right: 6px;"></i> Description
                        </label>
                        <textarea name="description" rows="3" placeholder="Description détaillée de l'équipement..."
                            style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem; resize: vertical;">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group" style="display: flex; flex-direction: column;">
                        <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                            <i class="fas fa-truck" style="color: #00AEEF; margin-right: 6px;"></i> Fournisseur
                        </label>
                        <select name="supplier_id"
                            style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem; background: white;">
                            <option value="">-- Aucun --</option>
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->id }}"
                                    {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-hashtag" style="color: #00AEEF; margin-right: 6px;"></i> Numéro de série
                            </label>
                            <input type="text" name="serial_number" value="{{ old('serial_number') }}"
                                placeholder="Ex: SN-2025-ABCDEF"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem;">
                            @error('serial_number')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-network-wired" style="color: #00AEEF; margin-right: 6px;"></i> Adresse MAC
                            </label>
                            <input type="text" name="mac_address" value="{{ old('mac_address') }}"
                                placeholder="Ex: AA:BB:CC:DD:EE:FF"
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem;">
                            @error('mac_address')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card"
                style="margin-bottom: 24px; border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #e9ecef; padding: 18px 24px;">
                    <div class="card-title" style="font-weight: 700; color: #000000;">
                        <i class="fas fa-chart-line" style="color: #FF6A00; margin-right: 8px;"></i> Prix & Stock
                    </div>
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="form-row"
                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-shopping-cart" style="color: #00AEEF; margin-right: 6px;"></i> Prix
                                d'achat <span style="color: #FF6A00;">*</span>
                            </label>
                            <div
                                style="display: flex; align-items: center; border: 1.5px solid #e9ecef; border-radius: 12px; overflow: hidden;">
                                <span
                                    style="background: white; padding: 12px 14px; color: #4a4a4a; font-weight: 500; border-right: 1px solid #e9ecef;">FCFA</span>
                                <input type="number" name="purchase_price" value="{{ old('purchase_price', 0) }}"
                                    min="0" step="1" required
                                    style="border: none; flex: 1; padding: 12px 14px; font-size: 0.9rem; outline: none;">
                            </div>
                            @error('purchase_price')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-tag" style="color: #FF6A00; margin-right: 6px;"></i> Prix de vente
                            </label>
                            <div
                                style="display: flex; align-items: center; border: 1.5px solid #e9ecef; border-radius: 12px; overflow: hidden;">
                                <span
                                    style="background: white; padding: 12px 14px; color: #4a4a4a; font-weight: 500; border-right: 1px solid #e9ecef;">FCFA</span>
                                <input type="number" name="sale_price" value="{{ old('sale_price') }}" min="0"
                                    step="1"
                                    style="border: none; flex: 1; padding: 12px 14px; font-size: 0.9rem; outline: none;">
                            </div>
                        </div>
                    </div>
                    <div class="form-row"
                        style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-boxes" style="color: #00AEEF; margin-right: 6px;"></i> Stock initial
                                <span style="color: #FF6A00;">*</span>
                            </label>
                            <input type="number" name="current_stock" value="{{ old('current_stock', 0) }}"
                                min="0" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem;">
                            <div class="form-hint" style="font-size: 0.7rem; color: #4a4a4a; margin-top: 6px;">
                                <i class="fas fa-info-circle"></i> Un mouvement d'entrée sera créé automatiquement
                            </div>
                            @error('current_stock')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" style="display: flex; flex-direction: column;">
                            <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                                <i class="fas fa-exclamation-triangle" style="color: #FF6A00; margin-right: 6px;"></i>
                                Seuil d'alerte <span style="color: #FF6A00;">*</span>
                            </label>
                            <input type="number" name="alert_threshold" value="{{ old('alert_threshold', 5) }}"
                                min="0" required
                                style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem;">
                            <div class="form-hint" style="font-size: 0.7rem; color: #4a4a4a; margin-top: 6px;">
                                <i class="fas fa-bell"></i> Alerte déclenchée si stock ≤ seuil
                            </div>
                            @error('alert_threshold')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group" style="max-width: 220px; display: flex; flex-direction: column;">
                        <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                            <i class="fas fa-ruler" style="color: #00AEEF; margin-right: 6px;"></i> Unité de mesure
                        </label>
                        <select name="unit"
                            style="border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 14px; font-size: 0.9rem; background: white;">
                            <option value="unité">📦 Unité</option>
                            <option value="boîte">📦 Boîte</option>
                            <option value="pack">📦 Pack</option>
                            <option value="ramette">📄 Ramette</option>
                            <option value="bobine">🧵 Bobine</option>
                            <option value="kg">⚖️ Kilogramme</option>
                            <option value="litre">💧 Litre</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card"
                style="margin-bottom: 28px; border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #e9ecef; padding: 18px 24px;">
                    <div class="card-title" style="font-weight: 700; color: #000000;">
                        <i class="fas fa-image" style="color: #00AEEF; margin-right: 8px;"></i> Image (optionnel)
                    </div>
                </div>
                <div class="card-body" style="padding: 24px;">
                    <div class="form-group" style="display: flex; flex-direction: column;">
                        <label style="font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.85rem;">
                            <i class="fas fa-upload" style="margin-right: 6px;"></i> Photo de l'équipement
                        </label>
                        <input type="file" name="image" accept="image/*"
                            style="background: transparent; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 14px;">
                        <div class="form-hint" style="font-size: 0.7rem; color: #4a4a4a; margin-top: 8px;">
                            <i class="fas fa-info-circle"></i> Formats acceptés : JPG, PNG, GIF — Max 2 Mo
                        </div>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary"
                    style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px 28px; color: white; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s ease;">
                    <i class="fas fa-save" style="margin-right: 8px;"></i> Enregistrer l'équipement
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-ghost"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 24px; color: #4a4a4a; text-decoration: none; font-weight: 500; transition: all 0.2s ease;">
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

        .btn-ghost:hover {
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
    </style>
@endsection
