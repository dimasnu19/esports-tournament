<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'tournament_id',
        'team_id',
        'user_id',
        'invoice_code',
        'payment_gateway',
        'payment_method',
        'amount',
        'status',
        'va_number',
        'sandbox_reference',
        'paid_at',
        'expired_at',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formattedAmount(): string
    {
        return 'Rp ' . number_format((int) $this->amount, 0, ',', '.');
    }

    public function methodLabel(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS Sandbox',
            'va_bca' => 'Virtual Account BCA',
            'va_bri' => 'Virtual Account BRI',
            'va_mandiri' => 'Virtual Account Mandiri',
            'ewallet_gopay' => 'E-Wallet GoPay',
            'ewallet_dana' => 'E-Wallet DANA',
            default => $this->payment_method ? strtoupper($this->payment_method) : 'Belum Dipilih',
        };
    }
}
