<?php

namespace App\Models\edent_projek;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    protected $table = 'client';
    protected $primaryKey = 'client_id';

    protected $fillable = ['name', 'email', 'password', 'bio', 'budget_range'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function getRememberTokenName()
    {
        return '';
    }
}