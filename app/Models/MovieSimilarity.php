<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovieSimilarity extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'movie_id',
        'similar_movie_id',
        'similarity_score',
    ];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function similarMovie(): BelongsTo
    {
        return $this->belongsTo(Movie::class, 'similar_movie_id');
    }
}
