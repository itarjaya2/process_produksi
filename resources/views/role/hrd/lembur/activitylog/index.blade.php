@extends('layouts.main')

@section('main-content')
    <style>
        .activity-log-page {
            --activity-muted: #8592a3;
            --activity-heading: #566a7f;
        }

        .activity-log-page .activity-log-header {
            margin-bottom: 1rem;
        }

        .activity-log-page .activity-log-header h4 {
            color: var(--activity-heading);
            font-size: 1.15rem;
        }

        .activity-log-page .activity-log-header small,
        .activity-log-page .form-label,
        .activity-log-page .text-muted {
            color: var(--activity-muted) !important;
        }

        .activity-log-page .card {
            border: 1px solid #e8eaf0;
            box-shadow: 0 2px 8px rgba(67, 89, 113, 0.06);
        }

        .activity-log-page .filter-card .card-body {
            padding: .8rem 1rem;
        }

        .activity-log-page .form-label {
            margin-bottom: .25rem;
            font-size: .72rem;
            font-weight: 600;
        }

        .activity-log-page .form-control-sm,
        .activity-log-page .form-select-sm {
            min-height: 34px;
            border-color: #e2e5eb;
            font-size: .78rem;
        }

        .activity-log-page .table {
            color: #697a8d;
            font-size: .78rem;
        }

        .activity-log-page .table thead th {
            padding: .65rem .85rem;
            color: #8a94a6;
            font-size: .67rem;
            font-weight: 700;
            letter-spacing: .03em;
            white-space: nowrap;
        }

        .activity-log-page .table tbody td {
            padding: .6rem .85rem;
            border-color: #f0f1f4;
        }

        .activity-log-page .table tbody tr:last-child td {
            border-bottom: 0;
        }

        .activity-log-page .activity-date {
            color: #697a8d;
            font-size: .76rem;
            line-height: 1.2;
        }

        .activity-log-page time.activity-date {
            color: var(--activity-muted);
            font-size: .7rem;
        }

        .activity-log-page .activity-event {
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .activity-log-page .activity-event--created {
            color: #438a68;
        }

        .activity-log-page .activity-event--updated {
            color: #3d7ea6;
        }

        .activity-log-page .activity-event--status {
            color: #a06b1f;
        }

        .activity-log-page .activity-event--default {
            color: #697a8d;
        }

        .activity-log-page .activity-person {
            color: #566a7f;
            font-weight: 600;
        }

        .activity-log-page .activity-change {
            line-height: 1.35;
        }

        .activity-log-page .activity-change + .activity-change {
            margin-top: .2rem;
        }

        .activity-log-page .activity-change-label {
            color: #697a8d;
            font-weight: 600;
        }

        .activity-log-page .activity-change-old {
            color: #9aa5b1;
        }

        .activity-log-page .activity-change-new {
            color: #566a7f;
        }

        .activity-log-page .activity-arrow {
            color: #b4bcc7;
            font-size: .85rem;
            vertical-align: middle;
        }

        @media (max-width: 767.98px) {
            .activity-log-page .container-p-y {
                padding-top: 1rem !important;
            }

            .activity-log-page .table {
                min-width: 820px;
            }
        }
    </style>

    @php
        $eventLabels = [
            'created' => ['label' => 'Penambahan', 'class' => 'activity-event--created'],
            'updated' => ['label' => 'Perubahan Data', 'class' => 'activity-event--updated'],
            'status' => ['label' => 'Perubahan Status', 'class' => 'activity-event--status'],
        ];
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y activity-log-page">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 activity-log-header">
            <div>
                <h4 class="fw-bold mb-1">Riwayat Aktivitas Lembur</h4>
                <small>Catatan penambahan, perubahan data, dan perubahan status</small>
            </div>
            <a href="{{ route('newlembur.index') }}" class="btn btn-label-secondary btn-sm">
                <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Kembali ke Daftar
            </a>
        </div>

        <div class="card filter-card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('lembur-activity-logs.index') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-2">
                            <label for="cari" class="form-label">Pencarian</label>
                            <input id="cari" name="cari" type="search" class="form-control form-control-sm"
                                value="{{ $filters['cari'] ?? '' }}" placeholder="Nama karyawan, departemen, atau ID pengajuan">
                        </div>
                        <div class="col-12 col-md-2">
                            <label for="module" class="form-label">Kategori Lembur</label>
                            <select id="module" name="module" class="form-select form-select-sm">
                                <option value="">Semua</option>
                                <option value="nonstaff" @selected(($filters['module'] ?? '') === 'nonstaff')>Non-staf</option>
                                <option value="staff" @selected(($filters['module'] ?? '') === 'staff')>Staf</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label for="event" class="form-label">Jenis Aktivitas</label>
                            <select id="event" name="event" class="form-select form-select-sm">
                                <option value="">Semua</option>
                                @foreach ($eventLabels as $value => $meta)
                                    <option value="{{ $value }}" @selected(($filters['event'] ?? '') === $value)>
                                        {{ $meta['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="tanggal_dari" class="form-label">Tanggal Mulai</label>
                            <input id="tanggal_dari" name="tanggal_dari" type="date" class="form-control form-control-sm"
                                value="{{ $filters['tanggal_dari'] ?? '' }}">
                        </div>
                        <div class="col-6 col-md-2">
                            <label for="tanggal_sampai" class="form-label">Tanggal Akhir</label>
                            <input id="tanggal_sampai" name="tanggal_sampai" type="date" class="form-control form-control-sm"
                                value="{{ $filters['tanggal_sampai'] ?? '' }}">
                        </div>
                        <div class="col-12 col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill" aria-label="Terapkan filter"
                                title="Terapkan filter">
                                <i class="bx bx-filter-alt" aria-hidden="true"></i>
                                <span class="d-none d-lg-inline ms-1">Terapkan</span>
                            </button>
                            <a href="{{ route('lembur-activity-logs.index') }}"
                                class="btn btn-label-secondary btn-sm flex-fill" aria-label="Atur ulang filter"
                                title="Atur ulang filter">
                                <i class="bx bx-reset" aria-hidden="true"></i>
                                <span class="d-none d-lg-inline ms-1">Atur Ulang</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Waktu</th>
                            <th>Pengguna</th>
                            <th>Jenis Aktivitas</th>
                            <th>Kategori Lembur</th>
                            <th>Karyawan / Departemen</th>
                            <th>Rincian Perubahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            @php
                                $eventMeta = $eventLabels[$log->event_type] ?? ['label' => $log->event_type, 'class' => 'activity-event--default'];
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    <div class="activity-date fw-semibold">{{ $log->created_at?->format('d/m/Y') ?? '—' }}</div>
                                    <time class="activity-date" datetime="{{ $log->created_at?->toIso8601String() }}">
                                        {{ $log->created_at?->format('H:i') ?? '—' }}
                                    </time>
                                </td>
                                <td class="activity-person">{{ $log->user?->name ?? 'Pengguna tidak tersedia' }}</td>
                                <td>
                                    <span class="activity-event {{ $eventMeta['class'] }}">{{ $eventMeta['label'] }}</span>
                                </td>
                                <td class="text-muted">{{ $log->module === 'staff' ? 'Staf' : 'Non-staf' }}</td>
                                <td>
                                    <div class="activity-person">{{ $log->employee_name ?: '—' }}</div>
                                    <small class="text-muted">{{ $log->department ?: '—' }} · #{{ $log->header_id }}</small>
                                </td>
                                <td>
                                    @forelse (($log->changes ?? []) as $field => $change)
                                        <div class="activity-change">
                                            <span class="activity-change-label">{{ $field }}:</span>
                                            <span class="activity-change-old">{{ $change['old'] ?? '—' }}</span>
                                            <i class="bx bx-right-arrow-alt activity-arrow" aria-hidden="true"></i>
                                            <span class="activity-change-new">{{ $change['new'] ?? '—' }}</span>
                                        </div>
                                    @empty
                                        <span class="text-muted">Tidak terdapat rincian perubahan.</span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    Belum ada riwayat aktivitas lembur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
                <div class="card-body border-top">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
