<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Autoriza la operacion si el rol del usuario es admin o editor.
        if ($this->user()->hasRole('admin', 'web') || $this->user()->hasRole('editor', 'web')) {
            return true;
        }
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
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:400'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'level_ids' => ['required', 'array', 'min:1'],
            'level_ids.*' => ['integer', 'distinct', 'exists:levels,id'],
        ];
    }
}
