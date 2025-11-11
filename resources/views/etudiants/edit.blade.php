@extends('layouts.template')

@section('content')
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

      <div class="card shadow rounded-4 border-0">
        <div class="card-header bg-primary text-blue text-center rounded-top-4">
          <h4 class="mb-0 fw-bold">Modifier l'étudiant</h4>
        </div>

        <div class="card-body p-4">
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{route('etudiant.update',$user->id)}}" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="first_name" class="form-label fw-semibold">Prénom</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <input
                    type="text"
                    class="form-control @error('first_name') is-invalid @enderror"
                    id="first_name"
                    name="first_name"
                    value="{{ old('first_name', $user->first_name) }}"
                    required
                    placeholder="Entrez le prénom"
                  />
                  @error('first_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-md-6">
                <label for="last_name" class="form-label fw-semibold">Nom</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                  <input
                    type="text"
                    class="form-control @error('last_name') is-invalid @enderror"
                    id="last_name"
                    name="last_name"
                    value="{{ old('last_name', $user->last_name) }}"
                    required
                    placeholder="Entrez le nom"
                  />
                  @error('last_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text">@</span>
                  <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="exemple@supmti.com"
                  />
                </div>
                <div class="form-text">Laissez vide pour générer automatiquement depuis le prénom et nom.</div>
                @error('email')
                  <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label for="level" class="form-label fw-semibold">Niveau</label>
                <select
                  id="level"
                  name="level"
                  class="form-select @error('level') is-invalid @enderror"
                  required
                >
                  <option value="" disabled {{ old('level', $user->level) ? '' : 'selected' }}>Choisir un niveau</option>
                  <option value="1ISI" {{ old('level', $user->level) == '1ISI' ? 'selected' : '' }}>1ISI</option>
                  <option value="2ISI" {{ old('level', $user->level) == '2ISI' ? 'selected' : '' }}>2ISI</option>
                  <option value="3ISI" {{ old('level', $user->level) == '3ISI' ? 'selected' : '' }}>3ISI</option>
                  <option value="1MGE" {{ old('level', $user->level) == '1MGE' ? 'selected' : '' }}>1MGE</option>
                  <option value="2MGE" {{ old('level', $user->level) == '2MGE' ? 'selected' : '' }}>2MGE</option>
                </select>
                @error('level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-semibold shadow-sm" style="font-size:1.1rem;">
              Modifier l’étudiant
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
