@extends('layouts.template')

@section('content')
<style>
  .form-container {
    max-width: 480px;
    margin: 3rem auto;
    background: #ffffffcc;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(100, 100, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 2.5rem 2rem;
  }
  .form-header {
    font-weight: 700;
    font-size: 1.6rem;
    color: #3a3aff;
    text-align: center;
    margin-bottom: 1.8rem;
    letter-spacing: 0.05em;
  }
  .form-label {
    font-weight: 600;
    color: #555;
  }
  .form-control {
    border-radius: 12px;
    border: 1.8px solid #aab8ff;
    padding: 12px 16px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
    width: 100%;
  }
  .form-control:focus {
    border-color: #3a3aff;
    box-shadow: 0 0 8px #5b60ff70;
  }
  .btn-import {
    background: linear-gradient(45deg, #3a3aff, #6066ff);
    border: none;
    border-radius: 12px;
    padding: 14px 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: white;
    width: 100%;
    cursor: pointer;
    box-shadow: 0 6px 15px #3a3aff88;
    transition: background 0.4s ease, box-shadow 0.3s ease;
  }
  .btn-import:hover {
    background: linear-gradient(45deg, #6066ff, #3a3aff);
    box-shadow: 0 8px 22px #3a3affcc;
  }
  .alert {
    max-width: 480px;
    margin: 1rem auto;
    border-radius: 12px;
    font-weight: 600;
  }
</style>

<div class="form-container">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <h2 class="form-header">Importer les notes des étudiants (CSV)</h2>

  <form action="{{ route('notes.import.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="mb-4">
      <label for="csv_file" class="form-label">Fichier CSV</label>
      <input type="file" id="csv_file" name="csv_file" class="form-control" required accept=".csv,text/csv">
    </div>
    <button type="submit" class="btn-import">Importer</button>
  </form>
</div>
@endsection
