@extends('landing.layouts.app')

@section('title', 'Profil Saya | Arena E-Sports')

@section('content')
    @php
        $shouldOpenSettings = $errors->any() || session('open_settings');
    @endphp

    @include('landing.participant._nav', [
        'pageHeading' => 'Profil & Riwayat Pemain',
        'breadcrumbLabel' => 'Profil',
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <!-- Kartu Data Diri & Pengaturan Gerigi -->
            <div class="bg-white border rounded-4 p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                    <div>
                        <h5 class="text-black fw-semibold mb-0">Data Diri Akun</h5>
                        <span class="fs-13 text-clr">Informasi akun peserta dan keanggotaan tim</span>
                    </div>
                    <button type="button"
                        id="profileGearToggle"
                        class="btn btn-sm {{ $shouldOpenSettings ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill px-3 d-inline-flex align-items-center gap-2"
                        aria-expanded="{{ $shouldOpenSettings ? 'true' : 'false' }}"
                        aria-controls="profileSettingsPanel"
                        title="Pengaturan Profil & Akun">
                        <i class="fa-solid fa-gear"></i>
                        <span>Pengaturan</span>
                    </button>
                </div>

                <!-- Ringkasan Data Diri (Tampil Default) -->
                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                                 class="rounded-circle border" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-gray-10 border theme-clr d-flex align-items-center justify-content-center fw-bold fs-18"
                                 style="width: 60px; height: 60px;">
                                {{ strtoupper(substr($user->nickname ?: $user->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    <div class="col">
                        <div class="row g-3">
                            <div class="col-sm-6 col-lg-3">
                                <span class="fs-12 text-clr d-block">Nama Lengkap</span>
                                <span class="fs-15 fw-semibold text-black">{{ $user->name }}</span>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <span class="fs-12 text-clr d-block">Nickname In-Game</span>
                                <span class="fs-15 fw-semibold text-black">{{ '@' . ($user->nickname ?? '-') }}</span>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <span class="fs-12 text-clr d-block">Email Akun</span>
                                <span class="fs-15 fw-semibold text-black">{{ $user->email }}</span>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <span class="fs-12 text-clr d-block">Peran Tim</span>
                                <span class="fs-15 fw-semibold text-black">
                                    @if ($isCaptain)
                                        Kapten &mdash; {{ $activeTeam->name }}
                                    @elseif ($activeTeam)
                                        Anggota &mdash; {{ $activeTeam->name }}
                                    @else
                                        Belum Tergabung Tim
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel Pengaturan Profil (Terbuka saat Icon Gerigi ditekan) -->
                <div id="profileSettingsPanel" class="mt-4 pt-4 border-top" style="display: {{ $shouldOpenSettings ? 'block' : 'none' }};">
                    <div class="row g-4">
                        <!-- Ubah Data Diri, Foto Profil & Password -->
                        <div class="col-lg-7">
                            <h6 class="fw-semibold text-black mb-3">Ubah Data Diri, Foto Profil &amp; Password</h6>
                            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="avatar" class="form-label fs-13 fw-semibold text-black">Foto Profil (Opsional)</label>
                                    <input type="file" name="avatar" id="avatar" class="form-control form-control-sm @error('avatar') is-invalid @enderror" accept="image/*">
                                    @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    @if ($user->avatar)
                                        <div class="form-check mt-1">
                                            <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="remove_avatar">
                                            <label class="form-check-label fs-12 text-clr" for="remove_avatar">Hapus foto profil saat ini</label>
                                        </div>
                                    @endif
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-sm-6">
                                        <label for="name" class="form-label fs-13 fw-semibold text-black">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}" required>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="nickname" class="form-label fs-13 fw-semibold text-black">Nickname <span class="text-danger">*</span></label>
                                        <input type="text" name="nickname" id="nickname" class="form-control @error('nickname') is-invalid @enderror"
                                               value="{{ old('nickname', $user->nickname) }}" required>
                                        @error('nickname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fs-13 fw-semibold text-black">Email Akun <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-sm-6">
                                        <label for="password" class="form-label fs-13 text-clr">Password Baru (Opsional)</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Kosongkan jika tidak ganti">
                                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="password_confirmation" class="form-label fs-13 text-clr">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                                    </div>
                                </div>

                                <button type="submit" class="theme-btn rounded-pill py-2 px-4 fs-14">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </div>

                        <!-- Ajukan Penghapusan Akun -->
                        <div class="col-lg-5">
                            <div class="border border-danger rounded-4 p-3 p-md-4 bg-gray-10 h-100">
                                <h6 class="fw-semibold text-danger mb-2">Ajukan Penghapusan Akun</h6>
                                <p class="fs-13 text-clr mb-3">
                                    Penghapusan akun bersifat permanen. Ketik kata <code class="fw-bold">delete</code> di bawah ini untuk mengonfirmasi penghapusan akun Anda.
                                </p>
                                <form action="{{ route('user.profile.destroy') }}" method="POST"
                                      onsubmit="return this.confirm_delete.value === 'delete';">
                                    @csrf
                                    @method('DELETE')

                                    <div class="mb-3">
                                        <label for="confirm_delete" class="form-label fs-13 fw-semibold text-black">
                                            Ketik ulang kata <code>delete</code> <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="confirm_delete" id="confirm_delete"
                                               class="form-control @error('confirm_delete') is-invalid @enderror"
                                               placeholder="delete" autocomplete="off" required>
                                        @error('confirm_delete') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4">
                                        Hapus Akun Permanen
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Mengikuti Event & Title Juara (Untuk User Biasa maupun Kapten) -->
            <div id="riwayat" class="bg-white border rounded-4 p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                    <div>
                        <h5 class="text-black fw-semibold mb-0">Riwayat Mengikuti Event &amp; Title Juara</h5>
                        <span class="fs-13 text-clr">
                            {{ $stats['approved_events'] }} Event Terverifikasi &bull; {{ $stats['total_titles'] }} Title Podium (Juara 1: {{ $stats['champion_count'] ?? 0 }}, Juara 2: {{ $stats['runner_up_count'] ?? 0 }}, Juara 3: {{ $stats['third_place_count'] ?? 0 }})
                        </span>
                    </div>

                    <div class="d-flex flex-wrap gap-1">
                        @php
                            $filterTabs = [
                                '' => 'Semua',
                                'podium' => 'Title Juara',
                                'approved' => 'Disetujui',
                                'completed' => 'Selesai',
                            ];
                        @endphp
                        @foreach ($filterTabs as $fKey => $fLabel)
                            <a href="{{ route('user.profile.edit', $fKey !== '' ? ['filter' => $fKey] : []) }}#riwayat"
                                class="btn btn-sm rounded-pill px-3 {{ (string) ($filter ?? '') === $fKey ? 'btn-dark' : 'btn-outline-secondary' }}">
                                {{ $fLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if ($histories->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Event</th>
                                    <th>Tim &amp; Peran</th>
                                    <th>Tanggal</th>
                                    <th>Status Daftar</th>
                                    <th>Title / Hasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($histories as $item)
                                    @php
                                        $regBadge = match ($item->registration_status) {
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'disqualified' => 'bg-dark',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('tournaments.show', $item->tournament_id) }}" class="fw-semibold text-black link-effect">
                                                {{ $item->tournament_name }}
                                            </a>
                                        </td>
                                        <td class="fs-13">
                                            <span class="fw-semibold text-black">{{ $item->team_name }}</span>
                                            <span class="text-clr">({{ $item->team_role }})</span>
                                        </td>
                                        <td class="fs-13 text-clr">
                                            {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $regBadge }} rounded-pill px-2 py-1 fs-11 text-uppercase">
                                                {{ $item->registration_status }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($item->is_podium)
                                                <span class="badge theme-bg text-white rounded-pill px-3 py-1 fs-12">
                                                    {{ $item->title }}
                                                </span>
                                            @elseif ($item->title)
                                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1 fs-12">
                                                    {{ $item->title }}
                                                </span>
                                            @else
                                                <span class="fs-13 text-clr">{{ ucfirst($item->tournament_status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-clr fs-14 mb-0 py-3 text-center">Belum ada riwayat event pada filter ini.</p>
                @endif
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    (function () {
        var btn = document.getElementById('profileGearToggle');
        var panel = document.getElementById('profileSettingsPanel');
        if (!btn || !panel) return;
        btn.addEventListener('click', function () {
            var isOpen = panel.style.display !== 'none';
            panel.style.display = isOpen ? 'none' : 'block';
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            btn.classList.toggle('btn-dark', !isOpen);
            btn.classList.toggle('btn-outline-dark', isOpen);
        });
    })();
</script>
@endsection
