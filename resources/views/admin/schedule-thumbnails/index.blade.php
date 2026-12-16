@extends('admin.layouts.app')

@section('title', 'Thumbnail Jadwal Wave & Playoff')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1 font-size-18">Thumbnail Jadwal Pertandingan Wave &amp; Playoff</h4>
                <small class="text-muted">Atur gambar thumbnail default per babak maupun thumbnail khusus untuk masing-masing pertandingan di landing page.</small>
            </div>
        </div>
    </div>
</div>

<!-- Thumbnail Default per Babak -->
<div class="row">
    @foreach ($phaseItems as $item)
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="card-title mb-0">{{ $item->label }}</h5>
                        @if ($item->custom_thumbnail)
                            <span class="badge badge-success">Custom</span>
                        @else
                            <span class="badge badge-light">Default</span>
                        @endif
                    </div>
                    <p class="text-muted small mb-3">{{ $item->description }}</p>

                    <div class="mb-3">
                        <img src="{{ $item->preview_url }}" alt="{{ $item->label }}"
                             class="img-fluid rounded border w-100" style="height: 170px; object-fit: cover;">
                    </div>

                    @if ($item->editor_name)
                        <small class="text-muted d-block mb-2">
                            Terakhir diubah oleh <strong>{{ $item->editor_name }}</strong>
                            @if ($item->updated_at) ({{ $item->updated_at->format('d M Y H:i') }}) @endif
                        </small>
                    @endif

                    <form action="{{ route('admin.schedule-thumbnails.phase.update', $item->phase_key) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <input type="file" name="thumbnail" class="form-control-file" accept="image/jpeg,image/png,image/webp" required>
                            <small class="text-muted">JPG, PNG, WEBP (maks. 2 MB)</small>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Thumbnail</button>
                    </form>

                    @if ($item->custom_thumbnail)
                        <form action="{{ route('admin.schedule-thumbnails.phase.update', $item->phase_key) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="reset_default" value="1">
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Reset ke Default</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Thumbnail Khusus Per Match -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Thumbnail Khusus per Pertandingan (Opsional)</h5>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Thumbnail</th>
                                <th>Event &amp; Babak</th>
                                <th>Pertandingan</th>
                                <th>Jadwal</th>
                                <th width="310">Ubah Thumbnail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($scheduledMatches as $match)
                                @php
                                    $phaseKey = (!empty($match->wave_number) || $match->stage === 'wave')
                                        ? 'wave'
                                        : ((in_array($match->match_type, ['final', 'third_place'], true) || !empty($match->loser_next_match_id)) ? 'final' : 'playoff');
                                    $phasePreview = $phaseItems->firstWhere('phase_key', $phaseKey)?->preview_url
                                        ?? asset('assets/landing/img/home-1/super-deals1.jpg');
                                    $matchPreview = !empty($match->thumbnail)
                                        ? asset('storage/' . $match->thumbnail)
                                        : $phasePreview;
                                @endphp
                                <tr>
                                    <td>
                                        <img src="{{ $matchPreview }}" alt="Match #{{ $match->match_number }}"
                                             class="rounded border" style="width: 84px; height: 54px; object-fit: cover;">
                                    </td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $match->tournament->name ?? '-' }}</div>
                                        <small class="text-muted">
                                            {{ $match->wave_number ? 'Wave ' . $match->wave_number : 'Playoff Ronde ' . $match->round }}
                                            &bull; Match #{{ $match->match_number }}
                                        </small>
                                    </td>
                                    <td>
                                        {{ $match->team1->name ?? 'TBD' }}
                                        <span class="text-muted mx-1">vs</span>
                                        {{ $match->team2->name ?? 'TBD' }}
                                    </td>
                                    <td>
                                        {{ $match->scheduled_at ? $match->scheduled_at->format('d M Y H:i') : 'Belum Dijadwalkan' }}
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.schedule-thumbnails.match.update', $match) }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center flex-wrap">
                                            @csrf
                                            @method('PUT')
                                            <input type="file" name="thumbnail" class="form-control-file mb-1" accept="image/jpeg,image/png,image/webp" style="max-width: 205px;" required>
                                            <button type="submit" class="btn btn-sm btn-primary mr-1">Upload</button>
                                        </form>
                                        @if ($match->thumbnail)
                                            <form action="{{ route('admin.schedule-thumbnails.match.update', $match) }}" method="POST" class="mt-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="reset_default" value="1">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Reset</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada pertandingan terjadwal saat ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $scheduledMatches->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
