<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermissionRequest extends FormRequest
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
            'guard_name' => [
                'required',
                'string',
                Rule::in(array_keys(config('auth.guards'))),
            ],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_-]+(\.[a-z0-9_-]+)*$/i',   // ✅ dash didukung
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'guard_name.required'  => 'Guard name wajib diisi.',
            'guard_name.in'        => 'Guard name tidak valid.',
            'permissions.required' => 'Minimal pilih 1 permission.',
            'permissions.min'      => 'Minimal pilih 1 permission.',
            'permissions.*.regex'  => 'Format permission harus "resource.action" (contoh: user.view, menu-item.edit).',
            'permissions.*.string' => 'Setiap permission harus berupa teks.',
            'permissions.*.max'    => 'Nama permission maksimal 255 karakter.',
        ];
    }

    /**
     * Cek duplikat per-guard sebelum validasi lolos.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $guard       = $this->input('guard_name');
            $permissions = $this->input('permissions', []);

            if (! $guard || empty($permissions)) {
                return;
            }

            $existing = \Spatie\Permission\Models\Permission::query()
                ->where('guard_name', $guard)
                ->whereIn('name', $permissions)
                ->pluck('name');

            if ($existing->isNotEmpty()) {
                $validator->errors()->add(
                    'permissions',
                    'Permission sudah ada untuk guard "' . $guard . '": ' . $existing->join(', ')
                );
            }
        });
    }
}
