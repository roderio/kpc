<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory,
    
    protected $fillable = [
        'title',
        'location',
        'starts_at',
        'ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'location' => 'array',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function athletes(): BelongsToMany
    {
        return $this->belongsToMany(Athlete::class)
            ->withPivot('position', 'medal');
    }
}
