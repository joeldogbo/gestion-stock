<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — CIDATA Stock</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --cidata-blue: #00AEEF;
            --cidata-orange: #FF6A00;
            --cidata-dark: #333333;
            --cidata-black: #000000;
            --cidata-gray: #4a4a4a;
            --cidata-light-bg: #FFFFFF;
            --cidata-border-light: #e9ecef;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #eef2f6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            padding: 1.5rem;
        }

        .login-container {
            max-width: 460px;
            margin: 0 auto;
        }

        .card {
            border: none;
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            background: var(--cidata-light-bg);
            overflow: hidden;
        }

        /* Logo section */
        .logo-section {
            text-align: center;
            padding: 32px 32px 0 32px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--cidata-blue), #0095d4);
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 12px 24px rgba(0, 174, 239, 0.25);
            transition: transform 0.3s ease;
        }

        .logo-icon:hover {
            transform: scale(1.02);
        }

        .logo-icon i {
            font-size: 40px;
            color: white;
        }

        .logo-section h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--cidata-black);
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .logo-section p {
            color: var(--cidata-gray);
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Form section */
        .form-section {
            padding: 32px;
        }

        .welcome-text h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--cidata-black);
            margin-bottom: 8px;
        }

        .welcome-text p {
            color: var(--cidata-gray);
            font-size: 0.85rem;
            margin-bottom: 24px;
        }

        /* Demo credentials */
        .demo-card {
            background: #FFF8F0;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
            border-left: 4px solid var(--cidata-orange);
        }

        .demo-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--cidata-orange);
            font-size: 0.85rem;
        }

        .demo-title i {
            font-size: 14px;
        }

        .demo-credential {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ffe0b5;
        }

        .demo-credential:last-child {
            border-bottom: none;
        }

        .demo-label {
            font-weight: 600;
            color: var(--cidata-orange);
            font-size: 0.8rem;
        }

        .demo-value {
            font-family: monospace;
            color: var(--cidata-dark);
            font-size: 0.8rem;
        }

        .demo-value i {
            color: var(--cidata-gray);
            margin-right: 6px;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--cidata-dark);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .form-group label i {
            margin-right: 6px;
            color: var(--cidata-blue);
            width: 18px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i.input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cidata-gray);
            font-size: 1rem;
        }

        .form-control {
            border: 1.5px solid var(--cidata-border-light);
            border-radius: 14px;
            padding: 12px 16px 12px 42px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            background: #FFFFFF;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--cidata-blue);
            box-shadow: 0 0 0 4px rgba(0, 174, 239, 0.1);
        }

        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--cidata-gray);
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: var(--cidata-blue);
        }

        /* Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .checkbox-wrapper input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--cidata-blue);
        }

        .checkbox-wrapper label {
            color: var(--cidata-dark);
            font-size: 0.85rem;
            cursor: pointer;
            margin: 0;
        }

        /* Button */
        .btn-login {
            width: 100%;
            background: var(--cidata-blue);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            transition: all 0.2s ease;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #0095d4;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 174, 239, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Links */
        .forgot-link {
            text-align: center;
            margin-top: 20px;
        }

        .forgot-link a {
            color: var(--cidata-orange);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-link a:hover {
            color: var(--cidata-blue);
        }

        /* Alert */
        .alert-custom {
            background-color: #FFF5F5;
            border-left: 4px solid #dc3545;
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-custom i {
            color: #dc3545;
            font-size: 1.1rem;
        }

        .alert-custom .alert-content {
            flex: 1;
            color: #a11a2a;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 24px;
            color: var(--cidata-gray);
            font-size: 0.7rem;
        }

        .footer i {
            margin: 0 4px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .form-section {
                padding: 24px;
            }

            .logo-section {
                padding: 24px 24px 0 24px;
            }

            .logo-icon {
                width: 65px;
                height: 65px;
            }

            .logo-icon i {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <div class="login-container">

            <!-- Card Principal -->
            <div class="card">

                <!-- Logo -->
                <div class="logo-section">
                    <div class="logo-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h1>CIDATA Stock</h1>
                    <p>Gestion de stock professionnelle</p>
                </div>

                <!-- Formulaire -->
                <div class="form-section">

                    <div class="welcome-text">
                        <h2>Bienvenue</h2>
                        <p>Connectez-vous à votre espace de travail</p>
                    </div>

                    

                    <!-- Errors -->
                    @if ($errors->any())
                        <div class="alert-custom">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div class="alert-content">
                                <strong>Erreur</strong><br>
                                {{ $errors->first() }}
                            </div>
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf

                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Adresse email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    placeholder="exemple@cidata.ci" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mot de passe</label>
                            <div class="input-wrapper">
                                <i class="fas fa-key input-icon"></i>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="••••••••" required>
                                <button type="button" class="password-toggle" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="checkbox-wrapper">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Se souvenir de moi</label>
                        </div>

                        <button type="submit" class="btn-login">
                            <i class="fas fa-arrow-right-to-bracket"></i>
                            Se connecter
                        </button>
                    </form>

                    <div class="forgot-link">
                        <a href="#"><i class="fas fa-question-circle"></i> Mot de passe oublié ?</a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <i class="fas fa-copyright"></i> CIDATA {{ date('Y') }} — Solutions innovantes pour votre stock
            </div>

        </div>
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

</body>

</html>
