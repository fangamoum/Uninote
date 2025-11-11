<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Inscription - Gestion des Notes</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Icônes Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: #f3f4f6;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1rem;
      margin: 0;
    }

    .register-container {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      max-width: 950px;
      width: 100%;
      display: flex;
      flex-wrap: wrap;
    }

    .register-left {
      background: linear-gradient(135deg, #6366f1, #4f46e5);
      color: white;
      flex: 1 1 300px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem;
      text-align: center;
    }

    .register-left i {
      font-size: 4rem;
      margin-bottom: 1rem;
    }

    .register-left h1 {
      font-size: 1.8rem;
      font-weight: bold;
    }

    .register-left p {
      font-size: 0.95rem;
      opacity: 0.85;
      margin-top: 1rem;
      max-width: 280px;
    }

    .register-right {
      flex: 1 1 400px;
      padding: 2rem;
    }

    .register-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 1rem;
    }

    .register-subtitle {
      font-size: 0.95rem;
      color: #6b7280;
      margin-bottom: 2rem;
    }

    .form-control {
      border-radius: 10px;
    }

    .form-control:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 0 0.15rem rgba(99, 102, 241, 0.3);
    }

    .btn-register {
      background: linear-gradient(to right, #4f46e5, #6366f1);
      color: white;
      border: none;
      font-weight: 600;
      padding: 0.75rem;
      border-radius: 10px;
      transition: 0.3s ease;
    }

    .btn-register:hover {
      background: linear-gradient(to right, #6366f1, #4f46e5);
      box-shadow: 0 8px 16px rgba(99, 102, 241, 0.2);
    }

    .text-danger {
      font-size: 0.85rem;
      margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
      .register-container {
        flex-direction: column;
      }

      .register-left,
      .register-right {
        border-radius: 0;
      }

      .register-left {
        padding: 1.5rem;
      }

      .register-right {
        padding: 2rem 1.5rem;
      }
    }
  </style>
</head>
<body>

  <div class="register-container">

    <!-- Colonne gauche : logo + nom -->
    <div class="register-left">
      <i class="bi bi-mortarboard-fill"></i>
      <h1>Uninote</h1>

    </div>

    <!-- Colonne droite : formulaire -->
    <div class="register-right">
      <h2 class="register-title">Créer un mot de passe</h2>
      <p class="register-subtitle">Merci de définir un mot de passe sécurisé pour activer votre compte.</p>

      <form method="POST" action="{{ route('invitation.submit', $user->invite_token) }}">
        @csrf

        <div class="form-floating mb-3">
          <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Mot de passe" required>
          <label for="password">Mot de passe</label>
          @error('password')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-floating mb-4">
          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
          <label for="password_confirmation">Confirmer le mot de passe</label>
        </div>

        <button type="submit" class="btn btn-register w-100">Activer mon compte</button>
      </form>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
