<?php

namespace App\Models\User;

use App\Models\Organization\Organization;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use SoftDeletes, HasRoles, HasApiTokens;

    protected $guarded = ['id'];

    protected $fillable = [
        'username',
        'first_name',
        'last_name',
        'mobile',
        'address',
        'password',
        'active_organization_id',
    ];

    protected $guard_name = 'api'; 

    public function activeOrganization()
    {
        return $this->belongsTo(Organization::class, 'active_organization_id');
    }

    public function organizations()
    {
        return $this->belongsToMany(
            Organization::class,
            'model_has_roles',
            'model_id',
            'organization_id'
        )
        ->wherePivot('model_type', self::class)
        ->distinct();
    }
}



