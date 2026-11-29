<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['track_id', 'line_no', 'time_ms', 'text'])]
class LyricsLine extends Model
{
    protected $table = 'lyrics_lines';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class);
    }
}
