@extends('layouts.main')

@section('page-title', 'List Karyawan')

@section('main-content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        /* ── Filter label ── */
        .filter-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            color: #a1acb8;
            margin-bottom: 5px;
            display: block;
        }

        .staff-summary-card {
            border: 1px solid #e8e9ed;
            box-shadow: 0 2px 8px rgba(50, 50, 93, .04);
        }

        .staff-summary-icon {
            width: 42px;
            height: 42px;
            font-size: 21px;
        }

        .staff-summary-icon.staff-summary-total {
            background: #f1f1ff;
            color: #696cff;
        }

        .staff-summary-active .staff-summary-icon {
            background: #edf7ef;
            color: #347a45;
        }

        .staff-summary-icon.staff-summary-onboarding {
            background: #f1f1ff;
            color: #595bd4;
        }

        .staff-summary-icon.staff-summary-offboarding {
            background: #fff5eb;
            color: #a85d16;
        }

        .staff-summary-icon.staff-summary-inactive {
            background: #f1f2f4;
            color: #596273;
        }

        .staff-summary-value {
            color: #434455;
            font-size: 22px;
            font-weight: 600;
            line-height: 1.2;
        }

        /* ── Active filter chips ── */
        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f1f1ff;
            color: #595bd4;
            border: 1px solid #e7e8ff;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }


        /* ── Table ── */
        .table>thead>tr>th {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .65px;
            text-transform: uppercase;
            color: #a1acb8;
            white-space: nowrap;
            padding: 12px 14px;
            border-bottom: 1px solid #e9eaee;
            background-color: #f8f8fb;
            vertical-align: middle;
        }

        .table>tbody>tr>td {
            font-size: 13px;
            padding: 11px 14px;
            vertical-align: middle;
            border-bottom: 1px solid #f2f3f5;
            color: #5d5f6e;
        }

        .table>tbody>tr:last-child>td {
            border-bottom: none;
        }

        .table>tbody>tr:hover {
            background-color: #f8f8fc;
        }

        th.sticky {
            position: sticky;
            left: 0;
            background-color: #f8f8fb;
            z-index: 1;
        }

        td.sticky {
            position: sticky;
            left: 0;
            background-color: #fff;
            z-index: 1;
        }

        .badge-npk {
            background: #f5f2ff;
            color: #6555a5;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 5px;
            display: inline-block;
            letter-spacing: .2px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 5px;
            padding: 4px 9px;
            font-size: 12px;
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

        .status-aktif {
            background: #edf7ef;
            color: #347a45;
        }

        .status-aktif .status-dot {
            background: #4f8a5b;
        }

        .status-onboarding {
            background: #f1f1ff;
            color: #595bd4;
        }

        .status-onboarding .status-dot {
            background: #696cff;
        }

        .status-offboarding {
            background: #fff5eb;
            color: #a85d16;
        }

        .status-offboarding .status-dot {
            background: #c47a32;
        }

        .status-nonaktif {
            background: #f1f2f4;
            color: #596273;
        }

        .status-nonaktif .status-dot {
            background: #8993a2;
        }

        .table-action {
            display: inline-flex;
            width: 30px;
            height: 30px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        /* ── Th sort link ── */
        .th-sort {
            color: #a1acb8;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .th-sort:hover {
            color: #696cff;
        }

        .staff-flash-success {
            border: 1px solid #d8eadb;
            background: #f3f9f4;
            color: #347a45;
        }

        .staff-flash-error {
            border: 1px solid #f1d5d7;
            background: #fff7f7;
            color: #a9444d;
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        @if (session('success'))
            <div class="alert staff-flash-success d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="alert staff-flash-error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- ── Page Header ── --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Daftar Karyawan Staff</h4>
                <small class="text-muted">HRD &nbsp;/&nbsp; Staff &amp; Department</small>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:18px">person_add</span>
                Tambah Karyawan
            </button>
        </div>

        {{-- ── Ringkasan karyawan ── --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl">
                <div class="card staff-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded staff-summary-icon staff-summary-total">
                                <i class="bx bx-group" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="staff-summary-value" id="staffTotalCount">{{ $karyawanstaffs->total() }}</div>
                            <div class="small text-muted">Total Karyawan</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card staff-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3 staff-summary-active">
                        <div class="avatar">
                            <span class="avatar-initial rounded staff-summary-icon">
                                <i class="bx bx-check-circle" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="staff-summary-value">{{ $totalKaryawanAktif }}</div>
                            <div class="small text-muted">Karyawan Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card staff-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded staff-summary-icon staff-summary-onboarding">
                                <i class="bx bx-user-plus" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="staff-summary-value">{{ $totalKaryawanOnboarding }}</div>
                            <div class="small text-muted">Onboarding</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card staff-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded staff-summary-icon staff-summary-offboarding">
                                <i class="bx bx-user-minus" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="staff-summary-value">{{ $totalKaryawanOffboarding }}</div>
                            <div class="small text-muted">Offboarding</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card staff-summary-card h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="avatar">
                            <span class="avatar-initial rounded staff-summary-icon staff-summary-inactive">
                                <i class="bx bx-user-x" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div>
                            <div class="staff-summary-value">{{ $totalKaryawanNonaktif }}</div>
                            <div class="small text-muted">Non-Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active filter chips --}}
        @if (request('departement') || request('status') || request('search'))
            <div class="d-flex gap-2 flex-wrap mb-3" id="staffActiveFilters">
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

        {{-- ── Main Card ── --}}
        <div class="card">

            {{-- Filter Bar --}}
            <div class="card-header py-3 border-bottom">
                <form action="{{ route('staff.all') }}" method="GET" id="staffFilterForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="filter-label">Cari Karyawan</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="Nama / NPK / Jabatan...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="filter-label">Departement</label>
                            <select name="departement" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Departement</option>
                                @foreach ($departements as $dept)
                                    <option value="{{ $dept }}"
                                        {{ request('departement') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="filter-label">Status</label>
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="ONBOARDING" {{ request('status') == 'ONBOARDING' ? 'selected' : '' }}>Onboarding</option>
                                <option value="OFFBOARDING" {{ request('status') == 'OFFBOARDING' ? 'selected' : '' }}>Offboarding</option>
                                <option value="AKTIF" {{ request('status') == 'AKTIF' ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="TIDAK AKTIF" {{ in_array(request('status'), ['TIDAK AKTIF', 'TIDAKAKTIF'], true) ? 'selected' : '' }}>Tidak
                                    Aktif</option>
                            </select>
                        </div>
                        <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                        <div class="col-md-2 d-flex align-items-end">
                            <a href="/staff" class="btn btn-outline-secondary btn-sm px-3 w-100">
                                <span class="material-symbols-outlined align-middle"
                                    style="font-size:15px">restart_alt</span>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="materialRequestTable">
                        <thead>
                            <tr>
                                <th style="width:44px">#</th>
                                <th>
                                    <div class="dropdown d-inline-block">
                                        <a class="th-sort dropdown-toggle" href="#" data-bs-toggle="dropdown">NAMA</a>
                                        <ul class="dropdown-menu dropdown-menu-sm shadow-sm border-0">
                                            <li>
                                                <form action="" method="GET">
                                                    <input type="hidden" name="departement"
                                                        value="{{ request('departement') }}">
                                                    <input type="hidden" name="status"
                                                        value="{{ request('status') }}">
                                                    <input type="hidden" name="sort_by" value="ascnama">
                                                    <button class="dropdown-item small">
                                                        <span class="material-symbols-outlined align-middle"
                                                            style="font-size:14px">arrow_upward</span> A → Z
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="" method="GET">
                                                    <input type="hidden" name="departement"
                                                        value="{{ request('departement') }}">
                                                    <input type="hidden" name="status"
                                                        value="{{ request('status') }}">
                                                    <input type="hidden" name="sort_by" value="descnama">
                                                    <button class="dropdown-item small">
                                                        <span class="material-symbols-outlined align-middle"
                                                            style="font-size:14px">arrow_downward</span> Z → A
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider my-1">
                                            </li>
                                            <li><a href="/staff" class="dropdown-item small text-muted">
                                                    <span class="material-symbols-outlined align-middle"
                                                        style="font-size:14px">clear_all</span> Clear
                                                </a></li>
                                        </ul>
                                    </div>
                                </th>
                                <th>
                                    <div class="dropdown d-inline-block">
                                        <a class="th-sort dropdown-toggle" href="#"
                                            data-bs-toggle="dropdown">DEPARTEMENT</a>
                                        <ul class="dropdown-menu shadow-sm border-0">
                                            <li><a href="/staff" class="dropdown-item small">Semua Dept</a></li>
                                            <li>
                                                <hr class="dropdown-divider my-1">
                                            </li>
                                            @foreach ($departements as $dept)
                                                <li>
                                                    <form action="" method="GET">
                                                        <input type="hidden" name="sort_by"
                                                            value="{{ request('sort_by') }}">
                                                        <input type="hidden" name="status"
                                                            value="{{ request('status') }}">
                                                        <input type="hidden" name="departement"
                                                            value="{{ $dept }}">
                                                        <button type="submit"
                                                            class="dropdown-item small">{{ $dept }}</button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </th>
                                <th>POSISI / JABATAN</th>
                                <th>NPK</th>
                                <th>
                                    <div class="dropdown d-inline-block">
                                        <a class="th-sort dropdown-toggle" href="#" data-bs-toggle="dropdown">TGL
                                            MASUK</a>
                                        <ul class="dropdown-menu shadow-sm border-0">
                                            <li>
                                                <form action="" method="GET">
                                                    <input type="hidden" name="departement"
                                                        value="{{ request('departement') }}">
                                                    <input type="hidden" name="status"
                                                        value="{{ request('status') }}">
                                                    <input type="hidden" name="sort_by" value="asc">
                                                    <button class="dropdown-item small">
                                                        <span class="material-symbols-outlined align-middle"
                                                            style="font-size:14px">arrow_upward</span> Terlama
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="" method="GET">
                                                    <input type="hidden" name="departement"
                                                        value="{{ request('departement') }}">
                                                    <input type="hidden" name="status"
                                                        value="{{ request('status') }}">
                                                    <input type="hidden" name="sort_by" value="desc">
                                                    <button class="dropdown-item small">
                                                        <span class="material-symbols-outlined align-middle"
                                                            style="font-size:14px">arrow_downward</span> Terbaru
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider my-1">
                                            </li>
                                            <li><a href="/staff" class="dropdown-item small text-muted">
                                                    <span class="material-symbols-outlined align-middle"
                                                        style="font-size:14px">clear_all</span> Clear
                                                </a></li>
                                        </ul>
                                    </div>
                                </th>
                                <th>STATUS</th>
                                <th>PROGRESS TASK</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="staffTableBody">
                            @forelse ($karyawanstaffs as $i => $karyawan)
                                <tr>
                                    <td class="text-muted" style="font-size:12px">{{ $karyawanstaffs->firstItem() + $i }}
                                    </td>
                                <td style="font-weight: 600; color: #333; min-width: 160px">
                                    <a href="{{ route('staff.show', $karyawan->id) }}">
                                        {{ $karyawan->nama }}
                                    </a>
                                </td>
                                <td><span>{{ $karyawan->departement }}</span></td>
                                    <td style="min-width:130px">{{ $karyawan->jabatan }}</td>
                                    <td><span class="badge-npk">{{ $karyawan->npk }}</span></td>
                                    <td style="white-space:nowrap">
                                        {{ \Carbon\Carbon::parse($karyawan->tmk)->format('d M Y') }}</td>
                                    <td>
                                        @if ($karyawan->status === 'AKTIF')
                                            <span class="status-pill status-aktif">
                                                <span class="status-dot"></span> Aktif
                                            </span>
                                        @elseif ($karyawan->status === 'ONBOARDING')
                                            <span class="status-pill status-onboarding">
                                                <span class="status-dot"></span> Onboarding
                                            </span>
                                        @elseif ($karyawan->status === 'OFFBOARDING')
                                            <span class="status-pill status-offboarding">
                                                <span class="status-dot"></span> Offboarding
                                            </span>
                                        @else
                                            <span class="status-pill status-nonaktif">
                                                <span class="status-dot"></span> Non-Aktif
                                            </span>
                                        @endif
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
                                                    $taskProgress = (int) round(
                                                        ($completedTaskCount / $taskCount) * 100
                                                    );
                                                @endphp
                                                <div class="small mb-1">
                                                    {{ $completedTaskCount }}/{{ $taskCount }}
                                                    task ({{ $taskProgress }}%)
                                                </div>
                                                <div class="progress" style="height:6px;min-width:100px"
                                                    role="progressbar"
                                                    aria-label="Progress {{ strtolower($karyawan->status) }} {{ $karyawan->nama }}"
                                                    aria-valuenow="{{ $taskProgress }}" aria-valuemin="0"
                                                    aria-valuemax="100">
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
                                            <a href="{{ route('staff.show', $karyawan->id) }}"
                                                class="btn btn-sm btn-outline-secondary table-action"
                                                aria-label="Lihat profil {{ $karyawan->nama }}" title="Lihat profil">
                                                <span class="material-symbols-outlined align-middle"
                                                    style="font-size:16px">visibility</span>
                                            </a>
                                            <a href="{{ route('staff.edit', $karyawan->id) }}"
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
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <span class="material-symbols-outlined d-block mb-2"
                                            style="font-size:42px">manage_search</span>
                                        Tidak ada data karyawan ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-4 py-3 border-top" id="staffPagination">
                    {{ $karyawanstaffs->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>

    {{-- ── Add Employee Modal ── --}}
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
                            <h5 class="modal-title fw-bold mb-0" id="addEmployeeModalLabel">Tambah Karyawan</h5>
                            <small class="text-muted">Isi data karyawan baru di bawah ini</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('staff.store') }}">
                    @csrf
                    <input type="hidden" name="status" value="ONBOARDING">
                    <div class="modal-body px-4 py-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" required
                                    placeholder="Nama lengkap">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Departement <span
                                        class="text-danger">*</span></label>
                                <select name="departement" class="form-select" required>
                                    <option value="" selected disabled>Pilih Departement</option>
                                    @foreach ($departements as $dept)
                                        <option value="{{ $dept }}">{{ $dept }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NPK <span class="text-danger">*</span></label>
                                <input type="text" name="npk" class="form-control" required
                                    placeholder="Nomor Pegawai">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jabatan <span class="text-danger">*</span></label>
                                <input type="text" name="jabatan" class="form-control" required
                                    placeholder="Posisi / Jabatan">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tanggal Masuk <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="tmk" class="form-control" required>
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
        $(function() {
            let searchTimer;
            let activeRequest;

            function loadStaff(url) {
                if (activeRequest) {
                    activeRequest.abort();
                }

                $('#staffLoadingIndicator').removeClass('d-none');
                activeRequest = $.get(url).done(function(html) {
                    const $response = $('<div>').append($.parseHTML(html));
                    $('#staffTableBody').html($response.find('#staffTableBody').html());
                    $('#staffPagination').html($response.find('#staffPagination').html());
                    const total = $.trim($response.find('#staffTotalCount').text());
                    $('#staffTotalCount').text(total);
                    const $filters = $response.find('#staffActiveFilters');
                    if ($filters.length) {
                        if ($('#staffActiveFilters').length) {
                            $('#staffActiveFilters').replaceWith($filters);
                        } else {
                            $('#staffFilterForm').closest('.card').before($filters);
                        }
                    } else {
                        $('#staffActiveFilters').remove();
                    }
                    $('#staffLoadingIndicator').addClass('d-none');
                    
                    window.history.replaceState({}, '', url);
                }).fail(function(xhr, status) {
                    if (status !== 'abort') {
                        $('#staffLoadingIndicator').addClass('d-none');
                        $('#staffSearchStatus').addClass('text-danger');
                        $('#staffSearchStatus').text('Pencarian gagal. Silakan coba lagi.');
                    }
                });
            }

            $('#staffFilterForm').on('submit', function(event) {
                event.preventDefault();
                clearTimeout(searchTimer);
                loadStaff(this.action + '?' + $(this).serialize());
            });

            $('#staffFilterForm [name="search"]').on('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function() {
                    const $form = $('#staffFilterForm');
                    loadStaff($form.attr('action') + '?' + $form.serialize());
                }, 300);
            });

            $('#staffPagination').on('click', 'a', function(event) {
                event.preventDefault();
                loadStaff(this.href);
            });
        });
    </script>

@endsection
