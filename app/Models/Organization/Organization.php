<?php

namespace App\Models\Organization;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User\User;
use Spatie\Permission\Models\Role;

class Organization extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $fillable = [
        'name',
        'parent_code',
        'address',
        'phone',
        'website',
    ];


    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_code', 'id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_code', 'id');
    }

    public function activeUsers()
    {
        return $this->hasMany(User::class, 'active_organization_id');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'model_has_roles',
            'organization_id', 
            'model_id'
        )
        ->wherePivot('model_type', User::class)
        ->distinct();
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'model_has_roles',
            'organization_id',
            'role_id'
        )->distinct();
    }
}