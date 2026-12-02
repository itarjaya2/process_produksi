@extends('layouts.main')

@section('page-title', 'Onboarding Karyawan')

@section('main-content')
    @php
        $oldForm = old('_form');

        // Modal edit: dibuka ulang bila validasi gagal
        $editingTask = $oldForm === 'edit-task'
            ? $onboardingTasks->firstWhere('id', (int) old('_edit_task_id'))
            : null;

        $reopenModal = null;
        if ($errors->any()) {
            if ($oldForm === 'create-task') {
                $reopenModal = 'createTaskModal';
            } elseif ($oldForm === 'edit-task' && $editingTask) {
                $reopenModal = 'editTaskModal';
            }
        }
    @endphp

    <style>
        .onboarding-card {
            overflow: hidden;
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            box-shadow: var(--bs-box-shadow-sm);
        }

        .onboarding-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding: 8px 12px;
            background: var(--bs-paper-bg);
        }

        .onboarding-toolbar-note {
            display: flex;
            flex: 1 1 240px;
            align-items: flex-start;
            gap: 6px;
            margin: 0;
            color: var(--bs-secondary-color);
            font-size: 11px;
        }

        .onboarding-toolbar-note i {
            margin-top: 2px;
            color: var(--bs-primary);
            font-size: 14px;
        }

        .onboarding-count {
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

        .onboarding-table th,
        .onboarding-table td {
            padding: 8px 10px;
        }

        .onboarding-table .task-name {
            white-space: normal;
            min-width: 220px;
        }

        .onboarding-table .nowrap {
            white-space: nowrap;
        }

        .onboarding-staff-table-scroll {
            max-height: min(65vh, 560px);
            overflow-y: auto;
        }

        .onboarding-staff-search {
            flex: 0 1 280px;
            min-width: 220px;
        }

        .onboarding-toolbar .form-control,
        .onboarding-toolbar .form-select {
            min-height: 32px;
            font-size: 12px;
        }

        .onboarding-toolbar .btn {
            font-size: 12px;
        }

        .onboarding-page-header {
            margin-bottom: 1rem !important;
        }

        .onboarding-page-header h4 {
            font-size: 20px;
            line-height: 1.3;
        }

        .onboarding-page-header p {
            font-size: 12px;
        }

        .onboarding-staff-department {
            flex: 0 1 180px;
            min-width: 150px;
        }

        .onboarding-staff-table th:first-child,
        .onboarding-staff-table td:first-child {
            width: 56px;
            text-align: center;
        }

        .onboarding-staff-table th:nth-child(3),
        .onboarding-staff-table td:nth-child(3) {
            white-space: nowrap;
        }

        .onboarding-staff-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .onboarding-employee-link {
            color: var(--bs-heading-color);
            font-weight: 600;
            text-decoration: none;
        }

        .onboarding-employee-link:hover {
            color: var(--bs-primary);
        }

        .onboarding-table > thead > tr > th {
            border-top: 1px solid var(--bs-border-color);
            border-bottom: 1px solid var(--bs-border-color);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            vertical-align: middle;
        }

        .onboarding-table > tbody > tr > td {
            border-bottom: 1px solid var(--bs-border-color);
            font-size: 11px;
            line-height: 1.35;
            vertical-align: middle;
        }

        .onboarding-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .onboarding-staff-table > tbody > tr[data-onboarding-staff-row] {
            cursor: pointer;
        }

        .onboarding-staff-table > tbody > tr[data-onboarding-staff-row]:focus-visible {
            outline: 2px solid var(--bs-primary);
            outline-offset: -2px;
        }

        .onboarding-task-name {
            color: var(--bs-heading-color);
            font-weight: 600;
        }

        .onboarding-assignment-count {
            display: inline-flex;
            min-width: 28px;
            min-height: 24px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .onboarding-table .badge {
            font-size: 10px;
        }

        .onboarding-table .onboarding-assignment-count {
            font-size: 11px;
        }

        .onboarding-row-actions {
            align-items: center;
            gap: 4px;
        }

        .onboarding-row-actions form {
            margin: 0;
            display: inline-flex;
        }

        .onboarding-action-btn {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .onboarding-empty-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            border-radius: 14px;
            font-size: 21px;
        }

        .onboarding-tabs-wrap {
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .onboarding-tabs {
            flex-wrap: nowrap;
            min-width: max-content;
            gap: 4px;
            margin: 0;
            border: 0;
        }

        .onboarding-tabs .nav-link {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            gap: 6px;
            padding: 8px 10px;
            color: var(--bs-secondary-color);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .onboarding-tabs .nav-link {
            border: 0;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            background: transparent;
        }

        .onboarding-tabs .nav-link.active {
            border-bottom-color: var(--bs-primary);
            box-shadow: none;
            color: var(--bs-primary);
        }

        .onboarding-task-table th:first-child {
            width: 50%;
        }

        @media (max-width: 575.98px) {
            .onboarding-toolbar {
                padding: 8px 10px;
            }

            .onboarding-toolbar .btn {
                width: 100%;
                min-height: 44px;
            }

            .onboarding-toolbar .form-control,
            .onboarding-toolbar .form-select {
                min-height: 40px;
            }

            .onboarding-staff-search {
                flex: 1 1 100%;
                min-width: 0;
            }

            .onboarding-staff-department {
                flex: 1 1 100%;
                min-width: 0;
            }

            .onboarding-tabs .nav-link {
                min-height: 40px;
                padding: 8px 10px;
            }

            .onboarding-row-actions {
                justify-content: flex-start !important;
            }

            .onboarding-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        /* ===== Modal progres ===== */
        #onboardingProgressModal .modal-dialog {
            max-width: 460px;
        }

        #onboardingProgressModal .modal-content {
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

        #onboardingProgressModal .modal-body {
            padding: 18px 20px 12px;
        }

        #onboardingProgressSummary {
            color: var(--bs-secondary-color);
            font-size: 12px;
        }

        #onboardingProgressModal .progress {
            height: 6px;
            border-radius: 20px;
        }

        #onboardingProgressTasks {
            margin-top: 12px;
        }

        #onboardingProgressTasks .list-group-item {
            justify-content: flex-start !important;
            gap: 10px !important;
            padding: 11px 0 !important;
            border-width: 0 0 1px;
            border-color: var(--bs-border-color);
            background: transparent;
        }

        #onboardingProgressTasks .list-group-item:last-child {
            border-bottom: 0;
        }

        #onboardingProgressTasks .list-group-item > span:first-child {
            flex: 1 1 auto;
            min-width: 0;
            overflow-wrap: anywhere;
            color: var(--bs-heading-color);
            font-size: 13px;
        }

        /* Penanda status di depan setiap task */
        #onboardingProgressTasks .list-group-item:has(.badge)::before {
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

        #onboardingProgressTasks .list-group-item:has(.bg-label-success)::before {
            content: "\2713";
            border: 0;
            background: var(--bs-success);
            color: var(--bs-white);
        }

        #onboardingProgressTasks .badge {
            flex-shrink: 0;
            font-size: 10px;
            text-transform: none;
        }

        /* Task selesai cukup ditandai centang (teksnya tetap terbaca pembaca layar) */
        #onboardingProgressTasks .badge.bg-label-success {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        /* ===== Animasi halus ===== */
        @media (prefers-reduced-motion: no-preference) {
            .onboarding-card {
                animation: onboardingRise .35s ease-out backwards;
            }

            .onboarding-card .tab-pane.fade {
                transition: opacity .2s ease;
            }

            .onboarding-card .btn,
            .onboarding-card .nav-link,
            .onboarding-card .onboarding-employee-link {
                transition: color .18s ease, background-color .18s ease, border-color .18s ease,
                    box-shadow .18s ease, transform .18s ease;
            }

            .onboarding-card .btn:hover:not(:disabled) {
                transform: translateY(-1px);
            }

            .onboarding-card .btn:active:not(:disabled) {
                transform: translateY(0);
            }

            .onboarding-table > tbody > tr {
                transition: background-color .18s ease;
            }

            .onboarding-staff-table .progress-bar {
                transform-origin: left;
                animation: onboardingGrow .6s ease-out backwards;
            }

            #onboardingProgressModal.fade .modal-dialog,
            #createTaskModal.fade .modal-dialog,
            #editTaskModal.fade .modal-dialog {
                transform: translateY(12px) scale(.98);
                transition: transform .22s ease-out;
            }

            #onboardingProgressModal.show .modal-dialog,
            #createTaskModal.show .modal-dialog,
            #editTaskModal.show .modal-dialog {
                transform: none;
            }

            #onboardingProgressModal .progress-bar {
                transition: width .65s cubic-bezier(.22, .8, .3, 1);
            }

            #onboardingProgressTasks .list-group-item {
                animation: onboardingRise .28s ease-out backwards;
                animation-delay: .22s;
            }

            #onboardingProgressTasks .list-group-item:nth-child(1) { animation-delay: .06s; }
            #onboardingProgressTasks .list-group-item:nth-child(2) { animation-delay: .1s; }
            #onboardingProgressTasks .list-group-item:nth-child(3) { animation-delay: .14s; }
            #onboardingProgressTasks .list-group-item:nth-child(4) { animation-delay: .18s; }
        }

        @keyframes onboardingRise {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
        }

        @keyframes onboardingGrow {
            from {
                transform: scaleX(0);
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y hrd-onboarding-page">
        {{-- ================= Header ================= --}}
        <div class="onboarding-page-header d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bx bx-user-check me-2 text-primary" aria-hidden="true"></i>Onboarding Karyawan
                </h4>
                <p class="text-muted mb-0">Kelola task dan pantau karyawan yang sedang onboarding.</p>
            </div>
        </div>

        @include('role.hrd.partials.employee-navigation', [
            'activeSection' => 'onboarding',
            'activeEmployeeType' => null,
        ])

        {{-- ================= Notifikasi ================= --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && !$reopenModal)
            <div class="alert alert-danger alert-dismissible" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card onboarding-card">
        <div class="onboarding-tabs-wrap border-bottom px-2 pt-1">
            <ul class="nav nav-tabs onboarding-tabs" role="tablist" aria-label="Bagian onboarding">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="onboardingStaffTab" data-bs-toggle="tab"
                        data-bs-target="#onboardingStaffPanel" type="button" role="tab"
                        aria-controls="onboardingStaffPanel" aria-selected="true">
                        <i class="bx bx-user-check" aria-hidden="true"></i>
                        Karyawan dalam proses
                        <span class="badge bg-label-primary onboarding-count">{{ $onboardingStaffs->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="onboardingTasksTab" data-bs-toggle="tab"
                        data-bs-target="#onboardingTasksPanel" type="button" role="tab"
                        aria-controls="onboardingTasksPanel" aria-selected="false">
                        <i class="bx bx-list-check" aria-hidden="true"></i>
                        Task Onboarding
                        <span class="badge bg-label-primary onboarding-count">{{ $onboardingTasks->count() }}</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content p-0 shadow-none">
        <div class="tab-pane fade show active" id="onboardingStaffPanel" role="tabpanel"
            aria-labelledby="onboardingStaffTab" tabindex="0">
        <section aria-labelledby="onboardingStaffHeading">
            <div class="onboarding-toolbar border-bottom">
                <h5 class="visually-hidden" id="onboardingStaffHeading">Karyawan dalam proses</h5>
                <p class="onboarding-toolbar-note"><i class="bx bx-info-circle" aria-hidden="true"></i>Pantau progres checklist onboarding setiap karyawan.</p>
                <div class="onboarding-staff-search">
                    <label class="visually-hidden" for="onboardingStaffSearch">Cari karyawan berdasarkan nama atau NPK</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-search" aria-hidden="true"></i></span>
                        <input type="search" class="form-control" id="onboardingStaffSearch"
                            placeholder="Cari nama atau NPK" autocomplete="off">
                    </div>
                </div>
                <div class="onboarding-staff-department">
                    <label class="visually-hidden" for="onboardingStaffDepartment">Filter berdasarkan Dept</label>
                    <select class="form-select" id="onboardingStaffDepartment">
                        <option value="__all__">Semua Dept</option>
                        @foreach ($staffDepartments as $department)
                            <option value="{{ $department }}">{{ $department }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="table-responsive onboarding-staff-table-scroll" role="region"
                aria-label="Karyawan dalam proses onboarding" tabindex="0">
                <table id="onboardingStaffTable" class="table table-hover mb-0 align-middle onboarding-table onboarding-staff-table">
                    <caption class="visually-hidden">Daftar karyawan dalam proses onboarding</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col">No.</th>
                            <th scope="col" class="ps-3">Karyawan</th>
                            <th scope="col">NPK</th>
                            <th scope="col">Departemen</th>
                            <th scope="col">Jabatan</th>
                            <th scope="col">Progres Task</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($onboardingStaffs as $staff)
                            @php
                                $isStaff = $staff->employee_type === 'staff';
                                $taskProgress = $staff->tasks_count > 0
                                    ? (int) round(($staff->tasks_completed_count / $staff->tasks_count) * 100)
                                    : 0;
                                $progressTasks = $staff->onboardingAssignments->map(fn ($assignment) => [
                                    'name' => $assignment->onboardingTask?->nama_task ?: 'Task tidak ditemukan',
                                    'status' => $assignment->status,
                                ])->values();
                                $approvalReady = $staff->tasks_count > 0
                                    && $staff->tasks_completed_count === $staff->tasks_count;
                            @endphp
                            <tr data-onboarding-staff-row tabindex="0"
                                aria-label="Lihat progres onboarding {{ $staff->nama }}"
                                data-staff-name="{{ $staff->nama }}"
                                data-staff-npk="{{ $staff->npk }}"
                                data-staff-department="{{ $staff->departement }}">
                                <td class="text-muted onboarding-staff-row-number">{{ $loop->iteration }}</td>
                                <td class="ps-3">
                                    <a href="{{ $isStaff ? route('staff.show', $staff) : route('karyawan.show', $staff) }}"
                                        class="onboarding-employee-link">
                                        {{ $staff->nama }}
                                    </a>
                                    <div class="small text-muted">{{ $isStaff ? 'Staff' : 'Non Staff' }}</div>
                                </td>
                                <td>{{ $staff->npk ?: '—' }}</td>
                                <td>{{ $staff->departement ?: 'Belum diisi' }}</td>
                                <td>{{ $staff->jabatan ?: 'Belum diisi' }}</td>
                                <td style="min-width: 150px">
                                    @if ($staff->tasks_count > 0)
                                        <div class="small mb-1">{{ $staff->tasks_completed_count }}/{{ $staff->tasks_count }} task ({{ $taskProgress }}%)</div>
                                        <div class="progress" style="height: 6px" role="progressbar"
                                            aria-label="Progres onboarding {{ $staff->nama }}"
                                            aria-valuenow="{{ $taskProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-primary" style="width: {{ $taskProgress }}%"></div>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada task</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-label-primary">Onboarding</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-primary onboarding-action-btn"
                                        data-bs-toggle="modal" data-bs-target="#onboardingProgressModal"
                                        data-staff-name="{{ $staff->nama }}"
                                        data-staff-npk="{{ $staff->npk ?: 'NPK belum diisi' }}"
                                        data-staff-department="{{ $staff->departement ?: 'Belum diisi' }}"
                                        data-staff-position="{{ $staff->jabatan ?: 'Belum diisi' }}"
                                        data-completed="{{ $staff->tasks_completed_count }}"
                                        data-total="{{ $staff->tasks_count }}"
                                        data-progress="{{ $taskProgress }}"
                                        data-tasks="{{ $progressTasks->toJson() }}"
                                        data-approval-ready="{{ $approvalReady ? '1' : '0' }}"
                                        data-approve-url="{{ $isStaff ? route('onboarding.staff.approve', $staff) : route('onboarding.karyawan.approve', $staff) }}"
                                        title="Lihat progres {{ $staff->nama }}"
                                        aria-label="Lihat progres onboarding {{ $staff->nama }}">
                                        <i class="bx bx-show" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <span class="onboarding-empty-icon bg-label-primary text-primary" aria-hidden="true"><i class="bx bx-user-check"></i></span>
                                    <div class="fw-semibold text-body mb-1">Belum ada karyawan dalam proses onboarding</div>
                                    <div class="small text-muted">Karyawan berstatus onboarding akan muncul di bagian ini.</div>
                                    <a href="{{ route('karyawan.index') }}" class="btn btn-outline-primary btn-sm mt-3">
                                        Buka daftar karyawan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="onboardingStaffNoResults" class="d-none">
                            <td colspan="8" class="text-center py-4 text-muted">
                                Tidak ada karyawan yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        </div>

        {{-- ================= Daftar task onboarding ================= --}}
        <div class="tab-pane fade" id="onboardingTasksPanel" role="tabpanel"
            aria-labelledby="onboardingTasksTab" tabindex="0">
        <section aria-label="Daftar task onboarding">
            <div class="onboarding-toolbar border-bottom">
                <h5 class="visually-hidden">Daftar Task</h5>
                <p class="onboarding-toolbar-note"><i class="bx bx-info-circle" aria-hidden="true"></i>Task yang perlu diselesaikan karyawan baru selama masa onboarding.</p>
                <button type="button" class="btn btn-primary btn-sm flex-shrink-0" data-bs-toggle="modal"
                    data-bs-target="#createTaskModal">
                    <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Task Onboarding
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle onboarding-table onboarding-task-table">
                    <caption class="visually-hidden">Daftar task onboarding karyawan</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Nama Task</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-center">Karyawan Onboarding</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($onboardingTasks as $task)
                            <tr>
                                <td class="ps-4 task-name">
                                    <span class="onboarding-task-name {{ $task->is_active ? '' : 'text-muted' }}">
                                        {{ $task->nama_task }}
                                    </span>
                                </td>
                                <td class="nowrap text-center">
                                    <span class="{{ $task->is_active ? 'badge bg-label-success' : 'badge bg-label-secondary' }}"
                                        title="{{ $task->is_active ? 'Dapat ditambahkan ke karyawan onboarding' : 'Tidak dapat ditambahkan ke karyawan baru' }}">
                                        {{ $task->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="nowrap text-center">
                                    <span class="badge bg-label-primary onboarding-assignment-count">
                                        <i class="bx bx-user" aria-hidden="true"></i>{{ $task->assignments_count }} karyawan
                                    </span>
                                </td>
                                <td class="text-end pe-4 nowrap">
                                    <div class="d-inline-flex justify-content-end onboarding-row-actions">
                                        <button type="button" class="btn btn-sm btn-outline-primary onboarding-action-btn"
                                            data-bs-toggle="modal" data-bs-target="#editTaskModal"
                                            data-url="{{ route('onboarding.tasks.update', $task) }}"
                                            data-id="{{ $task->id }}"
                                            data-name="{{ $task->nama_task }}"
                                            aria-label="Edit {{ $task->nama_task }}" title="Edit task">
                                            <i class="bx bx-edit-alt" aria-hidden="true"></i>
                                        </button>
                                        <form action="{{ route('onboarding.tasks.toggle', $task) }}" method="POST" data-loading>
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary onboarding-action-btn"
                                                aria-label="{{ $task->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $task->nama_task }}"
                                                title="{{ $task->is_active ? 'Nonaktifkan task' : 'Aktifkan task' }}">
                                                <i class="bx {{ $task->is_active ? 'bx-toggle-left' : 'bx-toggle-right' }}"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <span class="onboarding-empty-icon bg-label-primary text-primary" aria-hidden="true"><i class="bx bx-clipboard"></i></span>
                                    <div class="text-muted">Belum ada task onboarding. Tambahkan task yang perlu diselesaikan karyawan baru.</div>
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

    <div class="modal fade" id="onboardingProgressModal" tabindex="-1"
        aria-labelledby="onboardingProgressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header opm-header">
                    <span class="opm-avatar bg-label-primary text-primary" id="opmAvatar" aria-hidden="true"></span>
                    <div class="opm-identity">
                        <h5 class="visually-hidden" id="onboardingProgressModalLabel">Progres Onboarding</h5>
                        <div class="opm-name" id="opmName"></div>
                        <p class="opm-meta" id="onboardingProgressStaffMeta"></p>
                    </div>
                    <button type="button" class="btn-close m-0 align-self-start" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span id="onboardingProgressSummary"></span>
                        <span id="onboardingProgressPercent" class="text-primary"></span>
                    </div>
                    <div class="progress" role="progressbar"
                        aria-label="Progres onboarding" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-primary" id="onboardingProgressBar" style="width: 0%"></div>
                    </div>
                    <ul class="list-group list-group-flush" id="onboardingProgressTasks"
                        aria-label="Rincian task"></ul>
                    <div class="d-none border-top mt-3 pt-3" id="onboardingApprovalSection" aria-live="polite">
                        <p class="small text-muted mb-2" id="onboardingApprovalMessage"></p>
                        <form id="onboardingApprovalForm" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary w-100" id="onboardingApprovalButton" disabled>
                                <i class="bx bx-check-circle me-1" aria-hidden="true"></i>Setujui &amp; Jadikan Aktif
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= Modal: Tambah Task Onboarding ================= --}}
    <div class="modal fade" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('onboarding.tasks.store') }}" method="POST" data-loading>
                    @csrf
                    <input type="hidden" name="_form" value="create-task">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="createTaskModalLabel">Tambah Task Onboarding</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any() && $oldForm === 'create-task')
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                        <label for="nama_task" class="form-label">Nama task</label>
                        <input type="text" name="nama_task" id="nama_task" class="form-control" maxlength="255"
                            placeholder="Contoh: Penandatanganan kontrak kerja"
                            value="{{ $oldForm === 'create-task' ? old('nama_task') : '' }}" required>
                        <div class="form-text">Task ini nantinya dapat ditambahkan ke karyawan yang sedang onboarding.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= Modal: Edit Task Onboarding (satu modal dipakai semua baris) ================= --}}
    <div class="modal fade" id="editTaskModal" tabindex="-1" aria-labelledby="editTaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editTaskForm" method="POST" data-loading
                    action="{{ $editingTask ? route('onboarding.tasks.update', $editingTask) : '' }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form" value="edit-task">
                    <input type="hidden" name="_edit_task_id" id="editTaskId" value="{{ $editingTask?->id }}">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="editTaskModalLabel">Edit Task Onboarding</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any() && $oldForm === 'edit-task')
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                        <label for="editTaskName" class="form-label">Nama task</label>
                        <input type="text" name="nama_task" id="editTaskName" class="form-control" maxlength="255"
                            value="{{ $oldForm === 'edit-task' ? old('nama_task', $editingTask?->nama_task) : '' }}" required>
                        <div class="form-text">Perubahan nama akan terlihat pada semua karyawan yang memiliki task ini.</div>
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
        document.addEventListener('DOMContentLoaded', function () {
            const createModal = document.getElementById('createTaskModal');
            const editModal = document.getElementById('editTaskModal');
            const progressModal = document.getElementById('onboardingProgressModal');
            const staffSearch = document.getElementById('onboardingStaffSearch');
            const staffDepartment = document.getElementById('onboardingStaffDepartment');
            const staffRows = Array.from(document.querySelectorAll('#onboardingStaffTable [data-onboarding-staff-row]'));
            const noStaffResults = document.getElementById('onboardingStaffNoResults');

            staffRows.forEach(function (row) {
                const progressButton = row.querySelector('.onboarding-action-btn');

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

            function filterStaffRows() {
                const searchTerm = staffSearch.value.trim().toLocaleLowerCase();
                const selectedDepartment = staffDepartment.value;
                let visibleRows = 0;

                staffRows.forEach(function (row) {
                    const searchableText = [row.dataset.staffName, row.dataset.staffNpk]
                        .join(' ')
                        .toLocaleLowerCase();
                    const matchesSearch = searchableText.includes(searchTerm);
                    const matchesDepartment = selectedDepartment === '__all__'
                        || row.dataset.staffDepartment === selectedDepartment;
                    const matches = matchesSearch && matchesDepartment;

                    row.classList.toggle('d-none', !matches);
                    if (matches) {
                        visibleRows += 1;
                        row.querySelector('.onboarding-staff-row-number').textContent = visibleRows;
                    }
                });

                noStaffResults.classList.toggle(
                    'd-none',
                    staffRows.length === 0 || visibleRows > 0
                );
            }

            staffSearch.addEventListener('input', filterStaffRows);
            staffDepartment.addEventListener('change', filterStaffRows);

            @if ($reopenModal)
                bootstrap.Modal.getOrCreateInstance(document.getElementById('{{ $reopenModal }}')).show();
            @endif

            /* ---- Modal tambah: fokus ke input ---- */
            createModal.addEventListener('shown.bs.modal', function () {
                document.getElementById('nama_task').focus();
            });

            /* ---- Modal edit: isi action, id, dan nama dari tombol pemicu ---- */
            editModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }
                document.getElementById('editTaskForm').action = trigger.dataset.url;
                document.getElementById('editTaskId').value = trigger.dataset.id;
                document.getElementById('editTaskName').value = trigger.dataset.name;
            });
            editModal.addEventListener('shown.bs.modal', function () {
                const input = document.getElementById('editTaskName');
                input.focus();
                input.select();
            });

            progressModal.addEventListener('show.bs.modal', function (event) {
                const trigger = event.relatedTarget;
                if (!trigger) {
                    return;
                }

                const completed = Number(trigger.dataset.completed);
                const total = Number(trigger.dataset.total);
                const progress = Number(trigger.dataset.progress);
                const tasks = JSON.parse(trigger.dataset.tasks);
                const progressBar = document.getElementById('onboardingProgressBar');
                const progressList = document.getElementById('onboardingProgressTasks');
                const progressElement = progressBar.parentElement;
                const approvalSection = document.getElementById('onboardingApprovalSection');
                const approvalForm = document.getElementById('onboardingApprovalForm');
                const approvalButton = document.getElementById('onboardingApprovalButton');
                const approvalMessage = document.getElementById('onboardingApprovalMessage');
                const approvalReady = trigger.dataset.approvalReady === '1';

                document.getElementById('onboardingProgressModalLabel').textContent =
                    'Progres Onboarding - ' + trigger.dataset.staffName;
                document.getElementById('onboardingProgressStaffMeta').textContent = [
                    trigger.dataset.staffNpk,
                    trigger.dataset.staffDepartment,
                    trigger.dataset.staffPosition,
                ].join(' | ');
                document.getElementById('onboardingProgressSummary').textContent =
                    completed + ' dari ' + total + ' task selesai';
                document.getElementById('onboardingProgressPercent').textContent = progress + '%';
                progressElement.setAttribute('aria-valuenow', progress);
                progressBar.style.width = progress + '%';
                approvalSection.classList.toggle('d-none', !approvalReady);
                approvalForm.action = trigger.dataset.approveUrl;
                approvalButton.disabled = !approvalReady;
                approvalMessage.textContent = approvalReady
                    ? 'Semua task selesai. HR dapat menyetujui onboarding dan mengaktifkan karyawan.'
                    : '';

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

            document.getElementById('onboardingApprovalForm').addEventListener('submit', function (event) {
                if (!window.confirm('Setujui onboarding dan ubah status karyawan menjadi Aktif?')) {
                    event.preventDefault();
                }
            });

            /* ---- Cegah double submit ---- */
            document.querySelectorAll('form[data-loading]').forEach(function (form) {
                form.addEventListener('submit', function (e) {
                    if (e.defaultPrevented || !form.checkValidity()) {
                        return;
                    }
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn) {
                        return;
                    }
                    setTimeout(function () {
                        btn.disabled = true;
                        btn.dataset.originalHtml = btn.innerHTML;
                        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>Menyimpan...';
                    }, 0);
                });
            });

            // Pulihkan tombol jika halaman dimuat dari cache (tombol Back)
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) {
                    return;
                }
                document.querySelectorAll('form[data-loading] button[type="submit"]').forEach(function (btn) {
                    if (btn.dataset.originalHtml) {
                        btn.innerHTML = btn.dataset.originalHtml;
                        btn.disabled = false;
                    }
                });
            });
        });
    </script>

    <script>
        /* Khusus tampilan modal progres (tidak mengubah data atau proses simpan) */
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('onboardingProgressModal');
            const bar = document.getElementById('onboardingProgressBar');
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