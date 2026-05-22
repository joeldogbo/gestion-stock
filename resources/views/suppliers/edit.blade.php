@extends('layouts.app')
@section('title', 'Modifier — ' . $supplier->name)
@section('page-title', 'Modifier le fournisseur')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Modifier
                : {{ $supplier->name }}</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-truck" style="color: #00AEEF; margin-right: 6px;"></i> Mettez à jour les informations du
                fournisseur
            </p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn btn-ghost"
            style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 20px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease; text-decoration: none;">
            <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Retour
        </a>
    </div>

    <div style="max-width: 700px; margin: 0 auto;">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
            @csrf @method('PUT')
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden; transition: all 0.3s ease;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 28px;">
                    <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                        <i class="fas fa-edit" style="color: #00AEEF; margin-right: 10px;"></i> Informations du fournisseur
                    </div>
                </div>
                <div style="padding: 28px;">

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-building" style="color: #00AEEF; margin-right: 6px;"></i> Nom de l'entreprise
                            <span style="color: #FF6A00;">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required
                            style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.9rem; transition: all 0.2s ease;"
                            placeholder="Ex: CIDATA Logistics, SARL">
                        @error('name')
                            <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                    class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                        <div class="form-group">
                            <label
                                style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                                <i class="fas fa-user" style="color: #00AEEF; margin-right: 6px;"></i> Nom du contact
                            </label>
                            <input type="text" name="contact_name"
                                value="{{ old('contact_name', $supplier->contact_name) }}"
                                style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.9rem; transition: all 0.2s ease;"
                                placeholder="Jean Dupont">
                        </div>
                        <div class="form-group">
                            <label
                                style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                                <i class="fas fa-phone" style="color: #00AEEF; margin-right: 6px;"></i> Téléphone
                            </label>
                            <input type="tel" name="phone" value="{{ old('phone', $supplier->phone) }}"
                                style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.9rem; transition: all 0.2s ease;"
                                placeholder="+225 07 00 00 00">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-envelope" style="color: #00AEEF; margin-right: 6px;"></i> Adresse email
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope"
                                style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4a4a4a; font-size: 0.9rem;"></i>
                            <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                                style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px 12px 44px; font-size: 0.9rem; transition: all 0.2s ease;"
                                placeholder="contact@fournisseur.com">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-map-marker-alt" style="color: #00AEEF; margin-right: 6px;"></i> Adresse
                            complète
                        </label>
                        <textarea name="address" rows="3"
                            style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.9rem; resize: vertical; transition: all 0.2s ease;"
                            placeholder="Adresse du fournisseur...">{{ old('address', $supplier->address) }}</textarea>
                    </div>

                    <div class="form-group" style="padding-top: 8px; border-top: 1px solid #f0f0f0;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                    style="width: 18px; height: 18px; cursor: pointer; accent-color: #00AEEF;"
                                    {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}>
                                <span style="color: #333333; font-size: 0.85rem; font-weight: 500;">
                                    <i class="fas fa-check-circle" style="color: #00AEEF; margin-right: 6px;"></i>
                                    Fournisseur actif
                                </span>
                            </label>
                            <span style="font-size: 0.7rem; color: #4a4a4a;">
                                <i class="fas fa-info-circle"></i> Un fournisseur inactif n'apparaîtra pas dans les
                                sélections
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary"
                    style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px 32px; color: white; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s ease;">
                    <i class="fas fa-save" style="margin-right: 8px;"></i> Enregistrer les modifications
                </button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-ghost"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 28px; color: #4a4a4a; font-weight: 500; text-decoration: none; transition: all 0.2s ease;">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <style>
        /* Focus styles */
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #00AEEF !important;
            box-shadow: 0 0 0 4px rgba(0, 174, 239, 0.1);
        }

        /* Button hover effects */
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

        /* Card hover effect */
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        /* Checkbox custom styling */
        input[type="checkbox"] {
            transition: all 0.2s ease;
        }

        input[type="checkbox"]:hover {
            transform: scale(1.05);
        }

        /* Placeholder styling */
        ::placeholder {
            color: #adb5bd;
            font-size: 0.85rem;
        }
    </style>
@endsection
