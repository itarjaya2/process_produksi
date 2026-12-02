@extends('layouts.main')

@section('page-title', 'Offboarding Karyawan')

@section('main-content')
    @php
        $oldForm = old('_form');
        $editingTask = $oldForm === 'edit-task'
            ? $offboardingTasks->firstWhere('id', (int) old('_edit_task_id'))
            : null;
        $reopenModal = $errors->any()
            ? match ($oldForm) {
                'create-task' => 'createOffboardingTaskModal',
                'edit-task' => $editingTask ? 'editOffboardingTaskModal' : null,
                default => null,
            }
            : null;
    @endphp

    <style>
        .offboarding-card {
            overflow: hidden;
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            box-shadow: var(--bs-box-shadow-sm);
        }

        .offboarding-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 8px 12px;
            background: var(--bs-paper-bg);
        }

        .offboarding-toolbar-note {
            display: flex;
            flex: 1 1 240px;
            align-items: flex-start;
            gap: 6px;
            margin: 0;
            color: var(--bs-secondary-color);
            font-size: 11px;
        }

        .offboarding-toolbar-note i {
            margin-top: 2px;
            color: var(--bs-primary);
            font-size: 14px;
        }

        .offboarding-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 7px;
            border: 0;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .offboarding-task-count {
            display: inline-flex;
            min-width: 28px;
            min-height: 24px;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .offboarding-task-status {
            display: inline-flex;
            align-items: center;
            padding: 3px 7px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .offboarding-table-scroll {
            max-height: min(65vh, 560px);
            overflow-y: auto;
        }

        .offboarding-staff-search {
            flex: 0 1 280px;
            min-width: 220px;
        }

        .offboarding-staff-department {
            flex: 0 1 180px;
            min-width: 150px;
        }

        .offboarding-toolbar .form-control,
        .offboarding-toolbar .form-select {
            min-height: 32px;
            font-size: 12px;
        }

        .offboarding-toolbar .btn {
            font-size: 12px;
        }

        .offboarding-page-header {
            margin-bottom: 1rem !important;
        }

        .offboarding-page-header h4 {
            font-size: 20px;
            line-height: 1.3;
        }

        .offboarding-page-header p {
            font-size: 12px;
        }

        .offboarding-table th,
        .offboarding-table td {
            padding: 8px 10px;
            vertical-align: middle;
        }

        .offboarding-staff-table th:first-child,
        .offboarding-staff-table td:first-child {
            width: 44px;
            text-align: center;
        }

        .offboarding-staff-table th,
        .offboarding-staff-table td {
            padding-right: 8px;
            padding-left: 8px;
            white-space: nowrap;
        }

        .offboarding-staff-table th:nth-child(2),
        .offboarding-staff-table td:nth-child(2) {
            width: 180px;
        }

        .offboarding-staff-table th:nth-child(3),
        .offboarding-staff-table td:nth-child(3) {
            width: 100px;
        }

        .offboarding-staff-table th:nth-child(4),
        .offboarding-staff-table td:nth-child(4) {
            width: 75px;
        }

        .offboarding-staff-table th:nth-child(5),
        .offboarding-staff-table td:nth-child(5) {
            width: 150px;
        }

        .offboarding-staff-table th:nth-child(6),
        .offboarding-staff-table td:nth-child(6) {
            width: 135px;
        }

        .offboarding-staff-table th:nth-child(7),
        .offboarding-staff-table td:nth-child(7) {
            width: 145px;
        }

        .offboarding-staff-table th:nth-child(8),
        .offboarding-staff-table td:nth-child(8) {
            width: 150px;
        }

        .offboarding-staff-table th:nth-child(9),
        .offboarding-staff-table td:nth-child(9) {
            width: 100px;
        }

        .offboarding-staff-table th:nth-child(10),
        .offboarding-staff-table td:nth-child(10) {
            width: 56px;
        }

        .offboarding-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
            border-bottom: 1px solid var(--bs-border-color);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .offboarding-table > tbody > tr > td {
            border-bottom: 1px solid var(--bs-border-color);
            font-size: 11px;
            line-height: 1.35;
        }

        .offboarding-table .badge {
            font-size: 10px;
        }

        .offboarding-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .offboarding-staff-table > tbody > tr[data-offboarding-staff-row] {
            cursor: pointer;
        }

        .offboarding-staff-table > tbody > tr[data-offboarding-staff-row]:focus-visible {
            outline: 2px solid var(--bs-primary);
            outline-offset: -2px;
        }

        .offboarding-table .employee-link {
            color: var(--bs-heading-color);
            font-weight: 600;
            text-decoration: none;
        }

        .offboarding-table .employee-link:hover {
            color: var(--bs-primary);
        }

        .offboarding-empty {
            padding: 32px 16px !important;
            text-align: center;
            font-size: 11px;
        }

        .offboarding-empty-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            border-radius: 14px;
            font-size: 21px;
        }

        .offboarding-action-btn {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .offboarding-row-actions form {
            margin: 0;
            display: inline-flex;
        }

        .offboarding-tabs-wrap {
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .offboarding-tabs {
            flex-wrap: nowrap;
            min-width: max-content;
            gap: 4px;
            margin: 0;
            border: 0;
        }

        .offboarding-tabs .nav-link {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            color: var(--bs-secondary-color);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .offboarding-tabs .nav-link {
            border: 0;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            background: transparent;
        }

        .offboarding-tabs .nav-link.active {
            border-bottom-color: var(--bs-primary);
            box-shadow: none;
            color: var(--bs-primary);
        }

        .offboarding-task-table th:first-child {
            width: 55%;
        }

        @media (max-width: 575.98px) {
            .offboarding-toolbar {
                padding: 8px 10px;
            }

            .offboarding-toolbar .btn {
                width: 100%;
                min-height: 44px;
            }

            .offboarding-toolbar .form-control,
            .offboarding-toolbar .form-select {
                min-height: 40px;
            }

            .offboarding-staff-search {
                flex: 1 1 100%;
                min-width: 0;
            }

            .offboarding-staff-department {
                flex: 1 1 100%;
                min-width: 0;
            }

            .offboarding-table.offboarding-task-table > thead > tr > th {
                font-size: 10px;
                letter-spacing: 0;
                white-space: normal;
            }

            .offboarding-task-table th:first-child {
                width: 40%;
            }

            .offboarding-tabs .nav-link {
                min-height: 40px;
                padding: 8px 10px;
            }

            .offboarding-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        /* ===== Modal progres ===== */
        #offboardingProgressModal .modal-dialog {
            max-width: 460px;
        }

        #offboardingProgressModal .modal-content {
            overflow: hidden;
            border: 0;
            border-radius: 14px;
            box-shadow: var(--bs-box-shadow-lg);
        }

        .opm-header {
            align-items: center;
            gap: 12px;
            padding: 20px 20px 0;
            border: 0;
        }

        .opm-avatar {
            display: inline-flex;
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 13px;
            font-weight: 700;
        }

        .opm-identity {
            flex: 1 1 auto;
            min-width: 0;
        }

        .opm-name {
            overflow-wrap: anywhere;
            color: var(--bs-heading-color);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }

        .opm-meta {
            margin: 2px 0 0;
            color: var(--bs-secondary-color);
            font-size: 12px;
        }

        #offboardingProgressModal .modal-body {
            padding: 18px 20px 12px;
        }

        #offboardingProgressSummary {
            color: var(--bs-secondary-color);
            font-size: 12px;
        }

        #offboardingProgressPercent {
            font-size: 14px;
            font-weight: 700;
        }

        #offboardingProgressModal .progress {
            height: 6px;
            border-radius: 20px;
        }

        #offboardingProgressTasks {
            margin-top: 12px;
        }

        #offboardingProgressTasks .list-group-item {
            justify-content: flex-start !important;
            gap: 10px !important;
            padding: 11px 0 !important;
            border-width: 0 0 1px;
            border-color: var(--bs-border-color);
            background: transparent;
        }

        #offboardingProgressTasks .list-group-item:last-child {
            border-bottom: 0;
        }

        #offboardingProgressTasks .list-group-item > span:first-child {
            flex: 1 1 auto;
            min-width: 0;
            overflow-wrap: anywhere;
            color: var(--bs-heading-color);
            font-size: 13px;
        }

        /* Penanda status di depan setiap task */
        #offboardingProgressTasks .list-group-item:has(.badge)::before {
            content: "";
            display: inline-flex;
            flex: 0 0 18px;
            width: 18px;
            height: 18px;
            align-items: center;
            justify-content: center;
            border: 1.5px solid var(--bs-border-color);
            border-radius: 50%;
            font-size: 11px;
            font-weight: 700;
        }

        #offboardingProgressTasks .list-group-item:has(.bg-label-success)::before {
            content: "\2713";
            border: 0;
            background: var(--bs-success);
            color: var(--bs-white);
        }

        #offboardingProgressTasks .badge {
            flex-shrink: 0;
            font-size: 10px;
            text-transform: none;
        }

        /* Task selesai cukup ditandai centang (teksnya tetap terbaca pembaca layar) */
        #offboardingProgressTasks .badge.bg-label-success {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        /* ===== Animasi halus ===== */
        @media (prefers-reduced-motion: no-preference) {
            .offboarding-card {
                animation: offboardingRise .35s ease-out backwards;
            }

            .offboarding-card .tab-pane.fade {
                transition: opacity .2s ease;
            }

            .offboarding-card .btn,
            .offboarding-card .nav-link,
            .offboarding-card .employee-link {
                transition: color .18s ease, background-color .18s ease, border-color .18s ease,
                    box-shadow .18s ease, transform .18s ease;
            }

            .offboarding-card .btn:hover:not(:disabled) {
                transform: translateY(-1px);
            }

            .offboarding-card .btn:active:not(:disabled) {
                transform: translateY(0);
            }

            .offboarding-table > tbody > tr {
                transition: background-color .18s ease;
            }

            .offboarding-table .progress-bar {
                transform-origin: left;
                animation: offboardingGrow .6s ease-out backwards;
            }

            #offboardingProgressModal.fade .modal-dialog,
            #createOffboardingTaskModal.fade .modal-dialog,
            #editOffboardingTaskModal.fade .modal-dialog {
                transform: translateY(12px) scale(.98);
                transition: transform .22s ease-out;
            }

            #offboardingProgressModal.show .modal-dialog,
            #createOffboardingTaskModal.show .modal-dialog,
            #editOffboardingTaskModal.show .modal-dialog {
                transform: none;
            }

            #offboardingProgressModal .progress-bar {
                transition: width .65s cubic-bezier(.22, .8, .3, 1);
            }

            #offboardingProgressTasks .list-group-item {
                animation: offboardingRise .28s ease-out backwards;
                animation-delay: .22s;
            }

            #offboardingProgressTasks .list-group-item:nth-child(1) { animation-delay: .06s; }
            #offboardingProgressTasks .list-group-item:nth-child(2) { animation-delay: .1s; }
            #offboardingProgressTasks .list-group-item:nth-child(3) { animation-delay: .14s; }
            #offboardingProgressTasks .list-group-item:nth-child(4) { animation-delay: .18s; }
        }

        @keyframes offboardingRise {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
        }

        @keyframes offboardingGrow {
            from {
                transform: scaleX(0);
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y hrd-offboarding-page">
        <div class="offboarding-page-header d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bx bx-user-minus me-2 text-primary" aria-hidden="true"></i>Offboarding Karyawan
                </h4>
                <p class="text-muted mb-0">Kelola task dan pantau karyawan yang sedang offboarding.</p>
            </div>
        </div>

        @include('role.hrd.partials.employee-navigation', [
            'activeSection' => 'offboarding',
            'activeEmployeeType' => null,
        ])

        @if (session('success'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && ! $reopenModal)
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card offboarding-card">
        <div class="offboarding-tabs-wrap border-bottom px-2 pt-1">
            <ul class="nav nav-tabs offboarding-tabs" role="tablist" aria-label="Bagian offboarding">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="offboardingStaffTab" data-bs-toggle="tab"
                        data-bs-target="#offboardingStaffPanel" type="button" role="tab"
                        aria-controls="offboardingStaffPanel" aria-selected="true">
                        <i class="bx bx-user-minus" aria-hidden="true"></i>
                        Karyawan dalam proses
                        <span class="badge bg-label-primary offboarding-count">{{ $offboardingStaffs->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="offboardingTasksTab" data-bs-toggle="tab"
                        data-bs-target="#offboardingTasksPanel" type="button" role="tab"
                        aria-controls="offboardingTasksPanel" aria-selected="false">
                        <i class="bx bx-list-check" aria-hidden="true"></i>
                        Task Offboarding
                        <span class="badge bg-label-primary offboarding-count">{{ $offboardingTasks->count() }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content p-0 shadow-none">
        <div class="tab-pane fade show active" id="offboardingStaffPanel" role="tabpanel"
            aria-labelledby="offboardingStaffTab" tabindex="0">
        <section aria-labelledby="offboardingStaffHeading">
            <div class="offboarding-toolbar border-bottom">
                <h5 class="visually-hidden" id="offboardingStaffHeading">Karyawan dalam proses</h5>
                <p class="offboarding-toolbar-note"><i class="bx bx-info-circle" aria-hidden="true"></i>Pantau progres checklist setiap karyawan yang sedang offboarding.</p>
                <div class="offboarding-staff-search">
                    <label class="visually-hidden" for="offboardingStaffSearch">Cari karyawan berdasarkan nama atau NPK</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search" aria-hidden="true"></i></span>
                        <input type="search" class="form-control" id="offboardingStaffSearch"
                            placeholder="Cari nama atau NPK" autocomplete="off">
                    </div>
                </div>
                <div class="offboarding-staff-department">
                    <label class="visually-hidden" for="offboardingStaffDepartment">Filter berdasarkan Dept</label>
                    <select class="form-select" id="offboardingStaffDepartment">
                        <option value="__all__">Semua Dept</option>
                        @foreach ($staffDepartments as $department)
                            <option value="{{ $department }}">{{ $department }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="table-responsive offboarding-table-scroll" role="region"
                aria-label="Karyawan dalam proses offboarding" tabindex="0">
                <table id="offboardingStaffTable" class="table table-hover mb-0 align-middle offboarding-table offboarding-staff-table">
                    <caption class="visually-hidden">Daftar karyawan dalam proses offboarding</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col">Karyawan</th>
                            <th scope="col">NPK</th>
                            <th scope="col">Dept</th>
                            <th scope="col">Jabatan</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Hari Kerja Terakhir</th>
                            <th scope="col">Progres Task</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end pe-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offboardingStaffs as $staff)
                            @php
                                $isStaff = $staff->employee_type === 'staff';
                                $taskProgress = $staff->tasks_count > 0
                                    ? (int) round(($staff->tasks_completed_count / $staff->tasks_count) * 100)
                                    : 0;
                                $progressTasks = $staff->offboardingAssignments->map(fn ($assignment) => [
                                    'name' => $assignment->offboardingTask?->nama_task ?: 'Task tidak ditemukan',
                                    'status' => $assignment->status,
                                ])->values();
                                $approvalReady = $staff->tasks_count > 0
                                    && $staff->tasks_completed_count === $staff->tasks_count;
                                $lastWorkingDay = $staff->kontrak_berakhir
                                    ? \Carbon\Carbon::parse($staff->kontrak_berakhir)->startOfDay()
                                    : null;
                                $canApprove = $approvalReady && $lastWorkingDay && ! $lastWorkingDay->isFuture();
                            @endphp
                            <tr data-offboarding-staff-row tabindex="0"
                                aria-label="Lihat progres offboarding {{ $staff->nama }}"
                                data-staff-name="{{ $staff->nama }}"
                                data-staff-npk="{{ $staff->npk }}"
                                data-staff-department="{{ $staff->departement }}">
                                <td class="text-muted offboarding-staff-row-number">{{ $loop->iteration }}</td>
                                <td class="ps-2">
                                    <a href="{{ $isStaff ? route('staff.show', $staff) : route('karyawan.show', $staff) }}"
                                        class="employee-link">{{ $staff->nama }}</a>
                                    <div class="small text-muted">{{ $isStaff ? 'Staff' : 'Non Staff' }}</div>
                                </td>
                                <td>{{ $staff->npk ?: '—' }}</td>
                                <td>{{ $staff->departement ?: 'Belum diisi' }}</td>
                                <td>{{ $staff->jabatan ?: 'Belum diisi' }}</td>
                                <td class="text-nowrap">
                                    {{ $staff->offboardingRecord?->tanggal_pengajuan?->format('d M Y') ?: '—' }}
                                </td>
                                <td class="text-nowrap">{{ $lastWorkingDay?->format('d M Y') ?: '—' }}</td>
                                <td style="min-width:150px">
                                    @if ($staff->tasks_count > 0)
                                        <div class="small mb-1">{{ $staff->tasks_completed_count }}/{{ $staff->tasks_count }} task ({{ $taskProgress }}%)</div>
                                        <div class="progress" style="height:6px" role="progressbar"
                                            aria-label="Progress offboarding {{ $staff->nama }}"
                                            aria-valuenow="{{ $taskProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-primary" style="width:{{ $taskProgress }}%"></div>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada task</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-primary">Offboarding</span>
                                </td>
                                <td class="text-end text-nowrap pe-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary offboarding-action-btn"
                                        data-bs-toggle="modal" data-bs-target="#offboardingProgressModal"
                                        data-staff-name="{{ $staff->nama }}"
                                        data-staff-npk="{{ $staff->npk ?: 'NPK belum diisi' }}"
                                        data-staff-department="{{ $staff->departement ?: 'Belum diisi' }}"
                                        data-staff-position="{{ $staff->jabatan ?: 'Belum diisi' }}"
                                        data-completed="{{ $staff->tasks_completed_count }}"
                                        data-total="{{ $staff->tasks_count }}"
                                        data-progress="{{ $taskProgress }}"
                                        data-tasks="{{ $progressTasks->toJson() }}"
                                        data-approval-ready="{{ $approvalReady ? '1' : '0' }}"
                                        data-can-approve="{{ $canApprove ? '1' : '0' }}"
                                        data-last-working-day="{{ $lastWorkingDay?->format('d M Y') ?: '' }}"
                                        data-approve-url="{{ $isStaff ? route('offboarding.staff.approve', $staff) : route('offboarding.karyawan.approve', $staff) }}"
                                        title="Lihat progres {{ $staff->nama }}"
                                        aria-label="Lihat progres offboarding {{ $staff->nama }}">
                                        <i class="bx bx-show" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="offboarding-empty">
                                    <span class="offboarding-empty-icon bg-label-primary text-primary" aria-hidden="true"><i class="bx bx-user-check"></i></span>
                                    <div class="fw-semibold text-body mb-1">Belum ada karyawan dalam proses offboarding</div>
                                    <div class="small text-muted">Mulai proses dari profil karyawan setelah menerima pemberitahuan pengunduran diri.</div>
                                    <a href="{{ route('karyawan.index') }}" class="btn btn-outline-primary btn-sm mt-3">Buka daftar karyawan</a>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="offboardingStaffNoResults" class="d-none">
                            <td colspan="10" class="text-center py-4 text-muted">
                                Tidak ada karyawan yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        </div>

        <div class="tab-pane fade" id="offboardingTasksPanel" role="tabpanel"
            aria-labelledby="offboardingTasksTab" tabindex="0">
        <section aria-labelledby="offboardingTasksHeading">
            <div class="offboarding-toolbar border-bottom">
                <h5 class="visually-hidden" id="offboardingTasksHeading">Checklist task offboarding</h5>
                <p class="offboarding-toolbar-note"><i class="bx bx-info-circle" aria-hidden="true"></i>Task aktif otomatis diberikan saat proses offboarding dimulai.</p>
                <button type="button" class="btn btn-primary btn-sm flex-shrink-0" data-bs-toggle="modal"
                    data-bs-target="#createOffboardingTaskModal">
                    <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Task
                </button>
            </div>
            <div class="table-responsive offboarding-table-scroll" role="region"
                aria-label="Daftar checklist task offboarding" tabindex="0">
                <table class="table table-hover offboarding-table offboarding-task-table mb-0">
                    <caption class="visually-hidden">Daftar checklist task offboarding</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Nama Task</th>
                            <th scope="col" class="text-center">Total Penugasan</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offboardingTasks as $task)
                            <tr>
                                <td class="fw-semibold">{{ $task->nama_task }}</td>
                                <td class="text-center">
                                    <span class="badge bg-label-primary offboarding-task-count">
                                        <i class="bx bx-user" aria-hidden="true"></i>{{ $task->assignments_count }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($task->is_active)
                                        <span class="badge bg-label-success offboarding-task-status">Aktif</span>
                                    @else
                                        <span class="badge bg-label-secondary offboarding-task-status">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-1 offboarding-row-actions">
                                        <button type="button" class="btn btn-sm btn-outline-primary offboarding-action-btn"
                                            data-edit-task data-url="{{ route('offboarding.tasks.update', $task) }}"
                                            data-name="{{ $task->nama_task }}"
                                            title="Edit {{ $task->nama_task }}"
                                            aria-label="Edit {{ $task->nama_task }}">
                                            <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                        </button>
                                        <form action="{{ route('offboarding.tasks.toggle', $task) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary offboarding-action-btn"
                                                title="{{ $task->is_active ? 'Nonaktifkan task' : 'Aktifkan task' }}"
                                                aria-label="{{ $task->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $task->nama_task }}">
                                                <i class="bx {{ $task->is_active ? 'bx-toggle-left' : 'bx-toggle-right' }}"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="offboarding-empty">
                                    <span class="offboarding-empty-icon bg-label-primary text-primary" aria-hidden="true"><i class="bx bx-clipboard"></i></span>
                                    <div class="fw-semibold text-body mb-1">Belum ada task offboarding</div>
                                    <div class="small text-muted">Tambahkan checklist tugas yang perlu diperiksa HR.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        </div>
        </div>
        </div>
    </div>

    <div class="modal fade" id="offboardingProgressModal" tabindex="-1"
        aria-labelledby="offboardingProgressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header opm-header">
                    <span class="opm-avatar bg-label-primary text-primary" id="opmAvatar" aria-hidden="true"></span>
                    <div class="opm-identity">
                        <h5 class="visually-hidden" id="offboardingProgressModalLabel">Progres Offboarding</h5>
                        <div class="opm-name" id="opmName"></div>
                        <p class="opm-meta" id="offboardingProgressStaffMeta"></p>
                    </div>
                    <button type="button" class="btn-close m-0 align-self-start" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span id="offboardingProgressSummary"></span>
                        <span id="offboardingProgressPercent" class="text-primary"></span>
                    </div>
                    <div class="progress" role="progressbar"
                        aria-label="Progres offboarding" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-primary" id="offboardingProgressBar" style="width: 0%"></div>
                    </div>
                    <ul class="list-group list-group-flush" id="offboardingProgressTasks"
                        aria-label="Rincian task"></ul>
                    <div class="d-none border-top mt-3 pt-3" id="offboardingApprovalSection" aria-live="polite">
                        <p class="small text-muted mb-2" id="offboardingApprovalMessage"></p>
                        <form id="offboardingApprovalForm" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary w-100" id="offboardingApprovalButton" disabled>
                                <i class="bx bx-check-circle me-1" aria-hidden="true"></i>Setujui Offboarding
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createOffboardingTaskModal" tabindex="-1" aria-labelledby="createOffboardingTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('offboarding.tasks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_form" value="create-task">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createOffboardingTaskModalLabel">Tambah Task Offboarding</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label for="offboardingTaskName" class="form-label">Nama task <span class="text-danger">*</span></label>
                        <input id="offboardingTaskName" name="nama_task" class="form-control @error('nama_task') is-invalid @enderror"
                            value="{{ old('nama_task') }}" maxlength="255" required>
                        @error('nama_task')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Contoh: pengembalian kartu akses atau penyerahan dokumen kerja.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editOffboardingTaskModal" tabindex="-1" aria-labelledby="editOffboardingTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editOffboardingTaskForm" method="POST" action="{{ $editingTask ? route('offboarding.tasks.update', $editingTask) : '' }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit-task">
                    <input type="hidden" name="_edit_task_id" id="editOffboardingTaskId" value="{{ $editingTask?->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editOffboardingTaskModalLabel">Edit Task Offboarding</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <label for="editOffboardingTaskName" class="form-label">Nama task <span class="text-danger">*</span></label>
                        <input id="editOffboardingTaskName" name="nama_task" class="form-control @error('nama_task') is-invalid @enderror"
                            value="{{ old('nama_task', $editingTask?->nama_task) }}" maxlength="255" required>
                        @error('nama_task')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const offboardingStaffSearch = document.getElementById('offboardingStaffSearch');
        const offboardingStaffDepartment = document.getElementById('offboardingStaffDepartment');
        const offboardingStaffRows = Array.from(
            document.querySelectorAll('#offboardingStaffTable [data-offboarding-staff-row]')
        );
        const offboardingNoResults = document.getElementById('offboardingStaffNoResults');

        offboardingStaffRows.forEach(function (row) {
            const progressButton = row.querySelector('.offboarding-action-btn');

            row.addEventListener('click', function (event) {
                if (event.target.closest('a, button, input, select, textarea, label')) {
                    return;
                }

                progressButton.click();
            });

            row.addEventListener('keydown', function (event) {
                if (event.target !== row || (event.key !== 'Enter' && event.key !== ' ')) {
                    return;
                }

                event.preventDefault();
                progressButton.click();
            });
        });

        function filterOffboardingStaffRows() {
            const searchTerm = offboardingStaffSearch.value.trim().toLocaleLowerCase();
            const selectedDepartment = offboardingStaffDepartment.value;
            let visibleRows = 0;

            offboardingStaffRows.forEach(function (row) {
                const searchableText = [row.dataset.staffName || '', row.dataset.staffNpk || '']
                    .join(' ')
                    .toLocaleLowerCase();
                const matchesSearch = searchableText.includes(searchTerm);
                const matchesDepartment = selectedDepartment === '__all__'
                    || row.dataset.staffDepartment === selectedDepartment;
                const matches = matchesSearch && matchesDepartment;

                row.classList.toggle('d-none', !matches);
                if (matches) {
                    visibleRows += 1;
                    row.querySelector('.offboarding-staff-row-number').textContent = visibleRows;
                }
            });

            offboardingNoResults.classList.toggle(
                'd-none',
                offboardingStaffRows.length === 0 || visibleRows > 0
            );
        }

        offboardingStaffSearch.addEventListener('input', filterOffboardingStaffRows);
        offboardingStaffDepartment.addEventListener('change', filterOffboardingStaffRows);

        const offboardingProgressModal = document.getElementById('offboardingProgressModal');
        offboardingProgressModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const staffName = button.dataset.staffName;
            const completed = Number(button.dataset.completed);
            const total = Number(button.dataset.total);
            const progress = Number(button.dataset.progress);
            const tasks = JSON.parse(button.dataset.tasks);
            const progressElement = offboardingProgressModal.querySelector('[role="progressbar"]');
            const progressList = document.getElementById('offboardingProgressTasks');
            const approvalSection = document.getElementById('offboardingApprovalSection');
            const approvalForm = document.getElementById('offboardingApprovalForm');
            const approvalButton = document.getElementById('offboardingApprovalButton');
            const approvalMessage = document.getElementById('offboardingApprovalMessage');
            const approvalReady = button.dataset.approvalReady === '1';
            const canApprove = button.dataset.canApprove === '1';

            document.getElementById('offboardingProgressModalLabel').textContent = 'Progres Offboarding - ' + staffName;
            document.getElementById('offboardingProgressStaffMeta').textContent = [
                button.dataset.staffNpk,
                button.dataset.staffDepartment,
                button.dataset.staffPosition,
            ].join(' | ');
            document.getElementById('offboardingProgressSummary').textContent = completed + ' dari ' + total + ' task selesai';
            document.getElementById('offboardingProgressPercent').textContent = progress + '%';
            progressElement.setAttribute('aria-valuenow', progress);
            document.getElementById('offboardingProgressBar').style.width = progress + '%';
            approvalSection.classList.toggle('d-none', !approvalReady);
            approvalForm.action = button.dataset.approveUrl;
            approvalButton.disabled = !canApprove;
            approvalMessage.textContent = !approvalReady
                ? ''
                : canApprove
                    ? 'Semua task selesai. HR dapat menyetujui offboarding.'
                    : 'Semua task selesai. Persetujuan tersedia mulai ' + (button.dataset.lastWorkingDay || 'tanggal kerja terakhir') + '.';

            while (progressList.firstChild) {
                progressList.removeChild(progressList.firstChild);
            }

            if (tasks.length === 0) {
                const emptyItem = document.createElement('li');
                emptyItem.className = 'list-group-item px-0 text-muted';
                emptyItem.textContent = 'Belum ada task yang ditugaskan.';
                progressList.appendChild(emptyItem);
                return;
            }

            tasks.forEach(function (task) {
                const isComplete = task.status === 'selesai';
                const taskItem = document.createElement('li');
                const taskName = document.createElement('span');
                const taskStatus = document.createElement('span');

                taskItem.className = 'list-group-item d-flex align-items-center justify-content-between gap-3 px-0';
                taskName.className = 'small';
                taskName.textContent = task.name;
                taskStatus.className = isComplete
                    ? 'badge bg-label-success'
                    : 'badge bg-label-warning';
                taskStatus.textContent = isComplete ? 'Selesai' : 'Belum selesai';

                taskItem.appendChild(taskName);
                taskItem.appendChild(taskStatus);
                progressList.appendChild(taskItem);
            });
        });

        document.getElementById('offboardingApprovalForm').addEventListener('submit', function (event) {
            if (!window.confirm('Setujui offboarding dan ubah status karyawan menjadi Tidak Aktif?')) {
                event.preventDefault();
            }
        });

        const editOffboardingTaskModal = document.getElementById('editOffboardingTaskModal');
        const editOffboardingTaskForm = document.getElementById('editOffboardingTaskForm');
        const editOffboardingTaskName = document.getElementById('editOffboardingTaskName');
        const editOffboardingTaskId = document.getElementById('editOffboardingTaskId');

        document.querySelectorAll('[data-edit-task]').forEach(function (button) {
            button.addEventListener('click', function () {
                editOffboardingTaskForm.action = button.dataset.url;
                editOffboardingTaskName.value = button.dataset.name;
                editOffboardingTaskId.value = button.dataset.url.split('/').pop();
                bootstrap.Modal.getOrCreateInstance(editOffboardingTaskModal).show();
            });
        });

        @if ($reopenModal)
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById(@json($reopenModal))).show();
            });
        @endif
    </script>

    <script>
        /* Khusus tampilan modal progres (tidak mengubah data atau proses simpan) */
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('offboardingProgressModal');
            const bar = document.getElementById('offboardingProgressBar');
            let targetWidth = '0%';

            modal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                const data = trigger.dataset;

                document.getElementById('opmName').textContent = data.staffName;
                document.getElementById('opmAvatar').textContent = data.staffName.trim().split(/\s+/)
                    .slice(0, 2).map(function (word) { return word.charAt(0).toUpperCase(); }).join('');

                // Bar mulai dari 0 lalu terisi setelah modal terbuka
                targetWidth = Number(data.progress) + '%';
                bar.style.width = '0%';
            });

            modal.addEventListener('shown.bs.modal', function () {
                bar.style.width = targetWidth;
            });
        });
    </script>
@endsection