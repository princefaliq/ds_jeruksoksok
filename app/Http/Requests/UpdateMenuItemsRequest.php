<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuItemsRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['page', 'url', 'path'])],
            'link' => [
                Rule::requiredIf(fn () => in_array($this->input('type'), ['url', 'path'])),
                'nullable',
                'string',
                'max:255',
            ],
            'page_id' => [
                Rule::requiredIf(fn () => $this->input('type') === 'page'),
                'nullable',
                'exists:pages,id',
            ],
            'parent_id' => [
                'nullable',
                'exists:menu_items,id',
                // tidak boleh dirinya sendiri
                Rule::notIn([$this->route('menu_item')->id]),
            ],
            'order' => ['nullable', 'integer', 'min:0'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'type.required' => 'Tipe menu wajib dipilih.',
            'type.in' => 'Tipe menu harus salah satu dari: page, url, atau path.',
            'link.required' => 'Link wajib diisi untuk tipe "url" atau "path".',
            'page_id.required' => 'Page wajib dipilih untuk tipe "page".',
            'page_id.exists' => 'Page yang dipilih tidak ditemukan.',
            'parent_id.exists' => 'Parent menu yang dipilih tidak ditemukan.',
            'parent_id.not_in' => 'Menu tidak boleh menjadi parent dirinya sendiri.',
            'order.integer' => 'Order harus berupa angka.',
            'order.min' => 'Order tidak boleh negatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('type') !== 'page') {
            $this->merge(['page_id' => null]);
        }

        if (! in_array($this->input('type'), ['url', 'path'])) {
            $this->merge(['link' => null]);
        }
         if ($this->input('type') === 'path' && $this->filled('link')) {
            $this->merge(['link' => trim($this->input('link'))]);
        }
    }
}
