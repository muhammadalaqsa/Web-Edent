<?php

namespace App\Models\edent_projek;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Editor extends Authenticatable
{
    protected $table = 'editor';
    protected $primaryKey = 'editor_id';

    protected $fillable = [
        'name', 'email', 'password', 'bio',
        'skill_level', 'experience_years', 'portfolio_desc', 'is_verified',
    ];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_verified' => 'boolean'];
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class, 'editor_id', 'editor_id');
    }
}