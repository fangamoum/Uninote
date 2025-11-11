<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModuleRequest extends FormRequest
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
            'professor_id'=>'required',
            'module_name' => 'required|string|unique:modules,module_name',
            'coef_ct' => 'required|numeric|min:0',
            'coef_ex' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'professor_id.required'=>'le professeur est requis',
            'module_name.required' => 'Le nom du module est obligatoire.',
            'module_name.unique'=>'ce module existe déjà',
            'coef_ct.required' => 'Le coefficient du controle est obligatoire.',
            'coef_ex.required' => 'Le coefficient de l\'exam est obligatoire.',
        ];
    }
}
