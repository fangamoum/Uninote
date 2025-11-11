@extends('layouts.template')

@section('content')
<style>
  body {
    background-color: #f0f4f8;
  }
  .card-custom {
    background: #ffffff;
    border-radius: 1rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
  }
  .header-title {
    color: #002b5b;
    font-weight: 700;
  }
  .btn-primary-custom {
    background-color: #1b6ca8;
    border-color: #1b6ca8;
    color: white;
    transition: 0.3s;
  }
  .btn-primary-custom:hover {
    background-color: #144e7a;
    border-color: #144e7a;
  }
  .search-box {
    border-radius: 2rem;
    padding-left: 2.5rem;
  }
  .search-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
  }
  th {
    background-color: #002b5b;
    color: white;
  }
  .table td, .table th {
    vertical-align: middle;
  }
</style>

<div class="container my-5">
  <div class="card card-custom p-4">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="header-title mb-0">🎓 Liste des Étudiants</h3>
      <a href="{{ route('etudiant.create') }}" class="btn btn-primary-custom rounded-pill px-4 d-flex align-items-center">
        <i class="bi bi-person-plus-fill me-2"></i> Ajouter
      </a>
    </div>

    <!-- Recherche -->
    <div class="position-relative mb-4">
      <i class="bi bi-search search-icon"></i>
      <input
        type="text"
        id="searchInput"
        class="form-control shadow-sm search-box"
        placeholder="Rechercher un étudiant..."
      >
    </div>

    <!-- Message d’erreur -->
   @if(session('success'))
      <div class="alert alert-success text-center m-0">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger text-center m-0">
        {{ session('error') }}
      </div>
    @endif

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center shadow-sm" id="etudiantTable">
        <thead>
          <tr>
            <th>Code</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Niveau</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($etudiants as $etudiant)
            <tr>
              <td>{{ $etudiant->student_code }}</td>
              <td>{{ $etudiant->first_name }}</td>
              <td>{{ $etudiant->last_name }}</td>
              <td>{{ $etudiant->email }}</td>
              <td><span class="badge bg-success px-3 py-2">{{ $etudiant->level }}</span></td>
              <td>
                <a href="{{ route('etudiant.edit', $etudiant->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Éditer">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('etudiant.delete', $etudiant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-muted py-3">Aucun étudiant trouvé.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-end mt-3">
      {{ $etudiants->links() }}
    </div>

  </div>
</div>

<!-- Script de recherche -->
<script>
  document.getElementById("searchInput").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll("#etudiantTable tbody tr").forEach(function (row) {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(value) ? "" : "none";
    });
  });
</script>
@endsection
