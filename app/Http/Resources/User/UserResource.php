<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'username'     => $this->username,
            'first_name'   => $this->first_name,
            'last_name'    => $this->last_name,
            'mobile'       => $this->mobile,
            'address'      => $this->address,
            'organization' => $this->organization ? [
                'id'   => $this->organization->id,
                'name' => $this->organization->name,
            ] : null,
            'created_at'   => $this->created_at?->toDateTimeString(),
            'updated_at'   => $this->updated_at?->toDateTimeString(),
        ];
    }
}
