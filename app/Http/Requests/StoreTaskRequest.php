<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
            'title' => 'require|string|max:100',
            'description' => 'nullable|string|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'title.requierd' => 'O titulo é obrigatório',
            'title.max' => 'O titulo deve ter no máximo 100 Caracters'

        ];
    }
}
