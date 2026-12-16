<?php

namespace App\Models\edent_projek;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sample extends Model
{
    protected $table = 'samples';

    protected $fillable = [
        'editor_id',
        'title',
        'description',
        'video_path',
        'thumbnail_path',
    ];

    public function editor(): BelongsTo
    {
        return $this->belongsTo(Editor::class, 'editor_id', 'editor_id');
    }
}