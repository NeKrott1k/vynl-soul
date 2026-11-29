<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'title', 'lyrics_path', 'unique', 'duration_ms', 'source', 'artist', 'file', 'cover', 'video'])]
class Track extends Model
{
    protected $table = 'tracks';
    protected $primaryKey = 'id';

    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
