<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class ScheduleThumbnail extends Model
{
    use HasFactory;

    protected $fillable = [
        'phase_key',
        'label',
        'thumbnail',
        'updated_by',
    ];

    public static function phaseDefinitions(): array
    {
        return [
            'wave' => [
                'label' => 'Jadwal Babak Wave (BO1)',
                'description' => 'Thumbnail default untuk kartu pertandingan babak kualifikasi 10 Wave pada slider beranda.',
                'default_asset' => 'assets/landing/img/home-1/super-deals1.jpg',
            ],
            'playoff' => [
                'label' => 'Jadwal Babak Playoff (BO3)',
                'description' => 'Thumbnail default untuk kartu pertandingan babak Playoff (BO3) pada slider beranda.',
                'default_asset' => 'assets/landing/img/home-1/super-deals2.jpg',
            ],
            'final' => [
                'label' => 'Jadwal Semifinal & Grand Final (BO5 / BO7)',
                'description' => 'Thumbnail default untuk kartu pertandingan Semifinal, Perebutan Juara 3, dan Grand Final.',
                'default_asset' => 'assets/landing/img/home-1/super-deals3.jpg',
            ],
        ];
    }

    public static function resolvedMap(): array
    {
        $definitions = self::phaseDefinitions();
        $records = Schema::hasTable('schedule_thumbnails')
            ? self::all()->keyBy('phase_key')
            : collect();

        $resolved = [];
        foreach ($definitions as $key => $def) {
            $row = $records->get($key);
            $resolved[$key] = (!empty($row?->thumbnail))
                ? asset('storage/' . $row->thumbnail)
                : asset($def['default_asset']);
        }

        return $resolved;
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
