@extends('layouts.main')

@section('page-title', 'List Karyawan Non Staff')

@section('main-content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        .filter-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .55px;
            text-transform: uppercase;
            color: var(--bs-secondary-color);
            margin-bottom: 4px;
            display: block;
        }

        .employee-summary-card {
            border: 1px solid var(--bs-border-color);
            box-shadow: var(--bs-box-shadow-sm);
        }

        .employee-summary-icon {
            width: 36px;
            height: 36px;
            font-size: 18px;
        }

        .employee-summary-icon.avatar-initial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-initial.employee-summary-icon-total {
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
        }

        .avatar-initial.employee-summary-icon-active {
            background: var(--bs-success-bg-subtle);
            color: var(--bs-success-text-emphasis);
        }

        .avatar-initial.employee-summary-icon-inactive {
            background: var(--bs-secondary-bg-subtle);
            color: var(--bs-secondary-text-emphasis);
        }

        .avatar-initial.employee-summary-icon-onboarding {
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
        }

        .avatar-initial.employee-summary-icon-offboarding {
            background: var(--bs-warning-bg-subtle);
            color: var(--bs-warning-text-emphasis);
        }

        .employee-summary-value {
            color: var(--bs-body-color);
            font-size: 19px;
            font-weight: 600;
            line-height: 1.2;
        }

        .hrd-employee-list-page .employee-summary-card .card-body {
            gap: .5rem !important;
            padding: .65rem !important;
        }

        .hrd-employee-list-page .employee-summary-card .small {
            font-size: 11px;
        }

        .employee-list-page-header h4 {
            font-size: 20px;
            line-height: 1.3;
        }

        .employee-list-page-header p {
            font-size: 12px;
        }

        .hrd-employee-list-page .card-header .form-control,
        .hrd-employee-list-page .card-header .form-select {
            font-size: 12px;
        }

        .hrd-employee-list-page .card-header .btn {
            font-size: 11px;
        }

        .employee-list-error {
            border: 1px solid var(--bs-danger-border-subtle);
            background: var(--bs-danger-bg-subtle);
            color: var(--bs-danger-text-emphasis);
        }

        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
            border: 1px solid var(--bs-primary-border-subtle);
            border-radius: 20px;
            padding: 2px 9px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
        }

        .table>thead>tr>th {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--bs-secondary-color);
            white-space: nowrap;
            padding: 8px 10px;
            border-bottom: 1px solid var(--bs-border-color);
            background-color: var(--bs-body-bg);
            vertical-align: middle;
        }

        .table>tbody>tr>td {
            font-size: 11px;
            line-height: 1.35;
            padding: 8px 10px;
            vertical-align: middle;
            border-bottom: 1px solid var(--bs-border-color);
            color: var(--bs-body-color);
        }

        .table>tbody>tr>td:not([colspan]) {
            white-space: nowrap;
        }

        .hrd-employee-list-page .pagination .page-link {
            font-size: 11px;
        }

        .table>tbody>tr:last-child>td {
            border-bottom: none;
        }

        .table>tbody>tr:hover {
            background-color: var(--bs-body-bg);
        }

        .employee-row-clickable {
            cursor: pointer;
        }

        .badge-npk {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-npk {
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
            letter-spacing: .2px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border-radius: 5px;
            padding: 3px 7px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-onboarding {
            background: var(--bs-primary-bg-subtle);
            color: var(--bs-primary);
        }

        .status-offboarding {
            background: var(--bs-warning-bg-subtle);
            color: var(--bs-warning-text-emphasis);
        }

        .status-nonaktif {
            background: var(--bs-secondary-bg-subtle);
            color: var(--bs-secondary-text-emphasis);
        }

        .status-onboarding .status-dot,
        .status-offboarding .status-dot,
        .status-nonaktif .status-dot {
            background: currentColor;
        }

        .th-sort {
            color: var(--bs-secondary-color);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .th-sort:hover {
            color: var(--bs-primary);
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y hrd-employee-list-page">
        @if (isset($errors) && $errors->any())
            <div class="alert employee-list-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="employee-list-page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bx bx-id-card me-2 text-primary" aria-hidden="true"></i>Daftar Karyawan Non Staff
                </h4>
                <p class="text-muted mb-0">Kelola data karyawan non staff dan informasi kepegawaiannya.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('karyawan.export', request()->query()) }}" class="btn btn-outline-success">
                    <i class="bx bx-download me-1" aria-hidden="true"></i>Export
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:18px" aria-hidden="true">person_add</span>
                    Tambah Karyawan
                </button>
            </div>
        </div>

        @include('role.hrd.partials.employee-navigation', [
            'activeSection' => 'employees',
            'activeEmployeeType' => 'nonstaff',
        ])

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl">
                <div class="card employee-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded employee-summary-icon employee-summary-icon-total">
                                <i class="bx bx-group" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="employee-summary-value" id="employeeTotalCount">{{ $karyawans->total() }}</div>
                            <div class="small text-muted">Total Karyawan</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card employee-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3 employee-summary-active">
                        <div class="avatar">
                            <span class="avatar-initial rounded employee-summary-icon employee-summary-icon-active">
                                <i class="bx bx-check-circle" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="employee-summary-value">{{ $totalKaryawanAktif }}</div>
                            <div class="small text-muted">Karyawan Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card employee-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded employee-summary-icon employee-summary-icon-onboarding">
                                <i class="bx bx-user-plus" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="employee-summary-value">{{ $totalKaryawanOnboarding }}</div>
                            <div class="small text-muted">Onboarding</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card employee-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded employee-summary-icon employee-summary-icon-offboarding">
                                <i class="bx bx-user-minus" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="employee-summary-value">{{ $totalKaryawanOffboarding }}</div>
                            <div class="small text-muted">Offboarding</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card employee-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded employee-summary-icon employee-summary-icon-inactive">
                                <i class="bx bx-user-x" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="employee-summary-value">{{ $totalKaryawanNonaktif }}</div>
                            <div class="small text-muted">Non-Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (request('departement') || request('status') || request('search'))
            <div class="d-flex gap-2 flex-wrap mb-3">
                @if (request('search'))
                    <span class="filter-chip">
                        <span class="material-symbols-outlined" style="font-size:14px">search</span>
                        "{{ request('search') }}"
                    </span>
                @endif
                @if (request('departement'))
                    <span class="filter-chip">
                        <span class="material-symbols-outlined" style="font-size:14px">filter_alt</span>
                        {{ request('departement') }}
                    </span>
                @endif
                @if (request('status'))
                    <span class="filter-chip">
                        <span class="material-symbols-outlined" style="font-size:14px">toggle_on</span>
                        {{ match (request('status')) {
                            'AKTIF' => 'Aktif',
                            'ONBOARDING' => 'Onboarding',
                            'OFFBOARDING' => 'Offboarding',
                            default => 'Tidak Aktif',
                        } }}
                    </span>
                @endif
            </div>
        @endif

        <div class="card">
            <div class="card-header py-3 border-bottom">
                <form action="{{ route('karyawan.index') }}" method="GET" id="employeeFilterForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="filter-label">Cari Karyawan</label>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                                placeholder="Nama / NPK / Jabatan / Bagian...">
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Departement</label>
                            <select name="departement" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Departement</option>
                                @foreach ($departements as $dept)
                                    <option value="{{ $dept }}"
                                        {{ request('departement') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Status</label>
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="AKTIF" {{ request('status') === 'AKTIF' ? 'selected' : '' }}>Aktif</option>
                                <option value="ONBOARDING" {{ request('status') === 'ONBOARDING' ? 'selected' : '' }}>Onboarding</option>
                                <option value="OFFBOARDING" {{ request('status') === 'OFFBOARDING' ? 'selected' : '' }}>Offboarding</option>
                                <option value="TIDAK AKTIF"
                                    {{ in_array(request('status'), ['TIDAK AKTIF', 'TIDAKAKTIF'], true) ? 'selected' : '' }}>
                                    Tidak Aktif</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Sisa Kontrak</label>
                            <select name="contract_filter" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                <option value="ending_soon" @selected(request('contract_filter') === 'ending_soon')>
                                    Kurang dari 30 hari
                                </option>
                                <option value="expired" @selected(request('contract_filter') === 'expired')>
                                    Kontrak Berakhir
                                </option>
                                <option value="remaining_asc" @selected(request('contract_filter') === 'remaining_asc')>
                                    Paling sedikit
                                </option>
                                <option value="remaining_desc" @selected(request('contract_filter') === 'remaining_desc')>
                                    Paling banyak
                                </option>
                            </select>
                        </div>
                        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm px-3 w-100">
                                <span class="material-symbols-outlined align-middle"
                                    style="font-size:15px">restart_alt</span>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="employeeTable">
                        <thead>
                            <tr>
                                <th style="width:44px">#</th>
                                <th>
                                    <div class="dropdown d-inline-block">
                                        <a class="th-sort dropdown-toggle" href="#" data-bs-toggle="dropdown">NAMA</a>
                                        <ul class="dropdown-menu dropdown-menu-sm shadow-sm border-0">
                                            @foreach (['ascnama' => 'A → Z', 'descnama' => 'Z → A'] as $sort => $label)
                                                <li>
                                                    <form action="{{ route('karyawan.index') }}" method="GET">
                                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                                        <input type="hidden" name="departement"
                                                            value="{{ request('departement') }}">
                                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                                        <input type="hidden" name="contract_filter"
                                                            value="{{ request('contract_filter') }}">
                                                        <input type="hidden" name="sort_by" value="{{ $sort }}">
                                                        <button type="submit" class="dropdown-item small">{{ $label }}</button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </th>
                                <th>DEPARTEMENT</th>
                                <th>POSISI / JABATAN</th>
                                <th>GOLONGAN</th>
                                <th>NPK</th>
                                <th>BAGIAN</th>
                                <th>
                                    <div class="dropdown d-inline-block">
                                        <a class="th-sort dropdown-toggle" href="#" data-bs-toggle="dropdown">MASA KONTRAK</a>
                                        <ul class="dropdown-menu dropdown-menu-sm shadow-sm border-0">
                                            @foreach (['ascmasuk' => 'Terlama', 'descmasuk' => 'Terbaru'] as $sort => $label)
                                                <li>
                                                    <form action="{{ route('karyawan.index') }}" method="GET">
                                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                                        <input type="hidden" name="departement"
                                                            value="{{ request('departement') }}">
                                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                                        <input type="hidden" name="contract_filter"
                                                            value="{{ request('contract_filter') }}">
                                                        <input type="hidden" name="sort_by" value="{{ $sort }}">
                                                        <button type="submit" class="dropdown-item small">{{ $label }}</button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </th>
                                <th>SISA KONTRAK</th>
                                <th>STATUS</th>
                                <th>PROGRESS TASK</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="employeeTableBody">
                            @forelse ($karyawans as $i => $karyawan)
                                <tr class="employee-row-clickable" data-href="{{ route('karyawan.show', $karyawan->id) }}">
                                    <td class="text-muted">
                                        {{ $karyawans->firstItem() + $i }}
                                    </td>
                                    <td style="font-weight:600;min-width:160px">
                                        <a href="{{ route('karyawan.show', $karyawan->id) }}" class="text-body text-decoration-none">
                                            {{ $karyawan->nama }}
                                        </a>
                                    </td>
                                    <td><span>{{ $karyawan->departement }}</span></td>
                                    <td style="min-width:130px">{{ $karyawan->jabatan }}</td>
                                    <td>{{ $karyawan->golonganjabatan }}</td>
                                    <td><span class="badge-npk">{{ $karyawan->npk }}</span></td>
                                    <td>{{ $karyawan->bagian }}</td>
                                    @php
                                        $contractStartDate = $karyawan->tglmasuk
                                            ? \Carbon\Carbon::parse($karyawan->tglmasuk)
                                            : null;
                                        $contractEndDate = $karyawan->kontrak_berakhir
                                            ? \Carbon\Carbon::parse($karyawan->kontrak_berakhir)->startOfDay()
                                            : null;
                                        $contractDaysRemaining = $contractEndDate
                                            ? today()->diffInDays($contractEndDate, false)
                                            : null;
                                    @endphp
                                    <td style="min-width:170px">
                                        <div class="small" style="font-size:0.65rem">
                                            <span class="text-muted">Mulai:</span>
                                            {{ $contractStartDate?->format('d M Y') ?? '—' }}
                                        </div>
                                        <div class="small" style="font-size:0.65rem">
                                            <span class="text-muted">Berakhir:</span>
                                            {{ $contractEndDate?->format('d M Y') ?? '—' }}
                                        </div>
                                    </td>
                                    <td style="white-space:nowrap">
                                        @if ($contractDaysRemaining === null)
                                            <span class="text-muted small">Tidak ditentukan</span>
                                        @elseif ($contractDaysRemaining < 0)
                                            <span class="badge bg-label-danger">Kontrak Berakhir</span>
                                        @elseif ($contractDaysRemaining == 0)
                                            <span class="badge bg-label-danger">Berakhir hari ini</span>
                                        @elseif ($contractDaysRemaining <= 30)
                                            <span class="badge bg-label-danger">{{ $contractDaysRemaining }} hari</span>
                                        @else
                                            <span class="badge bg-label-success">{{ $contractDaysRemaining }} hari</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match ($karyawan->status) {
                                                'AKTIF' => 'badge bg-label-success',
                                                'ONBOARDING' => 'status-pill status-onboarding',
                                                'OFFBOARDING' => 'status-pill status-offboarding',
                                                default => 'status-pill status-nonaktif',
                                            };
                                            $statusLabel = match ($karyawan->status) {
                                                'AKTIF' => 'Aktif',
                                                'ONBOARDING' => 'Onboarding',
                                                'OFFBOARDING' => 'Offboarding',
                                                default => 'Non-Aktif',
                                            };
                                        @endphp
                                        <span class="{{ $statusClass }}">
                                            @if ($karyawan->status !== 'AKTIF')
                                                <span class="status-dot"></span>
                                            @endif
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        @if (in_array($karyawan->status, ['ONBOARDING', 'OFFBOARDING'], true))
                                            @php
                                                $taskCount = $karyawan->status === 'ONBOARDING'
                                                    ? $karyawan->onboarding_tasks_count
                                                    : $karyawan->offboarding_tasks_count;
                                                $completedTaskCount = $karyawan->status === 'ONBOARDING'
                                                    ? $karyawan->onboarding_tasks_completed_count
                                                    : $karyawan->offboarding_tasks_completed_count;
                                            @endphp
                                            @if ($taskCount > 0)
                                                @php
                                                    $taskProgress = (int) round(($completedTaskCount / $taskCount) * 100);
                                                @endphp
                                                <div class="small mb-1">
                                                    {{ $completedTaskCount }}/{{ $taskCount }} task ({{ $taskProgress }}%)
                                                </div>
                                                <div class="progress" style="height:6px;min-width:100px"
                                                    role="progressbar"
                                                    aria-label="Progress {{ strtolower($karyawan->status) }} {{ $karyawan->nama }}"
                                                    aria-valuenow="{{ $taskProgress }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="progress-bar" style="width:{{ $taskProgress }}%"></div>
                                                </div>
                                            @else
                                                <span class="text-muted small">Belum ada task</span>
                                            @endif
                                        @else
                                            <span class="text-muted" aria-label="Tidak dalam onboarding">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('karyawan.show', $karyawan->id) }}"
                                                class="btn btn-sm btn-outline-secondary table-action"
                                                aria-label="Lihat profil {{ $karyawan->nama }}" title="Lihat profil">
                                                <span class="material-symbols-outlined align-middle"
                                                    style="font-size:16px">visibility</span>
                                            </a>
                                            <a href="{{ route('karyawan.edit', $karyawan->id) }}"
                                                class="btn btn-sm btn-outline-primary table-action"
                                                aria-label="Edit {{ $karyawan->nama }}" title="Edit">
                                                <span class="material-symbols-outlined align-middle"
                                                    style="font-size:16px">edit</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-5 text-muted">
                                        <span class="material-symbols-outlined d-block mb-2"
                                            style="font-size:42px">manage_search</span>
                                        Tidak ada data karyawan ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-top" id="employeePagination">
                    {{ $karyawans->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom px-4 py-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-label-primary rounded-2 p-2 d-flex align-items-center justify-content-center">
                            <span class="material-symbols-outlined text-primary" style="font-size:22px">person_add</span>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="addEmployeeModalLabel">Tambah Karyawan Non Staff</h5>
                            <small class="text-muted">Isi data karyawan baru di bawah ini</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('karyawan.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body px-4 py-3">
                        <p class="small text-muted mb-3">
                            Catatan: Karyawan baru akan masuk ke proses onboarding setelah disimpan.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Departement <span class="text-danger">*</span></label>
                                <select name="departement" class="form-select" required>
                                    <option value="" selected disabled>Pilih Departement</option>
                                    @foreach ($departements as $dept)
                                        <option value="{{ $dept }}">{{ $dept }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NPK <span class="text-danger">*</span></label>
                                <input type="text" name="npk" class="form-control" required placeholder="Nomor Pegawai">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="jabatan" class="form-control" required
                                    placeholder="Posisi / Jabatan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Golongan Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="golonganjabatan" class="form-control" required
                                    placeholder="Golongan jabatan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Bagian <span class="text-danger">*</span></label>
                                <input type="text" name="bagian" class="form-control" required placeholder="Bagian">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" name="tglmasuk" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Kontrak Berakhir</label>
                                <input type="date" name="kontrak_berakhir" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="new-employee-contract" class="form-label fw-semibold">Dokumen kontrak</label>
                                <input type="file" id="new-employee-contract" name="dokumen_kontrak"
                                    class="form-control @error('dokumen_kontrak') is-invalid @enderror"
                                    accept=".pdf,.jpg,.jpeg,.png">
                                @error('dokumen_kontrak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text">PDF, JPG, atau PNG. Maksimal 10 MB.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Simpan Karyawan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
    document.querySelectorAll('#employeeTableBody tr[data-href]').forEach(function (row) {
        row.addEventListener('click', function (event) {
            if (event.target.closest('a, button, form')) {
                return;
            }

            window.location.href = row.dataset.href;
        });
    });
</script>


@endsection
