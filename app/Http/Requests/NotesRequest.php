<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotesRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            'professor_id' => 'required|exists:professeurs,id',
            'note_ct' => 'required|numeric|between:0,20',
            'note_ex' => 'required|numeric|between:0,20',
            'note_element' => 'required|numeric|between:0,20',
        ];
    }
}
