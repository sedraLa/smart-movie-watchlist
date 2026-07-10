<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensitiveSceneWarning extends Model
{
    protected $fillable = [
        'movie_id',
        'category_id',
        'start_time',
        'end_time',
        'source',
    ];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function sensitiveCategory(): BelongsTo
    {
        return $this->belongsTo(SensitiveCategory::class, 'category_id');
    }
}
