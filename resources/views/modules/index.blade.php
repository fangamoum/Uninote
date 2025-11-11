@extends('layouts.template')

@section('content')
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary fw-bold">Modules disponibles</h2>
    <a href="{{ route('module.create') }}" class="btn btn-gradient btn-lg shadow-sm d-flex align-items-center gap-2">
      <i class="bi bi-plus-circle-fill fs-5"></i> Nouveau module
    </a>
  </div>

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

  <div class="card shadow-lg rounded-4 border-0">
    <div class="card-body p-4">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-dark text-white">
          <tr>
            <th>Code</th>
            <th>Professeur Chargé</th>
            <th>Nom</th>
            <th>Coeff. CT</th>
            <th>Coeff. EX</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($modules as $module)
            <tr>
              <td class="fw-semibold">{{ $module->module_code }}</td>
              <td>
                {{ $module->professeur->name ?? 'Non défini' }}
              </td>
              <td>{{ $module->module_name }}</td>
              <td>{{ $module->coef_ct }}</td>
              <td>{{ $module->coef_ex }}</td>
              <td class="text-center">
                <a href="{{ route('module.edit', $module->id) }}" class="btn btn-sm btn-outline-warning me-2" title="Modifier">
                  <i class="bi bi-pencil-fill"></i>
                </a>
                <form action="{{ route('module.delete', $module->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                    <i class="bi bi-trash-fill"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center fst-italic text-muted py-4">Aucun module enregistré.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-center mt-4">
    {{ $modules->links() }}
  </div>
</div>

<style>
.btn-gradient {
  background: linear-gradient(45deg, #6a11cb, #2575fc);
  color: white;
  border: none;
  transition: background 0.3s ease;
}
.btn-gradient:hover {
  background: linear-gradient(45deg, #2575fc, #6a11cb);
  color: white;
}
</style>
@endsection
