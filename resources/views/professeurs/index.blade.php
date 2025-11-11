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
      <h3 class="header-title mb-0">📚 Liste des Modules</h3>
      <a href="{{ route('professeurs.create') }}" class="btn btn-primary-custom rounded-pill px-4 d-flex align-items-center">
        <i class="bi bi-plus-circle me-2"></i> Ajouter un professeur
      </a>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
  <div class="alert alert-success shadow-sm rounded-3 py-3 px-4 mb-4">
    {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger shadow-sm rounded-3 py-3 px-4 mb-4">
    {{ session('error') }}
  </div>
@endif

@if(session('warning'))
  <div class="alert alert-warning shadow-sm rounded-3 py-3 px-4 mb-4">
    {{ session('warning') }}
  </div>
@endif

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center shadow-sm">
        <thead>
          <tr>
            <th style="width: 5%;">#</th>
            <th>Nom du professeur</th>
            <th style="width: 15%;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @php $id = 1; @endphp
          @forelse($professeurs as $professeur)
            <tr>
              <td>{{ $id++ }}</td>
              <td>{{ $professeur->name }}</td>
              <td>
                <a href="{{ route('professeurs.edit', $professeur->id) }}" class="btn btn-sm btn-outline-warning me-1" title="Modifier">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('professeurs.delete', $professeur->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce prof ?');">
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
              <td colspan="3" class="text-center text-muted py-3">Aucun prof trouvé.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
      {{ $professeurs->links() }}
    </div>
  </div>
</div>
@endsection
