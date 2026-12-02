@extends('layouts.main')

@section('main-content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />
    @php
        $jenisList = \App\Models\TimeOff::JENIS;
        $statusList = \App\Models\TimeOff::STATUS;
        $statusMeta = [
            'Waiting' => ['icon' => 'error', 'class' => 'bg-warning bg-opacity-10 text-warning'],
            'Waiting List' => ['icon' => 'hourglass_top', 'class' => 'bg-primary bg-opacity-10 text-primary'],
            'Approve' => ['icon' => 'check_circle', 'class' => 'bg-success bg-opacity-10 text-success'],
            'Revisi' => ['icon' => 'edit', 'class' => 'bg-info bg-opacity-10 text-dark'],
            'Declined' => ['icon' => 'cancel', 'class' => 'bg-danger bg-opacity-10 text-danger'],
        ];
        $statusFilterOptions = $statusList;
        if ($isHrd) {
            unset($statusFilterOptions['Waiting']);
        }
        $allowedStatusOptions = $isKadept
            ? ['Waiting List', 'Revisi', 'Declined']
            : ($isHrd ? ['Approve', 'Revisi', 'Declined'] : []);
        $statusActionLabels = [
            'Waiting List' => 'Approve',
            'Approve' => 'Approve',
            'Revisi' => 'Revision',
            'Declined' => 'Decline',
        ];
        $stats = [
            ['icon' => 'bx-file', 'tone' => 'bg-label-primary', 'label' => 'Total Pengajuan', 'value' => $timeOffs->total()],
            ['icon' => 'bx-list-ul', 'tone' => 'bg-label-info', 'label' => 'Ditampilkan', 'value' => $timeOffs->count()],
            ['icon' => 'bx-category', 'tone' => 'bg-label-warning', 'label' => 'Jenis Izin', 'value' => count($jenisList)],
        ];
        $oldFormData = [
            'npk' => old('npk'),
            'jenis' => old('jenis'),
            'half_day_type' => old('half_day_type'),
            'tanggal_mulai' => old('tanggal_mulai'),
            'tanggal_berakhir' => old('tanggal_berakhir'),
            'keterangan' => old('keterangan'),
        ];
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y timeoff-page">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Pengajuan Izin</h4>
                <small class="text-muted">HRD &nbsp;/&nbsp; Pengajuan Izin</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                {{-- @if ($isHrd || $isKadept) --}}
                    <a href="{{ route('timeoff.export', request()->query()) }}"
                        class="btn btn-success" title="Export ke Excel">
                        <i class="bx bx-download me-1" aria-hidden="true"></i>Export
                    </a>
                {{-- @endif --}}
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#timeOffModal"
                    id="createTimeOffButton">
                    <i class="bx bx-plus me-1" aria-hidden="true"></i>Ajukan Izin
                </button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($stats as $stat)
                <div class="col-6 col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-3">
                            <div class="avatar">
                                <span class="avatar-initial rounded {{ $stat['tone'] }}">
                                    <i class="bx {{ $stat['icon'] }}" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div>
                                <div class="fs-4 fw-semibold text-body">{{ number_format($stat['value'], 0, ',', '.') }}</div>
                                <div class="small text-muted">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                <i class="bx bx-error-circle" aria-hidden="true"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if (session('access_denied_message'))
            <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
                <i class="bx bx-error-circle" aria-hidden="true"></i>
                <span>{{ session('access_denied_message') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bx bx-error-circle" aria-hidden="true"></i>
                    <strong>Periksa kembali data pengajuan</strong>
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
                <form action="{{ route('timeoff.index') }}" method="GET" id="timeOffFilterForm">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffSearch" class="form-label text-muted small mb-1">Cari</label>
                            <input id="timeOffSearch" type="search" name="search" value="{{ request('search') }}"
                                class="form-control form-control-sm" placeholder="Nama karyawan atau NPK">
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffDepartment" class="form-label text-muted small mb-1">Departemen</label>
                            @if ($isHrd)
                                <select id="timeOffDepartment" name="dept" class="form-select form-select-sm" data-auto-submit>
                                    <option value="">Semua departemen</option>
                                    @foreach ($depts as $department)
                                        <option value="{{ $department }}" @selected(request('dept') === $department)>
                                            {{ $department }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <select id="timeOffDepartment" class="form-select form-select-sm" disabled
                                    aria-label="Departemen terkunci">
                                    <option>{{ $currentUser->departement ?: 'Departemen belum diatur' }}</option>
                                </select>
                                <input type="hidden" name="dept" value="{{ $currentUser->departement ?? '' }}">
                            @endif
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffType" class="form-label text-muted small mb-1">Jenis Izin</label>
                            <select id="timeOffType" name="jenis" class="form-select form-select-sm" data-auto-submit>
                                <option value="">Semua jenis</option>
                                @foreach ($jenisList as $value => $label)
                                    <option value="{{ $value }}" @selected(request('jenis') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffStatusFilter" class="form-label text-muted small mb-1">Status</label>
                            <select id="timeOffStatusFilter" name="status" class="form-select form-select-sm" data-auto-submit>
                                <option value="">Semua status</option>
                                @foreach ($statusFilterOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffFrom" class="form-label text-muted small mb-1">Dari</label>
                            <input id="timeOffFrom" type="date" name="from" class="form-control form-control-sm"
                                value="{{ request('from') }}" data-auto-submit>
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <label for="timeOffTo" class="form-label text-muted small mb-1">Sampai</label>
                            <input id="timeOffTo" type="date" name="to" class="form-control form-control-sm"
                                value="{{ request('to') }}" data-auto-submit>
                        </div>
                        <div class="col-12 col-sm-6 col-xl">
                            <a href="{{ route('timeoff.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="bx bx-reset me-1" aria-hidden="true"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                @if ($isKadept || $isHrd)
                    <form id="timeOffBulkApproveForm" method="POST" action="{{ route('timeoff.bulk-approve') }}"
                        data-next-status="{{ $isKadept ? 'Waiting List' : 'Approve' }}">
                        @csrf
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-1 border-bottom">
                            <div class="d-flex align-items-center gap-2 small text-muted">
                                <span>Pilih pengajuan yang akan diproses.</span>
                                <span id="timeOffBulkApproveCount" aria-live="polite">0 dipilih</span>
                            </div>
                            <button type="submit" id="timeOffBulkApproveButton" class="btn btn-primary btn-sm" disabled>
                                <i class="bx bx-check-double me-1" aria-hidden="true"></i>
                                Bulk Approve
                            </button>
                        </div>
                    </form>
                @endif
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0 timeoff-table">
                        <colgroup>
                            @if ($isKadept || $isHrd)
                                <col style="width: 3%">
                            @endif
                            <col style="width: 4%">
                            <col style="width: 15%">
                            <col style="width: 6%">
                            <col style="width: 7%">
                            <col style="width: 5%">
                            <col style="width: 9%">
                            <col style="width: 8%">
                            <col style="width: 5%">
                            <col style="width: 4%">
                            <col style="width: 14%">
                            <col style="width: 6%">
                            <col style="width: 8%">
                            <col style="width: 6%">
                        </colgroup>
                        <thead>
                            <tr>
                                @if ($isKadept || $isHrd)
                                    <th class="text-center">
                                        <input type="checkbox" class="form-check-input" id="timeOffBulkApproveSelectAll"
                                            aria-label="Pilih semua pengajuan yang dapat diproses di halaman ini">
                                    </th>
                                @endif
                                <th class="text-center">#</th>
                                <th>Nama Karyawan</th>
                                <th>NPK</th>
                                <th>Dept</th>
                                <th>Jenis Izin</th>
                                <th>Status</th>
                                <th>Tgl Izin</th>
                                <th class="text-center">Durasi</th>
                                <th>Bukti</th>
                                <th>Keterangan</th>
                                <th>Tgl Dibuat</th>
                                <th>Dibuat Oleh</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($timeOffs as $timeOff)
                                @php
                                    $employee = $timeOff->pemohon;
                                    $requestStatus = $timeOff->status ?: 'Waiting';
                                    $statusDisplay = $statusMeta[$requestStatus] ?? [
                                        'icon' => 'bx-help-circle',
                                        'class' => 'bg-secondary bg-opacity-10 text-secondary',
                                    ];
                                    $isKadeptDepartment = $isKadept
                                        && strcasecmp(
                                            trim((string) ($employee->departement ?? '')),
                                            trim((string) ($currentUser->departement ?? ''))
                                        ) === 0;
                                    $canChangeStatus = ($isKadept && $requestStatus === 'Waiting')
                                        || ($isHrd && $requestStatus === 'Waiting List');
                                    $canEdit = $currentUser->roles === 'manager'
                                        || (!$isHrd && (
                                            ($isKadeptDepartment && in_array($requestStatus, ['Waiting', 'Waiting List', 'Revisi'], true))
                                            || ($isRequester
                                                && (int) $timeOff->created_by === (int) $currentUser->id
                                                && in_array($requestStatus, ['Waiting', 'Revisi'], true))
                                        ));
                                    $jenisLabel = $jenisList[$timeOff->jenis] ?? null;
                                    $duration = $timeOff->tanggal_mulai->diffInDays($timeOff->tanggal_berakhir) + 1;
                                @endphp
                                <tr
                                    @if ($canChangeStatus)
                                        class="timeoff-status-row-trigger"
                                        data-url="{{ route('timeoff.status', $timeOff) }}"
                                        data-time-off-id="{{ $timeOff->id }}"
                                        data-status="{{ $allowedStatusOptions[0] }}"
                                        data-name="{{ $employee->nama ?? 'Karyawan' }}"
                                        title="Klik baris untuk mengubah status"
                                    @endif
                                >
                                    @if ($isKadept || $isHrd)
                                        <td class="text-center">
                                            @if ($canChangeStatus)
                                                <input type="checkbox" class="form-check-input timeoff-bulk-approve-checkbox"
                                                    name="time_off_ids[]" value="{{ $timeOff->id }}" form="timeOffBulkApproveForm"
                                                    aria-label="Pilih pengajuan {{ $employee->nama ?? 'Karyawan' }}">
                                            @endif
                                        </td>
                                    @endif
                                    <td class="text-center text-muted">{{ $timeOffs->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="fw-semibold text-body text-truncate" title="{{ $employee->nama ?? '—' }}">
                                            {{ $employee->nama ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="text-nowrap">{{ $employee->npk ?? '—' }}</td>
                                    <td>
                                        <span class="timeoff-department" title="{{ $employee->departement ?? '—' }}">
                                            {{ $employee->departement ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="text-body" title="{{ $jenisLabel ?? 'Jenis tidak terdaftar' }}">
                                        {{ $jenisLabel ? $timeOff->jenis : '—' }}
                                    </td>
                                    <td>
                                        @if ($canChangeStatus)
                                            <button type="button"
                                                class="badge d-inline-flex align-items-center gap-1 border-0 timeoff-status-trigger {{ $statusDisplay['class'] }}"
                                                data-bs-toggle="modal" data-bs-target="#timeOffStatusModal"
                                                data-url="{{ route('timeoff.status', $timeOff) }}"
                                                data-time-off-id="{{ $timeOff->id }}"
                                                data-status="{{ $allowedStatusOptions[0] }}"
                                                data-name="{{ $employee->nama ?? 'Karyawan' }}"
                                                aria-label="Ubah status pengajuan {{ $employee->nama ?? '' }}"
                                                title="Klik untuk mengubah status">
                                                <span class="material-symbols-outlined" aria-hidden="true">{{ $statusDisplay['icon'] }}</span>
                                                {{ $statusList[$requestStatus] ?? $requestStatus }}
                                                <i class="bx bx-chevron-down" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <span class="badge d-inline-flex align-items-center gap-1 {{ $statusDisplay['class'] }}">
                                                <span class="material-symbols-outlined" aria-hidden="true">{{ $statusDisplay['icon'] }}</span>
                                                {{ $statusList[$requestStatus] ?? $requestStatus }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $timeOff->tanggal_mulai->locale('id')->translatedFormat('d M y') }}
                                        @if (!$timeOff->tanggal_mulai->isSameDay($timeOff->tanggal_berakhir))
                                            <span class="text-muted">–</span>
                                            {{ $timeOff->tanggal_berakhir->locale('id')->translatedFormat('d M y') }}
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap">{{ $duration }} hari</td>
                                    <td class="">
                                        @if ($timeOff->file_bukti)
                                            <a href="{{ route('timeoff.proof', $timeOff) }}"
                                                target="_blank" rel="noopener noreferrer"
                                                class="btn btn-sm btn-icon btn-label-primary"
                                                aria-label="Lihat bukti pengajuan {{ $employee->nama ?? '' }}"
                                                title="Lihat bukti">
                                                <i class="bx bx-paperclip" aria-hidden="true"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="timeoff-note text-truncate" title="{{ $timeOff->keterangan }}">
                                            {{ $timeOff->keterangan ?: '—' }}
                                        </div>
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $timeOff->created_at->locale('id')->translatedFormat('d M y') }}
                                    </td>
                                    <td>
                                        <span class="timeoff-department" title="{{ $timeOff->createdBy->name ?? '—' }}">
                                            {{ $timeOff->createdBy->name ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('timeoff.print', $timeOff) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-sm btn-icon btn-label-secondary"
                                            aria-label="Cetak pengajuan {{ $employee->nama ?? '' }}"
                                            title="Cetak pengajuan">
                                            <i class="bx bx-printer" aria-hidden="true"></i>
                                        </a>
                                        @if ($canEdit)
                                            <button type="button" class="btn btn-sm btn-icon btn-label-primary timeoff-edit-button"
                                                data-bs-toggle="modal" data-bs-target="#timeOffModal"
                                                data-id="{{ $timeOff->id }}"
                                                data-action="{{ route('timeoff.update', $timeOff) }}"
                                                data-nama="{{ $employee->nama ?? '' }}"
                                                data-npk="{{ $employee->npk ?? '' }}"
                                                data-type="{{ $timeOff->karyawan_id ? 'karyawan' : 'karyawanstaff' }}"
                                                data-departemen="{{ $employee->departement ?? '' }}"
                                                data-jabatan="{{ $employee->jabatan ?? '' }}"
                                                data-jenis="{{ $timeOff->jenis }}"
                                                data-half-day-type="{{ $timeOff->half_day_type }}"
                                                data-mulai="{{ $timeOff->tanggal_mulai->toDateString() }}"
                                                data-berakhir="{{ $timeOff->tanggal_berakhir->toDateString() }}"
                                                data-keterangan="{{ $timeOff->keterangan }}"
                                                aria-label="Edit pengajuan {{ $employee->nama ?? '' }}"
                                                title="Edit pengajuan">
                                                <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <span class="text-muted"></span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isKadept || $isHrd ? 14 : 13 }}" class="text-center py-3">
                                        <div class="text-muted fs-1 mb-2">
                                            <i class="bx bx-calendar-x" aria-hidden="true"></i>
                                        </div>
                                        <div class="fw-semibold text-body mb-1">Belum ada pengajuan izin</div>
                                        <div class="small text-muted mb-3">Data pengajuan izin akan muncul di daftar ini.</div>
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#timeOffModal">
                                            <i class="bx bx-plus me-1" aria-hidden="true"></i>Ajukan Izin
                                        </button>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($timeOffs->hasPages())
                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $timeOffs->firstItem() }}–{{ $timeOffs->lastItem() }} dari {{ $timeOffs->total() }} pengajuan
                    </small>
                    <div id="timeOffPagination">{{ $timeOffs->withQueryString()->links('pagination::bootstrap-5') }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="timeOffModal" tabindex="-1" aria-labelledby="timeOffModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="POST" action="{{ route('timeoff.store') }}" id="timeOffForm"
                enctype="multipart/form-data" class="modal-content">
                @csrf
                <input type="hidden" name="_method" id="timeOffMethod" value="POST">
                <input type="hidden" name="_form" id="timeOffFormMode" value="create">
                <input type="hidden" name="time_off_id" id="timeOffId">
                <datalist id="employee-options">
                    @foreach ($employeeOptions as $employee)
                        <option value="{{ $employee->npk }}"
                            label="{{ $employee->nama }} — {{ $employee->employee_type === 'karyawanstaff' ? 'Karyawan Staf' : 'Karyawan' }}"
                            data-nama="{{ $employee->nama }}"
                            data-departemen="{{ $employee->departement }}"
                            data-jabatan="{{ $employee->jabatan }}"
                            data-type="{{ $employee->employee_type }}">
                        </option>
                    @endforeach
                </datalist>
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="timeOffModalTitle">
                        <i class="bx bx-calendar me-1 text-primary" aria-hidden="true"></i>Ajukan Izin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="timeOffEmployeeNpk" class="form-label">
                            NPK <span class="text-danger">*</span>
                        </label>
                        <input id="timeOffEmployeeNpk" type="text" name="npk"
                            list="employee-options"
                            class="form-control @error('npk') is-invalid @enderror"
                            autocomplete="off" aria-describedby="timeOffNpkError" required>
                        <div id="timeOffNpkError"
                            class="invalid-feedback @if (!$errors->has('npk')) d-none @endif" aria-live="polite">
                            {{ $errors->first('npk') ?: 'NPK tidak ditemukan atau terdaftar lebih dari sekali. Pilih NPK karyawan yang valid.' }}
                        </div>
                        <input id="timeOffEmployeeType" type="hidden" name="employee_type">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="timeOffEmployeeName" class="form-label">Nama Karyawan</label>
                            <input id="timeOffEmployeeName" type="text" class="form-control" disabled readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="timeOffEmployeeDepartment" class="form-label">Departemen</label>
                            <input id="timeOffEmployeeDepartment" type="text" class="form-control" disabled readonly>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="timeOffEmployeePosition" class="form-label">Jabatan</label>
                            <input id="timeOffEmployeePosition" type="text" class="form-control" disabled readonly>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="timeOffJenis" class="form-label">
                                Jenis Izin <span class="text-danger">*</span>
                            </label>
                            <select id="timeOffJenis" name="jenis"
                                class="form-select @error('jenis') is-invalid @enderror" required>
                                <option value="">Pilih jenis izin</option>
                                @foreach ($jenisList as $value => $label)
                                    <option value="{{ $value }}" @selected(old('jenis') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 d-none" id="timeOffHalfDayTypeField">
                            <label for="timeOffHalfDayType" class="form-label">
                                Periode Setengah Hari <span class="text-danger">*</span>
                            </label>
                            <select id="timeOffHalfDayType" name="half_day_type"
                                class="form-select @error('half_day_type') is-invalid @enderror">
                                <option value="">Pilih periode setengah hari</option>
                                <option value="before_break">Sebelum Istirahat</option>
                                <option value="after_break">Sesudah Istirahat</option>
                            </select>
                            @error('half_day_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="timeOffStart" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input id="timeOffStart" type="date" name="tanggal_mulai"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                            @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 col-md-6" id="timeOffEndField">
                            <label for="timeOffEnd" class="form-label">Tanggal Berakhir <span class="text-danger">*</span></label>
                            <input id="timeOffEnd" type="date" name="tanggal_berakhir"
                                class="form-control @error('tanggal_berakhir') is-invalid @enderror" required>
                            @error('tanggal_berakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="timeOffFile" class="form-label">
                                Bukti Pendukung <span class="text-muted">(opsional, PDF/JPG/PNG maks. 2 MB)</span>
                            </label>
                            <input id="timeOffFile" type="file" name="file_bukti"
                                class="form-control @error('file_bukti') is-invalid @enderror"
                                accept=".pdf,.jpg,.jpeg,.png">
                            <div id="timeOffFileHint" class="form-text d-none">Kosongkan jika tidak ingin mengganti file.</div>
                            @error('file_bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="timeOffNote" class="form-label">Keterangan <span class="text-danger">*</span></label>
                            <textarea id="timeOffNote" name="keterangan" rows="3"
                                class="form-control @error('keterangan') is-invalid @enderror"
                                placeholder="Tuliskan keterangan pengajuan" required></textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="timeOffSubmitButton">
                        <i class="bx bx-send me-1" aria-hidden="true"></i>Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($allowedStatusOptions !== [])
        <div class="modal fade" id="timeOffStatusModal" tabindex="-1" aria-labelledby="timeOffStatusModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('timeoff.index') }}" id="timeOffStatusForm" class="modal-content">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="status">
                    <input type="hidden" name="_time_off_id" id="timeOffStatusId">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold" id="timeOffStatusModalTitle">Update request status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3" id="timeOffStatusEmployee"></p>
                        <label for="timeOffNewStatus" class="form-label">New status</label>
                        <select id="timeOffNewStatus" name="newStatus" class="form-select" required>
                            @foreach ($allowedStatusOptions as $value)
                                <option value="{{ $value }}">{{ $statusActionLabels[$value] ?? $statusList[$value] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update status</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <style>
        .timeoff-table { min-width: 1200px; table-layout: fixed; font-size: .75rem; }
        .timeoff-table > :not(caption) > * > * { padding: .3rem 0rem; }
        .timeoff-status-trigger .material-symbols-outlined,
        .timeoff-table .badge > .material-symbols-outlined {
            font-size: 13px;
            line-height: 1;
            vertical-align: middle;
        }
        .timeoff-table > thead > tr > th {
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .timeoff-status-row-trigger { cursor: pointer; }
        .timeoff-department { display: inline-block; max-width: 150px; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; white-space: nowrap; }
        @media (max-width: 575.98px) {
            .timeoff-page .card-header { padding: 1rem; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('timeOffModal');
            const form = document.getElementById('timeOffForm');
            const storeUrl = @json(route('timeoff.store'));
            const statusModalElement = document.getElementById('timeOffStatusModal');
            const statusForm = document.getElementById('timeOffStatusForm');
            const startDate = document.getElementById('timeOffStart');
            const endDate = document.getElementById('timeOffEnd');
            const typeSelect = document.getElementById('timeOffJenis');
            const endDateField = document.getElementById('timeOffEndField');
            const halfDayTypeField = document.getElementById('timeOffHalfDayTypeField');
            const halfDayTypeSelect = document.getElementById('timeOffHalfDayType');
            const bulkForm = document.getElementById('timeOffBulkApproveForm');
            const bulkButton = document.getElementById('timeOffBulkApproveButton');
            const bulkCount = document.getElementById('timeOffBulkApproveCount');
            const selectAll = document.getElementById('timeOffBulkApproveSelectAll');
            const requester = {
                name: @json($requester->nama ?? ''),
                npk: @json($requester->npk ?? ''),
                department: @json($requester->departement ?? ''),
                position: @json($requester->jabatan ?? ''),
                employeeType: @json($requester instanceof \App\Models\Karyawanstaff
                    ? 'karyawanstaff'
                    : ($requester instanceof \App\Models\Karyawan ? 'karyawan' : ''))
            };
            const filterForm = document.getElementById('timeOffFilterForm');
            if (filterForm) {
                let searchTimer;
                const submitFilters = function () {
                    window.clearTimeout(searchTimer);
                    filterForm.submit();
                };

                filterForm.querySelectorAll('[data-auto-submit]').forEach(function (field) {
                    field.addEventListener('change', submitFilters);
                });
                document.getElementById('timeOffSearch').addEventListener('input', function () {
                    window.clearTimeout(searchTimer);
                    searchTimer = window.setTimeout(submitFilters, 300);
                });
            }

            function updateBulkSelection() {
                const checkboxes = Array.from(document.querySelectorAll('.timeoff-bulk-approve-checkbox'));
                const selectedCount = checkboxes.filter(checkbox => checkbox.checked).length;

                if (bulkButton) {
                    bulkButton.disabled = selectedCount === 0;
                }
                if (bulkCount) {
                    bulkCount.textContent = selectedCount + ' dipilih';
                }
                if (selectAll) {
                    selectAll.disabled = checkboxes.length === 0;
                    selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
                    selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
                }
            }

            document.addEventListener('change', function (event) {
                if (event.target.matches('.timeoff-bulk-approve-checkbox')) {
                    updateBulkSelection();
                } else if (event.target.matches('#timeOffBulkApproveSelectAll')) {
                    document.querySelectorAll('.timeoff-bulk-approve-checkbox').forEach(function (checkbox) {
                        checkbox.checked = event.target.checked;
                    });
                    updateBulkSelection();
                }
            });

            if (bulkForm) {
                bulkForm.addEventListener('submit', function (event) {
                    const selectedCount = document.querySelectorAll('.timeoff-bulk-approve-checkbox:checked').length;
                    const nextStatus = bulkForm.dataset.nextStatus || 'status berikutnya';
                    if (!window.confirm('Proses ' + selectedCount + ' pengajuan menjadi ' + nextStatus + '?')) {
                        event.preventDefault();
                    }
                });
            }

            updateBulkSelection();

            function selectedJenis() {
                return typeSelect.value;
            }

            function setJenisSelection(code) {
                typeSelect.value = code;
                syncDateRange();
            }

            function syncDateRange() {
                const jenis = selectedJenis();
                endDate.min = startDate.value;
                const isSpecialLeave = jenis === 'IK';
                const isSingleDayLeave = isSpecialLeave || jenis === 'TELAT';

                halfDayTypeField.classList.toggle('d-none', !isSpecialLeave);
                halfDayTypeSelect.required = isSpecialLeave;
                if (!isSpecialLeave) {
                    halfDayTypeSelect.value = '';
                }

                endDateField.classList.toggle('d-none', isSpecialLeave);
                endDate.required = !isSpecialLeave;
                if (isSingleDayLeave) {
                    endDate.value = startDate.value;
                    endDate.readOnly = isSpecialLeave || jenis === 'TELAT';
                } else {
                    endDate.readOnly = false;
                    if (endDate.value && endDate.value < startDate.value) {
                        endDate.value = startDate.value;
                    }
                }
            }

            function setFormMode(edit, data = {}) {
                document.getElementById('timeOffModalTitle').innerHTML = edit
                    ? '<i class="bx bx-edit-alt me-1 text-primary" aria-hidden="true"></i>Edit Pengajuan Izin'
                    : '<i class="bx bx-calendar me-1 text-primary" aria-hidden="true"></i>Ajukan Izin';
                document.getElementById('timeOffMethod').value = edit ? 'PUT' : 'POST';
                document.getElementById('timeOffFormMode').value = edit ? 'edit' : 'create';
                document.getElementById('timeOffId').value = edit ? (data.id || '') : '';
                form.action = edit ? data.action : storeUrl;
                document.getElementById('timeOffFileHint').classList.toggle('d-none', !edit);
                document.getElementById('timeOffHalfDayType').value = edit ? (data.halfDayType || '') : '';
                document.getElementById('timeOffStart').value = edit ? (data.mulai || '') : '';
                document.getElementById('timeOffEnd').value = edit ? (data.berakhir || '') : '';
                document.getElementById('timeOffNote').value = edit ? (data.keterangan || '') : '';
                document.getElementById('timeOffFile').value = '';
                document.getElementById('timeOffSubmitButton').innerHTML = edit
                    ? '<i class="bx bx-save me-1" aria-hidden="true"></i>Simpan Perubahan'
                    : '<i class="bx bx-send me-1" aria-hidden="true"></i>Kirim Pengajuan';
                document.getElementById('timeOffEmployeeName').value = edit ? (data.nama || '') : requester.name;
                document.getElementById('timeOffEmployeeNpk').value = edit ? (data.npk || '') : requester.npk;
                document.getElementById('timeOffEmployeeType').value = edit ? (data.type || '') : requester.employeeType;
                document.getElementById('timeOffEmployeeDepartment').value = edit
                    ? (data.departemen || '')
                    : requester.department;
                document.getElementById('timeOffEmployeePosition').value = edit
                    ? (data.jabatan || '')
                    : requester.position;
                setJenisSelection(edit ? (data.jenis || '') : '');
            }

            document.getElementById('createTimeOffButton').addEventListener('click', function () {
                setFormMode(false);
                fillEmployeeFromNpk();
            });

            document.querySelectorAll('.timeoff-edit-button').forEach(function (button) {
                button.addEventListener('click', function () {
                    setFormMode(true, button.dataset);
                    fillEmployeeFromNpk();
                });
            });

            if (statusModalElement && statusForm) {
                statusModalElement.addEventListener('show.bs.modal', function (event) {
                    const trigger = event.relatedTarget;
                    if (!trigger) {
                        return;
                    }

                    statusForm.action = trigger.dataset.url;
                    document.getElementById('timeOffStatusId').value = trigger.dataset.timeOffId;
                    document.getElementById('timeOffStatusEmployee').textContent = trigger.dataset.name || '';
                    document.getElementById('timeOffNewStatus').value = trigger.dataset.status || '';
                });
            }

            document.addEventListener('click', function (event) {
                const row = event.target.closest('.timeoff-status-row-trigger');
                if (row && !event.target.closest('a, button, input, select, textarea, label')) {
                    bootstrap.Modal.getOrCreateInstance(statusModalElement).show(row);
                }
            });

            typeSelect.addEventListener('change', syncDateRange);
            startDate.addEventListener('change', syncDateRange);

            form.addEventListener('submit', function (event) {
                fillEmployeeFromNpk();
                if (!employeeNpk.reportValidity()) {
                    event.preventDefault();
                    return;
                }

                const button = document.getElementById('timeOffSubmitButton');
                button.disabled = true;
                button.insertAdjacentHTML('afterbegin',
                    '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>');
            });

            @if ($errors->any())
                const formMode = @json(old('_form', 'create'));
                if (formMode === 'status' && statusModalElement && statusForm) {
                    const statusRouteTemplate = @json(route('timeoff.status', ['timeoff' => '__TIMEOFF__']));
                    const failedTimeOffId = @json(old('_time_off_id'));
                    statusForm.action = statusRouteTemplate.replace('__TIMEOFF__', encodeURIComponent(failedTimeOffId));
                    document.getElementById('timeOffStatusId').value = failedTimeOffId;
                    document.getElementById('timeOffNewStatus').value = @json(old('newStatus', $allowedStatusOptions[0] ?? ''));
                    bootstrap.Modal.getOrCreateInstance(statusModalElement).show();
                } else {
                    const oldFormData = @json($oldFormData);
                    if (formMode === 'edit') {
                        const editButton = Array.from(document.querySelectorAll('.timeoff-edit-button'))
                            .find(button => button.dataset.id === @json(old('time_off_id')));
                        if (editButton) {
                            setFormMode(true, editButton.dataset);
                        }
                    } else {
                        setFormMode(false);
                    }
                    if (oldFormData.npk !== null) {
                        employeeNpk.value = oldFormData.npk;
                    }
                    if (oldFormData.jenis) { setJenisSelection(oldFormData.jenis); }
                    if (oldFormData.half_day_type) { halfDayTypeSelect.value = oldFormData.half_day_type; }
                    if (oldFormData.tanggal_mulai) { startDate.value = oldFormData.tanggal_mulai; }
                    if (oldFormData.tanggal_berakhir) { endDate.value = oldFormData.tanggal_berakhir; }
                    if (oldFormData.keterangan) { document.getElementById('timeOffNote').value = oldFormData.keterangan; }
                    syncDateRange();
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            @endif
        });
    
        const employeeNpk = document.getElementById('timeOffEmployeeNpk');
        const employeeType = document.getElementById('timeOffEmployeeType');

        function fillEmployeeFromNpk() {
            const npk = employeeNpk.value.trim().toLowerCase();
            const matches = Array.from(document.getElementById('employee-options').options)
                .filter(option => option.value.trim().toLowerCase() === npk);

            const employee = matches.length === 1 ? matches[0] : null;
            const npkError = document.getElementById('timeOffNpkError');
            const invalidNpk = Boolean(npk) && !employee;

            document.getElementById('timeOffEmployeeName').value = employee?.dataset.nama || '';
            document.getElementById('timeOffEmployeeDepartment').value = employee?.dataset.departemen || '';
            document.getElementById('timeOffEmployeePosition').value = employee?.dataset.jabatan || '';
            employeeType.value = employee?.dataset.type || '';
            if (invalidNpk) {
                npkError.textContent = 'NPK tidak ditemukan atau terdaftar lebih dari sekali. Pilih NPK karyawan yang valid.';
            }
            employeeNpk.classList.toggle('is-invalid', invalidNpk);
            employeeNpk.setCustomValidity(invalidNpk
                ? 'NPK tidak ditemukan atau terdaftar lebih dari sekali.'
                : '');
            npkError.classList.toggle('d-none', !invalidNpk);
        }

        employeeNpk.addEventListener('input', fillEmployeeFromNpk);
        employeeNpk.addEventListener('change', fillEmployeeFromNpk);
    </script>
@endsection