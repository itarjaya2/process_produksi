@extends('layouts.main')

@section('main-content')
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
    @php
        $statusMeta = [
            'Waiting' => ['label' => 'Waiting', 'pill' => 'status-warningw', 'icon' => 'error', 'iconColor' => 'text-warning'],
            'Waiting List' => ['label' => 'Waiting List', 'pill' => 'status-warning', 'icon' => 'hourglass_top', 'iconColor' => 'text-primary'],
            'Approve' => ['label' => 'Approve', 'pill' => 'status-success', 'icon' =>  'check_circle', 'iconColor' => 'text-success'],
            'Revisi' => ['label' => 'Revision', 'pill' => 'status-info', 'icon' => 'edit', 'iconColor' => 'text-dark'],
            'Declined' => ['label' => 'Decline', 'pill' => 'status-danger', 'icon' => 'cancel', 'iconColor' => 'text-danger'],
        ];

        $fmtDate = function ($value) {
            if (!$value) {
                return '—';
            }
            try {
                $date = \Carbon\Carbon::parse($value);
            } catch (\Throwable $exception) {
                return '—';
            }

            return $date->locale('id')->translatedFormat('d M y');
        };
        $isSunday = function ($value) {
            if (!$value) {
                return false;
            }
            try {
                return \Carbon\Carbon::parse($value)->isSunday();
            } catch (\Throwable $exception) {
                return false;
            }
        };
        $fmtTime = function ($value) {
            if (!$value) {
                return '—';
            }
            try {
                return \Carbon\Carbon::parse($value)->format('H:i');
            } catch (\Throwable $exception) {
                return '—';
            }
        };
        $toMinutes = function ($value) {
            if (!is_string($value) || !str_contains($value, ':')) {
                return 0;
            }
            $parts = explode(':', $value);

            return ((int) ($parts[0] ?? 0) * 60) + (int) ($parts[1] ?? 0);
        };
        $jsonList = function ($value) {
            $decoded = is_string($value) ? json_decode($value, true) : $value;

            return is_array($decoded) ? array_values($decoded) : [];
        };
        $deptColorIndex = function ($value) {
            $value = trim(mb_strtolower((string) $value));
            if ($value === '') {
                return 7;
            }

            return abs(crc32($value)) % 8;
        };

        // Tentukan jenis pengguna untuk mengatur tombol dan pilihan status.
        // Alur approval: Waiting (pengaju/dept -> kadept) -> Waiting List (kadept -> HRD) -> Approve (HRD).
        // Kadept yang membuat lembur langsung masuk Waiting List (melewati Waiting).
        $currentUser = auth()->user();
        $isHrd = $currentUser
                && (
                    strtoupper(trim((string) $currentUser->departement)) === 'HRGA'
                    || $currentUser->roles === 'manager'
                );
        $isKadept = $currentUser && $currentUser->roles === 'kadept' && !$isHrd;
        $isRequester = $currentUser && in_array($currentUser->roles, ['user', 'dept'], true);

        // Pilihan status saat badge diklik: Kadept meneruskan, HRD memberi keputusan akhir.
        $allowedStatusOptions = [];
        if ($isKadept) {
            $allowedStatusOptions = ['Waiting List', 'Revisi', 'Declined'];
        } elseif ($isHrd) {
            $allowedStatusOptions = ['Approve', 'Revisi', 'Declined'];
        }

        // Kadept melihat Waiting dan Waiting List; HRD tidak melihat Waiting.
        $statusFilterOptions = $statusMeta;
        if ($isHrd) {
            unset($statusFilterOptions['Waiting']);
        }

        $statusActionLabels = [
            'Waiting List' => 'Approve',
            'Approve' => 'Approve',
            'Revisi' => 'Revision',
            'Declined' => 'Decline',
        ];
    @endphp

    @php
        $source = $lemburs ?? collect();
        $groups = [];
        foreach ($source as $header) {
            $names = $jsonList($header->namakaryawan ?? []);
            $detailIds = $jsonList($header->detail_ids ?? []);
            $statuses = $jsonList($header->statuses ?? []);
            $npks = $jsonList($header->npk ?? []);
            $departementsRow = $jsonList($header->departement ?? []);
            $positions = $jsonList($header->jabatan ?? []);
            $starts = $jsonList($header->mulai ?? []);
            $breaks = $jsonList($header->istirahat ?? []);
            $ends = $jsonList($header->berakhir ?? []);
            $totals = $jsonList($header->totaljam ?? []);
            $kategoris = $jsonList($header->kategori ?? []);
            $results = $jsonList($header->hasillembur ?? []);
            $units = $jsonList($header->unit ?? []);
            $jobs = $jsonList($header->pekerjaan ?? []);
            $notes = $jsonList($header->keteranganpekerjaan ?? []);

            $employees = [];
            foreach ($names as $index => $name) {
                $employees[] = [
                    'id' => $detailIds[$index] ?? null,
                    'name' => $name ?: '—',
                    'status' => $statuses[$index] ?? ($header->status ?: 'Waiting'),
                    'npk' => $npks[$index] ?? '',
                    'departement' => $departementsRow[$index] ?? '',
                    'position' => $positions[$index] ?? '',
                    'mulai' => $fmtTime($starts[$index] ?? null),
                    'break' => (int) ($breaks[$index] ?? 0),
                    'berakhir' => $fmtTime($ends[$index] ?? null),
                    'total' => $totals[$index] ?? '',
                    'kategori' => $kategoris[$index] ?? '',
                    'hasil' => $results[$index] ?? '',
                    'unit' => $units[$index] ?? '',
                    'pekerjaan' => $jobs[$index] ?? '',
                    'keterangan' => $notes[$index] ?? '',
                ];
            }

            $groups[] = [
                'id' => $header->id,
                'tanggal' => $header->tgllembur,
                'is_hari_besar' => (bool) $header->is_hari_besar,
                'status' => $header->status ?: 'Waiting',
                'edit_status' => $header->edit_status ?: 'Waiting',
                'note' => $header->note,
                'pemberi_perintah' => $header->pemberiperintah ?: '',
                'created_by' => $header->creator?->name ?: '',
                'employees' => $employees,
                'count' => count($employees),
            ];
        }

        $stats = $stats ?? [
            'pengajuan' => method_exists($source, 'total') ? $source->total() : count($groups),
            'karyawan' => array_sum(array_map(fn ($group) => $group['count'], $groups)),
            'waiting' => 0,
            'approve' => 0,
            'revisi' => 0,
            'declined' => 0,
        ];

        $departements = collect($karyawans ?? [])
            ->pluck('departement')
            ->filter()
            ->map(fn ($value) => trim((string) $value))
            ->unique()
            ->sort()
            ->values();
        if (request()->filled('departement') && !$departements->contains(request('departement'))) {
            $departements->push(request('departement'));
        }

        $oldNames = old('namakaryawan', ['']);
        $oldNames = is_array($oldNames) && $oldNames !== [] ? array_values($oldNames) : [''];
        $oldRows = max(1, count($oldNames));
        $oldOf = function (string $field, int $index) {
            $value = old($field, []);

            return is_array($value) ? ($value[$index] ?? '') : '';
        };
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Lembur Non Staff</h4>
                <small class="text-muted">HRD &nbsp;/&nbsp; Lembur Non Staff</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('lembur-activity-logs.index', ['module' => 'nonstaff']) }}"
                    class="btn btn-label-secondary" title="Lihat riwayat aktivitas">
                    <i class="bx bx-history me-1" aria-hidden="true"></i>Activity Log
                </a>
                @if (auth()->user() && (strtoupper(trim((string) auth()->user()->departement)) === 'HRGA' || auth()->user()->roles === 'kadept'))
                    <a href="{{ route('newlembur.export', request()->query()) }}"
                        class="btn btn-success" title="Export ke Excel">
                        <i class="bx bx-download me-1" aria-hidden="true"></i>Export
                    </a>
                @endif
                <a href="{{ route('newlembur.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Lembur
                </a>
            </div>
        </div>

        @php
            $statCards = [
                ['icon' => 'bx-file', 'tone' => 'is-violet', 'label' => 'Total Group', 'value' => $stats['pengajuan']],
                ['icon' => 'bx-group', 'tone' => 'is-sky', 'label' => 'Total Lembur', 'value' => $stats['karyawan']],
                ['icon' => 'bx-time-five', 'tone' => 'is-amber', 'label' => 'Waiting', 'value' => $stats['waiting']],
                ['icon' => 'bx-check-circle', 'tone' => 'is-green', 'label' => 'Approve', 'value' => $stats['approve']],
                ['icon' => 'bx-x-circle', 'tone' => 'is-red', 'label' => 'Decline & Revision', 'value' => $stats['declined'] + ($stats['revisi'] ?? 0)],
            ];
        @endphp
        <div class="row g-3 mb-4">
            @foreach ($statCards as $stat)
                <div class="col-6 col-md-4 col-xl">
                    <div class="card lembur-summary-card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded lembur-summary-icon {{ $stat['tone'] }}">
                                    <i class="bx {{ $stat['icon'] }}" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div>
                                <div class="lembur-summary-value">{{ number_format($stat['value'], 0, ',', '.') }}</div>
                                <div class="small text-muted">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if (session('success'))
            <div class="alert lembur-flash-success d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert lembur-flash-error d-flex align-items-center gap-2" role="alert">
                <i class="bx bx-error-circle" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any() && old('_form') !== 'create')
            <div class="alert lembur-flash-error" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bx bx-error-circle" aria-hidden="true"></i>
                    <strong>Periksa kembali data</strong>
                </div>
                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header py-3 border-bottom">
                <form action="{{ route('newlembur.index') }}" method="GET" id="lemburFilterForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="filter-label">Cari</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="Nama karyawan, NPK, atau departemen...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Status</label>
                            <select name="status" class="form-select form-select-sm" data-auto-submit>
                                <option value="">Semua status</option>
                                @foreach ($statusFilterOptions as $value => $meta)
                                    <option value="{{ $value }}" @selected(request('status') === $value)>
                                        {{ $meta['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Departemen</label>
                            @if ($isHrd)
                                <select name="departement" class="form-select form-select-sm" data-auto-submit>
                                    <option value="">Semua departemen</option>
                                    @foreach ($departements as $departement)
                                        <option value="{{ $departement }}" @selected(request('departement') === $departement)>
                                            {{ $departement }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <select class="form-select form-select-sm" disabled aria-label="Departemen terkunci">
                                    <option>{{ $currentUser->departement ?: 'Departemen belum diatur' }}</option>
                                </select>
                                <input type="hidden" name="departement" value="{{ $currentUser->departement ?? '' }}">
                            @endif
                        </div>
                        <div class="col-md-1">
                            <label class="filter-label">Dari</label>
                            <input type="date" name="tgl_mulai" class="form-control form-control-sm" value="{{ request('tgl_mulai') }}" data-auto-submit>
                        </div>
                        <div class="col-md-1">
                            <label class="filter-label">Sampai</label>
                            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="{{ request('tgl_akhir') }}" data-auto-submit>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('newlembur.index') }}" class="btn btn-outline-secondary btn-sm px-3 w-100">
                                <i class="bx bx-reset me-1" aria-hidden="true"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div id="lemburLoadingIndicator" class="d-none px-4 py-2 small text-muted">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memuat data...
                </div>
                <div id="lemburSearchStatus" class="px-4 pb-2 small"></div>
                {{-- Bulk approve: Kadept meneruskan Waiting, HRD menyetujui Waiting List. --}}
                @if ($isKadept || $isHrd)
                    <form id="bulkApproveForm" method="POST" action="{{ route('newlembur.bulk-approve') }}"
                        data-next-status="{{ $isKadept ? 'Waiting List' : 'Approve' }}">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3 border-bottom">
                            <div class="d-flex align-items-center gap-2 small text-muted">
                                <span>Pilih data yang akan diproses.</span>
                                <span id="bulkApproveCount" aria-live="polite">0 dipilih</span>
                            </div>
                            <button type="submit" id="bulkApproveButton" class="btn btn-primary btn-sm" disabled>
                                <i class="bx bx-check-double me-1" aria-hidden="true"></i>
                                {{ $isKadept ? 'Approve' : 'Bulk Approve' }}
                            </button>
                        </div>
                    </form>
                @endif
                <div class="table-responsive">
                    <table class="table align-middle mb-0 lembur-table {{ $isKadept || $isHrd ? 'lembur-table-bulk' : '' }}">
                    <colgroup>
                        @if ($isKadept || $isHrd)
                            <col style="width: 42px">
                        @endif
                        <col style="width: 120px">
                        <col style="width: 85px">
                        <col style="width: 185px">
                        <col style="width: 90px">
                        <col style="width: 90px">
                        <col style="width: 95px">
                        <col style="width: 110px">
                        <col style="width: 75px">
                        <col style="width: 85px">
                        <col style="width: 75px">
                        <col style="width: 85px">
                        <col style="width: 125px">
                        <col style="width: 120px">
                        <col style="width: 60px">
                        <col style="width: 125px">
                        <col style="width: 125px">
                        <col style="width: 125px">
                        <col style="width: 88px">
                    </colgroup>
                    <thead>
                        <tr>
                            @if ($isKadept || $isHrd)
                                <th scope="col" class="bulk-select-col text-center">
                                    <input type="checkbox" class="form-check-input" id="bulkApproveSelectAll"
                                        aria-label="Pilih semua pengajuan yang bisa diproses di halaman ini">
                                </th>
                            @endif
                            <th scope="col" class="sticky-col sticky-col-status">Status</th>
                            <th scope="col" class="sticky-col sticky-col-date">Tanggal</th>
                            <th scope="col" class="sticky-col sticky-col-name">Karyawan</th>
                            <th scope="col">ID Group</th>
                            <th scope="col">NPK</th>
                            <th scope="col">Posisi</th>
                            <th scope="col">Dept</th>
                            <th scope="col" class="text-center">Mulai</th>
                            <th scope="col" class="text-center">Istirahat</th>
                            <th scope="col" class="text-center">Berakhir</th>
                            <th scope="col" class="text-center">Total Jam</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Hasil</th>
                            <th scope="col" class="text-center">Unit</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Pemberi Perintah</th>
                            <th scope="col">Created</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="lemburTableBody">
                        @forelse ($groups as $group)
                            @php
                                $employees = $group['employees'] ?: [[
                                    'id' => null, 'name' => '—', 'status' => 'Waiting', 'npk' => '', 'departement' => '', 'position' => '', 'mulai' => '—',
                                    'break' => 0, 'berakhir' => '—', 'total' => '',
                                    'kategori' => '', 'hasil' => '', 'unit' => '', 'pekerjaan' => '', 'keterangan' => '',
                                ]];
                            @endphp                            @foreach ($employees as $employee)
                                @php
                                    $employeeStatus = $employee['status'] ?: 'Waiting';
                                    $meta = $statusMeta[$employeeStatus] ?? $statusMeta['Waiting'];
                                    // Badge hanya bisa mengubah status pada tahap tugas pengguna saat ini.
                                    $canChangeStatus = ($isKadept && $employeeStatus === 'Waiting')
                                        || ($isHrd && $employeeStatus === 'Waiting List');
                                    // Kadept mengedit Waiting/Waiting List milik departemennya.
                                    $isKadeptDepartment = $isKadept
                                        && strcasecmp(
                                            trim((string) $employee['departement']),
                                            trim((string) $currentUser->departement)
                                        ) === 0;
                                    $canEdit = $isHrd
                                        || ($isKadeptDepartment && in_array($employeeStatus, ['Waiting', 'Waiting List'], true))
                                        || ($isRequester && in_array($group['edit_status'], ['Waiting', 'Revisi'], true));
                                    $hasActions = !empty($employee['id']) && $canEdit;
                                @endphp
                                <tr
                                    @if ($canChangeStatus)
                                        class="status-row-trigger" tabindex="0"
                                        aria-label="Klik baris untuk mengubah status {{ $employee['name'] }}"
                                        title="Klik baris untuk mengubah status"
                                        data-url="{{ !empty($employee['id']) ? route('newlembur.status', $employee['id']) : '#' }}"
                                        data-status="{{ $allowedStatusOptions[0] }}"
                                        data-label="{{ $employee['name'] }}"
                                        data-code="#{{ str_pad($group['id'], 3, '0', STR_PAD_LEFT) }} · {{ $fmtDate($group['tanggal']) }}"
                                    @endif
                                >
                                    @if ($isKadept || $isHrd)
                                        <td class="bulk-select-col text-center">
                                            @if (!empty($employee['id']) && $canChangeStatus)
                                                <input type="checkbox" class="form-check-input bulk-approve-checkbox"
                                                    name="detail_ids[]" value="{{ $employee['id'] }}" form="bulkApproveForm"
                                                    aria-label="Pilih pengajuan {{ $employee['name'] }}">
                                            @endif
                                        </td>
                                    @endif
                                    <td class="sticky-col sticky-col-status">
                                        @if ($canChangeStatus)
                                            <button type="button"
                                                class="status-pill status-pill-button status-trigger {{ $meta['pill'] }}"
                                                {{-- id details --}}
                                                data-url="{{ !empty($employee['id']) ? route('newlembur.status', $employee['id']) : '#' }}"
                                                data-status="{{ $allowedStatusOptions[0] }}"
                                                data-label="{{ $employee['name'] }}"
                                                data-code="#{{ str_pad($group['id'], 3, '0', STR_PAD_LEFT) }} · {{ $fmtDate($group['tanggal']) }}"
                                                aria-label="Ubah status {{ $employee['name'] }} ({{ $meta['label'] }})"
                                                title="Klik untuk mengubah status">
                                                <span class="material-symbols-outlined {{ $meta['iconColor'] }}">
                                                {{ $meta['icon'] }} 
                                                </span>
                                                {{ $meta['label'] }}
                                                <i class="bx bx-chevron-down status-change-icon" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <span class="status-pill {{ $meta['pill'] }}">
                                            <span class="material-symbols-outlined {{ $meta['iconColor'] }}">
                                            {{ $meta['icon'] }}
                                            </span>
                                                {{ $meta['label'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap sticky-col sticky-col-date">
                                        {{ $fmtDate($group['tanggal']) }}
                                        @if ($isSunday($group['tanggal']))
                                            <span class="lembur-sunday" title="Hari Minggu">M</span>
                                        @endif
                                        @if ($group['is_hari_besar'])
                                            <span class="lembur-sunday" title="Hari Besar">B</span>
                                        @endif
                                    </td>
                                    <td class="lembur-name-cell sticky-col sticky-col-name">
                                        <div class="fw-semibold text-body text-truncate" title="{{ $employee['name'] }}">{{ $employee['name'] }}</div>
                                    </td>
                                    <td class="text-nowrap">{{ $group['id'] }}</td>
                                    <td class="text-nowrap">{{ $employee['npk'] ?: '—' }}</td>
                                    <td class="text-muted">{{ $employee['position'] ?: '—' }}</td>
                                    <td><span class="dept-pill dept-{{ $deptColorIndex($employee['departement']) }}">{{ $employee['departement'] ?: '—' }}</span></td>
                                    <td class="text-center">{{ $employee['mulai'] }}</td>
                                    <td class="text-center">{{ $employee['break'] > 0 ? $employee['break'].' menit' : '—' }}</td>
                                    <td class="text-center">{{ $employee['berakhir'] }}</td>
                                    <td class="text-center fw-semibold">
                                        {{ $employee['total'] ? number_format($toMinutes($employee['total']) / 60, 2, ',', '.') : '—' }}
                                    </td>
                                    <td class="text-nowrap">{{ $employee['kategori'] ?: '—' }}</td>
                                    <td class="text-muted">{{ $employee['hasil'] ?: '—' }}</td>
                                    <td class="text-center"><span class="">{{ $employee['unit'] ?: '—' }}</span></td>
                                    <td class="text-muted">
                                        <div class="text-truncate" title="{{ $employee['keterangan'] }}">
                                            {{ $employee['keterangan'] ? \Illuminate\Support\Str::limit($employee['keterangan'], 80) : '—' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" title="{{ $group['pemberi_perintah'] ?: '—' }}">
                                            {{ $group['pemberi_perintah'] ?: '—' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" title="{{ $group['created_by'] ?: '—' }}">
                                            {{ $group['created_by'] ?: '—' }}
                                        </div>
                                    </td>
                                    <td class="text-center lembur-actions-cell">
                                        @if ($hasActions)
                                            <div class="d-inline-flex align-items-center gap-1">
                                                @if ($canEdit)
                                                    <a href="{{ route('newlembur.edit', $group['id']) }}"
                                                        class="btn btn-sm btn-icon btn-label-primary table-action"
                                                        aria-label="Edit pengajuan #{{ $group['id'] }}"
                                                        title="Edit pengajuan">
                                                        <i class="bx bx-edit" aria-hidden="true"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="{{ $isKadept || $isHrd ? 19 : 18 }}" class="text-center py-5">
                                    <div class="text-muted mb-3"><i class="bx bx-calendar-x fs-3" aria-hidden="true"></i></div>
                                    <h5>Belum ada pengajuan lembur</h5>
                                    <p class="text-muted">Data lembur yang Anda simpan akan muncul di sini. Mulai dengan menambah pengajuan baru.</p>
                                    <a href="{{ route('newlembur.create') }}" class="btn btn-primary">
                                        <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Lembur
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>

                <div class="px-4 py-3 border-top" id="lemburPagination">
                    @if (method_exists($lemburs, 'links'))
                        {{ $lemburs->links('pagination::bootstrap-5') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="statusForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom px-4 py-3">
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="statusModalTitle">Ubah status pengajuan</h5>
                            <p class="mb-0 text-muted small" id="statusModalCode">—</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="statusNewStatus" class="form-label">Status baru</label>
                            <select id="statusNewStatus" name="newStatus" class="form-select" required>
                                @foreach ($statusMeta as $value => $meta)
                                    @if (in_array($value, $allowedStatusOptions, true))
                                        <option value="{{ $value }}">{{ $statusActionLabels[$value] ?? $meta['label'] }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="statusNote" class="form-label">Catatan (opsional)</label>
                            <textarea id="statusNote" name="note" rows="3" class="form-control"
                                placeholder="Contoh: Jam lembur perlu disesuaikan dengan absensi"></textarea>
                            <div class="form-text">Catatan tampil sebagai ikon pesan di kolom status.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-check me-1" aria-hidden="true"></i>Simpan Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if (session('access_denied_message'))
        <div class="modal fade" id="accessDeniedModal" tabindex="-1" aria-labelledby="accessDeniedModalTitle"
            aria-describedby="accessDeniedModalMessage" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom px-4 py-3">
                        <h5 class="modal-title fw-bold mb-0" id="accessDeniedModalTitle">
                            <i class="bx bx-lock-alt text-danger me-1" aria-hidden="true"></i>Akses ditolak
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body" id="accessDeniedModalMessage">
                        {{ session('access_denied_message') }}
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .filter-label { font-size: 10px; font-weight: 700; letter-spacing: .7px; text-transform: uppercase; color: #a1acb8; margin-bottom: 5px; display: block; }
        .lembur-summary-card { border: 1px solid #e8e9ed; box-shadow: 0 2px 8px rgba(50, 50, 93, .04); }
        .lembur-summary-icon { width: 42px; height: 42px; font-size: 21px; }
        .lembur-summary-icon.is-violet { background: #f1f1ff; color: #696cff; }
        .lembur-summary-icon.is-sky { background: #e8f6fe; color: #0ea5e9; }
        .lembur-summary-icon.is-amber { background: #fff5eb; color: #a85d16; }
        .lembur-summary-icon.is-green { background: #edf7ef; color: #347a45; }
        .lembur-summary-icon.is-red { background: #fdecef; color: #c2414e; }
        .lembur-summary-value { color: #434455; font-size: 22px; font-weight: 600; line-height: 1.2; }

         .status-warningw {background: #fff0e9c2;  color: #edc202; }
        .status-pill { display: inline-flex; align-items: center; gap: 5px; border-radius: 5px; padding: 4px 9px; font-size: 12px; font-weight: 600; line-height: 1.2; white-space: nowrap; }
        .status-pill-button { border: 0; font-family: inherit; gap: 4px; padding: 4px 6px; cursor: pointer; }
        .status-pill-button:hover { filter: brightness(.97); }
        .status-pill-button:focus-visible { outline: 2px solid #696cff; outline-offset: 2px; }
        .status-change-icon { font-size: 12px; }
        .status-dot { width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; display: inline-block; }
         .status-warning { background:#696cff0e;  color: #595bd4; }
        
        .status-warning .status-dot { background: #c47a32; }
        .status-success { background: #edf7ef; color: #347a45; }
        .status-success .status-dot { background: #4f8a5b; }
        .status-info { background: #f1f1ff; color: #141414; }
        .status-info .status-dot { background: #696cff; }
        .status-danger { background: #fdecef; color: #d1211b; }
        .status-danger .status-dot { background: #d1211b; }
        .status-pill .material-symbols-outlined {font-size: 13px;}

        .dept-pill { display: inline-block; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; line-height: 1.3; white-space: nowrap; }
        .dept-0 { background: #eef0ff; color: #5d5fef; }
        .dept-1 { background: #e8f6fe; color: #0e8bcc; }
        .dept-2 { background: #e7f8ef; color: #1a7f4e; }
        .dept-3 { background: #fff5e5; color: #b45309; }
        .dept-4 { background: #fdecef; color: #c2414e; }
        .dept-5 { background: #f5f2ff; color: #6555a5; }
        .dept-6 { background: #e0f7f7; color: #0d7c7c; }
        .dept-7 { background: #f1f2f4; color: #596273; }

        .lembur-sunday { display: inline-block; margin-left: 4px; color: #c2414e; font-size: 10px; font-weight: 700; vertical-align: middle; }

        .lembur-table { table-layout: fixed; width: 100%; }
        .lembur-table > thead > tr > th { font-size: 11px; font-weight: 700; letter-spacing: .65px; text-transform: uppercase; color: #a1acb8; white-space: nowrap; padding: 7px 6px; border-bottom: 1px solid #e9eaee; background-color: #f8f8fb; vertical-align: middle; }
        .lembur-table > thead > tr > th, .lembur-table > tbody > tr > td { overflow: hidden; }
        .lembur-table > tbody > tr > .lembur-name-cell { overflow: visible; }
        .lembur-table .sticky-col { position: sticky; }
        .lembur-table .bulk-select-col { position: sticky; left: 0; width: 42px; min-width: 42px; background-color: #fff; z-index: 2; }
        .lembur-table > thead > tr > .bulk-select-col { background-color: #f8f8fb; z-index: 3; }
        .lembur-table-bulk .sticky-col-status { left: 42px; }
        .lembur-table-bulk .sticky-col-date { left: 162px; }
        .lembur-table-bulk .sticky-col-name { left: 247px; }
        .lembur-table .sticky-col-status { left: 0; min-width: 120px; background-color: #fff; z-index: 2; }
        .lembur-table .sticky-col-date { left: 120px; min-width: 85px; background-color: #fff; z-index: 2; }
        .lembur-table .sticky-col-name { left: 205px; min-width: 185px; background-color: #fff; z-index: 2; box-shadow: 2px 0 4px rgba(67, 68, 85, .08); }
        .lembur-table > thead > tr > .sticky-col { background-color: #f8f8fb; z-index: 3; }
        .lembur-table > tbody > tr > td { font-size: 13px; padding: 6px; vertical-align: middle; border-bottom: 1px solid #f2f3f5; color: #5d5f6e; }
        .table > tbody > tr:last-child > td { border-bottom: none; }
        .table > tbody > tr:hover { background-color: #f8f8fc; }
        .lembur-table > tbody > tr:hover > .sticky-col { background-color: #f8f8fc; }
        .lembur-table > tbody > tr.status-row-trigger { cursor: pointer; }
        .lembur-table > tbody > tr.status-row-trigger:focus-visible { outline: 2px solid #696cff; outline-offset: -2px; }
        .table-action { display: inline-flex; width: 30px; height: 30px; align-items: center; justify-content: center; padding: 0; }

        .lembur-flash-success { border: 1px solid #d8eadb; background: #f3f9f4; color: #347a45; }
        .lembur-flash-error { border: 1px solid #f1d5d7; background: #fff7f7; color: #a9444d; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bootstrapApi = window.bootstrap;
            const $ = (selector, root = document) => root.querySelector(selector);
            const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

            const accessDeniedModal = document.getElementById('accessDeniedModal');
            if (bootstrapApi && accessDeniedModal) {
                bootstrapApi.Modal.getOrCreateInstance(accessDeniedModal).show();
            }

            if (bootstrapApi && bootstrapApi.Tooltip) {
                const initTooltips = (scope) => {
                    const root = scope || document;
                    root.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((element) => new bootstrapApi.Tooltip(element));
                };
                window.initLemburTable = initTooltips;
                initTooltips();
            }

            // Perbarui pilihan bulk approve saat checkbox baris atau pilih semua berubah.
            const bulkForm = document.getElementById('bulkApproveForm');
            const bulkButton = document.getElementById('bulkApproveButton');
            const bulkCount = document.getElementById('bulkApproveCount');
            const selectAll = document.getElementById('bulkApproveSelectAll');
            function updateBulkSelection() {
                const checkboxes = $$('.bulk-approve-checkbox');
                const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;

                if (bulkButton) { bulkButton.disabled = selectedCount === 0; }
                if (bulkCount) { bulkCount.textContent = selectedCount + ' dipilih'; }
                if (selectAll) {
                    selectAll.disabled = checkboxes.length === 0;
                    selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
                    selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
                }
            }
            window.updateLemburBulkSelection = updateBulkSelection;
            document.addEventListener('change', (event) => {
                if (event.target.matches('.bulk-approve-checkbox')) {
                    updateBulkSelection();
                } else if (event.target.matches('#bulkApproveSelectAll')) {
                    $$('.bulk-approve-checkbox').forEach((checkbox) => { checkbox.checked = event.target.checked; });
                    updateBulkSelection();
                }
            });
            if (bulkForm) {
                bulkForm.addEventListener('submit', (event) => {
                    const selectedCount = $$('.bulk-approve-checkbox').filter((checkbox) => checkbox.checked).length;
                    const nextStatus = bulkForm.dataset.nextStatus || 'status berikutnya';
                    if (!window.confirm('Proses ' + selectedCount + ' pengajuan menjadi ' + nextStatus + '?')) {
                        event.preventDefault();
                    }
                });
            }
            updateBulkSelection();

            const filterForm = $('#lemburFilterForm');
            if (filterForm) {
                $$('[data-auto-submit]', filterForm).forEach((field) =>
                    field.addEventListener('change', () => filterForm.submit()));
            }

            function openStatusModal(trigger) {
                const modalElement = document.getElementById('statusModal');
                if (!modalElement) { return; }

                const statusForm = document.getElementById('statusForm');
                const statusSelect = document.getElementById('statusNewStatus');
                const codeLabel = document.getElementById('statusModalCode');
                const titleLabel = document.getElementById('statusModalTitle');

                if (statusForm) { statusForm.action = trigger.dataset.url || ''; }
                if (statusSelect && trigger.dataset.status) { statusSelect.value = trigger.dataset.status; }
                if (codeLabel) { codeLabel.textContent = trigger.dataset.code || ''; }
                if (titleLabel) {
                    titleLabel.textContent = 'Ubah status: ' + (trigger.dataset.label || 'Pengajuan');
                }

                if (bootstrapApi) {
                    bootstrapApi.Modal.getOrCreateInstance(modalElement).show();
                }
            }

            document.addEventListener('click', (event) => {
                const statusTrigger = event.target.closest('.status-trigger');
                if (statusTrigger) {
                    openStatusModal(statusTrigger);
                    return;
                }

                // Klik area kosong pada baris juga membuka modal status, kecuali pada tombol/form.
                const statusRow = event.target.closest('.status-row-trigger');
                if (statusRow && !event.target.closest('a, button, input, select, textarea, label')) {
                    openStatusModal(statusRow);
                    return;
                }

            });
            document.addEventListener('keydown', (event) => {
                if (event.target.matches('.status-row-trigger') && ['Enter', ' '].includes(event.key)) {
                    event.preventDefault();
                    openStatusModal(event.target);
                }
            });
        });
    </script>

    <script>
        $(function () {
            let searchTimer;
            let activeRequest;

            function loadLembur(url) {
                if (activeRequest) {
                    activeRequest.abort();
                }

                $('#lemburLoadingIndicator').removeClass('d-none');
                activeRequest = $.get(url).done(function (html) {
                    const $response = $('<div>').append($.parseHTML(html));
                    $('#lemburTableBody').html($response.find('#lemburTableBody').html());
                    $('#lemburPagination').html($response.find('#lemburPagination').html());
                    $('#lemburLoadingIndicator').addClass('d-none');

                    if (typeof window.initLemburTable === 'function') {
                        window.initLemburTable(document.getElementById('lemburTableBody'));
                    }
                    if (typeof window.updateLemburBulkSelection === 'function') {
                        window.updateLemburBulkSelection();
                    }

                    window.history.replaceState({}, '', url);
                }).fail(function (xhr, status) {
                    if (status !== 'abort') {
                        $('#lemburLoadingIndicator').addClass('d-none');
                        $('#lemburSearchStatus').addClass('text-danger');
                        $('#lemburSearchStatus').text('Pencarian gagal. Silakan coba lagi.');
                    }
                });
            }

            $('#lemburFilterForm').on('submit', function (event) {
                event.preventDefault();
                clearTimeout(searchTimer);
                loadLembur(this.action + '?' + $(this).serialize());
            });

            $('#lemburFilterForm [name="search"]').on('input', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () {
                    const $form = $('#lemburFilterForm');
                    loadLembur($form.attr('action') + '?' + $form.serialize());
                }, 300);
            });

            $('#lemburPagination').on('click', 'a', function (event) {
                event.preventDefault();
                loadLembur(this.href);
            });
        });
    </script>
@endsection
