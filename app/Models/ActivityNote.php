<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityNote extends Model
{
    protected $fillable = ['user_id', 'content'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function notable(): MorphTo
    {
        return $this->morphTo();
    }
}
