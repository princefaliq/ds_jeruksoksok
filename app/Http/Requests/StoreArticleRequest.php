<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArticleRequest extends FormRequest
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
            'title'        => ['required', 'string', 'max:255'],
            'category_id'  => ['nullable', 'integer', 'exists:categories,id'],
            'tags'         => ['nullable', 'array'],
            'tags.*'       => ['integer', 'exists:tags,id'],
            'content'      => ['required', 'string'],
            'thumbnail'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'figcaption'   => ['nullable', 'string', 'max:255'],
            'status'       => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'is_featured'  => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'     => 'Judul artikel wajib diisi.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'tags.*.exists'      => 'Ada tag yang tidak valid.',
            'content.required'   => 'Isi artikel wajib diisi.',
            'thumbnail.image'    => 'File harus berupa gambar.',
            'thumbnail.mimes'    => 'Format gambar harus JPG, PNG, atau WEBP.',
            'thumbnail.max'      => 'Ukuran gambar maksimal 4MB.',
            'figcaption.max'     => 'Caption maksimal 255 karakter.',
            'status.required'    => 'Status wajib dipilih.',
            'status.in'          => 'Status harus draft atau published.',
        ];
    }
}
