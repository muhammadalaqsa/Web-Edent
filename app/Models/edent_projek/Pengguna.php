<?php

namespace App\Models\edent_projek;

use App\Models\Sample;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_photo',
        'bio',
    ];

    protected $hidden = [
        'password',
    ];

    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class, 'editor_id');
    }
}