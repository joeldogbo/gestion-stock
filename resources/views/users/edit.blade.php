@extends('layouts.app')
@section('title', 'Modifier — ' . $user->name)
@section('page-title', 'Modifier l\'utilisateur')

@section('content')
    <div class="page-header"
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 class="page-title" style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Modifier
                : {{ $user->name }}</h1>
            <p class="page-subtitle" style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-user-edit" style="color: #00AEEF; margin-right: 6px;"></i> Mettez à jour les informations de
                l'utilisateur
            </p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-ghost"
            style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 8px 20px; color: #4a4a4a; font-weight: 500; transition: all 0.2s ease; text-decoration: none;">
            <i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Retour
        </a>
    </div>

    <div style="max-width: 700px; margin: 0 auto;">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf @method('PUT')
            <div class="card"
                style="border-radius: 24px; border: none; background: #FFFFFF; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden; transition: all 0.3s ease;">
                <div class="card-header" style="background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 28px;">
                    <div class="card-title" style="font-weight: 700; color: #000000; font-size: 1.1rem;">
                        <i class="fas fa-user-circle" style="color: #00AEEF; margin-right: 10px;"></i> Informations de
                        l'utilisateur
                    </div>
                </div>
                <div style="padding: 28px;">

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-user" style="color: #00AEEF; margin-right: 6px;"></i> Nom complet <span
                                style="color: #FF6A00;">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-user"
                                style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4a4a4a; font-size: 0.9rem;"></i>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px 12px 44px; font-size: 0.9rem; transition: all 0.2s ease;"
                                placeholder="Jean Dupont">
                        </div>
                        @error('name')
                            <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                    class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-envelope" style="color: #00AEEF; margin-right: 6px;"></i> Adresse email <span
                                style="color: #FF6A00;">*</span>
                        </label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope"
                                style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4a4a4a; font-size: 0.9rem;"></i>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px 12px 44px; font-size: 0.9rem; transition: all 0.2s ease;"
                                placeholder="utilisateur@cidata.ci">
                        </div>
                        @error('email')
                            <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                    class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" style="margin-bottom: 24px;">
                        <label
                            style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                            <i class="fas fa-user-tag" style="color: #00AEEF; margin-right: 6px;"></i> Rôle <span
                                style="color: #FF6A00;">*</span>
                        </label>
                        <select name="role" required
                            style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.9rem; transition: all 0.2s ease; background: white; cursor: pointer;">
                            <option value="Commercial" {{ old('role', $user->role) == 'Commercial' ? 'selected' : '' }}>
                                <i class="fas fa-boxes"></i> Commercial
                            </option>
                            <option value="superviseur" {{ old('role', $user->role) == 'superviseur' ? 'selected' : '' }}>
                                <i class="fas fa-chart-line"></i> Superviseur
                            </option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                                <i class="fas fa-crown"></i> Administrateur
                            </option>
                        </select>
                        <div class="form-hint"
                            style="font-size: 0.7rem; color: #4a4a4a; margin-top: 8px; background: #f8fafc; padding: 8px 12px; border-radius: 10px;">
                            <i class="fas fa-info-circle" style="color: #00AEEF;"></i>
                            <strong>Admin</strong> : accès total · <strong>Superviseur</strong> : lecture + rapports ·
                            <strong>Commercial</strong> : mouvements
                        </div>
                    </div>

                    <div class="info-box"
                        style="background: #FFF8F0; border-left: 4px solid #FF6A00; border-radius: 12px; padding: 14px 16px; margin-bottom: 24px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-info-circle" style="color: #FF6A00; font-size: 1rem;"></i>
                            <span style="font-size: 0.75rem; color: #4a4a4a;">
                                <strong style="color: #FF6A00;">Information</strong> : Laissez le mot de passe vide pour ne
                                pas le modifier.
                            </span>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div class="form-group">
                            <label
                                style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                                <i class="fas fa-lock" style="color: #00AEEF; margin-right: 6px;"></i> Nouveau mot de passe
                            </label>
                            <div style="position: relative;">
                                <i class="fas fa-key"
                                    style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4a4a4a; font-size: 0.9rem;"></i>
                                <input type="password" name="password" id="password" minlength="8"
                                    style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px 12px 44px; font-size: 0.9rem; transition: all 0.2s ease;"
                                    placeholder="••••••••">
                                <button type="button" id="togglePassword"
                                    style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #4a4a4a; cursor: pointer;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="form-error" style="color: #dc3545; font-size: 0.75rem; margin-top: 6px;"><i
                                        class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label
                                style="font-weight: 600; color: #333333; margin-bottom: 8px; display: block; font-size: 0.85rem;">
                                <i class="fas fa-check-circle" style="color: #00AEEF; margin-right: 6px;"></i>
                                Confirmation
                            </label>
                            <div style="position: relative;">
                                <i class="fas fa-lock"
                                    style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #4a4a4a; font-size: 0.9rem;"></i>
                                <input type="password" name="password_confirmation"
                                    style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px 12px 44px; font-size: 0.9rem; transition: all 0.2s ease;"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="padding-top: 8px; border-top: 1px solid #f0f0f0;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" name="is_active" id="is_active" value="1"
                                    style="width: 18px; height: 18px; cursor: pointer; accent-color: #00AEEF;"
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                <span style="color: #333333; font-size: 0.85rem; font-weight: 500;">
                                    <i class="fas fa-check-circle" style="color: #00AEEF; margin-right: 6px;"></i> Compte
                                    actif
                                </span>
                            </label>
                            <span style="font-size: 0.7rem; color: #4a4a4a;">
                                <i class="fas fa-info-circle"></i> Un compte inactif ne pourra pas se connecter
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
                <a href="{{ route('users.index') }}" class="btn btn-ghost"
                    style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 28px; color: #4a4a4a; font-weight: 500; text-decoration: none; transition: all 0.2s ease;">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </div>
        </form>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }
    </script>

    <style>
        /* Focus styles */
        input:focus,
        select:focus {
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

        /* Select custom styling */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234a4a4a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px;
            padding-right: 40px !important;
        }

        /* Checkbox hover */
        input[type="checkbox"]:hover {
            transform: scale(1.05);
            transition: transform 0.2s ease;
        }

        /* Placeholder styling */
        ::placeholder {
            color: #adb5bd;
            font-size: 0.85rem;
        }
    </style>
@endsection
