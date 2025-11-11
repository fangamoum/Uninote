@extends('layouts.template')

@section('content')
<style>
    .page-header {
        font-size: 1.8rem;
        font-weight: 700;
        color: #dc2626;
        letter-spacing: 0.02em;
    }

    .delete-btn {
        font-weight: 600;
        background-color: #dc2626;
        border: none;
        padding: 0.5rem 1.4rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);
        color: #fff;
    }

    .delete-btn:hover {
        background-color: #b91c1c;
        box-shadow: 0 6px 18px rgba(220, 38, 38, 0.5);
    }

    .custom-table {
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 30px rgba(0, 0, 0, 0.08);
    }

    .custom-table thead {
        background-color: #1f2937;
        color: white;
    }

    .custom-table tbody tr:hover {
        background-color: #f3f4f6;
        cursor: pointer;
    }

    .custom-table td, .custom-table th {
        padding: 0.8rem 1rem;
        vertical-align: middle;
    }

    .alert-success {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #10b981;
    }

    @media (max-width: 768px) {
        .page-header {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h2 class="page-header">🔒 Gestion des comptes</h2>
        <form action="{{route('delete-all')}}" method="POST" onsubmit="return confirm('⚠️ Cette action supprimera tous les comptes et toutes les notes. Confirmer ?');">
            @csrf
            @method('POST')
            <button type="submit" class="delete-btn d-flex align-items-center gap-2">
                <i class="bi bi-trash-fill fs-5"></i> Supprimer tous les comptes & notes
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 py-3 px-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if($users->isEmpty())
        <div class="text-center py-5 text-muted fst-italic">Aucun compte utilisateur trouvé.</div>
    @else
        <div class="table-responsive">
            <table class="table custom-table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date d’inscription</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $user->role === 'admin' ? 'bg-dark' : 'bg-secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
