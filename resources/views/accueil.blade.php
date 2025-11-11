@extends('layouts.template')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid px-0 px-md-2 animate__animated animate__fadeIn">

  <!-- En-tête -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
    <div>
      <h2 class="fw-bold mb-1" style="font-size: 1.5rem;">Bienvenue, {{ Auth::user()->first_name }} !</h2>
      <p class="text-muted mb-0">Voici un aperçu de vos notes et activités</p>
    </div>
  </div>

  <!-- Cartes de Statistiques -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card stat-card shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="icon-wrapper bg-primary text-white rounded-circle me-3">
            <i class="bi bi-journal-text fs-4"></i>
          </div>
          <div>
            <p class="mb-1 fw-bold">Modules suivis</p>

          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card stat-card shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="icon-wrapper bg-success text-white rounded-circle me-3">
            <i class="bi bi-bar-chart-line fs-4"></i>
          </div>
          <div>
            <p class="mb-1 fw-bold">Notes enregistrées</p>

          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card stat-card shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="icon-wrapper bg-warning text-white rounded-circle me-3">
            <i class="bi bi-clock-history fs-4"></i>
          </div>
          <div>
            <p class="mb-1 fw-bold">Dernière connexion</p>
            <h6 class="mb-0">{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->format('d/m/Y H:i') : 'Jamais' }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tableau des Notes -->
  <div class="card shadow-sm p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">Mes Notes</h5>

    </div>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Module</th>
            <th>Note</th>
            <th>Observation</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
      </table>
    </div>
  </div>


</div>
@endsection
