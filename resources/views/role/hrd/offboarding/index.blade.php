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
        .offboarding-page-heading {
            color: #697a8d;
            font-size: 12px;
        }

        .offboarding-card {
            overflow: hidden;
            border: 1px solid #e4e6e8;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
        }

        .offboarding-toolbar {
            padding: 18px 20px;
            background: #fff;
        }

        .offboarding-toolbar-icon {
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

        .offboarding-toolbar-title {
            color: #434455;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
        }

        .offboarding-count {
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

        .offboarding-task-count {
            display: inline-flex;
            min-width: 32px;
            min-height: 28px;
            align-items: center;
            justify-content: center;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 12px;
            font-weight: 600;
        }

        .offboarding-staff-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 5px;
            background: #fff5eb;
            color: #a85d16;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .offboarding-task-status {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .offboarding-task-status-active {
            background: #edf7ef;
            color: #2f6b3c;
        }

        .offboarding-task-status-inactive {
            background: #f1f2f4;
            color: #596273;
        }

        .offboarding-table-scroll {
            max-height: min(60vh, 480px);
            overflow-y: auto;
        }

        .offboarding-table th,
        .offboarding-table td {
            padding: 13px 16px;
            vertical-align: middle;
        }

        .offboarding-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
            border-bottom: 1px solid #e9eaee;
            background: #f8f8fb;
            color: #a1acb8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .65px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .offboarding-table > tbody > tr > td {
            border-bottom: 1px solid #f2f3f5;
            color: #5d5f6e;
            font-size: 13px;
        }

        .offboarding-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .offboarding-table > tbody > tr {
            transition: background .12s ease;
        }

        .offboarding-table > tbody > tr:hover {
            background: #f8f8fc;
        }

        .offboarding-table .employee-link {
            color: #32334a;
            font-weight: 600;
            text-decoration: none;
        }

        .offboarding-table .employee-link:hover {
            color: #696cff;
        }

        .offboarding-empty {
            padding: 42px 16px !important;
            text-align: center;
        }

        .offboarding-empty-icon {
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

        .offboarding-action-btn {
            display: inline-flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .offboarding-row-actions form {
            display: inline-flex;
        }

        .offboarding-table .progress {
            background: #eceef2;
        }

        .offboarding-table .progress-bar {
            background: #696cff;
        }

        .offboarding-success-alert {
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
        }

        .offboarding-error-alert {
            border: 1px solid #f1c1c5;
            background: #fff5f5;
            color: #a9323e;
        }

        @media (max-width: 575.98px) {
            .offboarding-toolbar {
                padding: 16px;
            }

            .offboarding-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .offboarding-table > tbody > tr {
                transition: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="offboarding-page-heading mb-1">HRD <span class="mx-1">/</span> Offboarding</div>
                <h4 class="fw-bold mb-1">Offboarding Karyawan</h4>
                <p class="text-muted mb-0">Pantau proses pengunduran diri dan kelola checklist tugas HR.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOffboardingTaskModal">
                <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Task
            </button>
        </div>

        @if (session('success'))
            <div class="alert offboarding-success-alert alert-dismissible d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && ! $reopenModal)
            <div class="alert offboarding-error-alert" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card offboarding-card mb-4" aria-labelledby="offboardingStaffHeading">
            <div class="card-header offboarding-toolbar d-flex align-items-center gap-3 border-bottom">
                <span class="offboarding-toolbar-icon" aria-hidden="true"><i class="bx bx-user-minus"></i></span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h5 class="offboarding-toolbar-title mb-0" id="offboardingStaffHeading">Karyawan dalam proses</h5>
                        <span class="offboarding-count">
                            <i class="bx bx-group" aria-hidden="true"></i>{{ $offboardingStaffs->count() }} karyawan
                        </span>
                    </div>
                    <small class="text-muted">Pantau masa kerja terakhir dan progres checklist.</small>
                </div>
            </div>
            <div class="table-responsive offboarding-table-scroll" role="region"
                aria-label="Karyawan dalam proses offboarding" tabindex="0">
                <table class="table offboarding-table mb-0">
                    <caption class="visually-hidden">Daftar karyawan dalam proses offboarding</caption>
                    <thead>
                        <tr>
                            <th scope="col">Karyawan</th>
                            <th scope="col">Departemen / Jabatan</th>
                            <th scope="col">Tanggal Pengajuan</th>
                            <th scope="col">Hari Kerja Terakhir</th>
                            <th scope="col">Progres Task</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offboardingStaffs as $staff)
                            @php
                                $taskProgress = $staff->tasks_count > 0
                                    ? (int) round(($staff->tasks_completed_count / $staff->tasks_count) * 100)
                                    : 0;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('staff.show', $staff) }}" class="employee-link">{{ $staff->nama }}</a>
                                    <div class="small text-muted">{{ $staff->npk ?: 'NPK belum diisi' }}</div>
                                </td>
                                <td>
                                    <div>{{ $staff->departement ?: 'Belum diisi' }}</div>
                                    <div class="small text-muted">{{ $staff->jabatan ?: 'Belum diisi' }}</div>
                                </td>
                                <td class="text-nowrap">
                                    {{ $staff->offboardingRecord?->tanggal_pengajuan?->format('d M Y') ?: '—' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $staff->offboardingRecord?->tanggal_kerja_terakhir?->format('d M Y') ?: '—' }}
                                </td>
                                <td style="min-width:150px">
                                    @if ($staff->tasks_count > 0)
                                        <div class="small mb-1">{{ $staff->tasks_completed_count }}/{{ $staff->tasks_count }} task ({{ $taskProgress }}%)</div>
                                        <div class="progress" style="height:6px" role="progressbar"
                                            aria-label="Progress offboarding {{ $staff->nama }}"
                                            aria-valuenow="{{ $taskProgress }}" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar" style="width:{{ $taskProgress }}%"></div>
                                        </div>
                                    @else
                                        <span class="small text-muted">Belum ada task</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="offboarding-staff-status">Offboarding</span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('staff.show', $staff) }}"
                                        class="btn btn-sm btn-outline-primary offboarding-action-btn"
                                        title="Kelola checklist {{ $staff->nama }}"
                                        aria-label="Kelola checklist {{ $staff->nama }}">
                                        <i class="bx bx-list-check" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="offboarding-empty">
                                    <span class="offboarding-empty-icon" aria-hidden="true"><i class="bx bx-user-check"></i></span>
                                    <div class="fw-semibold text-body mb-1">Belum ada karyawan dalam proses offboarding</div>
                                    <div class="small text-muted">Mulai proses dari profil karyawan setelah menerima pemberitahuan pengunduran diri.</div>
                                    <a href="{{ route('staff.index') }}" class="btn btn-outline-primary btn-sm mt-3">Buka daftar karyawan</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card offboarding-card" aria-labelledby="offboardingTasksHeading">
            <div class="card-header offboarding-toolbar d-flex align-items-center gap-3 border-bottom">
                <span class="offboarding-toolbar-icon" aria-hidden="true"><i class="bx bx-list-check"></i></span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h5 class="offboarding-toolbar-title mb-0" id="offboardingTasksHeading">Checklist task offboarding</h5>
                        <span class="offboarding-count">
                            <i class="bx bx-layer" aria-hidden="true"></i>{{ $offboardingTasks->count() }} task
                        </span>
                    </div>
                    <small class="text-muted">Task aktif otomatis diberikan saat proses offboarding dimulai.</small>
                </div>
            </div>
            <div class="table-responsive offboarding-table-scroll" role="region"
                aria-label="Daftar checklist task offboarding" tabindex="0">
                <table class="table offboarding-table mb-0">
                    <caption class="visually-hidden">Daftar checklist task offboarding</caption>
                    <thead>
                        <tr>
                            <th scope="col">Nama Task</th>
                            <th scope="col">Total Penugasan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offboardingTasks as $task)
                            <tr>
                                <td class="fw-semibold">{{ $task->nama_task }}</td>
                                <td>
                                    <span class="offboarding-task-count">
                                        <i class="bx bx-user" aria-hidden="true"></i>{{ $task->assignments_count }}
                                    </span>
                                </td>
                                <td>
                                    @if ($task->is_active)
                                        <span class="offboarding-task-status offboarding-task-status-active">Aktif</span>
                                    @else
                                        <span class="offboarding-task-status offboarding-task-status-inactive">Nonaktif</span>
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
                                    <span class="offboarding-empty-icon" aria-hidden="true"><i class="bx bx-clipboard"></i></span>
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
@endsection
