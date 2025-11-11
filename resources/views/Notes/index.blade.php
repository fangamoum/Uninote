@extends('layouts.template')

@section('content')
<style>
  body {
    background: #f0f3ff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
  }
  .container {
    max-width: 960px;
    margin: 3rem auto 5rem;
    background: white;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgb(60 70 130 / 0.15);
    padding: 2rem 2.5rem;
  }
  h3 {
    color: #4a47a3;
    font-weight: 700;
    margin-bottom: 1.5rem;
    letter-spacing: 0.04em;
    text-align: center;
  }
  .btn-primary, .btn-success, .btn-danger, .btn-warning {
    border-radius: 8px;
    font-weight: 600;
    padding: 0.45rem 1rem;
    box-shadow: 0 4px 12px rgb(74 71 163 / 0.35);
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }
  .btn-primary:hover, .btn-success:hover, .btn-danger:hover, .btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgb(74 71 163 / 0.5);
  }
  .btn i {
    margin-right: 6px;
  }
  .mb-3 {
    margin-bottom: 1.6rem !important;
  }
  form.row > div {
    margin-bottom: 1.5rem;
  }
  label.form-label {
    font-weight: 600;
    color: #555;
  }
  select.form-select {
    border-radius: 12px;
    border: 1.6px solid #ccc;
    padding: 10px 14px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  select.form-select:focus {
    outline: none;
    border-color: #4a47a3;
    box-shadow: 0 0 10px #706fde88;
  }
  .alert {
    max-width: 700px;
    margin: 1rem auto;
    border-radius: 12px;
    font-weight: 600;
    text-align: center;
  }
  #searchInput {
    max-width: 400px;
    margin: 1rem auto 2rem;
    display: block;
    border-radius: 12px;
    border: 1.6px solid #aaa;
    padding: 12px 15px;
    font-size: 1rem;
    box-shadow: 0 2px 8px rgb(0 0 0 / 0.05);
    transition: border-color 0.3s ease;
  }
  #searchInput:focus {
    outline: none;
    border-color: #4a47a3;
    box-shadow: 0 0 12px #706fdeaa;
  }
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
    font-size: 0.95rem;
  }
  thead tr {
    background: #4a47a3;
    color: white;
    font-weight: 700;
    border-radius: 10px;
  }
  thead th {
    padding: 8px 12px;
    text-align: left;
  }
  tbody tr {
    background: #f9faff;
    box-shadow: 0 4px 10px rgb(74 71 163 / 0.08);
    border-radius: 14px;
    transition: background-color 0.2s ease;
  }
  tbody tr:hover {
    background: #e0e0ff;
  }
  tbody td {
    padding: 8px 12px;
    vertical-align: middle;
  }
  .text-primary {
    font-weight: 700;
    color: #4a47a3 !important;
  }
  .fw-bold {
    font-weight: 700 !important;
  }
  /* Actions buttons group */
  td > a.btn, td > form > button.btn {
    padding: 4px 8px;
    font-size: 0.85rem;
    margin-right: 6px;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgb(74 71 163 / 0.2);
    transition: transform 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  td > a.btn:hover, td > form > button.btn:hover {
    transform: translateY(-2px);
  }
  td.actions-cell {
    white-space: nowrap;
    min-width: 120px;
  }
  /* Pagination styling */
  nav[aria-label="Page navigation"] {
    margin-top: 1.8rem;
    display: flex;
    justify-content: center;
  }
  nav[aria-label="Page navigation"] ul.pagination {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgb(74 71 163 / 0.2);
  }
  nav[aria-label="Page navigation"] ul.pagination li.page-item.active > a.page-link {
    background-color: #4a47a3;
    border-color: #4a47a3;
    color: white;
  }
  .btn-group {
  display: flex;
  gap: 12px; /* Espace entre les boutons */
}
</style>

<div class="container">
    <h3>Affichage des notes par module et par niveau</h3>

    <div class="mb-3 text-center">
        <a href="{{ route('notes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter une note
        </a>
    </div>

    <form method="GET" action="{{ route('notes.index') }}" id="filterForm" class="row g-3 align-items-end justify-content-center">
        <div class="col-md-5">
            <label for="moduleSelect" class="form-label">Sélectionnez un module :</label>
            <select id="moduleSelect" name="module_id" class="form-select" required>
                <option value="">-- Choisir un module --</option>
                @foreach ($modules as $module)
                    <option value="{{ $module->id }}" @if($moduleId == $module->id) selected @endif>
                        {{ $module->module_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-5">
            <label for="levelSelect" class="form-label">Sélectionnez un niveau :</label>
            <select id="levelSelect" name="level" class="form-select" required>
                <option value="">-- Choisir un niveau --</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl }}" @if($level == $lvl) selected @endif>{{ $lvl }}</option>
                @endforeach
            </select>
        </div>
    </form>

    @if(Session('success'))
         <div class="alert alert-warning mt-3">{{ Session('success') }}</div>
    @endif

    @if ($moduleId && $level)
        @if ($notes->count() > 0)
            <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un étudiant (code, nom, prénom)">

            <table>
                <thead>
                    <tr>
                        <th>Code Étudiant</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Note CT</th>
                        <th>Note EX</th>
                        <th>Note Élément</th>
                        <th>Professeur</th>
                        <th class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody id="notesTableBody">
                    @foreach ($notes as $note)
                        <tr>
                            <td>{{ $note->user->student_code ?? '' }}</td>
                            <td>{{ $note->user->last_name ?? '' }}</td>
                            <td>{{ $note->user->first_name ?? '' }}</td>
                            <td>{{ $note->note_ct ?? '' }}</td>
                            <td>{{ $note->note_ex ?? '' }}</td>
                            <td class="fw-bold text-primary">{{ $note->note_element ?? '' }}</td>
                            <td>{{ $note->professeur->name ?? '' }}</td>
                            <td class="actions-cell">
                                <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette note ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    {{ $notes->links() }}
                </div>

                <div class="btn-group">
                    <a href="{{ route('notes.module.level.export', ['moduleId' => $moduleId, 'level' => $level]) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-spreadsheet"></i> Exporter en CSV
                    </a>
                    <a href="{{ route('notes.module.level.download', ['moduleId' => $moduleId, 'level' => $level]) }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Télécharger en PDF
                    </a>
                </div>
            </div>

        @else
            <p class="text-center text-muted mt-4">Aucune note disponible pour ce module et ce niveau.</p>
        @endif
    @else
        <p class="text-center text-muted mt-4">Veuillez sélectionner un module et un niveau pour afficher les notes.</p>
    @endif
</div>

<script>
    document.getElementById('moduleSelect').addEventListener('change', () => {
        document.getElementById('filterForm').submit();
    });
    document.getElementById('levelSelect').addEventListener('change', () => {
        document.getElementById('filterForm').submit();
    });

    // Recherche en temps réel sur le tableau
    document.getElementById('searchInput')?.addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('#notesTableBody tr');

        rows.forEach(row => {
            const code = row.cells[0].textContent.toLowerCase();
            const nom = row.cells[1].textContent.toLowerCase();
            const prenom = row.cells[2].textContent.toLowerCase();

            if (code.includes(filter) || nom.includes(filter) || prenom.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
