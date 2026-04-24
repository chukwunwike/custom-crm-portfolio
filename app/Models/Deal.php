<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Deal extends Model
{
    protected $fillable = ['contact_id', 'company_id', 'user_id', 'name', 'expected_revenue', 'stage', 'expected_close_date'];

    protected $casts = [
        'expected_close_date' => 'date',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function tasks(): MorphMany
    {
        return $this->morphMany(Task::class , 'taskable');
    }

    public function activityNotes(): MorphMany
    {
        return $this->morphMany(ActivityNote::class , 'notable');
    }
}
