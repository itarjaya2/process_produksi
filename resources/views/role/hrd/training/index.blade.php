@extends('layouts.main')

@section('page-title', 'Manajemen Training')

@section('main-content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        .material-symbols-outlined {
            vertical-align: middle;
            user-select: none;
        }

        .training-toolbar-icon {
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

        .training-toolbar-title {
            color: #434455;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
        }

        .training-count {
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

        /* ---------- Card ---------- */
        .training-card {
            border: 1px solid #e4e6e8;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(50, 50, 93, .04);
        }

        /* ---------- Filter ---------- */
        .training-toolbar .form-control:focus,
        .training-form .form-control:focus {
            border-color: #696cff;
            box-shadow: 0 0 0 .2rem rgba(105, 108, 255, .12);
        }

        /* ---------- Table ---------- */
        .training-table > thead > tr > th {
            position: sticky;
            top: 0;
            z-index: 1;
            padding: 12px 16px;
            border-bottom: 1px solid #e9eaee;
            background: #f8f8fb;
            color: #a1acb8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .65px;
            text-transform: uppercase;
            white-space: nowrap;
            vertical-align: middle;
        }

        .training-table > tbody > tr > td {
            padding: 13px 16px;
            border-bottom: 1px solid #f2f3f5;
            color: #5d5f6e;
            font-size: 13px;
            vertical-align: middle;
        }

        .training-table > tbody > tr:last-child > td {
            border-bottom: 0;
        }

        .training-table > tbody > tr {
            transition: background .12s ease;
        }

        .training-table > tbody > tr:hover {
            background: #f8f8fc;
        }

        .training-name {
            color: #32334a;
            font-weight: 600;
            line-height: 1.3;
        }

        .training-note {
            max-width: 300px;
            margin-top: 2px;
            overflow: hidden;
            color: #a1acb8;
            font-size: 12px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .training-theme-badge {
            display: inline-block;
            padding: 4px 8px;
            border: 1px solid #e7e8ff;
            border-radius: 5px;
            background: #f1f1ff;
            color: #696cff;
            font-size: 11px;
            font-weight: 600;
        }

        .training-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            padding: 0;
        }

        .training-toolbar {
            padding: 18px 20px;
            background: #fff;
        }

        .training-search {
            max-width: 360px;
        }

        .training-participant-count {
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
            font-weight: 700;
        }

        .training-empty-icon {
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

        .training-participant-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            max-height: 300px;
            overflow-y: auto;
            padding: 8px;
            border: 1px solid #d9dee5;
            border-radius: 8px;
            background: #f8f9fb;
        }

        .training-participant-option {
            display: flex;
            min-width: 0;
            min-height: 58px;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 9px 12px;
            border: 1px solid #e9ebf0;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            transition: border-color .12s ease, background .12s ease;
        }

        .training-participant-option.is-selected {
            border-color: #aaaaff;
            background: #f6f6ff;
        }

        .training-participant-option:hover {
            border-color: #c8c9ff;
        }

        .training-participant-option .form-check-input {
            flex: 0 0 auto;
            margin: 0;
        }

        .training-participant-details {
            min-width: 0;
        }

        .training-participant-name,
        .training-participant-meta {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .training-participant-meta {
            margin-top: 2px;
        }

        .training-participant-option[hidden] {
            display: none;
        }

        @media (max-width: 575.98px) {
            .training-participant-list {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* ---------- Modal ---------- */
        .training-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            color: #696cff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .training-section-title::after {
            flex: 1;
            height: 1px;
            background: #e9eaee;
            content: "";
        }

        @media (max-width: 575.98px) {
            .training-note {
                max-width: 180px;
            }

            .training-toolbar {
                padding: 16px;
            }

            .training-search {
                max-width: none;
            }

            .training-action-btn {
                width: 40px;
                height: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .training-table > tbody > tr {
                transition: none;
            }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y">
        {{-- ===== Header ===== --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Training</div>
                <h4 class="fw-bold mb-1">Manajemen Training</h4>
                <p class="text-muted mb-0">Kelola dan pantau program pelatihan karyawan.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#trainingModal">
                <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Training
            </button>
        </div>

        {{-- ===== Alerts ===== --}}
        @if (session('success'))
            <div class="alert hrd-success-alert alert-dismissible js-auto-dismiss d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if ($errors->any() && !old('_form'))
            <div class="alert hrd-error-alert" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- ===== Active filter ===== --}}
        @if (request('search'))
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                <small class="text-muted">Hasil pencarian:</small>
                <span class="badge bg-label-primary">{{ request('search') }}</span>
                <a href="{{ route('training.index') }}" class="btn btn-sm btn-label-secondary">
                    <i class="bx bx-x me-1" aria-hidden="true"></i>Hapus pencarian
                </a>
            </div>
        @endif

        {{-- ===== Table card ===== --}}
        <div class="card training-card overflow-hidden">
            <div class="card-header training-toolbar d-flex align-items-center justify-content-between flex-wrap gap-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <span class="training-toolbar-icon" aria-hidden="true">
                        <i class="bx bx-book-open"></i>
                    </span>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <h5 class="training-toolbar-title mb-0">Daftar Training</h5>
                            <span class="training-count">
                                <i class="bx bx-layer" aria-hidden="true"></i>{{ $trainings->total() }} total
                            </span>
                        </div>
                        <small class="text-muted">Cari dan kelola data pelatihan.</small>
                    </div>
                </div>
                <form action="{{ route('training.index') }}" method="GET" class="training-search w-100">
                    <label class="visually-hidden" for="training-search">Cari training</label>
                    <div class="input-group">
                        <input id="training-search" type="search" name="search" value="{{ request('search') }}"
                            class="form-control" placeholder="Cari nama atau tema training..." autocomplete="off">
                        <button type="submit" class="btn btn-outline-primary" aria-label="Cari training">
                            <i class="bx bx-search" aria-hidden="true"></i>
                        </button>
                        @if (request('search'))
                            <a href="{{ route('training.index') }}" class="btn btn-outline-secondary"
                                aria-label="Hapus kata pencarian">
                                <i class="bx bx-x" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table training-table mb-0">
                        <caption class="visually-hidden">Daftar program training karyawan</caption>
                        <thead>
                            <tr>
                                <th style="width:44px">#</th>
                                <th>Nama Training</th>
                                <th>Tema</th>
                                <th>Tanggal</th>
                                <th class="d-none d-md-table-cell">Lokasi</th>
                                <th>Silabus</th>
                                <th class="text-center">Total Peserta</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($trainings as $training)
                                <tr>
                                    <td class="text-muted">{{ $trainings->firstItem() + $loop->index }}</td>
                                    <td>
                                        <a class="training-name text-decoration-none"
                                            href="{{ route('training.show', $training) }}">
                                            {{ $training->nama_pelatihan }}
                                        </a>
                                        @if ($training->keterangan)
                                            <div class="training-note" title="{{ $training->keterangan }}">
                                                {{ $training->keterangan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($training->tema)
                                            <span class="training-theme-badge">{{ $training->tema }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ $training->tanggal_aktual->format('d M Y') }}</td>
                                    <td class="d-none d-md-table-cell">{{ $training->lokasi ?: '—' }}</td>
                                    <td class="text-nowrap">
                                        @if ($training->silabus)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($training->silabus) }}"
                                                class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"
                                                aria-label="Lihat silabus {{ $training->nama_pelatihan }}">
                                                <i class="bx bx-file me-1" aria-hidden="true"></i>Lihat silabus
                                            </a>
                                        @else
                                            <span class="text-muted">Belum ada</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="training-participant-count" aria-label="{{ $training->participants->count() }} peserta">
                                            {{ $training->participants->count() }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <a href="{{ route('training.show', $training) }}"
                                                class="btn btn-sm btn-outline-secondary training-action-btn"
                                                title="Detail training"
                                                aria-label="Detail {{ $training->nama_pelatihan }}">
                                                <span class="material-symbols-outlined" style="font-size:17px">visibility</span>
                                            </a>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-primary training-action-btn js-edit-training"
                                                data-bs-toggle="modal" data-bs-target="#trainingModal"
                                                title="Ubah training"
                                                data-url="{{ route('training.update', array_merge(['training' => $training->id], request()->query())) }}"
                                                data-id="{{ $training->id }}"
                                                data-nama="{{ $training->nama_pelatihan }}"
                                                data-tema="{{ $training->tema }}"
                                                data-tanggal="{{ $training->tanggal_aktual->format('Y-m-d') }}"
                                                data-lokasi="{{ $training->lokasi }}"
                                                data-silabus-url="{{ $training->silabus ? \Illuminate\Support\Facades\Storage::disk('public')->url($training->silabus) : '' }}"
                                                data-sertifikat="{{ $training->sertifikat }}"
                                                data-keterangan="{{ $training->keterangan }}"
                                                data-participants="{{ $training->participants->pluck('karyawanstaff_id')->implode(',') }}"
                                                aria-label="Ubah {{ $training->nama_pelatihan }}">
                                                <span class="material-symbols-outlined" style="font-size:17px">edit</span>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-danger training-action-btn js-delete-training"
                                                data-bs-toggle="modal" data-bs-target="#deleteTrainingModal"
                                                title="Hapus training"
                                                data-url="{{ route('training.destroy', array_merge(['training' => $training->id], request()->query())) }}"
                                                data-name="{{ $training->nama_pelatihan }}"
                                                aria-label="Hapus {{ $training->nama_pelatihan }}">
                                                <span class="material-symbols-outlined" style="font-size:17px">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-5 text-center">
                                        <span class="training-empty-icon" aria-hidden="true">
                                            <i class="bx bx-book-open"></i>
                                        </span>
                                        <h6 class="fw-semibold mb-1">
                                            {{ request('search') ? 'Training tidak ditemukan' : 'Belum ada data training' }}
                                        </h6>
                                        <p class="text-muted mb-3">
                                            {{ request('search') ? 'Coba kata kunci lain atau hapus filter pencarian.' : 'Mulai dengan menambahkan data training.' }}
                                        </p>
                                        @if (request('search'))
                                            <a href="{{ route('training.index') }}"
                                                class="btn btn-sm btn-outline-primary">Atur ulang pencarian</a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#trainingModal">+ Tambah Training</button>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($trainings->total() > 0)
                    <div class="px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <small class="text-muted">
                            Menampilkan {{ $trainings->firstItem() }}–{{ $trainings->lastItem() }}
                            dari {{ $trainings->total() }} data training
                        </small>
                        @if ($trainings->hasPages())
                            {{ $trainings->links('pagination::bootstrap-5') }}
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @php
            $editingTrainingId = old('_form') === 'edit' ? old('training_id') : null;
        @endphp

        {{-- ===== Modal tambah / ubah ===== --}}
        <div class="modal fade" id="trainingModal" tabindex="-1" aria-labelledby="trainingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <form id="trainingForm" class="training-form d-flex flex-column overflow-hidden" method="POST"
                        enctype="multipart/form-data"
                        action="{{ $editingTrainingId ? route('training.update', array_merge(['training' => $editingTrainingId], request()->query())) : route('training.store', request()->query()) }}">
                        @csrf
                        <input id="trainingMethod" type="hidden" @if ($editingTrainingId) name="_method" @endif
                            value="{{ $editingTrainingId ? 'PUT' : '' }}">
                        <input id="trainingFormMode" type="hidden" name="_form"
                            value="{{ $editingTrainingId ? 'edit' : 'create' }}">
                        <input id="trainingId" type="hidden" name="training_id" value="{{ $editingTrainingId }}">

                        <div class="modal-header border-bottom">
                            <div>
                                <h5 class="modal-title fw-semibold mb-0" id="trainingModalLabel">
                                    {{ $editingTrainingId ? 'Ubah Training' : 'Tambah Training' }}
                                </h5>
                                <small class="text-muted">Kolom bertanda <span class="text-danger">*</span> wajib diisi</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body">
                            @if ($errors->any() && old('_form'))
                                <div class="alert hrd-error-alert" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="training-section-title">Informasi Training</div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="trainingName" class="form-label">Nama Training <span
                                            class="text-danger">*</span></label>
                                    <input id="trainingName" type="text" name="nama_pelatihan" class="form-control"
                                        value="{{ old('nama_pelatihan') }}" maxlength="255"
                                        placeholder="Contoh: Kepemimpinan Dasar" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="trainingTheme" class="form-label">Tema</label>
                                    <input id="trainingTheme" type="text" name="tema" class="form-control"
                                        value="{{ old('tema') }}" maxlength="255" placeholder="Contoh: Keterampilan Interpersonal">
                                </div>
                                <div class="col-md-6">
                                    <label for="trainingDate" class="form-label">Tanggal <span
                                            class="text-danger">*</span></label>
                                    <input id="trainingDate" type="date" name="tanggal_aktual" class="form-control"
                                        value="{{ old('tanggal_aktual') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="trainingLocation" class="form-label">Lokasi</label>
                                    <input id="trainingLocation" type="text" name="lokasi" class="form-control"
                                        value="{{ old('lokasi') }}" maxlength="255"
                                        placeholder="Contoh: Ruang Rapat, Lantai 2">
                                </div>
                                <div class="col-12">
                                    <label for="trainingSilabus" class="form-label">Silabus</label>
                                    <div id="trainingSilabusCurrentGroup" class="d-none">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <a id="trainingSilabusCurrent" class="btn btn-sm btn-outline-primary"
                                                href="#" target="_blank" rel="noopener">
                                                <i class="bx bx-file me-1" aria-hidden="true"></i>Lihat silabus
                                            </a>
                                            <button id="replaceTrainingSilabus" type="button"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="bx bx-refresh me-1" aria-hidden="true"></i>Ganti file
                                            </button>
                                        </div>
                                    </div>
                                    <div id="trainingSilabusUploadGroup">
                                        <input id="trainingSilabus" type="file" name="silabus"
                                            class="form-control @error('silabus') is-invalid @enderror"
                                            accept=".pdf,.doc,.docx">
                                        <button id="cancelTrainingSilabusReplacement" type="button"
                                            class="btn btn-sm btn-label-secondary mt-2 d-none">
                                            Batalkan pilihan file
                                        </button>
                                    </div>
                                    @error('silabus')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Format PDF, DOC, atau DOCX; ukuran maksimal 10 MB.</div>
                                </div>
                            </div>
                            <div id="trainingParticipantsField" class="mb-3">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <label for="trainingParticipantSearch" class="form-label mb-0">
                                        Peserta <span class="text-danger">*</span>
                                    </label>
                                    <span id="trainingParticipantCount" class="badge bg-label-primary">0 dipilih</span>
                                </div>
                                <input id="trainingParticipantSearch" type="search" class="form-control mb-2"
                                    placeholder="Cari nama, NPK, atau departemen..." autocomplete="off">
                                <div id="trainingParticipantList" class="training-participant-list">
                                    @foreach ($karyawanstaffs as $karyawanstaff)
                                        <label class="training-participant-option"
                                            data-search="{{ \Illuminate\Support\Str::lower(implode(' ', array_filter([$karyawanstaff->nama, $karyawanstaff->npk, $karyawanstaff->departement]))) }}">
                                            <input class="form-check-input mt-1" type="checkbox" name="karyawanstaff_ids[]"
                                                value="{{ $karyawanstaff->id }}"
                                                @checked(in_array((string) $karyawanstaff->id, (array) old('karyawanstaff_ids', []), true))>
                                            <span class="training-participant-details">
                                                <span class="training-participant-name fw-semibold">{{ $karyawanstaff->nama }}</span>
                                                <span class="training-participant-meta small text-muted">
                                                    {{ $karyawanstaff->npk ?: 'Tanpa NPK' }}
                                                    @if ($karyawanstaff->departement)
                                                        · {{ $karyawanstaff->departement }}
                                                    @endif
                                                </span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <small class="form-text">Pilih peserta yang mengikuti training ini.</small>
                                <small id="trainingParticipantEditNote" class="form-text text-warning d-none">
                                    Menghapus peserta saat edit juga akan menghapus isian training peserta tersebut.
                                </small>
                            </div>
                        </div>

                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ===== Modal hapus ===== --}}
        <div class="modal fade" id="deleteTrainingModal" tabindex="-1" aria-labelledby="deleteTrainingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="deleteTrainingForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title fw-semibold" id="deleteTrainingModalLabel">Hapus Training</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin menghapus <strong id="deleteTrainingName"></strong>?
                            <div class="text-muted small mt-1">Aksi ini tidak dapat dibatalkan.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const trainingForm = document.getElementById('trainingForm');
        const trainingModalLabel = document.getElementById('trainingModalLabel');
        const trainingModalEl = document.getElementById('trainingModal');
        const trainingParticipantsField = document.getElementById('trainingParticipantsField');
        const trainingParticipantEditNote = document.getElementById('trainingParticipantEditNote');
        const trainingSilabusCurrentGroup = document.getElementById('trainingSilabusCurrentGroup');
        const trainingSilabusCurrent = document.getElementById('trainingSilabusCurrent');
        const trainingSilabusInput = document.getElementById('trainingSilabus');
        const cancelTrainingSilabusReplacement = document.getElementById('cancelTrainingSilabusReplacement');

        function setTrainingSilabus(url, showUpload = false) {
            trainingSilabusCurrent.dataset.url = url || '';
            trainingSilabusCurrentGroup.classList.toggle('d-none', !url);
            trainingSilabusCurrent.href = url || '#';
            trainingSilabusInput.classList.toggle('visually-hidden', Boolean(url) && !showUpload);
            trainingSilabusInput.disabled = Boolean(url) && !showUpload;
            cancelTrainingSilabusReplacement.classList.toggle('d-none', !showUpload);
            cancelTrainingSilabusReplacement.textContent = url
                ? 'Batalkan penggantian'
                : 'Batalkan pilihan file';
        }

        document.getElementById('replaceTrainingSilabus').addEventListener('click', function () {
            trainingSilabusInput.disabled = false;
            trainingSilabusInput.click();
        });

        trainingSilabusInput.addEventListener('change', function () {
            if (trainingSilabusInput.files.length > 0) {
                setTrainingSilabus(trainingSilabusCurrent.dataset.url, true);
            }
        });

        cancelTrainingSilabusReplacement.addEventListener('click', function () {
            trainingSilabusInput.value = '';
            setTrainingSilabus(trainingSilabusCurrent.dataset.url);
        });

        const trainingParticipantCheckboxes = Array.from(
            document.querySelectorAll('#trainingParticipantList input[name="karyawanstaff_ids[]"]')
        );
        const trainingParticipantCount = document.getElementById('trainingParticipantCount');

        function updateTrainingParticipantCount() {
            const selectedCount = trainingParticipantCheckboxes.filter(function (checkbox) {
                return checkbox.checked;
            }).length;
            trainingParticipantCount.textContent = selectedCount + ' peserta dipilih';
            trainingParticipantCheckboxes.forEach(function (checkbox) {
                checkbox.closest('.training-participant-option')
                    .classList.toggle('is-selected', checkbox.checked);
            });
        }

        function setTrainingParticipants(participantIds) {
            const selectedIds = new Set(participantIds.map(String));
            trainingParticipantCheckboxes.forEach(function (checkbox) {
                checkbox.checked = selectedIds.has(checkbox.value);
            });
            updateTrainingParticipantCount();
        }

        trainingParticipantCheckboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateTrainingParticipantCount);
        });

        document.getElementById('trainingParticipantSearch').addEventListener('input', function (event) {
            const search = event.target.value.trim().toLowerCase();
            document.querySelectorAll('.training-participant-option').forEach(function (option) {
                option.hidden = !option.dataset.search.includes(search);
            });
        });

        document.querySelectorAll('[data-bs-target="#trainingModal"]:not(.js-edit-training)').forEach(function (btn) {
            btn.addEventListener('click', function () {
                trainingForm.reset();
                trainingForm.action = @json(route('training.store', request()->query()));
                document.getElementById('trainingMethod').removeAttribute('name');
                document.getElementById('trainingMethod').value = '';
                document.getElementById('trainingFormMode').value = 'create';
                document.getElementById('trainingId').value = '';
                trainingParticipantsField.classList.remove('d-none');
                trainingParticipantEditNote.classList.add('d-none');
                document.getElementById('trainingParticipantSearch').value = '';
                document.querySelectorAll('.training-participant-option').forEach(function (option) {
                    option.hidden = false;
                });
                setTrainingParticipants([]);
                trainingForm.querySelectorAll('input:not([type="hidden"]):not([type="checkbox"]), select, textarea')
                    .forEach(function (field) {
                        if (field.type !== 'file') {
                            field.value = '';
                        }
                    });
                    trainingSilabusInput.value = '';
                    setTrainingSilabus('');
                    trainingModalLabel.textContent = 'Tambah Training';
            });
        });

        document.querySelectorAll('.js-edit-training').forEach(function (button) {
            button.addEventListener('click', function () {
                trainingForm.action = button.dataset.url;
                document.getElementById('trainingMethod').setAttribute('name', '_method');
                document.getElementById('trainingMethod').value = 'PUT';
                document.getElementById('trainingFormMode').value = 'edit';
                document.getElementById('trainingId').value = button.dataset.id;
                document.getElementById('trainingName').value = button.dataset.nama;
                document.getElementById('trainingTheme').value = button.dataset.tema;
                document.getElementById('trainingDate').value = button.dataset.tanggal;
                document.getElementById('trainingLocation').value = button.dataset.lokasi;
                trainingSilabusInput.value = '';
                setTrainingSilabus(button.dataset.silabusUrl);
                trainingParticipantsField.classList.remove('d-none');
                trainingParticipantEditNote.classList.remove('d-none');
                document.getElementById('trainingParticipantSearch').value = '';
                document.querySelectorAll('.training-participant-option').forEach(function (option) {
                    option.hidden = false;
                });
                setTrainingParticipants(button.dataset.participants.split(',').filter(Boolean));
                trainingModalLabel.textContent = 'Ubah Training';
            });
        });

        document.querySelectorAll('.js-delete-training').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('deleteTrainingForm').action = button.dataset.url;
                document.getElementById('deleteTrainingName').textContent = button.dataset.name;
            });
        });

        // Focus the first field when the modal opens
        trainingModalEl.addEventListener('shown.bs.modal', function () {
            document.getElementById('trainingName').focus();
        });

        // Dismiss the success alert automatically
        document.querySelectorAll('.js-auto-dismiss').forEach(function (el) {
            setTimeout(function () {
                bootstrap.Alert.getOrCreateInstance(el).close();
            }, 4000);
        });

        @if ($errors->any() && old('_form'))
            document.addEventListener('DOMContentLoaded', function () {
                @if (old('_form') === 'edit')
                    const editTrainingId = @json((string) old('training_id'));
                    const editButton = document.querySelector('.js-edit-training[data-id="' + editTrainingId + '"]');
                    if (editButton) {
                        editButton.click();
                        setTrainingParticipants(@json((array) old('karyawanstaff_ids', [])));
                        @if ($errors->has('silabus'))
                            setTrainingSilabus(editButton.dataset.silabusUrl, true);
                        @endif
                    }
                @else
                    setTrainingParticipants(@json((array) old('karyawanstaff_ids', [])));
                @endif
                bootstrap.Modal.getOrCreateInstance(trainingModalEl).show();
            });
        @endif
    </script>
@endsection