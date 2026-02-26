<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationRequest extends FormRequest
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
            'name'      => 'required|string|unique:organizations,name,' . $this->organization?->id,
            'parent_id' => 'nullable|exists:organizations,id',
            'address'   => 'nullable|string',
            'phone'     => 'nullable|string|max:15',
            'website'   => 'nullable|string|url',
        ];
    }
}
