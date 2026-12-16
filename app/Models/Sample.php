<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sample extends Model
{
    protected $fillable = ['editor_id', 'title', 'video_url'];

    public function editor(): BelongsTo { return $this->belongsTo(User::class, 'editor_id'); }

    /** URL embed YouTube, atau null jika bukan YouTube (dipakai sebagai <video>). */
    public function embedUrl(): ?string
    {
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})~', $this->video_url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        return null;
    }
}
