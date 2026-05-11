<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => [
                    'required',
                    Rule::in(['pendente', 'em progresso', 'concluido']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.requierd' => 'O status é obrigatorio',
            'status.in' => 'Status inválido',
        ];
    }
}
