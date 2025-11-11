@extends('layouts.template')

@section('content')
<style>
  body {
    background-color: #f0f4f8;
  }
  .card-custom {
    border-radius: 1rem;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    border: none;
  }
  .card-header-custom {
    background: linear-gradient(45deg, #1b6ca8, #144e7a);
    color: #fff;
    font-weight: 700;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
  }
  .btn-primary-custom {
    background-color: #1b6ca8;
    border-color: #1b6ca8;
    font-weight: 600;
    transition: 0.3s;
  }
  .btn-primary-custom:hover {
    background-color: #144e7a;
    border-color: #144e7a;
  }
  label {
    font-weight: 600;
    color: #002b5b;
  }
</style>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="card card-custom shadow-sm">
        <div class="card-header card-header-custom text-center py-3">
          <h4 class="mb-0">Ajouter un nouveau Professeur</h4>
        </div>
        <div class="card-body p-4">
          @if(session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
          @endif

          <form method="POST" action="{{ route('professeurs.store') }}" novalidate>
            @csrf
            <div class="mb-4">
              <label for="name" class="form-label">Nom du prof</label>
              <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Entrez le nom complet du professeur"
                required
                autofocus
              >
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary-custom w-100 rounded-pill">Enregistrer</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
