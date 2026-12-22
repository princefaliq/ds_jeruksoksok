<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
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
            'content_type' => ['required', 'in:editor,pdf,editor_pdf'],
            'content'      => ['nullable', 'string'],
            'pdfs'         => ['nullable', 'array'],
            'pdfs.*.keterangan' => ['required', 'string', 'max:255'],
            'pdfs.*.file'       => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'pdfs.*.existing_file' => ['nullable', 'string'],
            'pdfs.*.size'       => ['nullable', 'integer'],
        ];
    }
}
