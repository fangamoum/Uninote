@extends('layouts.template')

@section('content')
<style>
    .profile-card {
        background-color: #fff;
        border-radius: 1rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        max-width: 800px;
        margin: 1rem auto;
        padding: 3rem 3rem 2rem;
        position: relative;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .avatar-container {
        position: relative;
        width: 120px;
        height: 120px;
        margin: -40px auto 1rem;
        cursor: pointer;
    }

    .avatar-preview {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #1b6ca8;
        box-shadow: 0 6px 20px rgba(27,108,168,0.4);
        transition: transform 0.3s ease;
        display: block;
    }

    .avatar-preview:hover {
        transform: scale(1.05);
    }

    .edit-avatar-icon {
        position: absolute;
        bottom: 4px;
        right: 4px;
        background-color: #1b6ca8;
        color: white;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }

    input[type="file"].input-file-hidden {
        display: none;
    }

    .profile-header {
        text-align: center;
        font-weight: 700;
        font-size: 1.8rem;
        color: #1b6ca8;
        letter-spacing: 1.2px;
        margin-bottom: 2rem;
    }

    .profile-grid {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .left-column, .right-column {
        flex: 1 1 300px;
    }

    label.form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.3rem;
        display: block;
        font-size: 0.95rem;
    }

    input.form-control {
        border-radius: 0.5rem;
        border: 1.5px solid #ccc;
        padding: 0.5rem 0.75rem;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        width: 100%;
    }

    input.form-control:focus {
        border-color: #1b6ca8;
        box-shadow: 0 0 8px rgba(27,108,168,0.3);
        outline: none;
    }

    .btn-primary {
        background-color: #1b6ca8;
        border: none;
        padding: 0.7rem 0;
        font-size: 1.1rem;
        font-weight: 700;
        border-radius: 0.7rem;
        width: 100%;
        margin-top: 2rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #155d8a;
    }

    .alert-success, .alert-info {
        border-radius: 0.7rem;
        font-weight: 600;
        text-align: center;
    }

    @media (max-width: 600px) {
        .profile-grid {
            flex-direction: column;
        }

        .left-column, .right-column {
            flex: 1 1 100%;
        }

        .profile-card {
            padding: 2rem 1.5rem;
            margin: 1.5rem;
        }
    }
</style>

<div class="container">
    <div class="profile-card">
        <!-- Avatar en haut -->
        <div class="avatar-container" onclick="document.getElementById('profile_picture_input').click()" title="Changer la photo">
            <img id="avatarPreview"
                src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://via.placeholder.com/120?text=Photo' }}"
                class="avatar-preview"
                alt="Avatar">
            <div class="edit-avatar-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit" width="16" height="16" viewBox="0 0 24 24"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
            </div>
        </div>

        <h2 class="profile-header">👤 Mon Profil</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('password_changed'))
            <div class="alert alert-info">🔐 Mot de passe modifié avec succès.</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="profile-grid">
                <!-- Colonne gauche -->
                <div class="left-column">
                    <div class="mb-3 text-start">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="form-control">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Nom</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="form-control">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
                    </div>
                </div>

                <!-- Colonne droite -->
                <div class="right-column">
                    <div class="mb-3 text-start">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Confirmer mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <!-- Input fichier caché -->
                    <input type="file" id="profile_picture_input" name="profile_picture" class="input-file-hidden" onchange="previewAvatar(event)">

                    @if($user->role === 'student')
                        <div class="mb-3 text-start">
                            <label class="form-label">Code étudiant</label>
                            <input type="text" name="student_code" value="{{ old('student_code', $user->student_code) }}" class="form-control">
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Niveau</label>
                            <input type="text" name="level" value="{{ old('level', $user->level) }}" class="form-control">
                        </div>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        </form>
    </div>
</div>

<script>
    function previewAvatar(event) {
        const input = event.target;
        const preview = document.getElementById('avatarPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
