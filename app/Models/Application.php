<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class Application extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'base_url',
        'redirect_uri',
        'category',
        'icon',
        'description',
        'client_id',
        'client_secret',
        'is_active',
    ];

    protected $hidden = [
        'client_secret',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'application_role');
    }
}
