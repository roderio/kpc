<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Athlete extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasFactory,
    
    protected $fillable = [
        'sport_id',
        'name',
        'bio',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'bio' => 'array',
        ];
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class)
            ->withPivot('position', 'medal');
    }
}
