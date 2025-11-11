<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

   public function update(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|confirmed|min:4',
        'profile_picture' => 'nullable|image|max:2048',
    ]);

    $user->first_name = $request->first_name;
    $user->last_name = $request->last_name;
    $user->email = $request->email;

    $passwordChanged = false;
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
        $passwordChanged = true;
    }

    if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
        \Log::channel('controller')->info('Image reçue: ' . $request->file('profile_picture')->getClientOriginalName());
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        \Log::channel('controller')->info('Image stockée: ' . $path);
        $user->profile_picture = $path;
    } else {
        \Log::channel('controller')->info('Pas d\'image reçue ou image invalide');
    }

    if ($user->role === 'student') {
        $user->student_code = $request->student_code;
        $user->level = $request->level;
    }

    $user->save();

    return redirect()->back()->with([
        'success' => 'Profil mis à jour avec succès.',
        'password_changed' => $passwordChanged,
    ]);
}


}
