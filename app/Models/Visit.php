<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['visitor_key', 'user_id', 'path', 'visited_on'];

    protected function casts(): array
    {
        return ['visited_on' => 'date'];
    }
}
