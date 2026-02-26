<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'username'        => 'required|string|unique:users,username,' . $this->user?->id,
            'first_name'      => 'required|string',
            'last_name'       => 'required|string',
            'mobile'          => 'required|string|size:11|unique:users,mobile,' . $this->user?->id,
            'address'         => 'nullable|string',
            'password'        => $this->isMethod('post') ? 'required|string|min:6' : 'nullable|string|min:6',
            'organization_id' => 'nullable|exists:organizations,id',
        ];
    }
}
