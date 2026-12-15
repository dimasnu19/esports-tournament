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
        'thumbnail',
        'event_type',
        'registration_fee',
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
            'registration_fee' => 'integer',
            'is_bracket_published' => 'boolean',
        ];
    }

    public function isPaid(): bool
    {
        return ($this->event_type ?? 'free') === 'paid' && (int) ($this->registration_fee ?? 0) > 0;
    }

    public function formattedFee(): string
    {
        if (!$this->isPaid()) {
            return 'Gratis (Rp0)';
        }

        return 'Rp ' . number_format((int) $this->registration_fee, 0, ',', '.');
    }

    public function thumbnailUrl(): ?string
    {
        return $this->thumbnail
            ? route('public.media', ['path' => $this->thumbnail])
            : null;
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

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function eventBlacklists(): HasMany
    {
        return $this->hasMany(EventBlacklist::class);
    }
}
