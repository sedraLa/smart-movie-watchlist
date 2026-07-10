<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SensitiveCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function sensitiveSceneWarnings(): HasMany
    {
        return $this->hasMany(SensitiveSceneWarning::class, 'category_id');
    }
}
