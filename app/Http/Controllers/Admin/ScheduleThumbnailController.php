<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScheduleThumbnail;
use App\Models\TournamentMatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ScheduleThumbnailController extends Controller
{
    public function index(): View
    {
        $definitions = ScheduleThumbnail::phaseDefinitions();
        $existingPhases = ScheduleThumbnail::with('editor')->get()->keyBy('phase_key');

        $phaseItems = collect($definitions)->map(function ($def, $key) use ($existingPhases) {
            $record = $existingPhases->get($key);

            return (object) [
                'phase_key' => $key,
                'label' => $def['label'],
                'description' => $def['description'],
                'default_asset' => $def['default_asset'],
                'custom_thumbnail' => $record?->thumbnail,
                'preview_url' => !empty($record?->thumbnail)
                    ? asset('storage/' . $record->thumbnail)
                    : asset($def['default_asset']),
                'editor_name' => $record?->editor?->name,
                'updated_at' => $record?->updated_at,
            ];
        });

        $scheduledMatches = TournamentMatch::with(['tournament', 'team1', 'team2'])
            ->whereIn('status', ['scheduled', 'pending'])
            ->orderByRaw('CASE WHEN scheduled_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('scheduled_at')
            ->paginate(10);

        return view('admin.schedule-thumbnails.index', compact('phaseItems', 'scheduledMatches'));
    }

    public function updatePhase(Request $request, string $phaseKey): RedirectResponse
    {
        $definitions = ScheduleThumbnail::phaseDefinitions();
        if (!array_key_exists($phaseKey, $definitions)) {
            abort(404);
        }

        if ($request->boolean('reset_default')) {
            $existing = ScheduleThumbnail::where('phase_key', $phaseKey)->first();
            if ($existing && $existing->thumbnail) {
                Storage::disk('public')->delete($existing->thumbnail);
                $existing->update([
                    'thumbnail' => null,
                    'updated_by' => auth()->id(),
                ]);
            }

            return back()->with('success', "Thumbnail {$definitions[$phaseKey]['label']} dikembalikan ke gambar bawaan.");
        }

        $request->validate([
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'thumbnail.required' => 'Pilih file gambar thumbnail terlebih dahulu.',
        ]);

        $existing = ScheduleThumbnail::where('phase_key', $phaseKey)->first();
        if ($existing && $existing->thumbnail) {
            Storage::disk('public')->delete($existing->thumbnail);
        }

        $path = $request->file('thumbnail')->store('schedule-thumbnails', 'public');

        ScheduleThumbnail::updateOrCreate(
            ['phase_key' => $phaseKey],
            [
                'label' => $definitions[$phaseKey]['label'],
                'thumbnail' => $path,
                'updated_by' => auth()->id(),
            ]
        );

        return back()->with('success', "Thumbnail {$definitions[$phaseKey]['label']} berhasil diperbarui.");
    }

    public function updateMatch(Request $request, TournamentMatch $match): RedirectResponse
    {
        if ($request->boolean('reset_default')) {
            if ($match->thumbnail) {
                Storage::disk('public')->delete($match->thumbnail);
                $match->update(['thumbnail' => null]);
            }

            return back()->with('success', "Thumbnail khusus Match #{$match->match_number} dikembalikan ke default babak.");
        }

        $request->validate([
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'thumbnail.required' => 'Pilih file gambar thumbnail terlebih dahulu.',
        ]);

        if ($match->thumbnail) {
            Storage::disk('public')->delete($match->thumbnail);
        }

        $path = $request->file('thumbnail')->store('schedule-thumbnails/matches', 'public');
        $match->update(['thumbnail' => $path]);

        return back()->with('success', "Thumbnail Match #{$match->match_number} berhasil diperbarui.");
    }
}
