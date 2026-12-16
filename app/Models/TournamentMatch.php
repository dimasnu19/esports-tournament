<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'tournament_id',
        'stage',
        'wave_number',
        'best_of',
        'round',
        'match_number',
        'match_type',
        'team1_id',
        'team2_id',
        'score1',
        'score2',
        'winner_id',
        'next_match_id',
        'next_match_slot',
        'loser_next_match_id',
        'scheduled_at',
        'thumbnail',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'wave_number' => 'integer',
            'best_of' => 'integer',
            'round' => 'integer',
            'match_number' => 'integer',
            'score1' => 'integer',
            'score2' => 'integer',
            'next_match_slot' => 'integer',
            'scheduled_at' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team1(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_id');
    }

    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'next_match_id');
    }

    public function loserNextMatch(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'loser_next_match_id');
    }
}
