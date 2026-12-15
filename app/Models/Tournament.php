<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'name',
        'description',
        'start_date',
        'playoff_date',
        'registration_deadline',
        'min_teams',
        'max_teams',
        'prize_info',
        'status',
        'is_bracket_published',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'playoff_date' => 'date',
            'registration_deadline' => 'date',
            'min_teams' => 'integer',
            'max_teams' => 'integer',
            'is_bracket_published' => 'boolean',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function approvedRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->where('status', 'approved');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }
}
