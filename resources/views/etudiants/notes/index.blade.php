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
      <h4 class="header-title mb-0">🎓 {{ $student->first_name }} {{ $student->last_name }}</h4>
      @if($selectedModuleId)
      <form action="{{ route('etudiant.notes.download') }}" method="GET">
        <input type="hidden" name="module_id" value="{{ $selectedModuleId }}">
        <button type="submit" class="btn btn-primary-custom rounded-pill px-4">
          <i class="bi bi-download me-2"></i> Télécharger Relevé
        </button>
      </form>
      @endif
    </div>

    <!-- Liste déroulante pour choisir un module -->
    <form method="GET" action="{{ route('etudiant.notes.index') }}" class="text-center mb-4">
      <div class="d-flex justify-content-center">
        <select name="module_id" class="form-select w-50 shadow-sm" onchange="this.form.submit()">
          <option value="">-- Choisir un module --</option>
          @foreach($modules as $module)
            <option value="{{ $module->id }}" {{ $selectedModuleId == $module->id ? 'selected' : '' }}>
              {{ $module->module_name }}
            </option>
          @endforeach
        </select>
      </div>
    </form>

    <!-- Tableau des notes -->
    @if($notes->count())
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center shadow-sm">
          <thead>
            <tr>
              <th>Contrôle</th>
              <th>Examen</th>
              <th>Moyenne</th>
              <th>Module</th>
            </tr>
          </thead>
          <tbody>
            @foreach($notes as $note)
              <tr>
                <td>{{ $note->note_ct }}</td>
                <td>{{ $note->note_ex }}</td>
                <td><strong>{{ $note->note_element }}</strong></td>
                <td>{{ $note->module->module_name }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @elseif($selectedModuleId)
      <div class="alert alert-warning text-center">Aucune note trouvée pour ce module.</div>
    @endif

  </div>
</div>
@endsection
