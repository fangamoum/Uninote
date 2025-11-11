@extends('layouts.template')

@section('content')
<style>
    .users-container {
        max-width: 1000px;
        margin: 2.5rem auto 4rem;
        padding: 1.5rem 2rem;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
        font-weight: 700;
        color: #1e293b;
        user-select: none;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .btn-primary {
        font-weight: 600;
        padding: 0.5rem 1.4rem;
        border-radius: 50px;
        box-shadow: 0 4px 10px rgba(30, 64, 175, 0.3);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #1e40afcc;
        box-shadow: 0 6px 14px rgba(30, 64, 175, 0.5);
    }

    /* Alert succès */
    .alert-success {
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(34, 197, 94, 0.3);
        font-weight: 600;
        user-select: none;
    }

    table {
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 18px rgba(0, 0, 0, 0.08);
        font-size: 0.95rem;
        background: #f9fafb;
        border-collapse: separate;
        border-spacing: 0 6px;
    }

    thead tr {
        background-color: #1e40af;
        color: #fff;
        font-weight: 700;
        user-select: none;
        letter-spacing: 0.04em;
    }
    thead th {
        padding: 0.6rem 0.8rem;
        text-align: left;
        vertical-align: middle;
    }

    tbody tr {
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: default;
        border-radius: 12px;
        box-shadow: 0 1px 8px rgba(30, 64, 175, 0.1);
    }
    tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(30, 64, 175, 0.2);
    }
    tbody td {
        padding: 0.45rem 0.8rem;
        vertical-align: middle;
    }

    /* Badges personnalisés */
    .badge {
        font-weight: 700;
        padding: 0.3em 0.7em;
        border-radius: 15px;
        font-size: 0.8rem;
        user-select: none;
        text-transform: uppercase;
    }
    .bg-warning {
        background-color: #f59e0b !important;
        color: #212121 !important;
    }
    .bg-success {
        background-color: #22c55e !important;
    }

    /* Icon buttons */
    .action-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 6px;
        border-radius: 8px;
        transition: background-color 0.25s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #1e40af;
    }
    .action-btn:hover {
        background-color: #e0e7ff;
        color: #1e3a8a;
    }
    .action-btn.delete:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .action-btn svg {
        width: 18px;
        height: 18px;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Pagination centrée et stylisée */
    .pagination {
        justify-content: center;
        margin-top: 2rem;
        user-select: none;
    }
    .page-link {
        color: #1e40af;
        border-radius: 50%;
        border: 1px solid #1e40af;
        transition: all 0.3s ease;
    }
    .page-link:hover {
        background-color: #1e40af;
        color: #fff;
    }
    .page-item.active .page-link {
        background-color: #1e40af;
        border-color: #1e40af;
        color: #fff;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .users-container {
            padding: 1rem 1.2rem;
        }
        table thead {
            font-size: 0.85rem;
        }
        tbody td {
            font-size: 0.85rem;
            padding: 0.4rem 0.6rem;
        }
        h2 {
            font-size: 1.4rem;
        }
        .btn-primary {
            padding: 0.45rem 1.1rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="users-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Utilisateurs</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Ajouter (admin ou assistant)
        </a>

            <a href="{{route('users.account')}}" class="btn btn-danger">
                <i class="bi bi-gear-fill me-1"></i> Gérer les comptes
            </a>

    </div>
</div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($users->isEmpty())
        <p class="text-center py-4" style="color: #64748b; user-select:none;">Aucun utilisateur pour le moment.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Date d’inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>
                        @if (is_null($user->password))
                            <span class="badge bg-warning text-dark">Invité</span>
                        @else
                            <span class="badge bg-success">Actif</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-center">
                        <a href="{{ route('users.edit', $user->id) }}" class="action-btn" title="Modifier">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-7l7 7-3 3-7-7 3-3z" />
                            </svg>
                        </a>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete" title="Supprimer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
