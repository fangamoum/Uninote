<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EtudiantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'first_name' => ['required', 'string', 'max:50'],
            'last_name'  => ['required', 'string', 'max:50'],
            'email'      => ['nullable', 'email', 'max:100', 'unique:users,email'],
            'level'      => ['required', 'string', 'in:1ISI,2ISI,3ISI,1MGE,2MGE,3MGE'],
        ];
    }

     public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required'  => 'Le nom est obligatoire.',
            'email.email'         => 'L\'adresse email doit être valide.',
            'email.unique'        => 'Cette adresse email est déjà utilisée.',
            'level.required'      => 'Veuillez choisir un niveau.',
            'level.in'            => 'Le niveau sélectionné n\'est pas valide.',
        ];
    }
}
