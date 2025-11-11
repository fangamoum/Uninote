@extends('layouts.template')

@section('content')
<div class="container mt-4">
    <h2>Logs des Contrôleurs</h2>

    <table class="table table-bordered table-striped mt-3">
        <thead class="thead-dark">
            <tr>
                <th>Date</th>
                <th>Niveau</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($logs as $log)
            <tr class="table-{{ strtolower($log['level']) }}">
                <td>{{ $log['date'] }}</td>
                <td><span class="badge badge-{{ strtolower($log['level']) }}">{{ $log['level'] }}</span></td>
                <td>{{ $log['message'] }}</td>
            </tr>
            @empty
            <tr><td colspan="3">Aucun log trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
