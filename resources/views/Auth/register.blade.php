<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inscription - Gestion des Notes</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Icônes Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f8;
    }

    .auth-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .auth-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      max-width: 900px;
      width: 100%;
      display: flex;
      overflow: hidden;
    }

    .auth-left {
      background: linear-gradient(45deg, #4f46e5, #6366f1);
      color: white;
      flex: 1;
      padding: 40px 30px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .auth-left .app-icon {
      font-size: 5rem;
      margin-bottom: 1rem;
    }

    .auth-left .app-name {
      font-weight: 700;
      font-size: 2.2rem;
      letter-spacing: 2px;
    }

    .auth-right {
      flex: 1;
      padding: 40px 30px;
    }

    .auth-title {
      font-weight: 700;
      font-size: 1.9rem;
      color: #212529;
      margin-bottom: 2rem;
      letter-spacing: 1.1px;
      text-align: center;
    }

    .form-control:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 8px rgba(79, 70, 229, 0.3);
    }

    .btn-auth {
      background: linear-gradient(45deg, #4f46e5, #6366f1);
      border: none;
      font-weight: 600;
      padding: 0.75rem 0;
      font-size: 1.15rem;
      border-radius: 8px;
      transition: background 0.3s ease;
    }

    .btn-auth:hover {
      background: linear-gradient(45deg, #6366f1, #4f46e5);
    }

    .links {
      margin-top: 1rem;
      font-size: 0.9rem;
      text-align: center;
    }

    .links a {
      color: #4f46e5;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .links a:hover {
      color: #3730a3;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .auth-card {
        flex-direction: column;
        max-width: 400px;
      }

      .auth-left,
      .auth-right {
        padding: 30px;
      }
    }
  </style>
</head>
<body>

<div class="auth-container">
  <div class="auth-card shadow-sm">

    <!-- Partie gauche -->
    <div class="auth-left">
      <div class="app-icon">
        <i class="bi bi-mortarboard-fill text-white"></i>
      </div>
      <div class="app-name">Uninote</div>
    </div>

    <!-- Partie droite -->
    <div class="auth-right">
      <h2 class="auth-title">Créer un compte</h2>

      <form method="POST" action="{{ route('storeregister') }}">
        @csrf

        <div class="mb-3">
          <input
            type="text"
            name="first_name"
            class="form-control form-control-lg @error('first_name') is-invalid @enderror"
            placeholder="Prénom"
            value="{{ old('first_name') }}"
            required
            autofocus
          />
          @error('first_name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <input
            type="text"
            name="last_name"
            class="form-control form-control-lg @error('last_name') is-invalid @enderror"
            placeholder="Nom"
            value="{{ old('last_name') }}"
            required
          />
          @error('last_name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <input
            type="email"
            name="email"
            class="form-control form-control-lg @error('email') is-invalid @enderror"
            placeholder="Adresse e-mail"
            value="{{ old('email') }}"
            required
          />
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <input
            type="password"
            name="password"
            class="form-control form-control-lg @error('password') is-invalid @enderror"
            placeholder="Mot de passe"
            required
            minlength="8"
          />
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <input
            type="password"
            name="password_confirmation"
            class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
            placeholder="Confirmer le mot de passe"
            required
            minlength="8"
          />
          @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-auth w-100">S'inscrire</button>
      </form>

      <div class="links">
        <p>Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
      </div>
    </div>

  </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
