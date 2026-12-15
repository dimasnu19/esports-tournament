<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventBlacklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'team_id',
        'user_id',
        'reported_by',
        'severity_level',
        'complaint_report',
        'warning_message',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function severityOptions(): array
    {
        return [
            'ringan' => [
                'label' => 'Tingkat 1 - Peringatan Ringan',
                'short' => 'Ringan (Tingkat 1)',
                'badge' => 'warning',
                'landing_class' => 'alert-warning border-warning',
                'warning_prefix' => 'Peringatan Ringan (Tingkat 1): Akun Anda tercatat melakukan pelanggaran ringan dan tidak dapat mendaftar pada event ini.',
            ],
            'sedang' => [
                'label' => 'Tingkat 2 - Peringatan Sedang / Keras',
                'short' => 'Sedang (Tingkat 2)',
                'badge' => 'info',
                'landing_class' => 'alert-warning border-danger',
                'warning_prefix' => 'Peringatan Keras (Tingkat 2): Akun Anda mendapat peringatan keras atas pelanggaran sedang dan dilarang mendaftar pada event ini.',
            ],
            'berat' => [
                'label' => 'Tingkat 3 - Peringatan Berat',
                'short' => 'Berat (Tingkat 3)',
                'badge' => 'danger',
                'landing_class' => 'alert-danger border-danger',
                'warning_prefix' => 'Peringatan Berat (Tingkat 3): Pelanggaran berat terdeteksi. Akun Anda diblokir dari event ini dan berada dalam pengawasan panitia.',
            ],
        ];
    }

    public static function buildWarningMessage(string $severity, string $tournamentName, string $complaintReport): string
    {
        $meta = self::severityOptions()[$severity] ?? self::severityOptions()['ringan'];

        return $meta['warning_prefix'] . " Event: {$tournamentName}. Laporan aduan: {$complaintReport}";
    }

    public function severityMeta(): array
    {
        return self::severityOptions()[$this->severity_level] ?? self::severityOptions()['ringan'];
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

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
