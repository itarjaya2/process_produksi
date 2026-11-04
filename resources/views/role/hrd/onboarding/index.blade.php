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
            border: 1px solid #e4e6e8;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
        }

        .onboarding-page-heading {
            color: #697a8d;
            font-size: 12px;
        }

        .onboarding-toolbar {
            padding: 18px 20px;
            background: #fff;
        }

        .onboarding-toolbar-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 21px;
        }

        .onboarding-toolbar-title {
            color: #434455;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
        }

        .onboarding-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border: 1px solid #e7e8ff;
            border-radius: 5px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .onboarding-table th,
        .onboarding-table td {
            padding: 13px 16px;
        }

        .onboarding-table .task-name {
            white-space: normal;
            min-width: 220px;
        }

        .onboarding-table .nowrap {
            white-space: nowrap;
        }

        .onboarding-staff-table-scroll {
            max-height: min(60vh, 480px);
            overflow-y: auto;
        }

        .onboarding-staff-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .onboarding-employee-link {
            color: #32334a;
            font-weight: 600;
            text-decoration: none;
        }

        .onboarding-employee-link:hover {
            color: #696cff;
        }

        .onboarding-staff-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 5px;
            background: #f1f1ff;
            color: #595bd4;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .onboarding-staff-table .progress {
            background: #eceef2;
        }

        .onboarding-staff-table .progress-bar {
            background: #696cff;
        }

        .onboarding-table > thead > tr > th {
            border-bottom: 1px solid #e9eaee;
            background: #f8f8fb;
            color: #a1acb8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .65px;
            text-transform: uppercase;
            vertical-align: middle;
        }

        .onboarding-table > tbody > tr > td {
            border-bottom: 1px solid #f2f3f5;
            color: #5d5f6e;
            font-size: 13px;
            vertical-align: middle;
        }

        .onboarding-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .onboarding-table > tbody > tr {
            transition: background .12s ease;
        }

        .onboarding-table > tbody > tr:hover {
            background: #f8f8fc;
        }

        .onboarding-task-link {
            color: #32334a;
            font-weight: 600;
            text-decoration: none;
        }

        .onboarding-task-link:hover {
            color: #696cff;
        }

        .onboarding-assignment-count {
            display: inline-flex;
            min-width: 32px;
            min-height: 28px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 12px;
            font-weight: 600;
        }

        .onboarding-status-active {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 5px;
            background: #edf7ef;
            color: #347a45;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
        }

        .onboarding-row-actions {
            align-items: center;
            gap: 4px;
        }

        .onboarding-row-actions form {
            display: inline-flex;
        }

        .onboarding-action-btn {
            display: inline-flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .onboarding-empty-icon {
            display: inline-flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 14px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 25px;
        }

        .hrd-success-alert {
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
        }

        .hrd-error-alert {
            border: 1px solid #f1c1c5;
            background: #fff5f5;
            color: #a9323e;
        }

        @media (max-width: 575.98px) {
            .onboarding-toolbar {
                padding: 16px;
            }

            .onboarding-row-actions {
                justify-content: flex-start !important;
            }

            .onboarding-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .onboarding-table > tbody > tr {
                transition: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        {{-- ================= Header ================= --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="onboarding-page-heading mb-1">HRD <span class="mx-1">/</span> Onboarding Karyawan</div>
                <h4 class="fw-bold mb-1">Daftar Task Onboarding</h4>
                <p class="text-muted mb-0">Kelola task dan pantau karyawan yang menjalani onboarding.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Task Onboarding
            </button>
        </div>

        {{-- ================= Notifikasi ================= --}}
        @if (session('success'))
            <div class="alert hrd-success-alert alert-dismissible d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert hrd-error-alert alert-dismissible" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && !$reopenModal)
            <div class="alert hrd-error-alert alert-dismissible" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <section class="card onboarding-card mb-4" aria-labelledby="onboardingStaffHeading">
            <div class="card-header onboarding-toolbar d-flex align-items-center gap-3 border-bottom">
                <span class="onboarding-toolbar-icon" aria-hidden="true">
                    <i class="bx bx-user-check"></i>
                </span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h5 class="onboarding-toolbar-title mb-0" id="onboardingStaffHeading">Karyawan dalam proses</h5>
                        <span class="onboarding-count">
                            <i class="bx bx-group" aria-hidden="true"></i>{{ $onboardingStaffs->count() }} karyawan
                        </span>
                    </div>
                    <small class="text-muted">Pantau progres checklist onboarding setiap karyawan.</small>
                </div>
            </div>
            <div class="table-responsive onboarding-staff-table-scroll" role="region"
                aria-label="Karyawan dalam proses onboarding" tabindex="0">
                <table class="table table-hover mb-0 align-middle onboarding-table onboarding-staff-table">
                    <caption class="visually-hidden">Daftar karyawan dalam proses onboarding</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Karyawan</th>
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
                                $taskProgress = $staff->tasks_count > 0
                                    ? (int) round(($staff->tasks_completed_count / $staff->tasks_count) * 100)
                                    : 0;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('staff.show', $staff) }}" class="onboarding-employee-link">
                                        {{ $staff->nama }}
                                    </a>
                                    <div class="small text-muted">{{ $staff->npk ?: 'NPK belum diisi' }}</div>
                                </td>
                                <td>{{ $staff->departement ?: 'Belum diisi' }}</td>
                                <td>{{ $staff->jabatan ?: 'Belum diisi' }}</td>
                                <td style="min-width: 150px">
                                    @if ($staff->tasks_count > 0)
                                        <div class="small mb-1">{{ $staff->tasks_completed_count }}/{{ $staff->tasks_count }} task ({{ $taskProgress }}%)</div>
                                        <div class="progress" style="height: 6px" role="progressbar"
                                            aria-label="Progres onboarding {{ $staff->nama }}"
                                            aria-valuenow="{{ $taskProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width: {{ $taskProgress }}%"></div>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada task</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="onboarding-staff-status">Onboarding</span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('staff.show', $staff) }}"
                                        class="btn btn-sm btn-outline-primary onboarding-action-btn"
                                        title="Kelola checklist {{ $staff->nama }}"
                                        aria-label="Kelola checklist {{ $staff->nama }}">
                                        <i class="bx bx-list-check" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <span class="onboarding-empty-icon" aria-hidden="true"><i class="bx bx-user-check"></i></span>
                                    <div class="fw-semibold text-body mb-1">Belum ada karyawan dalam proses onboarding</div>
                                    <div class="small text-muted">Karyawan berstatus onboarding akan muncul di bagian ini.</div>
                                    <a href="{{ route('staff.index') }}" class="btn btn-outline-primary btn-sm mt-3">
                                        Buka daftar karyawan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ================= Daftar task onboarding ================= --}}
        <section class="card onboarding-card">
            <div class="card-header onboarding-toolbar d-flex align-items-center gap-3 border-bottom">
                <span class="onboarding-toolbar-icon" aria-hidden="true">
                    <i class="bx bx-list-check"></i>
                </span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h5 class="onboarding-toolbar-title mb-0">Daftar Task</h5>
                        <span class="onboarding-count">
                            <i class="bx bx-layer" aria-hidden="true"></i>{{ $onboardingTasks->count() }} total
                        </span>
                    </div>
                    <small class="text-muted">Task yang perlu diselesaikan karyawan baru selama masa onboarding.</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle onboarding-table">
                    <caption class="visually-hidden">Daftar task onboarding karyawan</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Nama Task</th>
                            <th scope="col">Status</th>
                            <th scope="col">Karyawan Onboarding</th>
                            <th scope="col" class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($onboardingTasks as $task)
                            <tr>
                                <td class="ps-4 task-name">
                                    <a href="{{ route('onboarding.tasks.show', $task) }}"
                                        class="onboarding-task-link {{ $task->is_active ? '' : 'text-muted' }}">
                                        {{ $task->nama_task }}
                                    </a>
                                </td>
                                <td class="nowrap">
                                    <span class="{{ $task->is_active ? 'onboarding-status-active' : 'badge bg-label-secondary' }}"
                                        title="{{ $task->is_active ? 'Dapat ditambahkan ke karyawan onboarding' : 'Tidak dapat ditambahkan ke karyawan baru' }}">
                                        {{ $task->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="nowrap">
                                    <span class="onboarding-assignment-count">
                                        <i class="bx bx-user" aria-hidden="true"></i>{{ $task->assignments_count }} karyawan
                                    </span>
                                </td>
                                <td class="text-end pe-4 nowrap">
                                    <div class="d-inline-flex justify-content-end onboarding-row-actions">
                                        <a href="{{ route('onboarding.tasks.show', $task) }}"
                                            class="btn btn-sm btn-outline-secondary onboarding-action-btn"
                                            aria-label="Detail {{ $task->nama_task }}" title="Lihat detail">
                                            <i class="bx bx-show" aria-hidden="true"></i>
                                        </a>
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
                                <td colspan="4" class="text-center py-5">
                                    <span class="onboarding-empty-icon" aria-hidden="true"><i class="bx bx-clipboard"></i></span>
                                    <div class="text-muted mb-3">Belum ada task onboarding. Tambahkan task yang perlu diselesaikan karyawan baru.</div>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                                        Tambah Task Onboarding
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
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
                            <div class="alert hrd-error-alert" role="alert">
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
                            <div class="alert hrd-error-alert" role="alert">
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
@endsection