@extends('layouts.main')

@section('page-title', 'Detail Task Onboarding')

@section('main-content')
    @php
        $assignmentList = $onboardingTask->assignments;
        $canAddStaff = $onboardingTask->is_active && $karyawanstaffs->isNotEmpty();
        $selectedStaffIds = array_map('strval', (array) old('karyawanstaff_ids', []));
        $reopenModal = $errors->any() && old('_form') === 'add-staff';
    @endphp

    <style>
        .onboarding-detail {
            --onboarding-accent: #696cff;
            --onboarding-text: #414352;
            --onboarding-muted: #697a8d;
            --onboarding-border: #e4e6e8;
        }

        .onboarding-page-heading {
            color: var(--onboarding-muted);
            font-size: 12px;
        }

        .onboarding-page-title {
            color: var(--onboarding-text);
            font-size: 22px;
        }

        .onboarding-summary {
            padding: 16px 20px;
            border: 1px solid #dfe3e8;
            border-radius: 8px;
            background: #fff;
        }

        .onboarding-summary-main {
            flex: 1 1 auto;
            min-width: 0;
        }

        .onboarding-summary-main > div {
            min-width: 0;
        }

        .onboarding-summary-icon {
            display: inline-flex;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 20px;
        }

        .onboarding-summary-title {
            color: var(--onboarding-text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .onboarding-summary-description {
            margin-top: 3px;
            color: #697a8d;
            font-size: 12px;
        }

        .onboarding-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }

        .onboarding-status.is-active,
        .onboarding-status.is-done {
            border-color: #d8eddd;
            background: #edf7ef;
            color: #216e39;
        }

        .onboarding-status.is-pending {
            border-color: #f5e4b8;
            background: #fff6df;
            color: #805b10;
        }

        .onboarding-status.is-inactive {
            border-color: #e5e7eb;
            background: #f3f4f6;
            color: #596273;
        }

        .onboarding-status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .onboarding-summary-count {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border: 1px solid #e7e8ff;
            border-radius: 5px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .onboarding-card {
            overflow: hidden;
            border: 1px solid var(--onboarding-border);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
        }

        .onboarding-detail .bx {
            line-height: 1;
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

        .onboarding-table th,
        .onboarding-table td {
            padding: 13px 16px;
        }

        .onboarding-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 2;
            border-bottom: 1px solid #e9eaee;
            background: #f8f8fb;
            color: #697a8d;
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

        .onboarding-employee-link {
            color: #32334a;
            font-weight: 600;
            text-decoration: none;
        }

        .onboarding-employee-link:hover {
            color: var(--onboarding-accent);
        }

        .onboarding-department {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 5px;
            background: #f1f1ff;
            color: #565b69;
            font-size: 12px;
        }

        .onboarding-table .nowrap {
            white-space: nowrap;
        }

        .onboarding-table-scroll {
            max-height: min(60vh, 480px);
            overflow: auto;
        }

        .onboarding-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            box-shadow: inset 0 -1px #e9eaee;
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

        .onboarding-employee-list {
            max-height: 260px;
            overflow-y: auto;
        }

        .onboarding-employee-list .list-group-item {
            cursor: pointer;
        }

        .onboarding-employee-list .list-group-item:hover {
            background-color: var(--bs-light, #f8f9fa);
        }

        .onboarding-employee-list.is-invalid {
            border-color: var(--bs-danger, #dc3545) !important;
        }

        @media (max-width: 767.98px) {
            .onboarding-summary {
                padding: 16px;
            }
        }

        @media (max-width: 575.98px) {
            .onboarding-page-title {
                font-size: 20px;
            }

            .onboarding-summary {
                align-items: flex-start !important;
                gap: 12px !important;
            }

            .onboarding-summary-icon {
                width: 38px;
                height: 38px;
                flex-basis: 38px;
            }

            .onboarding-summary-count {
                align-self: center;
                padding: 5px 7px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .onboarding-table > tbody > tr {
                transition: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y onboarding-detail">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <nav class="onboarding-page-heading mb-1" aria-label="Breadcrumb">
                    <span>HRD</span><span class="mx-1">/</span>
                    <a href="{{ route('onboarding.index') }}" class="text-reset text-decoration-none">Onboarding Karyawan</a>
                </nav>
                <h4 class="onboarding-page-title fw-bold mb-0">Detail Task Onboarding</h4>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('onboarding.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Kembali
                </a>
                @if ($onboardingTask->is_active)
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal"
                        {{ $canAddStaff ? '' : 'disabled' }}
                        @unless ($canAddStaff) title="Semua karyawan sudah memiliki task ini" @endunless>
                        <i class="bx bx-user-plus me-1" aria-hidden="true"></i>Tambah Karyawan
                    </button>
                @endif
            </div>
        </div>

        <section class="onboarding-summary d-flex align-items-center justify-content-between gap-3 mb-3"
            aria-label="Ringkasan task onboarding">
            <div class="onboarding-summary-main d-flex align-items-center gap-3">
                <span class="onboarding-summary-icon" aria-hidden="true"><i class="bx bx-clipboard"></i></span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h2 class="onboarding-summary-title mb-0">{{ $onboardingTask->nama_task }}</h2>
                        <span class="onboarding-status {{ $onboardingTask->is_active ? 'is-active' : 'is-inactive' }}"
                            title="{{ $onboardingTask->is_active ? 'Dapat ditambahkan ke karyawan onboarding' : 'Tidak dapat ditambahkan ke karyawan baru' }}">
                            <span class="onboarding-status-dot" aria-hidden="true"></span>
                            {{ $onboardingTask->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="onboarding-summary-description">Task karyawan selama masa onboarding.</div>
                </div>
            </div>
            <div class="onboarding-summary-count" aria-label="{{ $assignmentList->count() }} karyawan onboarding">
                <i class="bx bx-group" aria-hidden="true"></i>
                {{ $assignmentList->count() }} karyawan
            </div>
        </section>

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

        {{-- ================= Daftar karyawan ================= --}}
        <section class="card onboarding-card" aria-label="Karyawan pada task onboarding">
            <div class="table-responsive onboarding-table-scroll" role="region"
                aria-label="Daftar karyawan onboarding" tabindex="0">
                <table class="table table-sm table-hover mb-0 align-middle onboarding-table">
                    <caption class="visually-hidden">Daftar karyawan dan status task onboarding</caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Karyawan</th>
                            <th scope="col">Departemen</th>
                            <th scope="col">Status Task</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignmentList as $assignment)
                            @php $isDone = $assignment->status === 'selesai'; @endphp
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('staff.show', $assignment->karyawanstaff) }}" class="onboarding-employee-link">
                                        {{ $assignment->karyawanstaff->nama }}
                                    </a>
                                    <div class="small text-muted">NPK {{ $assignment->karyawanstaff->npk ?: '—' }}</div>
                                </td>
                                <td>
                                    @if ($assignment->karyawanstaff->departement)
                                        <span class="onboarding-department">{{ $assignment->karyawanstaff->departement }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="nowrap">
                                    <span class="onboarding-status {{ $isDone ? 'is-done' : 'is-pending' }}">
                                        <span class="onboarding-status-dot" aria-hidden="true"></span>
                                        {{ $isDone ? 'Selesai' : 'Belum selesai' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <span class="onboarding-empty-icon" aria-hidden="true"><i class="bx bx-user-x"></i></span>
                                    <div class="text-muted {{ $canAddStaff ? 'mb-3' : '' }}">Belum ada karyawan onboarding pada task ini.</div>
                                    @if ($canAddStaff)
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                                            Tambah Karyawan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- ================= Modal: Tambah Karyawan ================= --}}
    @if ($onboardingTask->is_active)
        <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <form action="{{ route('onboarding.assignments.store') }}" method="POST" id="addStaffForm" data-loading>
                        @csrf
                        <input type="hidden" name="_form" value="add-staff">
                        <input type="hidden" name="onboarding_task_id" value="{{ $onboardingTask->id }}">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-semibold" id="addStaffModalLabel">Tambah Karyawan Onboarding</h5>
                                <small class="text-muted">Pilih karyawan yang perlu menyelesaikan task ini. Karyawan yang sudah memiliki task ini tidak ditampilkan.</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            @if ($reopenModal)
                                <div class="alert hrd-error-alert" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label mb-0" id="staffPickerLabel">Pilih karyawan</label>
                                <span class="badge bg-label-primary" id="staffSelectedCount" aria-live="polite">0 dipilih</span>
                            </div>

                            <div class="input-group input-group-sm mb-2">
                                <span class="input-group-text" aria-hidden="true">
                                    <i class="bx bx-search"></i>
                                </span>
                                <input type="search" class="form-control" id="staffSearch" autocomplete="off"
                                    placeholder="Cari nama, NPK, atau departemen" aria-label="Cari karyawan">
                                <button type="button" class="btn btn-outline-secondary" id="staffSelectAll">Pilih Semua</button>
                            </div>

                            <div class="list-group onboarding-employee-list border rounded" id="staffList"
                                role="group" aria-labelledby="staffPickerLabel">
                                @foreach ($karyawanstaffs as $staff)
                                    <label class="list-group-item d-flex align-items-center gap-3 border-0 border-bottom mb-0"
                                        for="staff-{{ $staff->id }}"
                                        data-search="{{ \Illuminate\Support\Str::lower($staff->nama . ' ' . $staff->npk . ' ' . $staff->departement) }}">
                                        <input class="form-check-input mt-0" type="checkbox" name="karyawanstaff_ids[]"
                                            id="staff-{{ $staff->id }}" value="{{ $staff->id }}"
                                            @checked(in_array((string) $staff->id, $selectedStaffIds, true))>
                                        <span>
                                            <span class="d-block fw-semibold">{{ $staff->nama }}</span>
                                            <small class="text-muted">
                                                {{ $staff->npk ?: 'NPK belum diisi' }}@if ($staff->departement) · {{ $staff->departement }}@endif
                                            </small>
                                        </span>
                                    </label>
                                @endforeach
                                <div class="list-group-item border-0 text-center text-muted small d-none" id="staffNoResult">
                                    Tidak ada karyawan yang cocok.
                                </div>
                            </div>
                            <div class="small text-danger mt-1 d-none" id="staffError">Pilih minimal satu karyawan.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Tambahkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('addStaffModal');

            if (modalEl) {
                @if ($reopenModal)
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                @endif

                modalEl.addEventListener('shown.bs.modal', function () {
                    document.getElementById('staffSearch').focus();
                });

                /* ---- Picker karyawan ---- */
                const list = document.getElementById('staffList');
                const items = Array.from(list.querySelectorAll('label[data-search]'));
                const counter = document.getElementById('staffSelectedCount');
                const noResult = document.getElementById('staffNoResult');
                const searchInput = document.getElementById('staffSearch');
                const selectAllBtn = document.getElementById('staffSelectAll');
                const errorMsg = document.getElementById('staffError');

                const visibleItems = () => items.filter(i => !i.classList.contains('d-none'));
                const checkboxOf = (item) => item.querySelector('input[type="checkbox"]');
                const clearError = function () {
                    list.classList.remove('is-invalid');
                    errorMsg.classList.add('d-none');
                };
                const updateCounter = function () {
                    counter.textContent = items.filter(i => checkboxOf(i).checked).length + ' dipilih';
                };

                searchInput.addEventListener('input', function () {
                    const keyword = this.value.trim().toLowerCase();
                    items.forEach(function (item) {
                        item.classList.toggle('d-none', keyword !== '' && !item.dataset.search.includes(keyword));
                    });
                    noResult.classList.toggle('d-none', visibleItems().length > 0);
                });

                selectAllBtn.addEventListener('click', function () {
                    const visible = visibleItems();
                    const allChecked = visible.length > 0 && visible.every(i => checkboxOf(i).checked);
                    visible.forEach(i => { checkboxOf(i).checked = !allChecked; });
                    this.textContent = allChecked ? 'Pilih Semua' : 'Hapus Pilihan';
                    updateCounter();
                    clearError();
                });

                list.addEventListener('change', function () {
                    updateCounter();
                    clearError();
                });
                updateCounter();

                // Minimal satu karyawan harus dipilih
                document.getElementById('addStaffForm').addEventListener('submit', function (e) {
                    if (!this.querySelector('input[name="karyawanstaff_ids[]"]:checked')) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        list.classList.add('is-invalid');
                        errorMsg.classList.remove('d-none');
                    }
                });
            }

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