<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends FormRequest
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
        $permissionId = $this->route('permission')->id ?? null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9_-]+(\.[a-z0-9_-]+)*$/i',
                Rule::unique('permissions', 'name')
                    ->where('guard_name', $this->input('guard_name'))
                    ->ignore($permissionId),   // ⬅️ ignore ID saat update
            ],
            'guard_name' => [
                'required',
                'string',
                'in:web,api',
            ],
        ];
    }
}
