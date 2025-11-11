@extends('layouts.template')

@section('content')
<style>
  body {
    background: #e9ecef;
  }
  .card-custom {
  max-width: 1000px; /* augmente la largeur max */
  margin: auto;     /* centre horizontalement */
  width: 100%;      /* prend toute la largeur possible jusqu’à max-width */
}
  .card-header-custom {
    background: #495057;
    color: #f8f9fa;
    font-weight: 700;
    font-size: 1.3rem;
    border-top-left-radius: 1.2rem;
    border-top-right-radius: 1.2rem;
    letter-spacing: 1.1px;
    padding: 1.3rem 0;
  }
  label {
    font-weight: 600;
    color: #343a40;
    font-size: 0.95rem;
    margin-bottom: 0.3rem;
    display: inline-block;
    transition: color 0.3s ease;
  }
  input.form-control, select.form-select {
    border-radius: 0.6rem;
    border: 1.8px solid #ced4da;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
    max-width: 100%;
  }
  input.form-control:focus, select.form-select:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 8px rgba(79, 70, 229, 0.4);
    outline: none;
  }
  .btn-custom {
    background: linear-gradient(90deg, #4f46e5, #6366f1);
    color: #fff;
    font-weight: 700;
    font-size: 1.15rem;
    padding: 0.75rem;
    border-radius: 1rem;
    border: none;
    width: 100%;
    cursor: pointer;
    box-shadow: 0 6px 15px rgb(79 70 229 / 0.35);
    transition: background 0.4s ease, box-shadow 0.4s ease;
  }
  .btn-custom:hover {
    background: linear-gradient(90deg, #6366f1, #4f46e5);
    box-shadow: 0 8px 20px rgb(99 102 241 / 0.55);
  }
  .form-text-custom {
    font-size: 0.85rem;
    color: #6c757d;
  }
  .alert-dismissible .btn-close {
    filter: invert(0.4);
  }
  .icon-label {
    color: #4f46e5;
    margin-right: 6px;
  }
</style>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">

      <div class="card card-custom">
        <div class="card-header card-header-custom text-center text-black">
          <h4>🎓 Ajouter un nouvel étudiant</h4>
        </div>

        <div class="card-body px-5 py-4">

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger shadow-sm">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('etudiant.store') }}" novalidate>
            @csrf

            <div class="row g-3">
              <div class="col-md-6">
                <label for="first_name" class="fw-semibold">
                  <i class="bi bi-person icon-label"></i>Prénom
                </label>
                <input
                  type="text"
                  id="first_name"
                  name="first_name"
                  class="form-control @error('first_name') is-invalid @enderror"
                  value="{{ old('first_name') }}"
                  placeholder="Entrez le prénom"
                  required
                  autofocus
                >
                @error('first_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label for="last_name" class="fw-semibold">
                  <i class="bi bi-person-badge icon-label"></i>Nom
                </label>
                <input
                  type="text"
                  id="last_name"
                  name="last_name"
                  class="form-control @error('last_name') is-invalid @enderror"
                  value="{{ old('last_name') }}"
                  placeholder="Entrez le nom"
                  required
                >
                @error('last_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row g-3 mt-3">
              <div class="col-md-6">
                <label for="email" class="fw-semibold">
                  <i class="bi bi-envelope icon-label"></i>Email
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email') }}"
                  placeholder="exemple@domain.com"
                  readonly
                >
                <div class="form-text form-text-custom mb-1">Laissez vide pour générer automatiquement depuis le code étudiant.</div>
                @error('email')
                  <div class="text-danger small">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label for="level" class="fw-semibold">🎓 Niveau</label>
                <select
                  id="level"
                  name="level"
                  class="form-select @error('level') is-invalid @enderror"
                  required
                >
                  <option value="" disabled {{ old('level') ? '' : 'selected' }}>Choisir un niveau</option>
                  @foreach(['1ISI','2ISI','3ISI','1MGE','2MGE','3MGE'] as $niveau)
                    <option value="{{ $niveau }}" {{ old('level') == $niveau ? 'selected' : '' }}>{{ $niveau }}</option>
                  @endforeach
                </select>
                @error('level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <button type="submit" class="btn btn-custom mt-4">
              <i class="bi bi-plus-circle me-2"></i>Ajouter l’étudiant
            </button>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection
