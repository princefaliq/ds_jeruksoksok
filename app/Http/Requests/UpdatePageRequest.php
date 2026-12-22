<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'title'        => ['required', 'string', 'max:255'],
            'content_type' => ['required', Rule::in(['editor', 'pdf', 'editor_pdf'])],
            'content'      => ['nullable', 'string'],
            'pdf'          => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ];
    }
}
