@extends('admin.layouts.app')

@section('title', 'Tambah Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Buat Turnamen Baru</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tournaments.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.tournaments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Turnamen <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Game</label>
                                <input type="hidden" name="game_id" value="{{ $defaultGame->id }}">
                                <input type="text" class="form-control" value="{{ $defaultGame->name }} ({{ $defaultGame->team_size }} pemain/tim)" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="registration_deadline">Batas Pendaftaran <span class="text-danger">*</span></label>
                                <input type="date" name="registration_deadline" id="registration_deadline" class="form-control @error('registration_deadline') is-invalid @enderror"
                                       value="{{ old('registration_deadline') }}" required>
                                @error('registration_deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="start_date">Tanggal Mulai Wave <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date') }}" required>
                                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="playoff_date">Tanggal Playoff (Jeda 1 Hari)</label>
                                <input type="date" name="playoff_date" id="playoff_date" class="form-control @error('playoff_date') is-invalid @enderror"
                                       value="{{ old('playoff_date') }}">
                                <small class="text-muted">Opsional, minimal H+2 dari mulai Wave (jeda 1 hari).</small>
                                @error('playoff_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="min_teams">Minimal Tim <span class="text-danger">*</span></label>
                                <input type="number" name="min_teams" id="min_teams" class="form-control @error('min_teams') is-invalid @enderror"
                                       value="{{ old('min_teams', 4) }}" min="4" required>
                                <small class="text-muted">Minimal default 4 tim.</small>
                                @error('min_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="max_teams">Maksimal Tim <span class="text-danger">*</span></label>
                                <input type="number" name="max_teams" id="max_teams" class="form-control @error('max_teams') is-invalid @enderror"
                                       value="{{ old('max_teams', 100) }}" min="4" required>
                                <small class="text-muted">Standar 10 Wave &times; 10 Tim = 100 tim.</small>
                                @error('max_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status Awal <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="open" {{ old('status') === 'open' ? 'selected' : '' }}>Open Registration</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="event_type">Jenis Event (Gratis / Berbayar) <span class="text-danger">*</span></label>
                                <select name="event_type" id="event_type" class="form-control @error('event_type') is-invalid @enderror" required>
                                    <option value="free" {{ old('event_type', 'free') === 'free' ? 'selected' : '' }}>Event Gratis (Rp 0)</option>
                                    <option value="paid" {{ old('event_type') === 'paid' ? 'selected' : '' }}>Event Berbayar (Payment Gateway Sandbox)</option>
                                </select>
                                @error('event_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6" id="feeFieldWrapper">
                            <div class="form-group">
                                <label for="registration_fee">Biaya Pendaftaran (Rp)</label>
                                <input type="number" name="registration_fee" id="registration_fee" class="form-control @error('registration_fee') is-invalid @enderror"
                                       value="{{ old('registration_fee', 0) }}" min="0" step="1000" placeholder="Contoh: 50000">
                                <small class="text-muted">Minimal Rp 1.000 jika memilih Event Berbayar.</small>
                                @error('registration_fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="prize_info">Informasi Hadiah (Opsional)</label>
                        <input type="text" name="prize_info" id="prize_info" class="form-control @error('prize_info') is-invalid @enderror"
                               value="{{ old('prize_info') }}" placeholder="Contoh: Total Hadiah Rp 5.000.000 + Sertifikat">
                        @error('prize_info') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi &amp; Peraturan Turnamen</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="thumbnail">Gambar / Banner Turnamen (Opsional)</label>
                        <input type="file" name="thumbnail" id="thumbnail" class="form-control-file @error('thumbnail') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</small>
                        @error('thumbnail') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-info">
                        <i class="mdi mdi-information-outline mr-1"></i>
                        Event khusus <strong>Mobile Legends: Bang Bang (5v5)</strong> dapat dipilih sebagai <strong>Gratis (Rp0)</strong> atau <strong>Berbayar</strong> via <strong>Payment Gateway Sandbox</strong>, dengan skema <strong>10 Wave &times; 10 Tim (BO1)</strong> &rarr; <strong>Jeda 1 Hari</strong> &rarr; <strong>Playoff 10 Juara Wave (Playoff BO3, Semifinal &amp; Juara 3 BO5, Grand Final BO7)</strong>.
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan Turnamen</button>
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var typeSelect = document.getElementById('event_type');
        var feeInput = document.getElementById('registration_fee');
        function syncFeeState() {
            if (!typeSelect || !feeInput) return;
            var isPaid = typeSelect.value === 'paid';
            feeInput.disabled = !isPaid;
            if (!isPaid) {
                feeInput.value = 0;
            } else if (parseInt(feeInput.value || '0', 10) < 1000) {
                feeInput.value = 50000;
            }
        }
        if (typeSelect) {
            typeSelect.addEventListener('change', syncFeeState);
            syncFeeState();
        }
    })();
</script>
@endsection
