@extends('layouts.template')

@section('content')
<style>
    .form-card {
        background-color: #ffffff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    .form-card h2 {
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 1.5rem;
    }

    label {
        font-weight: 600;
        color: #34495e;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
    }

    .btn-primary {
        background-color: #1e90ff;
        border-color: #1e90ff;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #1c86ee;
        border-color: #1c86ee;
    }

    .alert-danger {
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 1.5rem;
        }

        .form-card h2 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container my-5">
    <div class="form-card mx-auto" style="max-width: 700px;">
        <h2>📝 Noter un étudiant</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('notes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="user_id" class="form-label">Étudiant</label>
                <select name="user_id" id="user_id" class="form-select" required>
                    <option value="" disabled selected>Choisir un étudiant</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->student_code ?? $student->id }} - {{ $student->last_name }} {{ $student->first_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="module_id" class="form-label">Module</label>
                <select name="module_id" id="module_id" class="form-select" required>
                    <option value="" disabled selected>Choisir un module</option>
                    @foreach($modules as $module)
                        <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                            {{ $module->module_code }} - {{ $module->module_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="note_ct" class="form-label">Note Contrôle</label>
                    <input
                        type="number"
                        name="note_ct"
                        id="note_ct"
                        class="form-control"
                        min="0" max="20" step="0.01"
                        value="{{ old('note_ct') }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="note_ex" class="form-label">Note Examen</label>
                    <input
                        type="number"
                        name="note_ex"
                        id="note_ex"
                        class="form-control"
                        min="0" max="20" step="0.01"
                        value="{{ old('note_ex') }}"
                        required
                    >
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Enregistrer la note
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
