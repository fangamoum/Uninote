@extends('layouts.template')

@section('content')
<style>
    .log-nav-btn {
        transition: all 0.3s ease;
    }

    .log-nav-btn.active {
        background-color: #0d6efd;
        color: white !important;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .log-section {
        display: none;
        animation: fadeIn 0.4s ease;
    }

    .log-section.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card-custom {
        border-radius: 1rem;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.05);
    }

    .btn-action {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<div class="container py-4">
    <h2 class="text-center mb-5 fw-bold">
        🧾 Journal des Logs
    </h2>

    <!-- Actions -->
    <div class="d-flex justify-content-center gap-3 mb-4">
        <form action="{{ route('logs.clear') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ?');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-action">
                🗑️ <span>Vider les logs</span>
            </button>
        </form>
        <button class="btn btn-outline-primary btn-action" onclick="location.reload()">
            🔁 <span>Recharger</span>
        </button>
    </div>

    <!-- Feedback -->
    @if(session('success'))
        <div class="alert alert-success text-center shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Navigation par niveau -->
    <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        @foreach (['info', 'warning', 'error'] as $level)
            <button class="btn btn-outline-primary log-nav-btn"
                id="btn-{{ $level }}"
                onclick="showLogs('{{ $level }}')">
                {{ ucfirst($level) }}
            </button>
        @endforeach
    </div>

    <!-- Affichage des logs par niveau -->
    @foreach (['info', 'warning', 'error'] as $level)
        @php
            $logs = $logsByLevel[$level];
            $color = match($level) {
                'error' => 'danger',
                'warning' => 'warning',
                'info' => 'info',
            };
        @endphp

        <div class="log-section" id="section-{{ $level }}">
            <div class="card card-custom mb-5">
                <div class="card-header bg-{{ $color }} text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        {{ ucfirst($level) }} Logs
                    </h5>
                    <span class="badge bg-light text-dark">{{ $logs->total() }} entrées</span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 20%">Date</th>
                                    <th style="width: 15%">Niveau</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td>{{ $log['date'] }}</td>
                                        <td>
                                            <span class="badge bg-{{ $color }}">
                                                {{ strtoupper($log['level']) }}
                                            </span>
                                        </td>
                                        <td><pre class="mb-0 text-dark">{{ $log['message'] }}</pre></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            Aucun log de niveau {{ strtoupper($level) }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="p-3">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Script JS pour gestion dynamique -->
<script>
    function showLogs(level) {
        document.querySelectorAll('.log-section').forEach(section => {
            section.classList.remove('active');
        });
        document.querySelectorAll('.log-nav-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        document.getElementById('section-' + level).classList.add('active');
        document.getElementById('btn-' + level).classList.add('active');

        window.scrollTo({ top: 200, behavior: 'smooth' });
    }

    document.addEventListener("DOMContentLoaded", function () {
        showLogs('info'); // Par défaut, on affiche les "info"
    });
</script>
@endsection
