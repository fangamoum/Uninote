@extends('layouts.template')

@section('title', 'Tableau de bord')

@section('content')
<div class="container-fluid px-0 px-md-2 animate__animated animate__fadeIn">
  <!-- En-tête -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-2">
    <div>
      <h2 class="fw-bold mb-1" style="font-size: 1.5rem;">Tableau de bord</h2>
      <p class="text-muted mb-0 small">Aperçu des statistiques et activités récentes</p>
    </div>
  </div>

  <!-- Cartes statistiques compactes -->
  <div class="row row-cols-2 row-cols-md-4 g-2 mb-3">
    @php
  $stats = [
    ['label' => 'Étudiants', 'count' => $total_etudiant, 'icon' => 'bi-people-fill', 'color' => 'primary'],
    ['label' => 'Assistants', 'count' => $total_assistant, 'icon' => 'bi-person-badge-fill', 'color' => 'success'],
    ['label' => 'Admins', 'count' => $total_admin, 'icon' => 'bi-shield-lock-fill', 'color' => 'warning'],
    ['label' => 'Modules', 'count' => $total_module, 'icon' => 'bi-journal-bookmark-fill', 'color' => 'info'],
  ];
@endphp

     @foreach($stats as $stat)
    <div class="col-12 col-sm-6 col-lg-3">
      <div class="stat-card card shadow-sm border-0 h-100">
        <div class="card-body p-4">
          <div class="d-flex align-items-center mb-3">
            <div class="icon-wrapper bg-{{ $stat['color'] }}-subtle text-{{ $stat['color'] }} rounded-3 me-3">
              <i class="bi {{ $stat['icon'] }} fs-4"></i>
            </div>
            <div>
              <h6 class="text-muted mb-1">{{ $stat['label'] }}</h6>
              <h4 class="fw-bold mb-0">{{ number_format($stat['count'], 0, ',', ' ') }}</h4>
            </div>
          </div>
          <div class="progress" style="height: 6px;">
            <div class="progress-bar bg-{{ $stat['color'] }}" style="width: {{ min(100, ($stat['count'] / max(array_column($stats, 'count'))) * 100) }}%"></div>
          </div>
        </div>
      </div>
    </div>
  @endforeach
  </div>

  <!-- Graphiques compacts -->
  <div class="row g-2 mb-3">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-0 py-2 d-flex align-items-center">
          <i class="bi bi-graph-up me-2 text-primary fs-6"></i>
          <h6 class="mb-0 fw-semibold flex-grow-1" style="font-size: 0.95rem;">Inscriptions mensuelles (6 derniers mois)</h6>
        </div>
        <div class="card-body pt-0 pb-2 px-2">
          <div class="chart-container" style="height: 160px;">
            <canvas id="inscriptionsChart"></canvas>
          </div>
          <div class="mt-1 d-flex justify-content-center small text-muted">
            <span class="me-2"><i class="bi bi-circle-fill text-primary me-1"></i> {{ array_sum($inscriptions) }} inscriptions</span>
            <span><i class="bi bi-calendar me-1"></i> 6 mois</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-header bg-white border-0 py-2 d-flex align-items-center">
          <i class="bi bi-bar-chart me-2 text-success fs-6"></i>
          <h6 class="mb-0 fw-semibold flex-grow-1" style="font-size: 0.95rem;">Répartition des notes</h6>
        </div>
        <div class="card-body pt-0 pb-2 px-2">
          <div class="chart-container" style="height: 160px;">
            <canvas id="notesChart"></canvas>
          </div>
          <div class="mt-1 d-flex justify-content-center small text-muted">
            <span><i class="bi bi-people me-1"></i> {{ array_sum($notes_data) }} étudiants</span>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Tableau compact -->
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-2">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <div class="d-flex align-items-center">
          <i class="bi bi-people-fill me-2 text-info fs-6"></i>
          <h6 class="mb-0 fw-semibold" style="font-size: 0.95rem;">Étudiants récents</h6>
        </div>
        <form class="d-flex" style="min-width: 200px;">
          <div class="input-group input-group-sm">
            <input type="text" id="searchEtudiant" class="form-control form-control-sm border-end-0" placeholder="Rechercher...">
            <button class="btn btn-outline-secondary border-start-0 bg-white" type="submit">
              <i class="bi bi-search small"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3" style="font-size: 0.8rem;">Code</th>
              <th style="font-size: 0.8rem;">Étudiant</th>
              <th style="font-size: 0.8rem;">Email</th>
              <th style="font-size: 0.8rem;">Niveau</th>
              <th class="text-end pe-3" style="font-size: 0.8rem;">Inscription</th>
            </tr>
          </thead>
          <tbody>
            @forelse($etudiants as $etudiant)
            <tr>
              <td class="ps-3 fw-semibold" style="font-size: 0.8rem;">{{ $etudiant->student_code }}</td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar-sm me-2">
                    @if($etudiant->profile_picture)
                      <img src="{{ asset('storage/' . $etudiant->profile_picture) }}" alt="Avatar" class="rounded-circle" width="28" height="28">
                    @else
                      <div class="avatar-placeholder-sm rounded-circle bg-light text-dark d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                        {{ strtoupper(substr($etudiant->first_name, 0, 1)) }}
                      </div>
                    @endif
                  </div>
                  <div>
                    <div class="fw-medium" style="font-size: 0.8rem;">{{ $etudiant->last_name }}</div>
                    <div class="small text-muted" style="font-size: 0.7rem;">{{ $etudiant->first_name }}</div>
                  </div>
                </div>
              </td>
              <td class="small" style="font-size: 0.8rem;">{{ Str::limit($etudiant->email, 15) }}</td>
              <td>
                <span class="badge bg-light text-dark" style="font-size: 0.7rem;">{{ $etudiant->level }}</span>
              </td>
              <td class="text-end pe-3 small text-muted" style="font-size: 0.8rem;">
                {{ $etudiant->created_at->format('d/m/Y') }}
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-3 text-muted" style="font-size: 0.8rem;">Aucun étudiant trouvé</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($etudiants->hasPages())
      <div class="card-footer bg-white border-0 py-2">
        <div class="d-flex justify-content-between align-items-center">
          <div class="text-muted small" style="font-size: 0.75rem;">
            Affichage de {{ $etudiants->firstItem() }} à {{ $etudiants->lastItem() }} sur {{ $etudiants->total() }}
          </div>
          <div>
            {{ $etudiants->onEachSide(1)->links('pagination::bootstrap-4') }}
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>

<script>
 // Options graphiques compactes
  const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#2a3446',
        titleFont: { size: 10, weight: '600' },
        bodyFont: { size: 9 },
        padding: 6,
        cornerRadius: 4,
        displayColors: false,
        callbacks: {
          label: function(context) {
            return `${context.parsed.y} ${context.dataset.label.toLowerCase()}`;
          }
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        grid: { color: 'rgba(0, 0, 0, 0.05)' },
        ticks: {
          font: { size: 8 },
          padding: 4,
          callback: function(value) {
            if (value % 1 === 0) {
              return value;
            }
          }
        }
      },
      x: {
        grid: { display: false },
        ticks: { font: { size: 8 }, padding: 4 }
      }
    },
    elements: {
      point: {
        radius: 3,
        hoverRadius: 5
      },
      line: {
        tension: 0.3,
        borderWidth: 1.5
      },
      bar: {
        borderRadius: 2,
        borderWidth: 0.5
      }
    }
  };

  // Graphique inscriptions (6 derniers mois)
  new Chart(document.getElementById('inscriptionsChart'), {
    type: 'line',
    data: {
      labels: {!! json_encode($mois) !!},
      datasets: [{
        label: 'Inscriptions',
        data: {!! json_encode($inscriptions) !!},
        fill: true,
        backgroundColor: 'rgba(54, 162, 235, 0.1)',
        borderColor: 'rgba(54, 162, 235, 1)',
        tension: 0.3,
        borderWidth: 1.5,
        pointBackgroundColor: 'rgba(54, 162, 235, 1)',
        pointBorderColor: '#fff',
        pointHoverRadius: 5
      }]
    },
    options: {
      ...chartOptions,
      plugins: {
        ...chartOptions.plugins,
        tooltip: {
          ...chartOptions.plugins.tooltip,
          callbacks: {
            label: function(context) {
              return `${context.parsed.y} inscription${context.parsed.y > 1 ? 's' : ''}`;
            }
          }
        }
      }
    }
  });

  // Graphique notes (0-5, 6-10, 11-15, 16-20)
  new Chart(document.getElementById('notesChart'), {
    type: 'bar',
    data: {
      labels: {!! json_encode($notes_labels) !!},
      datasets: [{
        label: 'Étudiants',
        data: {!! json_encode($notes_data) !!},
        backgroundColor: [
          'rgba(255, 99, 132, 0.7)',  // Rouge pour 0-5
          'rgba(255, 159, 64, 0.7)',   // Orange pour 6-10
          'rgba(75, 192, 192, 0.7)',   // Vert pour 11-15
          'rgba(54, 162, 235, 0.7)'    // Bleu pour 16-20
        ],
        borderColor: [
          'rgba(255, 99, 132, 1)',
          'rgba(255, 159, 64, 1)',
          'rgba(75, 192, 192, 1)',
          'rgba(54, 162, 235, 1)'
        ],
        borderWidth: 0.5
      }]
    },
    options: chartOptions
  });


  // Filtrer le tableau
  document.getElementById('searchEtudiant').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(query) ? '' : 'none';
    });
  });
</script>
@endsection
