@php
    $maxMembers = (int) ($team->game->team_size ?? 5);
    $acceptedMembersList = $team->members->where('status', 'accepted');
    $acceptedCount = $acceptedMembersList->count();
    $eligibleTransferMembers = $acceptedMembersList
        ->filter(fn ($m) => (int) $m->user_id !== (int) $team->captain_id);
    $shouldOpenTeamSettings = $errors->hasAny(['name', 'logo', 'new_captain_id']) || session('open_team_settings');
@endphp

@if ($isLocked)
    <div class="alert alert-warning rounded-3 mb-4 fs-14">
        <i class="fa-solid fa-lock me-1"></i>
        <strong>Roster Terkunci:</strong> Tim sedang berstatus Approved pada turnamen Ongoing. Perubahan anggota, nama, logo, dan jabatan kapten dikunci sementara.
    </div>
@endif

<div class="row g-4">
    <!-- Kolom Kiri: Identitas Tim, Gerigi Pengaturan (Kapten), Anggota & Riwayat Title -->
    <div class="col-lg-7">
        <div class="bg-white border rounded-4 p-4 mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    @if ($team->logo)
                        <img src="{{ asset('storage/' . $team->logo) }}" alt="{{ $team->name }}"
                             class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
                    @else
                        <div class="rounded-3 bg-gray-10 border theme-clr d-flex align-items-center justify-content-center fw-bold fs-20"
                             style="width: 64px; height: 64px;">
                            {{ strtoupper(substr($team->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="text-black fw-bold mb-1">{{ $team->name }}</h4>
                        <span class="fs-13 text-clr d-block">
                            Kapten Tim: <strong class="text-black">{{ $team->captain->name }}</strong> ({{ '@' . ($team->captain->nickname ?? '-') }})
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $acceptedCount === $maxMembers ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-2 fs-12">
                        Roster {{ $acceptedCount }}/{{ $maxMembers }}
                    </span>
                    @if ($isCaptain && !$isLocked)
                        <button type="button"
                            id="teamGearToggle"
                            class="btn btn-sm {{ $shouldOpenTeamSettings ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill px-3 d-inline-flex align-items-center gap-2"
                            aria-expanded="{{ $shouldOpenTeamSettings ? 'true' : 'false' }}"
                            aria-controls="teamSettingsPanel"
                            title="Pengaturan Tim (Nama, Logo, Serahkan Kapten, Bubarkan)">
                            <i class="fa-solid fa-gear"></i>
                            <span>Pengaturan</span>
                        </button>
                    @endif
                </div>
            </div>

            @if ($isCaptain && !$isLocked)
                <!-- Panel Pengaturan Tim (Terbuka saat Icon Gerigi ditekan: Ubah Nama, Logo, Transfer Kapten, Bubarkan Tim) -->
                <div id="teamSettingsPanel" class="mb-4 pb-4 border-bottom" style="display: {{ $shouldOpenTeamSettings ? 'block' : 'none' }};">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-gray-10 border rounded-3 p-3 h-100">
                                <h6 class="text-black fw-semibold mb-3">Ubah Nama &amp; Logo Tim</h6>
                                <form action="{{ route('user.teams.update', $team) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-2">
                                        <label for="team_name_input" class="form-label fs-13 fw-semibold text-black">Nama Tim <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="team_name_input" class="form-control form-control-sm @error('name') is-invalid @enderror"
                                               value="{{ old('name', $team->name) }}" placeholder="Masukkan nama tim baru" required>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="team_logo_input" class="form-label fs-13 fw-semibold text-black">Logo Tim</label>
                                        <input type="file" name="logo" id="team_logo_input" class="form-control form-control-sm @error('logo') is-invalid @enderror" accept="image/*">
                                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        @if ($team->logo)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo">
                                                <label class="form-check-label fs-12 text-clr" for="remove_logo">Hapus logo tim saat ini</label>
                                            </div>
                                        @endif
                                    </div>

                                    <button type="submit" class="theme-btn rounded-pill py-2 px-3 fs-13 w-100 justify-content-center">
                                        Simpan Perubahan Tim
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="col-md-6 d-flex flex-column gap-3">
                            <div class="bg-gray-10 border rounded-3 p-3">
                                <h6 class="text-black fw-semibold mb-2">Serahkan Wewenang Kapten</h6>
                                @if ($eligibleTransferMembers->isNotEmpty())
                                    <form action="{{ route('user.teams.transfer-captain', $team) }}" method="POST"
                                          onsubmit="return confirm('Serahkan wewenang Kapten Tim {{ $team->name }} kepada anggota terpilih?')">
                                        @csrf
                                        @method('PATCH')
                                        <div class="mb-2">
                                            <select name="new_captain_id" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Anggota Aktif --</option>
                                                @foreach ($eligibleTransferMembers as $em)
                                                    <option value="{{ $em->user_id }}">
                                                        {{ $em->user->name }} ({{ '@' . ($em->user->nickname ?? '-') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-warning text-dark fw-semibold rounded-pill btn-sm w-100">
                                            Serahkan Wewenang Kapten
                                        </button>
                                    </form>
                                @else
                                    <span class="fs-12 text-clr">Belum ada anggota aktif lain untuk menerima jabatan kapten.</span>
                                @endif
                            </div>

                            <div class="bg-gray-10 border border-danger rounded-3 p-3">
                                <h6 class="text-danger fw-semibold mb-1">Bubarkan Tim</h6>
                                <p class="text-clr fs-12 mb-2">Menghapus seluruh data tim dan keanggotaannya.</p>
                                <form action="{{ route('user.teams.destroy', $team) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin membubarkan tim {{ $team->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">Bubarkan Tim</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <h6 class="text-black fw-semibold mb-3">Anggota Tim</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Pemain</th>
                            <th>Peran</th>
                            <th>Status</th>
                            @if ($isCaptain && !$isLocked)
                                <th class="text-end">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($team->members as $member)
                            @if (!$isCaptain && $member->status !== 'accepted')
                                @continue
                            @endif
                            <tr>
                                <td>
                                    <span class="fw-semibold text-black d-block">{{ $member->user->name }}</span>
                                    <span class="fs-12 text-clr">{{ '@' . ($member->user->nickname ?? '-') }}</span>
                                </td>
                                <td>
                                    @if ((int) $member->user_id === (int) $team->captain_id)
                                        <span class="badge theme-bg text-white rounded-pill px-2 py-1 fs-11">Kapten</span>
                                    @else
                                        <span class="badge bg-light text-dark border rounded-pill px-2 py-1 fs-11">Anggota</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $member->status === 'accepted' ? 'bg-success' : 'bg-warning text-dark' }} text-uppercase fs-11">
                                        {{ $member->status }}
                                    </span>
                                </td>
                                @if ($isCaptain && !$isLocked)
                                    <td class="text-end">
                                        @if ((int) $member->user_id !== (int) $team->captain_id)
                                            <form action="{{ route('user.teams.remove-member', [$team, $member]) }}" method="POST"
                                                  onsubmit="return confirm('Keluarkan/batalkan undangan pemain ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Keluarkan</button>
                                            </form>
                                        @else
                                            <span class="text-clr fs-12">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Undang Anggota (Kapten) & Riwayat Title Event yang Dimenangkan -->
    <div class="col-lg-5">
        @if ($isCaptain && !$isLocked)
            <div class="bg-white border rounded-4 p-4 mb-4">
                <h6 class="text-black fw-semibold mb-3 pb-2 border-bottom">Undang Anggota Baru</h6>
                <form action="{{ route('user.teams.invite', $team) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="identifier" class="form-label fs-13 fw-semibold text-black">Email atau Nickname <span class="text-danger">*</span></label>
                        <input type="text" name="identifier" id="identifier" class="form-control @error('identifier') is-invalid @enderror"
                               placeholder="Contoh: player_1_2 atau player1_2@esports.test" required>
                        @error('identifier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-dark rounded-pill btn-sm px-4 w-100">
                        Kirim Undangan
                    </button>
                </form>
            </div>
        @endif

        <div class="bg-white border rounded-4 p-4">
            <h5 class="text-black fw-semibold mb-3 pb-2 border-bottom">Riwayat Title Event yang Dimenangkan</h5>
            @if (isset($wonTitles) && $wonTitles->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach ($wonTitles as $wt)
                        <div class="bg-gray-10 rounded-3 p-3 border">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <a href="{{ route('tournaments.show', $wt->tournament_id) }}" class="fw-semibold text-black fs-14 link-effect">
                                    {{ $wt->tournament_name }}
                                </a>
                                <span class="badge theme-bg text-white rounded-pill px-2 py-1 fs-11">{{ $wt->short_title }}</span>
                            </div>
                            <span class="fs-13 text-black d-block">{{ $wt->title }}</span>
                            <span class="fs-12 text-clr">
                                Tim: {{ $wt->team_name }}
                                @if ($wt->match_score) &bull; Skor Akhir: {{ $wt->match_score }} @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-clr fs-14 mb-0 py-3">
                    Belum ada riwayat title kemenangan (Juara 1, 2, atau 3) pada event selesai.
                </p>
            @endif
        </div>
    </div>
</div>

@if ($isCaptain && !$isLocked)
<script>
    (function () {
        var btn = document.getElementById('teamGearToggle');
        var panel = document.getElementById('teamSettingsPanel');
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
@endif
