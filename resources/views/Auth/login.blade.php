<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Connexion - Uninote</title>

  <!-- Bootstrap 5 CSS + Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: #f4f6f8;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
    }

    .card-container {
      display: flex;
      max-width: 900px;
      width: 100%;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .left-side {
      background: linear-gradient(135deg, #4f46e5, #6366f1);
      color: white;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 2rem;
      text-align: center;
    }

    .app-icon {
      font-size: 5rem;
      margin-bottom: 1rem;
    }

    .app-name {
      font-weight: 900;
      font-size: 2.5rem;
      letter-spacing: 2px;
      user-select: none;
    }

    .right-side {
      flex: 1;
      padding: 3rem 2.5rem;
    }

    .login-title {
      font-weight: 700;
      font-size: 2rem;
      color: #212529;
      margin-bottom: 2rem;
      text-align: center;
      letter-spacing: 1.1px;
    }

    .form-control:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 8px rgba(79, 70, 229, 0.3);
    }

    .btn-login {
      background: linear-gradient(45deg, #4f46e5, #6366f1);
      border: none;
      font-weight: 600;
      padding: 0.75rem 0;
      font-size: 1.15rem;
      border-radius: 8px;
      transition: background 0.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(45deg, #6366f1, #4f46e5);
    }

    .btn-google {
      background-color: #4285F4;
      border: none;
      font-weight: 600;
      color: white;
      padding: 0.6rem 0;
      font-size: 1.05rem;
      border-radius: 8px;
      width: 100%;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 1rem;
    }

    .btn-google:hover {
      background-color: #3367d6;
    }

    .google-icon {
      width: 20px;
      height: 20px;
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
    }

    .links a:hover {
      color: #3730a3;
      text-decoration: underline;
    }

    .error-message {
      background-color: #fee2e2;
      color: #b91c1c;
      border-radius: 8px;
      padding: 12px 15px;
      margin-bottom: 1rem;
      border: 1px solid #fca5a5;
      font-size: 0.95rem;
    }

    @media (max-width: 768px) {
      .card-container {
        flex-direction: column;
        max-width: 400px;
      }
      .app-icon {
        font-size: 4rem;
      }
    }
  </style>
</head>
<body>
  <div class="card-container shadow-sm">
    <div class="left-side">
      <div class="app-icon"><i class="bi bi-mortarboard-fill text-white"></i></div>
      <div class="app-name">Uninote</div>
    </div>

    <div class="right-side">
      <h2 class="login-title">Connexion</h2>

      @if(Session('error_msg'))
        <div class="error-message text-center">
          {{ Session('error_msg') }}
        </div>
      @endif

      <form method="POST" action="{{ route('handlogin') }}">
        @csrf

        <div class="mb-4">
          <input type="email" name="email" class="form-control form-control-lg" placeholder="Adresse e-mail" value="{{ old('email') }}" required autofocus />
        </div>

        <div class="mb-3">
          <input type="password" name="password" class="form-control form-control-lg" placeholder="Mot de passe" required />
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Se souvenir de moi</label>
          </div>
          <a href="#" class="text-decoration-none" style="font-size: 0.9rem; color:#4f46e5;">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="btn btn-login w-100 mb-3">Se connecter</button>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
