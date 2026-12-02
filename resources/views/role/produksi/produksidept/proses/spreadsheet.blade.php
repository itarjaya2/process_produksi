@extends('layouts.main')

@section('main-content')
    <style>
        .production-entry { --production-navy: var(--bs-primary, #696cff); --production-green: #a5a7ff; }

        .production-entry .ppx-form-hero {
            border-radius: .85rem; border-top: 3px solid var(--production-green) !important;
        }
        .production-entry .ppx-form-hero-icon {
            width: 2.75rem; height: 2.75rem; flex: 0 0 auto;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: .75rem; font-size: 1.4rem;
            color: var(--production-navy); background: rgba(var(--bs-primary-rgb, 105, 108, 255), .12);
        }
        .production-entry .ppx-steps li {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .3rem .75rem .3rem .35rem; border-radius: 2rem;
            font-size: .8rem; font-weight: 600; background: var(--bs-tertiary-bg);
        }
        .production-entry .ppx-steps span {
            width: 1.4rem; height: 1.4rem; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: .72rem; color: #fff; background: var(--production-navy);
        }

        .production-entry .row-item { border-radius: .85rem; border-left: 4px solid var(--production-green) !important; }
        .production-entry .row-item-header { border-radius: .85rem .85rem 0 0; }
        .production-entry .collapse-preview:empty { display: none; }

        .production-entry .ppx-form-section {
            padding: 1.25rem; margin-bottom: 1rem;
            border: 1px solid var(--bs-border-color); border-radius: .75rem;
        }
        .production-entry .ppx-form-section:last-child { margin-bottom: 0; }
        .production-entry .ppx-section-title { color: var(--bs-heading-color); }
        .production-entry .ppx-section-number { min-width: 1.8rem; background: var(--production-navy); color: #fff; }

        .production-entry .form-label { font-size: .82rem; font-weight: 600; text-transform: none; }
        .production-entry .form-control,
        .production-entry .form-select { min-height: 2.6rem; border-radius: .6rem; }

        /* Kolom otomatis: abu-abu + keterangan. Mengikuti status readonly yang diatur JS. */
        .production-entry .form-control[readonly] { background-color: var(--bs-secondary-bg); font-weight: 600; }
        .production-entry .ppx-field:has(> input[readonly]) > .form-label::after {
            content: "Otomatis";
            margin-left: .4rem; padding: .05rem .4rem; border-radius: 1rem;
            font-size: .68rem; background: var(--bs-secondary-bg); color: var(--bs-secondary-color);
        }

        .production-entry .operator-wrapper { position: relative; }
        .production-entry .operator-badges { display: flex; flex-wrap: wrap; gap: .35rem; }
        .production-entry .operator-badges:not(:empty) { margin-bottom: .35rem; }
        .production-entry .operator-badges .badge { white-space: normal; }
        .production-entry .operator-badges .btn-close { width: .55em; height: .55em; background-size: .55em; }
        .production-entry .operator-list {
            position: absolute; top: calc(100% + .25rem); left: 0; width: 100%; z-index: 1050;
            max-height: 14rem; overflow-y: auto; background: var(--bs-paper-bg, var(--bs-body-bg));
            border: 1px solid var(--bs-border-color); border-radius: .6rem; box-shadow: var(--bs-box-shadow);
        }
        .production-entry .operator-option { padding: .6rem .75rem; cursor: pointer; }
        .production-entry .operator-option.is-active {
            color: var(--bs-primary-text-emphasis); background: var(--bs-primary-bg-subtle);
        }

        .production-entry .row-item.row-time-error {
            border: 1px solid var(--bs-danger) !important;
            box-shadow: 0 0 0 .2rem rgba(var(--bs-danger-rgb), .12) !important;
        }

        .production-entry .ppx-action-bar {
            position: sticky; bottom: .75rem; z-index: 1040;
            background: var(--bs-paper-bg, var(--bs-body-bg));
            border: 1px solid var(--bs-border-color); border-radius: .85rem; box-shadow: var(--bs-box-shadow);
        }
        .production-entry .hidden { display: none !important; }
        /* Ukuran font lebih kecil */
        .production-entry { font-size: .8125rem; }
        .production-entry h1.h4 { font-size: 1.05rem; }
        .production-entry .h6 { font-size: .85rem; }
        .production-entry .small, .production-entry small,
        .production-entry .form-text { font-size: .72rem; }
        .production-entry .form-label { font-size: .75rem; }
        .production-entry .form-control, .production-entry .form-select,
        .production-entry .btn, .production-entry .alert,
        .production-entry .operator-option { font-size: .8125rem; }
        .production-entry .ppx-steps li { font-size: .72rem; }
        @media (max-width: 767.98px) {
            /* 16px mencegah iPhone memperbesar layar saat kolom disentuh */
            .production-entry input.form-control, .production-entry select.form-select { font-size: 1rem; }
        }

        /* Palet modern: satu keluarga biru-indigo + netral */
        .production-entry {
            --ppx-primary: var(--bs-primary, #696cff);
            --ppx-primary-rgb: var(--bs-primary-rgb, 105, 108, 255);
        }
        .production-entry .ppx-form-hero {
            border-top: 0 !important;
            background: var(--bs-paper-bg, var(--bs-body-bg));
        }
        .production-entry .ppx-form-hero-icon,
        .production-entry .ppx-steps span {
            color: #fff; background: var(--ppx-primary);
        }
        .production-entry .ppx-form-hero-icon { box-shadow: 0 .35rem .8rem rgba(var(--ppx-primary-rgb), .28); }
        .production-entry .ppx-steps li {
            background: var(--bs-paper-bg, var(--bs-body-bg));
            border: 1px solid rgba(var(--ppx-primary-rgb), .18);
        }
        .production-entry .row-item { border-left: 0 !important; }
        .production-entry .row-item-header { border-bottom: 1px solid rgba(var(--ppx-primary-rgb), .15); }
        .production-entry .ppx-section-number {
            color: var(--ppx-primary); background: rgba(var(--ppx-primary-rgb), .12);
        }

        /* Tema teal */
        .production-entry {
            --ppx-primary: #0f766e;
            --ppx-primary-rgb: 15, 118, 110;
            --bs-primary: #0f766e;
            --bs-primary-rgb: 15, 118, 110;
            --bs-primary-bg-subtle: #e6f6f4;
            --bs-primary-text-emphasis: #115e59;
        }
        .production-entry .btn-primary {
            color: #fff; background-color: #0f766e; border-color: #0f766e;
            box-shadow: 0 .25rem .6rem rgba(15, 118, 110, .25);
        }
        .production-entry .btn-primary:hover,
        .production-entry .btn-primary:focus,
        .production-entry .btn-primary:active,
        .production-entry .btn-primary:disabled {
            color: #fff !important; background-color: #115e59 !important; border-color: #115e59 !important;
        }
        .production-entry .btn-outline-primary { color: #0f766e; border-color: #0f766e; }
        .production-entry .btn-outline-primary:hover,
        .production-entry .btn-outline-primary:active {
            color: #fff !important; background-color: #0f766e !important; border-color: #0f766e !important;
        }
        .production-entry .text-primary { color: #0f766e !important; }
        .production-entry .bg-primary-subtle { background-color: #e6f6f4 !important; }
        .production-entry .text-primary-emphasis { color: #115e59 !important; }
        .production-entry .form-control:focus,
        .production-entry .form-select:focus {
            border-color: #0f766e; box-shadow: 0 0 0 .2rem rgba(15, 118, 110, .15);
        }

        /* ===== Header baris proses ===== */
        .production-entry .row-item-header {
            display: flex; flex-wrap: wrap; align-items: center !important; gap: .75rem;
            padding: .85rem 1rem !important; cursor: pointer;
            background: #fff; border-bottom: 1px solid #e2e8f0; border-left: 4px solid #0f766e;
            border-radius: .85rem .85rem 0 0; transition: background-color .15s;
        }
        .production-entry .row-item-header:hover { background: #f6fbfa; }
        .production-entry .row-item[data-collapsed="true"] .row-item-header {
            border-bottom: 0; border-radius: .85rem;
        }
        .production-entry .row-item-header > div:first-child { flex: 1 1 0; min-width: 0; }
        .production-entry .row-item-header h2 { width: 100%; flex-wrap: nowrap !important; gap: .75rem !important; }
        .production-entry .collapse-preview { display: none; } /* sudah diwakili judul */

        /* Kiri: label, nama proses, keterangan */
        .production-entry .ppx-row-info {
            display: flex; flex-wrap: wrap; align-items: center; column-gap: .4rem; row-gap: .2rem;
            margin-right: auto; min-width: 0;
        }
        .production-entry .ppx-process-label {
            flex: 0 0 100%; font-size: .62rem; font-weight: 700; line-height: 1;
            letter-spacing: .09em; text-transform: uppercase; color: #64748b;
        }
        .production-entry .ppx-process-title {
            flex: 0 0 100%; font-size: 1.1rem; font-weight: 800; line-height: 1.25;
            color: #115e59; overflow-wrap: anywhere;
        }
        .production-entry .row-caption,
        .production-entry .ppx-process-job {
            padding: .15rem .5rem; border-radius: .35rem; font-size: .68rem; font-weight: 600;
            line-height: 1.4; color: #475569; background: #f1f5f9; overflow-wrap: anywhere;
        }
        .production-entry .ppx-process-job { color: #115e59; background: #e6f6f4; }
        .production-entry .ppx-process-job:empty { display: none; }

        /* Kanan: tombol dengan ukuran seragam */
        .production-entry .row-item-header .remove-row-btn,
        .production-entry .row-item-header .toggle-collapse {
            flex: 0 0 auto; min-height: 2rem; margin: 0 !important; padding: .3rem .75rem;
            font-size: .72rem; font-weight: 600; line-height: 1.3; border-radius: .45rem; white-space: nowrap;
        }
        .production-entry .row-item-header .remove-row-btn { background-color: #fff; }
        .production-entry .row-item-header .remove-row-btn:hover {
            color: #fff; background-color: var(--bs-danger, #dc3545);
        }
        .production-entry .row-item-header .toggle-collapse {
            min-width: 8.25rem;
            color: #115e59 !important; background-color: #fff !important; border: 1px solid #0f766e !important;
        }
        .production-entry .row-item-header .toggle-collapse:hover,
        .production-entry .row-item-header .toggle-collapse:focus-visible,
        .production-entry .row-item-header .toggle-collapse:active {
            color: #fff !important; background-color: #0f766e !important;
        }
        .production-entry .row-item-header .toggle-collapse:focus-visible { outline: 2px solid #115e59; outline-offset: 2px; }

        /* Bawah: urutan proses job selebar header */
        .production-entry .ppx-process-sequence-wrap {
            display: none; order: 1; flex: 0 0 100%; flex-direction: column; gap: .45rem;
            padding: .6rem .7rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: .55rem;
        }
        .production-entry .ppx-process-sequence-wrap.is-visible { display: flex; }
        .production-entry .ppx-process-sequence-label { font-size: .68rem; font-weight: 700; color: #334155; }
        .production-entry .ppx-process-sequence { padding: 0; margin: 0; list-style: none; gap: .4rem !important; }
        .production-entry .ppx-process-step {
            display: inline-flex; align-items: center; gap: .3rem; padding: .35rem .65rem;
            font-size: .66rem; font-weight: 600; line-height: 1.3; text-transform: none;
            white-space: normal; text-align: left;
            color: #475569; background: #fff; border: 1px solid #cbd5e1;
        }
        .production-entry .ppx-process-step.is-recorded { color: #166534; background: #ecfdf3; border-color: #a7e8bd; }
        .production-entry .ppx-process-step.is-recorded::before { content: "✓"; font-weight: 800; }
        .production-entry .ppx-process-step.is-missing { color: #854d0e; background: #fffbeb; border-color: #fbdc7a; }
        .production-entry .ppx-process-step.is-missing::before { content: "○"; font-weight: 800; }
        /* Proses yang sedang diisi */
        .production-entry .ppx-process-step.is-current {
            color: #fff; background: #0f766e; border-color: #0f766e;
        }

        @media (max-width: 575.98px) {
            .production-entry .row-item-header > div:first-child { flex-basis: 100%; }
            .production-entry .row-item-header h2 { flex-wrap: wrap !important; }
            .production-entry .ppx-row-info { flex-basis: 100%; }
            .production-entry .row-item-header .remove-row-btn { flex: 1 1 100%; }
            .production-entry .row-item-header .toggle-collapse { flex: 1 1 100%; }
        }

        /* Kotak isian lebih jelas */
        .production-entry .row-content .form-label { font-size: .78rem; font-weight: 700; color: #1e293b; }
        .production-entry .row-content .form-control,
        .production-entry .row-content .form-select {
            min-height: 2.75rem; color: #0f172a; background-color: #fff; border: 1.5px solid #94a3b8;
        }
        .production-entry .row-content .form-control::placeholder { color: #64748b; }
        .production-entry .row-content .form-control:hover:not([readonly]),
        .production-entry .row-content .form-select:hover { border-color: #0f766e; }
        .production-entry .row-content .form-control:focus,
        .production-entry .row-content .form-select:focus {
            border-color: #0f766e; box-shadow: 0 0 0 .22rem rgba(15, 118, 110, .22);
        }
        .production-entry .row-content .form-control[readonly] {
            color: #334155; background-color: #e2e8f0; border: 1.5px dashed #94a3b8; cursor: default;
        }
        .production-entry .row-content .proses { border: 2px solid #0f766e; font-weight: 700; }
        .production-entry .btn-primary { background-image: none; }

        .production-entry .jt-section > div { padding: .55rem .65rem !important; }
        .production-entry .jt-section .mb-2 { margin-bottom: .4rem !important; }
        .production-entry .jt-container:empty { display: none !important; }
        .production-entry .jt-section > div > div:first-child:nth-last-child(2):has(+ .jt-container:empty) { margin-bottom: 0 !important; }

        /* Susunan ringkas: kotak lebih kecil dan jarak lebih rapat */
        .production-entry .row-content { padding: .85rem !important; }
        .production-entry .row-content .row.g-3 { --bs-gutter-x: .65rem; --bs-gutter-y: .55rem; }
        .production-entry .ppx-form-section { padding: .85rem; margin-bottom: .65rem; }
        .production-entry .ppx-form-section:last-child { margin-bottom: 0; }
        .production-entry .ppx-section-title { margin-bottom: .6rem !important; }
        .production-entry .row-content .form-label { margin-bottom: .2rem; font-size: .72rem; }
        .production-entry .row-content .form-control,
        .production-entry .row-content .form-select {
            min-height: 2.1rem; padding-top: .28rem; padding-bottom: .28rem; padding-left: .65rem;
            font-size: .78rem; line-height: 1.4; border-width: 1px; border-radius: .45rem;
        }
        .production-entry .row-content .proses { border-width: 2px; }
        .production-entry .row-content .form-text { margin-top: .15rem; font-size: .68rem; }
        @media (max-width: 767.98px) {
            /* Di HP kotak tetap cukup besar untuk disentuh */
            .production-entry .row-content input.form-control,
            .production-entry .row-content select.form-select { min-height: 2.5rem; font-size: 1rem; }
        }
    </style>

    <div class="container-xxl flex-grow-1 container-p-y production-entry">
        <div class="card ppx-form-hero border-0 shadow-sm mb-4">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="ppx-form-hero-icon" aria-hidden="true"><i class="bx bx-factory"></i></span>
                        <div>
                            <h1 class="h4 fw-bold mb-1">Pencatatan Proses Produksi</h1>
                            <p class="small text-body-secondary mb-0">Lengkapi data secara berurutan, lalu simpan.</p>
                        </div>
                    </div>
                    <a href="{{ route('proses-produksi.indexdata') }}" class="btn btn-sm btn-outline-secondary flex-shrink-0">
                        <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Data produksi
                    </a>
                </div>
                <ol class="ppx-steps list-unstyled d-flex flex-wrap gap-2 border-top pt-3 mt-3 mb-0">
                    <li><span>1</span>Detail job</li>
                    <li><span>2</span>Pengerjaan</li>
                    <li><span>3</span>Output</li>
                </ol>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bx bx-check-circle fs-5" aria-hidden="true"></i>{{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bx bx-error-circle fs-5" aria-hidden="true"></i>{{ session('warning') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bx bx-x-circle fs-5" aria-hidden="true"></i>{{ session('error') }}
            </div>
        @endif
        @if (session('error_duplikat'))
            <div id="alert-duplikat" class="alert alert-danger alert-dismissible d-flex align-items-start gap-2 mb-4" role="alert">
                <i class="bx bx-error-circle fs-5" aria-hidden="true"></i>
                <div class="flex-grow-1">{!! session('error_duplikat') !!}</div>
                <button type="button" class="btn-close" aria-label="Tutup pesan" onclick="document.getElementById('alert-duplikat').remove()"></button>
            </div>
        @endif

        <form id="spreadsheet-form" method="POST" action="{{ route('spreadsheet.store') }}">
            @csrf
            <div id="rows-container">
                <div class="row-item card border-0 shadow-sm mb-4" data-row-index="1">
                    <div class="row-item-header card-header d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
                        <div>
                            {{-- Tombol "Hapus baris" otomatis ditambahkan JS ke h2 pertama ini --}}
                            <h2 class="h6 mb-0 d-flex align-items-center flex-wrap gap-2">
                                <span class="ppx-row-info">
                                    <span class="ppx-process-label">Proses</span>
                                    <span class="ppx-process-title">Belum dipilih</span>
                                    <span class="row-caption">Baris 1 · Detail pencatatan produksi</span>
                                    <span class="ppx-process-job"></span>
                                </span>
                            </h2>
                            <span class="collapse-preview small text-primary fw-semibold"></span>
                        </div>
                        <div class="ppx-process-sequence-wrap" aria-live="polite">
                            <span class="ppx-process-sequence-label">Urutan proses job</span>
                            <ol class="ppx-process-sequence d-flex flex-wrap gap-1"></ol>
                        </div>
                        <button type="button" class="toggle-collapse btn btn-sm btn-outline-secondary" aria-expanded="true">Sembunyikan</button>
                    </div>

                    <div class="row-content card-body p-3 p-lg-4">
                        {{-- 01 DETAIL JOB --}}
                        <div class="ppx-form-section">
                            <h3 class="h6 fw-bold ppx-section-title d-flex align-items-center gap-2 mb-3">
                                <span class="badge rounded-pill ppx-section-number">01</span>Detail job
                            </h3>
                            <div class="row g-3">
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">Proses</label>
                                    <select name="proses[]" class="proses form-select" aria-label="Proses">
                                        <option value="" selected>--Pilih Proses--</option>
                                        @foreach (['PRINT', 'SORTIR CETAK', 'WATERBASE', 'HOCK', 'HOTPRINT', 'LAMINASI', 'LAMINATING', 'EMBOSS', 'DIECUT', 'CUTTING', 'PRETEL', 'LEM', 'LEM SETENGAH JADI', 'SORTIR LEM', 'SORTPACKING'] as $p)
                                            <option value="{{ $p }}">{{ $p }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">Pilih dulu. Mengganti proses mengosongkan operator.</div>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">Pengawas <span class="text-danger">*</span></label>
                                    <select name="pengawas[]" class="form-select" aria-label="Pengawas" required>
                                        <option value="" selected>--Pilih Pengawas--</option>
                                        <option value="">TIDAK ADA</option>
                                        @foreach ($karyawanstaff as $staff)
                                            @if ($staff->departement == 'Produksi' && $staff->jabatan == 'PENGAWAS' && $staff->status == 'AKTIF')
                                                <option>{{ $staff->nama }}</option>
                                            @endif
                                        @endforeach
                                        <option>DWI ANGGA ULIYA</option>
                                        <option>SINDHU BASKARA PRIHANANTO</option>
                                        <option>DJAINURI</option>
                                        <option>MOCHAMAD HANAFI</option>
                                    </select>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">Shift Pengawas <span class="text-danger">*</span></label>
                                    <select name="shift_pengawas[]" class="form-select" aria-label="Shift Pengawas" required>
                                        <option value="" selected>--Pilih Shift--</option>
                                        <option>1</option><option>2</option><option>3</option>
                                    </select>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">JOB</label>
                                    <input type="text" list="job" name="job[]" placeholder="250001..." class="job-input form-control" aria-label="JOB">
                                    <datalist id="job">
                                        @foreach ($job as $idjob)
                                            <option>{{ $idjob->id }}</option>
                                        @endforeach
                                    </datalist>
                                    <div class="form-text">Data job terisi setelah nomor dipilih.</div>
                                </div>
                                <div class="ppx-field col-12 col-md-8 col-xl-3">
                                    <label class="form-label">Product</label>
                                    <input type="text" name="product[]" class="product-input form-control" aria-label="Product" readonly>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">Docket</label>
                                    <input type="text" name="designno[]" class="designno-input form-control" aria-label="Docket" readonly>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">PO</label>
                                    <input type="text" name="po[]" class="po-input form-control" aria-label="PO" readonly>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">ORDER (pcs)</label>
                                    <input type="number" inputmode="numeric" name="qty[]" class="qty-input form-control" aria-label="Order pcs">
                                </div>
                            </div>
                        </div>

                        {{-- 02 DETAIL PENGERJAAN --}}
                        <div class="ppx-form-section">
                            <h3 class="h6 fw-bold ppx-section-title d-flex align-items-center gap-2 mb-3">
                                <span class="badge rounded-pill ppx-section-number">02</span>Detail pengerjaan
                            </h3>
                            <div class="row g-3">
                                <div class="ppx-field col-12 col-sm-6 col-lg-4 col-xl-3">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal[]" class="productionDate form-control" aria-label="Tanggal">
                                </div>
                                <div class="ppx-field col-12 col-sm-6 col-lg-4 col-xl-3">
                                    <label class="form-label">Shift <span class="text-danger">*</span></label>
                                    <select required name="shift[]" class="form-select" aria-label="Shift">
                                        <option value="" selected>--Pilih Shift--</option>
                                        <option>1</option><option>2</option><option>3</option><option>4</option>
                                    </select>
                                </div>
                                <div class="ppx-field col-12 col-lg-4 col-xl-3">
                                    <label class="form-label">Mesin</label>
                                    <select name="mesin[]" class="form-select" aria-label="Mesin">
                                        <option value="" selected>--Pilih Mesin--</option>
                                        @foreach (['CX', 'SM-03', 'SAKURAI', 'KOMORI', 'LAMINATING', 'LAMINASI', 'WATERBASE', 'HOCK', 'SUNKIA', 'HMC-01', 'HMC-02', 'HMC-03', 'HMC-04', 'LABEL', 'MANUAL SONGSONG', 'MANUAL MONDO', 'LEM AB', 'LEM G2', 'LEM G3', 'LEM G4', 'CUTTING', 'MESIN PRETEL', 'MANUAL PRETEL', 'POLAR 115', 'POLAR 137', 'DIECUT MANUAL', 'KAWAL BORONGAN', 'SORTIR TURUN PALET'] as $m)
                                            <option>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="ppx-field col-12 col-lg-8 col-xl-3">
                                    <label class="form-label">Operator</label>
                                    <div class="operator-wrapper">
                                        <div class="operator-badges"></div>
                                        <input type="text" class="operator-input form-control" placeholder="Ketik nama operator..."
                                            autocomplete="off" aria-label="Cari operator" aria-autocomplete="list" aria-expanded="false">
                                        <div class="operator-list hidden" role="listbox" aria-label="Pilihan operator"></div>
                                        <input type="hidden" name="operator[]">
                                    </div>
                                    <div class="form-text">Pilih dari daftar (klik atau Enter). Bisa lebih dari satu.</div>
                                </div>
                                <div class="ppx-field tim-section hidden col-12 col-lg-4 col-xl-3">
                                    <label class="form-label">Jumlah Tim</label>
                                    <input name="jumlahtim[]" type="number" inputmode="numeric" class="form-control" aria-label="Jumlah Tim">
                                </div>

                                <div class="col-12"><hr class="my-1"></div>

                                {{-- Wrapper langsung input waktu jangan diubah: JS menyembunyikan parent Start Setting --}}
                                <div class="ppx-field col-12 col-sm-6 col-xl-3">
                                    <label class="form-label">1. Start Setting</label>
                                    <input name="set[]" type="datetime-local" class="set-input form-control" aria-label="Start Setting">
                                </div>
                                <div class="ppx-field col-12 col-sm-6 col-xl-3">
                                    <label class="form-label">2. Start Running</label>
                                    <input name="run[]" type="datetime-local" class="run-input form-control" aria-label="Start Running">
                                </div>
                                <div class="ppx-field col-12 col-sm-6 col-xl-3">
                                    <label class="form-label">3. Finish Running</label>
                                    <input name="finish[]" type="datetime-local" class="finish-input form-control" aria-label="Finish Running">
                                </div>
                                <div class="ppx-field col-12 col-sm-6 col-xl-3">
                                    <label class="form-label">Break</label>
                                    <select name="break[]" class="form-select" aria-label="Break">
                                        <option value="" selected>--Pilih Break--</option>
                                        <option value="TRUE">YES</option>
                                        <option value="FALSE">NO</option>
                                    </select>
                                </div>
                                <div class="col-12 time-error-badge hidden">
                                    <div class="alert alert-danger mb-0" role="alert">
                                        <i class="bx bx-error-circle me-1" aria-hidden="true"></i>
                                        Urutan waktu tidak sesuai. Periksa waktu mulai dan selesai.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 03 DETAIL OUTPUT --}}
                        <div class="ppx-form-section">
                            <h3 class="h6 fw-bold ppx-section-title d-flex align-items-center gap-2 mb-3">
                                <span class="badge rounded-pill ppx-section-number">03</span>Detail output
                            </h3>
                            <div class="row g-3">
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">UP SPK</label>
                                    <input class="upspk-input form-control" name="upspk[]" type="number" inputmode="numeric" aria-label="UP SPK">
                                </div>
                                <div class="ppx-field col-12 col-md-8 col-xl-9">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="ket[]" class="form-control" aria-label="Keterangan" placeholder="Catatan (jika ada)">
                                </div>

                                <div class="box-section hidden col-12">
                                    <div class="row g-3">
                                        <div class="ppx-field col-12 col-md-4 col-xl-3">
                                            <label class="form-label">BOX</label>
                                            <input name="box[]" type="text" inputmode="numeric" class="box-input form-control" aria-label="Box">
                                        </div>
                                        <div class="ppx-field col-12 col-md-4 col-xl-3">
                                            <label class="form-label">ISIBOX</label>
                                            <input name="isibox[]" type="text" inputmode="numeric" class="isibox-input form-control" aria-label="Isi box">
                                        </div>
                                        <div class="ppx-field col-12 col-md-4 col-xl-3">
                                            <label class="form-label">TAMBAHAN ISI</label>
                                            <input name="tambahanisi[]" type="text" inputmode="numeric" class="tambahanisi-input form-control" aria-label="Tambahan isi" placeholder="Tambahan pcs">
                                        </div>
                                    </div>
                                </div>

                                <div class="sortircetak-section hidden col-12">
                                    <div class="row g-3">
                                        <div class="ppx-field col-12 col-md-6 col-xl-3">
                                            <label class="form-label">OK</label>
                                            <input name="ok[]" type="text" inputmode="numeric" class="ok-input form-control" aria-label="OK">
                                        </div>
                                        <div class="ppx-field col-12 col-md-6 col-xl-3">
                                            <label class="form-label">Karantina</label>
                                            <input name="karantina[]" type="text" inputmode="numeric" class="karantina-input form-control" aria-label="Karantina">
                                        </div>
                                    </div>
                                </div>

                                <div class="ppx-field input-drik-row col-12 col-md-6 col-xl-3">
                                    <label class="form-label">Input (DRIK)</label>
                                    <input name="input[]" type="text" inputmode="numeric" class="input-drk form-control form-control-lg" aria-label="Input DRIK">
                                    <div class="form-text text-danger">Jika proses LEM, isi Input dalam satuan PCS.</div>
                                </div>

                                <div class="jt-section hidden col-12">
                                    <div class="p-3 rounded-3 bg-body-tertiary">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="form-label mb-0">Jenis JT</span>
                                            <button type="button" class="add-jt-btn btn btn-sm btn-outline-primary">
                                                <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah JT
                                            </button>
                                        </div>
                                        <div class="jt-container d-flex flex-column"></div>
                                    </div>
                                </div>

                                <div class="sortpacking-section hidden col-12">
                                    <div class="row g-3">
                                        <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                            <label class="form-label">Sortir PCS</label>
                                            <input type="number" name="sortirpcs[]" class="sortirpcs-input form-control" aria-label="Sortir PCS" readonly>
                                        </div>
                                        <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                            <label class="form-label">Sortir Drik</label>
                                            <input type="number" name="sortirdrik[]" class="sortirdrik-input form-control" aria-label="Sortir Drik" readonly>
                                        </div>
                                        <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                            <label class="form-label">Packing PCS</label>
                                            <input type="number" name="packingpcs[]" class="packingpcs-input form-control" aria-label="Packing PCS" readonly>
                                        </div>
                                        <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                            <label class="form-label">Packing Drik</label>
                                            <input type="number" name="packingdrik[]" class="packingdrik-input form-control" aria-label="Packing Drik" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                    <label class="form-label">JT Drik</label>
                                    <input type="number" inputmode="numeric" name="jtdrik[]" class="jtdrik-input form-control" aria-label="JT Drik">
                                </div>
                                <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                    <label class="form-label">JT PCS</label>
                                    <input type="number" inputmode="numeric" name="jtpcs[]" class="jtpcs-input form-control" aria-label="JT PCS">
                                </div>
                                {{-- JS menyembunyikan parent Output Drik/Pcs saat SORTPACKING --}}
                                <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                    <label class="form-label">Output Drik</label>
                                    <input type="number" name="outputdrik[]" class="outputdrik-input form-control" aria-label="Output Drik" readonly>
                                </div>
                                <div class="ppx-field col-6 col-lg-3 col-xl-3">
                                    <label class="form-label">Output Pcs</label>
                                    <input type="number" name="outputpcs[]" class="outputpcs-input form-control" aria-label="Output Pcs" readonly>
                                </div>
                                <div class="ppx-field col-12 col-md-4 col-xl-3">
                                    <label class="form-label">Target Drik/Hour</label>
                                    <input type="number" inputmode="numeric" name="target[]" class="form-control" aria-label="Target Drik per jam">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ppx-action-bar d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 p-3">
                <small class="text-body-secondary"><span class="text-danger">*</span> Wajib diisi</small>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <button type="button" id="add-row-btn" class="btn btn-outline-primary">
                        <i class="bx bx-plus me-1" aria-hidden="true"></i>Tambah Proses
                    </button>
                    <button type="submit" id="submitBtn" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2">
                        <span id="loadingSpinner" class="spinner-border spinner-border-sm hidden" role="status" aria-hidden="true"></span>
                        <i class="bx bx-save" aria-hidden="true"></i>
                        <span id="btnText">Simpan data produksi</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Khusus tampilan: judul form mengikuti Proses, Job, dan Product.
        (() => {
            const box = document.getElementById('rows-container');
            const segarkan = () => box?.querySelectorAll('.row-item').forEach(row => {
                const job = row.querySelector('.job-input').value.trim();
                const produk = row.querySelector('.product-input').value.trim();
                row.querySelector('.ppx-process-title').textContent =
                    row.querySelector('.proses').value || 'Belum dipilih';
                row.querySelector('.ppx-process-job').textContent =
                    [job && `Job ${job}`, produk].filter(Boolean).join(' · ');
            });
            // Product diisi setelah data job diambil, jadi judul disegarkan juga saat fokus atau klik.
            ['change', 'input', 'focusin', 'click'].forEach(jenis =>
                box?.addEventListener(jenis, () => setTimeout(segarkan)));
            document.getElementById('add-row-btn')?.addEventListener('click', () => setTimeout(segarkan));
        })();

        // Khusus tampilan: klik area judul baris sama dengan klik Tampilkan detail / Sembunyikan.
        document.getElementById('rows-container')?.addEventListener('click', (e) => {
            const header = e.target.closest('.row-item-header');
            // Tombol di dalam judul (termasuk Hapus baris) tetap bekerja seperti biasa.
            if (!header || e.target.closest('button, a, input, select, label')) return;
            header.querySelector('.toggle-collapse')?.click();
        });

        // Khusus tampilan: buka baris tertutup bila ada kolom wajib yang masih kosong.
        document.getElementById('spreadsheet-form')?.addEventListener('invalid', (e) => {
            const row = e.target.closest('.row-item');
            if (row?.dataset.collapsed === 'true') row.querySelector('.toggle-collapse')?.click();
        }, true);
    </script>

    {{-- Logika form dipertahankan; styling menggunakan komponen Sneat/Bootstrap. --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Data operator dari Blade (sama seperti di scriptmu)
            const allOptions = [
                @foreach ($karyawan as $data)
                    {
                        value: "{{ $data->nama }}",
                        text: "{{ $data->nama }}",
                        departement: "{{ strtoupper($data->departement) }}",
                        status: "{{ strtoupper($data->status) }}",
                        bagian: "{{ strtoupper($data->bagian) }}",
                        kelamin: "{{ strtoupper($data->kelamin) }}"
                    }
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            ];

            // JT types (sama persis)
            const allJtTypes = [
                'Warna', 'Banjir', 'Beset', 'Not Ok', 'Powder', 'WB', 'Uv Kasar', 'Uv Mbleset',
                'Tidak UV', 'Hotprint', 'Laminating', 'Laminasi Kurang', 'Laminasi',
                'Tidak Presisi', 'Pecah', 'Emboss', 'Porforasi', 'Sobek', 'Lengket', 'LL'
            ];

            // Helper format / unformat (sama persis)
            function formatNumber(num) {
                if (num === '' || isNaN(num)) return '';
                return new Intl.NumberFormat('id-ID').format(num);
            }

            function unformatNumber(num) {
                return num === undefined || num === null ? '' : num.toString().replace(/\./g, '').replace(/,/g, '');
            }

            // Inisialisasi satu row (semua logic original disini, scoping per-row)
            function initRow(row) {
                // query scoping: ambil elemen dari row
                const produksiDate = row.querySelector('.productionDate');
                const setInput = row.querySelector('.set-input');
                const runInput = row.querySelector('.run-input');
                const finishInput = row.querySelector('.finish-input');

                const proses = row.querySelector('.proses');
                const upspk = row.querySelector('.upspk-input');
                const inputDrik = row.querySelector('.input-drk');
                const jtDrik = row.querySelector('.jtdrik-input');
                const jtPcs = row.querySelector('.jtpcs-input');
                const outputDrik = row.querySelector('.outputdrik-input');
                const outputPcs = row.querySelector('.outputpcs-input');
                const boxSection = row.querySelector('.box-section');
                const boxInput = row.querySelector('.box-input');
                const isiboxInput = row.querySelector('.isibox-input');
                const tambahanIsiInput = row.querySelector('.tambahanisi-input');

                // SORTIR CETAK: Karantina + OK
                const sortircetakSection = row.querySelector('.sortircetak-section');
                const karantinaInput = row.querySelector('.karantina-input');
                const okInput = row.querySelector('.ok-input');

                // JT dinamis (dipakai bersama SORTPACKING, SORTIR CETAK, SORTIR LEM)
                const jtSection = row.querySelector('.jt-section');

                const sortirSection = row.querySelector('.sortpacking-section');
                const timSection = row.querySelector('.tim-section');
                const sortirpcs = row.querySelector('.sortirpcs-input');
                const sortirdrik = row.querySelector('.sortirdrik-input');
                const packingpcs = row.querySelector('.packingpcs-input');
                const packingdrik = row.querySelector('.packingdrik-input');

                const operatorInput = row.querySelector('.operator-input');
                const operatorList = row.querySelector('.operator-list');
                const operatorBadges = row.querySelector('.operator-badges');
                const operatorHidden = row.querySelector('input[type="hidden"][name="operator[]"]');

                const jtContainer = row.querySelector('.jt-container');
                const addJtBtn = row.querySelector('.add-jt-btn');

                const jobInput = row.querySelector('.job-input');
                const productInput = row.querySelector('.product-input');
                const designnoInput = row.querySelector('.designno-input');
                const poInput = row.querySelector('.po-input');
                const qtyInput = row.querySelector('.qty-input');
                const processSequenceWrap = row.querySelector('.ppx-process-sequence-wrap');
                const processSequenceLabel = row.querySelector('.ppx-process-sequence-label');
                const processSequenceList = row.querySelector('.ppx-process-sequence');
                let processSequence = [];
                let processSequenceError = '';

                function renderProcessSequence() {
                    processSequenceList.replaceChildren();
                    const selectedProcess = (proses?.value || '').trim().toUpperCase();
                    const recordedCount = processSequence.filter(item =>
                        item.is_recorded === true || item.is_recorded === 1
                    ).length;

                    processSequenceLabel.textContent = `Progress proses: ${recordedCount}/${processSequence.length} tercatat`;

                    processSequence.forEach(item => {
                        const processName = (item.process_name || '').trim();
                        const isRecorded = item.is_recorded === true || item.is_recorded === 1;
                        const machineNames = Array.isArray(item.machines) ? item.machines : [];
                        const machineLabel = machineNames.length ? machineNames.join(', ') : '—';
                        const step = document.createElement('li');
                        step.className = `ppx-process-step badge rounded-pill ${isRecorded ? 'is-recorded' : 'is-missing'}`;
                        step.textContent = `${item.urutan}. ${processName} · ${isRecorded ? 'Tercatat' : 'Belum'} · Mesin: ${machineLabel}`;
                        step.setAttribute(
                            'aria-label',
                            `Urutan ${item.urutan}, ${processName}, ${isRecorded ? 'sudah tercatat' : 'belum tercatat'}, mesin ${machineLabel}`
                        );

                        if (processName.toUpperCase() === selectedProcess) {
                            step.classList.add('is-current');
                            step.setAttribute('aria-current', 'step');
                        }

                        processSequenceList.appendChild(step);
                    });

                    if (processSequenceError) {
                        const error = document.createElement('li');
                        error.className = 'small text-danger';
                        error.textContent = processSequenceError;
                        processSequenceList.appendChild(error);
                    }

                    processSequenceWrap.classList.toggle(
                        'is-visible',
                        processSequence.length > 0 || processSequenceError !== ''
                    );
                }

                // ===== date/time max & dblclick showPicker (sama persis) =====
                const now = new Date();
                const yyyy = now.getFullYear();
                const mm = String(now.getMonth() + 1).padStart(2, '0');
                const dd = String(now.getDate()).padStart(2, '0');
                const hh = String(now.getHours()).padStart(2, '0');
                const min = String(now.getMinutes()).padStart(2, '0');
                const todayDate = `${yyyy}-${mm}-${dd}`;
                const maxDatetime = `${yyyy}-${mm}-${dd}T${hh}:${min}`;

                produksiDate?.setAttribute('max', todayDate);
                [setInput, runInput, finishInput].forEach(input => {
                    input?.setAttribute('max', maxDatetime);
                });

                [produksiDate, setInput, runInput, finishInput].forEach(input => {
                    if (!input) return;
                    input.addEventListener('dblclick', function() {
                        if (input.showPicker) input.showPicker();
                        else input.focus();
                    });
                });

                // ===== validate order (sama persis) =====
                function validateOrder() {
                    const proc = (proses?.value || '').toUpperCase();

                    // Kalau SORTPACKING, abaikan SET
                    if (proc === 'SORTPACKING') {
                        if (!runInput || !finishInput) return;
                    } else {
                        if (!setInput || !runInput || !finishInput) return;
                    }

                    const badge = row.querySelector('.time-error-badge');

                    // reset error state dulu
                    row.classList.remove('row-time-error');
                    badge?.classList.add('hidden');

                    if (!setInput.value || !runInput.value || !finishInput.value) return;

                    const setTime = new Date(setInput.value);
                    const runTime = new Date(runInput.value);
                    const finishTime = new Date(finishInput.value);

                    let hasError = false;

                    if (proc === 'SORTPACKING') {
                        if (runTime > finishTime) hasError = true;
                    } else {
                        if (setTime > runTime) hasError = true;
                        if (runTime > finishTime) hasError = true;
                        if (setTime > finishTime) hasError = true;
                    }

                    if (hasError) {
                        // tandai row ini error
                        row.classList.add('row-time-error');
                        badge?.classList.remove('hidden');

                        // auto expand kalau sedang collapse
                        if (row.dataset.collapsed === 'true') {
                            row.querySelector('.toggle-collapse')?.click();
                        }

                        // auto scroll ke row error
                        row.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }

                [setInput, runInput, finishInput].forEach(input => input?.addEventListener('change',
                    validateOrder));

                // ===== format angka (sama persis) =====
                // convert number inputs to text with formatting
                const numberInputs = row.querySelectorAll(
                    'input[type="number"], input.input-drk, input.upspk-input, input.jtdrik-input, input.jtpcs-input, input.box-input, input.isibox-input, input.karantina-input, input.ok-input'
                );
                numberInputs.forEach(input => {
                    // convert initial type to text to control formatting (keep name attribute)
                    if (input) {
                        input.type = 'text';
                        input.addEventListener('input', e => {
                            const el = e.target;
                            const oldValue = el.value;
                            const oldPos = el.selectionStart || oldValue.length;
                            const raw = oldValue.replace(/\D/g, '');
                            if (!raw) {
                                el.value = '';
                                return;
                            }
                            const formatted = new Intl.NumberFormat('id-ID').format(raw);
                            el.value = formatted;
                            const diff = formatted.length - oldValue.length;
                            const newPos = oldPos + diff;
                            requestAnimationFrame(() => {
                                try {
                                    el.setSelectionRange(newPos, newPos);
                                } catch (err) {}
                            });
                        });
                    }
                });

                // ===== operator filtering & badges (sama persis) =====
                let selectedOperators = [];
                let filteredOperators = [];

                let activeOpIndex = -1;

                function highlightOperator(idx) {
                    const items = operatorList ? Array.from(operatorList.children) : [];
                    if (items.length === 0) { activeOpIndex = -1; return; }
                    // wrap-around
                    if (idx < 0) idx = items.length - 1;
                    if (idx >= items.length) idx = 0;
                    activeOpIndex = idx;
                    items.forEach((el, i) => {
                        el.classList.toggle('is-active', i === idx);
                        el.setAttribute('aria-selected', String(i === idx));
                    });
                    items[idx].scrollIntoView({ block: 'nearest' });
                }

                function updateOperatorList(filteredOptions, keyword = '') {
                    if (!operatorList) return;
                    operatorList.innerHTML = '';
                    activeOpIndex = -1;
                    const shown = filteredOptions.filter(opt =>
                        opt.text.toLowerCase().includes(keyword.toLowerCase())
                    );
                    if (shown.length === 0) {
                        operatorList.classList.add('hidden');
                        operatorInput?.setAttribute('aria-expanded', 'false');
                        return;
                    }
                    shown.forEach((opt, i) => {
                        const item = document.createElement('div');
                        item.textContent = opt.text;
                        item.dataset.value = opt.value;
                        item.className = 'operator-option';
                        item.setAttribute('role', 'option');
                        item.setAttribute('aria-selected', 'false');
                        // mousedown (bukan click) supaya input tidak kehilangan fokus
                        item.addEventListener('mousedown', ev => {
                            ev.preventDefault();
                            addOperator(opt.value);
                        });
                        item.addEventListener('mousemove', () => highlightOperator(i));
                        operatorList.appendChild(item);
                    });
                    operatorList.classList.remove('hidden');
                    operatorInput?.setAttribute('aria-expanded', 'true');
                    // otomatis sorot: yang cocok persis dulu, kalau tidak ada sorot yang pertama
                    const exact = shown.findIndex(o => o.text.toLowerCase() === keyword.toLowerCase());
                    highlightOperator(exact >= 0 ? exact : 0);
                }

                function updateBadges() {
                    if (!operatorBadges) return;
                    operatorBadges.innerHTML = '';
                    selectedOperators.forEach(name => {
                        const badge = document.createElement('div');
                        badge.className = 'badge rounded-pill bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center gap-1 px-2 py-1';
                        const nameLabel = document.createElement('span');
                        nameLabel.textContent = name;
                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.className = 'btn-close';
                        removeButton.setAttribute('aria-label', `Hapus operator ${name}`);
                        removeButton.dataset.name = name;
                        badge.append(nameLabel, removeButton);
                        operatorBadges.appendChild(badge);
                    });
                    if (operatorHidden) operatorHidden.value = selectedOperators.join(', ');
                }

                function filterOperators() {
                    const selectedProses = (proses?.value || '').toUpperCase();
                    let targetBagian = null;
                    let targetGender = null;
                    switch (selectedProses) {
                        case 'PRINT':
                        case 'SORTIR CETAK':
                            targetBagian = ['QC', 'PRINTING'];
                            break;
                        case 'WATERBASE':
                        case 'LAMINASI':
                        case 'LAMINATING':
                        case 'HOCK':
                            targetBagian = ['COATING', 'LAMINASI', 'LAMINATING'];
                            break;
                        case 'HOTPRINT':
                        case 'EMBOSS':
                        case 'DIECUT':
                            targetBagian = 'DIECUT';
                            break;
                        case 'CUTTING':
                            targetBagian = 'CUTTING';
                            break;
                        case 'PRETEL':
                            targetBagian = 'PRETEL';
                            break;
                        case 'LEM':
                        case 'LEM SETENGAH JADI':
                            targetBagian = 'FINISHING';
                            targetGender = 'LAKI-LAKI';
                            break;
                        case 'SORTIR LEM':
                        case 'SORTPACKING':
                            targetBagian = 'FINISHING';
                            targetGender = 'PEREMPUAN';
                            break;
                        default:
                            targetBagian = null;
                    }

                    filteredOperators = allOptions.filter(opt =>
                        opt.departement === 'PRODUKSI' || opt.departement === 'QC' &&
                        opt.status === 'AKTIF' &&
                        (!targetBagian ||
                            (Array.isArray(targetBagian) ?
                                targetBagian.includes(opt.bagian) :
                                opt.bagian === targetBagian)
                        ) &&
                        (!targetGender || opt.kelamin === targetGender)
                    );

                    selectedOperators = [];
                    updateBadges();
                    if (operatorList) operatorList.classList.add('hidden');
                }

                function addOperator(name) {
                    if (!name) return;
                    const valid = filteredOperators.some(o => o.value === name);
                    if (!valid || selectedOperators.includes(name)) return;
                    selectedOperators.push(name);
                    updateBadges();
                    if (operatorInput) operatorInput.value = '';
                    if (operatorList) operatorList.classList.add('hidden');
                    operatorInput?.setAttribute('aria-expanded', 'false');
                }

                if (operatorBadges) {
                    operatorBadges.addEventListener('click', e => {
                        if (e.target.dataset.name) {
                            selectedOperators = selectedOperators.filter(n => n !== e.target.dataset.name);
                            updateBadges();
                        }
                    });
                }

                operatorInput?.addEventListener('input', e => {
                    const keyword = e.target.value.trim();
                    if (keyword.length === 0) {
                        operatorList.classList.add('hidden');
                        operatorInput.setAttribute('aria-expanded', 'false');
                        return;
                    }
                    updateOperatorList(filteredOperators, keyword);
                });

                operatorInput?.addEventListener('keydown', e => {
                    const listOpen = operatorList && !operatorList.classList.contains('hidden');

                    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (!listOpen) {
                            // buka kembali list (mis. setelah Escape) berdasarkan teks yang diketik
                            updateOperatorList(filteredOperators, operatorInput.value.trim());
                            return;
                        }
                        highlightOperator(activeOpIndex + (e.key === 'ArrowDown' ? 1 : -1));
                        return;
                    }

                    if (e.key === 'Escape') {
                        if (listOpen) {
                            e.preventDefault();
                            operatorList.classList.add('hidden');
                            operatorInput.setAttribute('aria-expanded', 'false');
                        }
                        return;
                    }

                    if (e.key === 'Enter') {
                        e.preventDefault();
                        // 1) item yang sedang disorot di list
                        if (listOpen && activeOpIndex >= 0) {
                            const el = operatorList.children[activeOpIndex];
                            if (el) { addOperator(el.dataset.value); return; }
                        }
                        // 2) fallback lama: nama yang diketik persis
                        addOperator(operatorInput.value.trim());
                    }
                });

                // ===== JT Dinamis — dipakai bersama SORTPACKING, SORTIR CETAK, SORTIR LEM (sama persis + recalculate) =====
                let selectedJt = [];
                addJtBtn?.addEventListener('click', () => {
                    const available = allJtTypes.filter(jt => !selectedJt.includes(jt));
                    if (available.length === 0) return alert('Semua jenis JT sudah ditambahkan.');

                    const wrapper = document.createElement('div');
                    wrapper.className = 'd-flex align-items-center gap-2 mb-2';

                    const select = document.createElement('select');
                    select.className = 'form-select flex-grow-1';
                    select.innerHTML = `<option value="">--Pilih JT--</option>` +
                        available.map(jt => `<option value="${jt}">${jt}</option>`).join('');

                    const input = document.createElement('input');
                    input.type = 'number';
                    input.className = 'form-control flex-grow-1 hidden';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.innerHTML = '<i class="bx bx-x" aria-hidden="true"></i><span class="visually-hidden">Hapus jenis JT</span>';
                    removeBtn.className = 'btn btn-sm btn-outline-danger hidden';

                    select.addEventListener('change', () => {
                        const val = select.value;
                        if (!val) return;
                        if (selectedJt.includes(val)) return alert('JT sudah dipilih.');
                        selectedJt.push(val);
                        input.name = val.toLowerCase().replace(/\s+/g, '') + '[]';
                        input.placeholder = `Jumlah ${val}`;
                        input.classList.remove('hidden');
                        removeBtn.classList.remove('hidden');
                        select.disabled = true;
                        // supaya hitung ketika user input JT
                        input.addEventListener('input', () => {
                            calculate(); // hanya hitung ulang, tidak reset operator
                        });
                    });

                    removeBtn.addEventListener('click', () => {
                        const val = select.value;
                        selectedJt = selectedJt.filter(jt => jt !== val);
                        wrapper.remove();
                        calculate();
                    });

                    wrapper.append(select, input, removeBtn);
                    jtContainer.append(wrapper);
                });

                // ===== Kalkulasi =====
                function calculate() {
                    const proc = (proses?.value || '').trim().toUpperCase();
                    const up = parseFloat(unformatNumber(upspk?.value)) || 0;
                    const jtVal = parseFloat(unformatNumber(jtDrik?.value)) || 0;
                    const jtpcsVal = parseFloat(unformatNumber(jtPcs?.value)) || 0;
                    let inputVal = 0; // Inisialisasi inputVal

                    // Total dari semua input JT dinamis (dipakai SORTPACKING, SORTIR CETAK, SORTIR LEM)
                    let jtDynamicSum = 0;
                    jtContainer?.querySelectorAll('input[type="number"], input[type="text"]').forEach(inp => {
                        jtDynamicSum += parseFloat(unformatNumber(inp.value)) || 0;
                    });

                    if (proc === 'SORTPACKING') {
                        // Logika untuk SORTPACKING
                        const boxVal = parseFloat(unformatNumber(boxInput?.value)) || 0;
                        const isiboxVal = parseFloat(unformatNumber(isiboxInput?.value)) || 0;
                        const tambahanVal = parseFloat(unformatNumber(tambahanIsiInput?.value)) || 0;

                        // RUMUS: (box × isibox) + tambahan isi
                        inputVal = (boxVal * isiboxVal) + tambahanVal;


                        // Tampilkan hasil perhitungan di kolom Input (DRIK)
                        if (inputDrik) inputDrik.value = formatNumber(Math.floor(inputVal));
                        if (inputDrik) inputDrik.readOnly = true; // Jadikan readOnly jika hasil rumus
                    } else if (proc === 'SORTIR CETAK') {
                        // SORTIR CETAK tidak memakai Input (DRIK) — output berasal dari Karantina + OK
                        inputVal = 0;
                        if (inputDrik) inputDrik.readOnly = true;
                    } else {
                        // Logika default, ambil nilai dari inputDrik
                        inputVal = parseFloat(unformatNumber(inputDrik?.value)) || 0;
                        if (inputDrik) inputDrik.readOnly = false; // Boleh diisi manual
                    }
                    [tambahanIsiInput].forEach(el => {
                        if (!el) return;
                        el.addEventListener('input', calculate);
                        el.addEventListener('change', calculate);
                    });

                    // SESUDAH — baris Input (DRIK) selalu ditampilkan untuk semua proses
                    const inputDrikRow = inputDrik?.closest('.input-drik-row');
                    if (inputDrikRow) inputDrikRow.style.display = '';

                    // Section JT dinamis tampil untuk SORTPACKING, SORTIR CETAK, SORTIR LEM
                    if (proc === 'SORTPACKING' || proc === 'SORTIR CETAK' || proc === 'SORTIR LEM') {
                        jtSection?.classList.remove('hidden');
                    } else {
                        jtSection?.classList.add('hidden');
                    }

                    // Section khusus SORTIR CETAK (Karantina + OK)
                    if (proc === 'SORTIR CETAK') {
                        sortircetakSection?.classList.remove('hidden');
                    } else {
                        sortircetakSection?.classList.add('hidden');
                    }

                    if (proc === 'SORTPACKING') {
                        sortirSection?.classList.remove('hidden');
                        timSection?.classList.remove('hidden');
                        boxSection?.classList.remove('hidden'); // Tampilkan box section
                        if (outputDrik && outputDrik.parentElement) outputDrik.parentElement.style.display = 'none';
                        if (outputPcs && outputPcs.parentElement) outputPcs.parentElement.style.display = 'none';

                        const jtSum = jtDynamicSum;
                        const jtdrikVal = up > 0 ? jtSum / up : 0;
                        const sortirpcsVal = inputVal + jtSum;
                        const sortirdrikVal = up > 0 ? sortirpcsVal / up : 0;
                        const packingpcsVal = inputVal;
                        const packingdrikVal = up > 0 ? packingpcsVal / up : 0;

                        if (jtPcs) jtPcs.value = formatNumber(Math.floor(jtSum));
                        if (jtDrik) jtDrik.value = formatNumber(Math.floor(jtdrikVal));
                        if (sortirpcs) sortirpcs.value = formatNumber(Math.floor(sortirpcsVal));
                        if (sortirdrik) sortirdrik.value = formatNumber(Math.floor(sortirdrikVal));
                        if (packingpcs) packingpcs.value = formatNumber(Math.floor(packingpcsVal));
                        if (packingdrik) packingdrik.value = formatNumber(Math.floor(packingdrikVal));

                    } else if (proc === 'SORTIR CETAK') {
                        // Tidak pakai section sortpacking/tim/box
                        sortirSection?.classList.add('hidden');
                        timSection?.classList.add('hidden');
                        boxSection?.classList.add('hidden');
                        if (outputDrik && outputDrik.parentElement) outputDrik.parentElement.style.display = '';
                        if (outputPcs && outputPcs.parentElement) outputPcs.parentElement.style.display = '';
                    
                        if (jtDrik) jtDrik.readOnly = true;
                        if (jtPcs) jtPcs.readOnly = true;
                    
                        const karantinaVal = parseFloat(unformatNumber(karantinaInput?.value)) || 0;
                        const okVal = parseFloat(unformatNumber(okInput?.value)) || 0;
                    
                        // JT dinamis masuk LANGSUNG ke JT Drik (tanpa dibagi UP SPK)
                        const jtdrikVal = jtDynamicSum;
                        const jtpcsVal2 = jtdrikVal * up;
                    
                        // RUMUS BARU: Input (DRIK) = Karantina + OK + JT Drik (otomatis, readonly)
                        const inputCalc = karantinaVal + okVal + jtdrikVal;
                        if (inputDrik) {
                            inputDrik.value = formatNumber(Math.floor(inputCalc));
                            inputDrik.readOnly = true;
                        }
                    
                        // outputdrik tetap = karantina + ok (tidak termasuk JT, karena JT sudah disisihkan)
                        const outputdrikVal = karantinaVal + okVal;
                        const outputpcsVal = outputdrikVal * up;
                    
                        if (jtDrik) jtDrik.value = formatNumber(Math.floor(jtdrikVal));
                        if (jtPcs) jtPcs.value = formatNumber(Math.floor(jtpcsVal2));
                        if (outputDrik) outputDrik.value = formatNumber(Math.max(0, Math.floor(outputdrikVal)));
                        if (outputPcs) outputPcs.value = formatNumber(Math.max(0, Math.floor(outputpcsVal)));
                    
                    } else if (proc === 'SORTIR LEM') {
                        // Seperti SORTPACKING tapi tanpa box/isibox/tambahan isi/tim/packing — input diisi manual biasa
                        sortirSection?.classList.add('hidden');
                        timSection?.classList.add('hidden');
                        boxSection?.classList.add('hidden');
                        if (outputDrik && outputDrik.parentElement) outputDrik.parentElement.style.display = '';
                        if (outputPcs && outputPcs.parentElement) outputPcs.parentElement.style.display = '';

                        if (jtDrik) jtDrik.readOnly = true;
                        if (jtPcs) jtPcs.readOnly = true;

                        const jtSum = jtDynamicSum;

                        // RUMUS: outputpcs = input - jtpcs (input & JT sudah dalam satuan PCS)
                        const outputpcsVal = inputVal - jtSum;
                        const jtdrikVal = up > 0 ? jtSum / up : 0;
                        const outputdrikVal = up > 0 ? outputpcsVal / up : 0;

                        if (jtPcs) jtPcs.value = formatNumber(Math.floor(jtSum));
                        if (jtDrik) jtDrik.value = formatNumber(Math.max(0, Math.floor(jtdrikVal)));
                        if (outputPcs) outputPcs.value = formatNumber(Math.max(0, Math.floor(outputpcsVal)));
                        if (outputDrik) outputDrik.value = formatNumber(Math.max(0, Math.floor(outputdrikVal)));

                    } else if (proc === 'LEM' || proc === 'LEM SETENGAH JADI') {
                        sortirSection?.classList.add('hidden');
                        timSection?.classList.add('hidden');
                        boxSection?.classList.add('hidden'); // Sembunyikan box section
                        if (outputDrik && outputDrik.parentElement) outputDrik.parentElement.style.display = '';
                        if (outputPcs && outputPcs.parentElement) outputPcs.parentElement.style.display = '';

                        if (jtDrik) jtDrik.readOnly = true;
                        if (jtPcs) jtPcs.readOnly = false;

                        const outputpcsVal = inputVal - jtpcsVal;
                        const jtdrikVal = up > 0 ? jtpcsVal / up : 0;
                        const outputdrikVal = up > 0 ? outputpcsVal / up : 0;

                        if (outputPcs) outputPcs.value = formatNumber(Math.max(0, Math.floor(outputpcsVal)));
                        if (jtDrik) jtDrik.value = formatNumber(Math.max(0, Math.floor(jtdrikVal)));
                        if (outputDrik) outputDrik.value = formatNumber(Math.max(0, Math.floor(outputdrikVal)));
                    } else {
                        // default case
                        sortirSection?.classList.add('hidden');
                        timSection?.classList.add('hidden');
                        boxSection?.classList.add('hidden'); // Sembunyikan box section
                        if (outputDrik && outputDrik.parentElement) outputDrik.parentElement.style.display = '';
                        if (outputPcs && outputPcs.parentElement) outputPcs.parentElement.style.display = '';

                        if (jtDrik) jtDrik.readOnly = false;
                        if (jtPcs) jtPcs.readOnly = true;

                        const outputdrikVal = inputVal - jtVal;
                        const jtpcsVal2 = jtVal * up;
                        const outputpcsVal = outputdrikVal * up;

                        if (outputDrik) outputDrik.value = formatNumber(Math.max(0, Math.floor(outputdrikVal)));
                        if (jtPcs) jtPcs.value = formatNumber(Math.max(0, Math.floor(jtpcsVal2)));
                        if (outputPcs) outputPcs.value = formatNumber(Math.max(0, Math.floor(outputpcsVal)));
                    }
                }

                // ===== Event listeners to trigger calculate & operator filter =====
                proses?.addEventListener('change', () => {
                    filterOperators();
                    calculate();
                    renderProcessSequence();
                    // toggle sections exactly like original intent:
                    if ((proses.value || '').toUpperCase() === 'SORTPACKING') {
                        boxSection?.classList.remove('hidden');
                    } else {
                        boxSection?.classList.add('hidden');
                    }
                    if ((proses.value || '').toUpperCase() === 'SORTPACKING') {
                        timSection?.classList.remove('hidden');
                    } else {
                        timSection?.classList.add('hidden');
                    }
                    if ((proses.value || '').toUpperCase() === 'SORTPACKING') {
                        setInput?.parentElement?.classList.add('hidden');
                    } else {
                        setInput?.parentElement?.classList.remove('hidden');
                    }

                });
                // Tambahkan listener untuk BOX dan ISIBOX
                [boxInput, isiboxInput].forEach(el => {
                    if (!el) return;
                    el.addEventListener('input', calculate);
                    el.addEventListener('change', calculate);
                });
                // Listener untuk Karantina & OK (SORTIR CETAK)
                [karantinaInput, okInput].forEach(el => {
                    if (!el) return;
                    el.addEventListener('input', calculate);
                    el.addEventListener('change', calculate);
                });
                [upspk, inputDrik, jtDrik, jtPcs].forEach(el => {
                    if (!el) return;
                    el.addEventListener('input', calculate);
                    el.addEventListener('change', calculate);
                });

                // attach listeners for any possible JT named fields from fieldsJT (original)
                const fieldsJT = [
                    'warna', 'banjir', 'beset', 'notok', 'powder', 'wb', 'uvkasar', 'uvmbleset', 'tidakuv',
                    'hotprint', 'laminating', 'laminasikurang', 'laminasi', 'tidakpresisi', 'pecah',
                    'emboss', 'porforasi', 'sobek', 'lengket', 'll'
                ];
                fieldsJT.forEach(f => {
                    const el = row.querySelector(`input[name="${f}"]`);
                    if (el) {
                        el.addEventListener('input', calculate);
                        el.addEventListener('change', calculate);
                    }
                });

                // ===== job lookup (sama persis) =====
                jobInput?.addEventListener('change', function() {
                    const jobId = this.value.trim();
                    if (jobId === '') {
                        processSequence = [];
                        processSequenceError = '';
                        renderProcessSequence();
                        return;
                    }
                    fetch(`/get-job-spreadsheet/${jobId}`)
                        .then(res => {
                            if (!res.ok) throw new Error(`Job ${jobId} tidak ditemukan.`);
                            return res.json();
                        })
                        .then(data => {
                            if (jobInput.value.trim() !== jobId) return;

                            productInput.value = data.product || '';
                            designnoInput.value = data.designno || '';
                            poInput.value = data.po || '';
                            qtyInput.value = (data.qty !== undefined && data.qty !== null) ? data
                                .qty.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
                            processSequence = Array.isArray(data.process_names) ? data.process_names : [];
                            processSequenceError = '';
                            renderProcessSequence();
                        })
                        .catch(error => {
                            if (jobInput.value.trim() !== jobId) return;

                            productInput.value = '';
                            designnoInput.value = '';
                            poInput.value = '';
                            qtyInput.value = '';
                            processSequence = [];
                            processSequenceError = 'Gagal memuat urutan proses.';
                            renderProcessSequence();
                            console.error('Gagal memuat data job dan urutan proses.', error);
                        });
                });

                qtyInput?.addEventListener('input', function(e) {
                    const raw = this.value.replace(/\./g, '');
                    if (isNaN(raw)) return;
                    this.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    try {
                        this.setSelectionRange(this.value.length, this.value.length);
                    } catch (err) {}
                });

                // initial filterOperators & calculate for this row
                filterOperators();
                calculate();

                // provide a remove-row button (if you want per-row remove)
                if (!row.querySelector('.remove-row-btn')) {
                    const h2 = row.querySelector('h2');
                    // add Remove Row button in header
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'remove-row-btn btn btn-sm btn-outline-danger ms-2';
                    removeBtn.textContent = 'Hapus Proses';
                    removeBtn.addEventListener('click', () => {
                        row.remove();
                    });
                    if (h2) h2.appendChild(removeBtn);
                }
                // ===== COLLAPSE/EXPAND LOGIC =====
                const toggleBtn = row.querySelector('.toggle-collapse');
                const content = row.querySelector('.row-content');
                const preview = row.querySelector('.collapse-preview');
                const prosesSel = row.querySelector('.proses');
                const jobSel = row.querySelector('.job-input');
                const productSel = row.querySelector('.product-input');

                // Fungsi update preview
                function updatePreview() {
                    const prosesText = (prosesSel?.value || '').toUpperCase();
                    const jobText = (jobSel?.value || '');
                    const prodText = (productSel?.value || '');
                    if (!prosesText && !jobText && !prodText) {
                        preview.textContent = '(belum diisi)';
                    } else {
                        preview.textContent = `${prosesText} ${jobText} ${prodText}`.trim();
                    }
                }

                // Fungsi toggle collapse
                function setCollapsed(state) {
                    if (state) {
                        content.style.display = 'none';
                        toggleBtn.textContent = 'Tampilkan detail';
                        updatePreview();
                    } else {
                        content.style.display = '';
                        toggleBtn.textContent = 'Sembunyikan';
                        preview.textContent = '';
                    }
                    toggleBtn.setAttribute('aria-expanded', String(!state));
                    row.dataset.collapsed = state ? 'true' : 'false';
                }

                // Event tombol collapse
                toggleBtn.addEventListener('click', () => {
                    const isCollapsed = row.dataset.collapsed === 'true';
                    setCollapsed(!isCollapsed);
                });

                // Auto update preview ketika data berubah
                [prosesSel, jobSel, productSel].forEach(el => {
                    el?.addEventListener('change', updatePreview);
                    el?.addEventListener('input', updatePreview);
                });

                // Default: expand saat pertama kali
                setCollapsed(false);
            } // end initRow

            // initialize existing rows
            document.querySelectorAll('.row-item').forEach(initRow);

            // Add Row logic: clone the first row and re-init events
            document.getElementById('add-row-btn')?.addEventListener('click', () => {
                const container = document.getElementById('rows-container');
                const first = container.querySelector('.row-item');
                if (!first) return;
                const clone = first.cloneNode(true);
                const rowNumber = container.querySelectorAll('.row-item').length + 1;
                clone.dataset.rowIndex = rowNumber;
                clone.querySelector('.ppx-process-sequence')?.replaceChildren();
                clone.querySelector('.ppx-process-sequence-wrap')?.classList.remove('is-visible');
                const rowCaption = clone.querySelector('.row-caption');
                if (rowCaption) rowCaption.textContent = `Baris ${rowNumber} · Detail pencatatan produksi`;

                // reset values in clone
                clone.querySelectorAll('input, select, textarea').forEach(el => {
                    // keep hidden operator-hidden input but clear value
                    if (el.type === 'hidden') el.value = '';
                    else if (el.tagName.toLowerCase() === 'select') el.selectedIndex = 0;
                    else el.value = '';
                });
                // ===== RESET ERROR STATE (PENTING) =====
                clone.classList.remove('row-time-error');
                clone.dataset.collapsed = 'false';

                // sembunyikan badge error
                const badge = clone.querySelector('.time-error-badge');
                if (badge) badge.classList.add('hidden');

                // remove jt entries in clone
                clone.querySelectorAll('.jt-container').forEach(c => c.innerHTML = '');
                // hide dynamic sections initially
                clone.querySelectorAll('.jt-section').forEach(s => s.classList.add('hidden'));
                clone.querySelectorAll('.sortpacking-section').forEach(s => s.classList.add('hidden'));
                clone.querySelectorAll('.sortircetak-section').forEach(s => s.classList.add('hidden'));
                clone.querySelectorAll('.tim-section').forEach(t => t.classList.add('hidden'));
                clone.querySelectorAll('.input-drik-row').forEach(r => r.style.display = '');
                // append clone and init
                container.appendChild(clone);
                initRow(clone);
                document.querySelectorAll('.row-item').forEach(r => {
                    const btn = r.querySelector('.toggle-collapse');
                    const content = r.querySelector('.row-content');
                    const preview = r.querySelector('.collapse-preview');
                    if (r === clone) {
                        content.style.display = ''; // expand
                        btn.textContent = 'Sembunyikan';
                        btn.setAttribute('aria-expanded', 'true');
                        preview.textContent = '';
                        r.dataset.collapsed = 'false';
                    } else {
                        content.style.display = 'none'; // collapse
                        btn.textContent = 'Tampilkan detail';
                        btn.setAttribute('aria-expanded', 'false');
                        const prosesText = (r.querySelector('.proses')?.value || '').toUpperCase();
                        const jobText = (r.querySelector('.job-input')?.value || '');
                        const prodText = (r.querySelector('.product-input')?.value || '');
                        preview.textContent = `${prosesText} ${jobText} ${prodText}`.trim();
                        r.dataset.collapsed = 'true';
                    }
                });
                // scroll into view
                clone.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

            // On form submit: unformat numeric fields (convert formatted string to plain digits)
            document.getElementById('spreadsheet-form')?.addEventListener('submit', (ev) => {
                // Beri index baris eksplisit pada input JT dinamis (warna[2], banjir[0], ...)
                // supaya nilai JT tidak "bergeser" ke baris lain saat hanya sebagian baris yang punya JT.
                document.querySelectorAll('#rows-container .row-item').forEach((rowEl, rowIdx) => {
                    rowEl.querySelectorAll('.jt-container input[name$="[]"]').forEach(inp => {
                        inp.name = inp.name.replace(/\[\]$/, '[' + rowIdx + ']');
                    });
                });
                // select all formatted number inputs across all rows and remove dots
                document.querySelectorAll('input').forEach(inp => {
                    if (!inp) return;
                    const name = inp.getAttribute('name') || '';
                    // We will unformat inputs which originally are numeric in your original script:
                    const checkNames = ['input[]', 'upspk[]', 'jtdrik[]', 'jtpcs[]', 'sortirpcs[]',
                        'sortirdrik[]', 'packingpcs[]', 'packingdrik[]', 'outputdrik[]',
                        'outputpcs[]', 'qty[]', 'karantina[]', 'ok[]'
                    ];
                    // Accept also non-suffixed names if present
                    if (name && (checkNames.includes(name) || checkNames.some(n => name.startsWith(n
                            .replace('[]', ''))))) {
                        inp.value = unformatNumber(inp.value);
                    }
                });
                // allow form to submit
            });

        }); // end DOMContentLoaded
        // Event delegation untuk tombol Remove Row (bekerja untuk tombol yang di-clone)
        const rowsContainer = document.getElementById('rows-container');
        rowsContainer?.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-row-btn');
            if (!btn) return;
            const row = btn.closest('.row-item');
            if (!row) return;

            // jangan hapus semua row, minimal 1 row tersisa
            const total = rowsContainer.querySelectorAll('.row-item').length;
            if (total <= 1) {
                alert('Minimal harus ada 1 row.');
                return;
            }
            row.remove();
        });
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('spreadsheet-form');
            const submitBtn = document.getElementById('submitBtn');
            const spinner = document.getElementById('loadingSpinner');
            const btnText = document.getElementById('btnText');

            if (!form || !submitBtn) return;

            let isSubmitting = false;

            form.addEventListener('submit', () => {
                if (isSubmitting) {
                    return false; // ⛔ STOP double submit
                }

                isSubmitting = true;

                submitBtn.disabled = true;
                spinner.classList.remove('hidden');
                btnText.textContent = 'Menyimpan...';
            });
        });
    </script>
    </div>
@endsection