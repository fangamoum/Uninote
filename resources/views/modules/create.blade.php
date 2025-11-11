@extends('layouts.template')

@section('content')
<div class="container my-5" style="max-width: 600px;">
  <div class="card shadow-lg rounded-4 border-0 p-4">
    <h2 class="mb-4 text-primary fw-bold text-center">Ajouter un nouveau module</h2>

    @if ($errors->any())
      <div class="alert alert-danger mb-4">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('module.store') }}" method="POST" class="needs-validation" novalidate>
      @csrf

      <div class="mb-4">
  <label for="professeur_id" class="form-label fw-semibold">Professeur</label>
  <select class="form-select form-select-lg shadow-sm" name="professor_id" id="professor_id" required>
    <option value="" disabled selected>-- Sélectionnez un professeur --</option>
    @foreach ($professeurs as $prof)
      <option value="{{ $prof->id }}" {{ old('professor_id') == $prof->id ? 'selected' : '' }}>
        {{ $prof->name }}
      </option>
    @endforeach
  </select>
  <div class="invalid-feedback">
    Veuillez sélectionner un professeur.
  </div>
</div>

      <div class="mb-3">
        <label for="module_name" class="form-label fw-semibold">Nom du Module</label>
        <input type="text" class="form-control form-control-lg shadow-sm" id="module_name" name="module_name" value="{{ old('module_name') }}" required>
        <div class="invalid-feedback">
          Veuillez entrer un nom de module.
        </div>
      </div>

      <div class="mb-3">
        <label for="coef_ct" class="form-label fw-semibold">Coefficient CT</label>
        <input type="number" step="0.01" class="form-control form-control-lg shadow-sm" id="coef_ct" name="coef_ct" value="{{ old('coef_ct') }}" required min="0">
        <div class="invalid-feedback">
          Veuillez entrer un coefficient CT valide.
        </div>
      </div>

      <div class="mb-4">
        <label for="coef_ex" class="form-label fw-semibold">Coefficient EX</label>
        <input type="number" step="0.01" class="form-control form-control-lg shadow-sm" id="coef_ex" name="coef_ex" value="{{ old('coef_ex') }}" required min="0">
        <div class="invalid-feedback">
          Veuillez entrer un coefficient EX valide.
        </div>
      </div>

      <div class="d-flex justify-content-between">
        <a href="{{ route('module.index') }}" class="btn btn-outline-secondary btn-lg shadow-sm">Annuler</a>
        <button type="submit" class="btn btn-gradient btn-lg shadow-sm">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<script>
// Bootstrap form validation
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if(!form.checkValidity()){
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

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
