<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Uninote - @yield('title', 'Tableau de bord')</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root {
      --sidebar-width: 260px;
      --sidebar-collapsed-width: 70px;
      --primary-color: #232946;
      --accent-color: #eebbc3;
      --hover-color: #393f5e;
      --light-bg: #f8f9fa;
      --text-color: #121629;
      --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    body {
      margin: 0;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background-color: var(--light-bg);
      color: var(--text-color);
      line-height: 1.6;
    }

    .app-container {
      display: flex;
      min-height: 100vh;
    }

    /* Sidebar Styles */
    .sidebar {
      width: var(--sidebar-width);
      background-color: var(--primary-color);
      color: #fff;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
      transition: var(--transition);
      z-index: 1100;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
      top: 0;
      left: 0;
    }

    .sidebar.collapsed {
      width: var(--sidebar-collapsed-width);
    }

    .sidebar .profile {
      text-align: center;
      padding: 20px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      transition: var(--transition);
    }

    .sidebar .profile img,
    .avatar-placeholder {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      margin: 0 auto;
      transition: var(--transition);
    }

    .sidebar.collapsed .profile img,
    .sidebar.collapsed .avatar-placeholder {
      width: 40px;
      height: 40px;
    }

    .avatar-placeholder {
      background-color: var(--accent-color);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: var(--primary-color);
    }

    .sidebar .name {
      margin-top: 8px;
      font-weight: 600;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      padding: 0 10px;
      transition: var(--transition);
    }

    .sidebar .nav-link {
      color: #d8d8f6;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      transition: var(--transition);
      border-radius: 6px;
      margin: 4px 12px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background-color: var(--hover-color);
      color: #fff;
      transform: translateX(4px);
    }

    .sidebar .nav-link i {
      font-size: 1.2rem;
      min-width: 24px;
      text-align: center;
    }

    .sidebar.collapsed .nav-link {
      padding: 12px 0;
      justify-content: center;
      margin: 4px 8px;
    }

    .sidebar.collapsed .nav-link span {
      display: none;
    }

    .sidebar.collapsed .name {
      display: none;
    }

    /* Content Area */
    .content-area {
      margin-left: var(--sidebar-width);
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      transition: var(--transition);
    }

    .sidebar.collapsed ~ .content-area {
      margin-left: var(--sidebar-collapsed-width);
    }

    /* Topbar Styles */
    .topbar {
      height: 70px;
      background-color: white;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 2rem;
      position: sticky;
      top: 0;
      z-index: 1050;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    .app-name {
      display: flex;
      align-items: center;
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--primary-color);
    }

    .app-name i {
      margin-right: 10px;
      font-size: 1.4rem;
    }

    .topbar-links {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .topbar-links a {
      font-weight: 500;
      color: var(--primary-color);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: var(--transition);
    }

    .topbar-links a:hover {
      color: var(--accent-color);
    }

    .topbar-links a i {
      font-size: 1.1rem;
    }

  .stat-card {
    border-radius: 16px;
    transition: transform 0.2s ease;
  }

  .stat-card:hover {
    transform: scale(1.02);
  }

  .icon-wrapper {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
  }


    /* Main Content */
    main {
      flex-grow: 1;
      padding: 2rem;
    }

    /* Footer */
    footer {
      background-color: #ffffff;
      text-align: center;
      padding: 1rem;
      font-size: 14px;
      color: #666;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
    }



    /* Toggle Button */
    .toggle-btn {
      display: none;
      position: fixed;
      top: 15px;
      left: 15px;
      background-color: var(--accent-color);
      border: none;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
      z-index: 2000;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .toggle-btn:hover {
      transform: scale(1.05);
    }

    /* Cacher le bouton quand la sidebar est ouverte */
    .sidebar.open ~ .toggle-btn {
      display: none !important;
    }

    /* Responsive Styles */
    @media (max-width: 1199px) {
      .sidebar {
        width: var(--sidebar-collapsed-width);
      }

      .sidebar:not(.collapsed) {
        width: var(--sidebar-width);
      }

      .content-area {
        margin-left: var(--sidebar-collapsed-width);
      }

      .sidebar .nav-link span {
        display: none;
      }

      .sidebar .name {
        display: none;
      }

      .sidebar .profile img,
      .sidebar .avatar-placeholder {
        width: 40px;
        height: 40px;
      }

      .sidebar .nav-link {
        padding: 12px 0;
        justify-content: center;
        margin: 4px 8px;
      }

      .sidebar:not(.collapsed) .nav-link span {
        display: inline;
      }

      .sidebar:not(.collapsed) .name {
        display: block;
      }

      .sidebar:not(.collapsed) .profile img,
      .sidebar:not(.collapsed) .avatar-placeholder {
        width: 50px;
        height: 50px;
      }

      .sidebar:not(.collapsed) .nav-link {
        padding: 12px 20px;
        justify-content: flex-start;
        margin: 4px 12px;
      }

      .app-name {
        margin-left:50px;
      }

      .topbar-links {
        margin-right:40px;
      }
    }

    @media (max-width: 992px) {
      .sidebar {
        left: -100%;
        width: var(--sidebar-width);
      }

      .sidebar.open {
        left: 0;
      }

      .sidebar .nav-link span {
        display: none;
      }

      .sidebar .name {
        display: none;
      }

      .sidebar .profile img,
      .sidebar .avatar-placeholder {
        width: 40px;
        height: 40px;
      }

      .sidebar .nav-link {
        padding: 12px 0;
        justify-content: center;
        margin: 4px 8px;
      }

      .content-area {
        margin-left: 0 !important;
      }

      .toggle-btn {
        display: block;
      }

      .app-name {
        margin-left:50px;
      }

      .topbar-links {
        margin-right:40px;
      }
    }

    @media (max-width: 576px) {
      main {
        padding: 1.5rem 1rem;
      }

      .topbar {
        padding: 0 1rem;
        height: 60px;
      }

      .topbar-links {
        gap: 1rem;
      }

      .topbar-links a span {
        display: none;
      }

      .topbar-links a i {
        font-size: 1.3rem;
      }

      .app-name {
        margin-left:50px;
      }

      .topbar-links {
        margin-right:40px;
      }

      :root {
        --sidebar-collapsed-width: 60px;
      }
    }
  </style>
</head>
<body>

<!-- Toggle sidebar for mobile -->
<button class="toggle-btn" onclick="toggleSidebar()">
  <i class="bi bi-list"></i>
</button>

<div class="app-container">
  <!-- Sidebar -->
  <nav class="sidebar collapsed" id="sidebar">
    <div class="profile">
      @if(Auth::user()->profile_picture)
        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Avatar" class="avatar-img">
      @else
        <div class="avatar-placeholder">
          {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
        </div>
      @endif
      <div class="name">{{ Auth::user()->first_name }}</div>
    </div>

    @php
      $role = Auth::user()->role;
    @endphp

    @if ($role === 'admin' || $role === 'assistant')
     <a href="{{ route('dashbord') }}" class="nav-link {{ request()->routeIs('dashbord') ? 'active' : '' }}">
      <i class="bi bi-house-door-fill"></i> <span>Tableau de bord</span>
    </a>
      <a href="{{ route('etudiant.index') }}" class="nav-link">
        <i class="bi bi-people-fill"></i> <span>Étudiants</span>
      </a>
      <a href="{{ route('notes.import') }}" class="nav-link">
        <i class="bi bi-upload"></i> <span>Import CSV</span>
      </a>
      <a href="{{ route('module.index') }}" class="nav-link">
        <i class="bi bi-journal-text"></i> <span>Modules</span>
      </a>
      <a href="{{ route('professeurs.index') }}" class="nav-link">
        <i class="bi bi-person-badge-fill"></i> <span>Professeurs</span>
      </a>
      <a href="{{ route('notes.index') }}" class="nav-link">
        <i class="bi bi-bar-chart-line-fill"></i> <span>Notes</span>
      </a>
    @endif

    @if(Auth::user() && Auth::user()->role === 'admin')
      <a href="{{ route('logs.index') }}" class="nav-link">
        <i class="bi bi-clock-history"></i> <span>Logs</span>
      </a>
      <a href="{{ route('users.index') }}" class="nav-link">
        <i class="bi bi-gear-fill"></i> <span>Configuration</span>
      </a>
    @endif

    @if(Auth::user() && Auth::user()->role === 'student')
    <a href="{{ route('accueil') }}" class="nav-link {{ request()->routeIs('dashbord') ? 'active' : '' }}">
      <i class="bi bi-house-door-fill"></i> <span>Tableau de bord</span>
    </a>
      <a href="{{ route('etudiant.notes.index') }}" class="nav-link">
        <i class="bi bi-bar-chart-line-fill"></i> <span>Notes</span>
      </a>
    @endif
  </nav>

  <!-- Main Content -->
  <div class="content-area">
    <!-- Header -->
    <header class="topbar">
      <div class="app-name">
        <i class="bi bi-mortarboard-fill"></i> Uninote
      </div>
      <div class="topbar-links">
        <a href="{{route('profile.edit')}}"><i class="bi bi-person-circle"></i> <span>Profil</span></a>
        <a href="{{ route('login') }}"><i class="bi bi-box-arrow-right"></i> <span>Déconnexion</span></a>
      </div>
    </header>

    <!-- Content injected via Laravel -->
    <main>
      @yield('content')
    </main>

    <!-- Footer -->
    <footer>
      &copy; {{ date('Y') }} Uninote. Tous droits réservés.
    </footer>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.toggle-btn');

    sidebar.classList.toggle('open');

    // Masquer/afficher le bouton selon l'état de la sidebar
    if (sidebar.classList.contains('open')) {
      toggleBtn.style.display = 'none';
    } else {
      toggleBtn.style.display = 'block';
    }
  }

  // Close sidebar when clicking outside on mobile
  document.addEventListener('click', function (e) {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.toggle-btn');

    if (window.innerWidth < 992 &&
        !sidebar.contains(e.target) &&
        !toggleBtn.contains(e.target)) {
      sidebar.classList.remove('open');
      toggleBtn.style.display = 'block'; // Réafficher le bouton quand on ferme la sidebar
    }
  });

  // Auto-collapse sidebar on small screens
  function handleResize() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.toggle-btn');

    if (window.innerWidth < 992) {
      sidebar.classList.add('collapsed');
      sidebar.classList.remove('open');
      toggleBtn.style.display = 'block'; // S'assurer que le bouton est visible
    } else {
      sidebar.classList.remove('open');
      toggleBtn.style.display = 'none'; // Cacher le bouton sur les grands écrans
    }

    // Pour les écrans moyens (tablettes)
    if (window.innerWidth >= 992 && window.innerWidth < 1200) {
      sidebar.classList.add('collapsed');
    } else if (window.innerWidth >= 1200) {
      sidebar.classList.remove('collapsed');
    }
  }

  window.addEventListener('resize', handleResize);
  handleResize(); // Run on initial load

  // Ajout d'un événement pour cliquer sur les liens du sidebar
  document.querySelectorAll('.sidebar .nav-link').forEach(link => {
    link.addEventListener('click', function() {
      if (window.innerWidth < 992) {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.querySelector('.toggle-btn');
        sidebar.classList.remove('open');
        toggleBtn.style.display = 'block'; // Réafficher le bouton quand on clique sur un lien
      }
    });
  });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("searchEtudiant");
    const rows = document.querySelectorAll("tbody tr");

    input.addEventListener("input", function () {
      const query = this.value.toLowerCase();

      rows.forEach(row => {
        const rowText = row.textContent.toLowerCase();
        row.style.display = rowText.includes(query) ? "" : "none";
      });
    });
  });
</script>
</body>
</html>
