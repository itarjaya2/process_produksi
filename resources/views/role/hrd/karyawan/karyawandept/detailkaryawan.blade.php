@extends('layouts.main')

@section('page-title', 'Profil Karyawan')

@section('main-content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        .employee-profile {
            --profile-accent: var(--bs-primary);
            --profile-accent-soft: var(--bs-primary-bg-subtle);
            --profile-accent-border: var(--bs-primary-border-subtle);
            --profile-text: var(--bs-body-color);
            --profile-muted: var(--bs-secondary-color);
            --profile-border: var(--bs-border-color);
            --profile-surface: var(--bs-paper-bg);
            --profile-surface-soft: var(--bs-body-bg);
            --profile-success: var(--bs-success-text-emphasis);
            --profile-success-soft: var(--bs-success-bg-subtle);
            --profile-success-border: var(--bs-success-border-subtle);
            --profile-warning: var(--bs-warning-text-emphasis);
            --profile-warning-soft: var(--bs-warning-bg-subtle);
            --profile-warning-border: var(--bs-warning-border-subtle);
            --profile-danger: var(--bs-danger-text-emphasis);
            --profile-danger-soft: var(--bs-danger-bg-subtle);
            --profile-danger-border: var(--bs-danger-border-subtle);
            --profile-shadow: var(--bs-box-shadow);
            --profile-shadow-soft: var(--bs-box-shadow-sm);
        }

        .employee-profile .text-muted {
            color: var(--profile-muted) !important;
        }

        .employee-profile .profile-hero,
        .employee-profile .profile-nav,
        .employee-profile .profile-panel,
        .employee-profile .info-card,
        .employee-profile .personal-summary-item {
            border: 1px solid var(--profile-border);
            background: var(--profile-surface);
            box-shadow: var(--profile-shadow-soft);
        }

        .employee-profile .profile-hero {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            box-shadow: var(--profile-shadow);
        }

        .employee-profile .profile-hero::before {
            position: absolute;
            inset: 18px auto 18px 0;
            width: 3px;
            border-radius: 0 4px 4px 0;
            background: var(--profile-accent);
            content: '';
        }

        .profile-hero-content {
            padding: 16px 20px;
        }

        .profile-hero-main {
            display: flex;
            min-width: 0;
            flex: 1 1 580px;
            align-items: center;
            gap: 14px;
        }

        .profile-identity-copy {
            min-width: 0;
            flex: 1 1 auto;
        }

        .profile-avatar {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--profile-accent-border);
            border-radius: 50%;
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
            font-size: 24px;
        }

        .profile-name {
            color: var(--profile-text);
            font-size: clamp(21px, 2.2vw, 27px);
            font-weight: 700;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .profile-meta-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .profile-meta-badge,
        .profile-status {
            display: inline-flex;
            min-height: 35px;
            align-items: center;
            gap: 7px;
            padding: 5px 10px 5px 6px;
            border: 1px solid var(--profile-accent-border);
            border-radius: 999px;
            background: var(--profile-surface);
            color: var(--profile-text);
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
        }

        .profile-meta-badge .material-symbols-outlined {
            display: inline-flex;
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
            font-size: 14px;
        }

        .profile-status {
            padding: 5px 10px 5px 8px;
            border-color: var(--profile-success-border);
            background: var(--profile-success-soft);
            color: var(--profile-success);
            font-weight: 700;
        }

        .profile-status.is-onboarding {
            border-color: var(--profile-warning-border);
            background: var(--profile-warning-soft);
            color: var(--profile-warning);
        }

        .profile-status.is-inactive {
            border-color: var(--profile-danger-border);
            background: var(--profile-danger-soft);
            color: var(--profile-danger);
        }

        .profile-status .status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .profile-offboarding-countdown {
            display: flex;
            min-width: 174px;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            text-align: right;
        }

        .profile-offboarding-countdown strong {
            color: var(--profile-warning);
            font-size: 24px;
            line-height: 1.2;
        }

        .profile-offboarding-countdown small {
            color: var(--profile-muted);
            font-size: 11px;
        }

        .profile-offboarding-countdown .countdown-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .04em;
        }

        .profile-offboarding-countdown.is-urgent strong {
            color: var(--profile-danger);
        }

        .profile-nav {
            display: flex;
            flex-wrap: nowrap;
            gap: 8px;
            overflow-x: auto;
            padding: 7px 10px;
            border-radius: 6px;
        }

        .profile-nav .nav-link {
            display: inline-flex;
            min-height: 42px;
            flex: 0 0 auto;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 4px;
            color: var(--profile-accent);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .profile-nav .nav-link.active,
        .profile-nav .nav-link[aria-selected="true"] {
            border-color: var(--profile-accent-border);
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .profile-nav .material-symbols-outlined {
            font-size: 18px;
        }

        .profile-nav .nav-link:focus-visible {
            outline: 2px solid var(--profile-accent);
            outline-offset: 2px;
        }

        .employee-profile .profile-panel {
            overflow: hidden;
            border-radius: 6px;
            box-shadow: var(--profile-shadow);
        }

        .profile-panel-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--profile-border);
        }

        .profile-panel-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .profile-panel-heading-copy {
            flex: 1 1 200px;
        }

        .profile-panel-title {
            margin: 0 0 3px;
            color: var(--profile-text);
            font-size: 15px;
            font-weight: 700;
        }

        .profile-panel-description {
            margin: 0;
            color: var(--profile-muted);
            font-size: 12px;
        }

        .profile-panel-content {
            padding: 22px 24px 24px;
        }

        .personal-summary {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 16px;
        }

        .personal-summary-item {
            display: flex;
            min-width: 0;
            min-height: 76px;
            align-items: center;
            gap: 8px;
            padding: 10px;
            border-radius: 6px;
        }

        .personal-summary-icon {
            display: inline-flex;
            width: 30px;
            height: 30px;
            flex: 0 0 30px;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            background: var(--profile-accent-soft);
            color: var(--profile-accent);
        }

        .personal-summary-icon.is-alert {
            background: var(--profile-danger-soft);
            color: var(--profile-danger);
        }

        .personal-summary-label {
            margin-bottom: 4px;
            color: var(--profile-muted);
            font-size: 10px;
            font-weight: 600;
        }

        .personal-summary-value {
            margin: 0;
            color: var(--profile-text);
            font-size: clamp(11px, .9vw, 14px);
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .personal-sections,
        .personal-extra-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 1fr;
            gap: 12px;
        }

        .personal-extra-grid {
            margin-top: 12px;
        }

        .personal-extra-grid .is-wide {
            grid-column: 1 / -1;
        }

        .info-card {
            height: 100%;
            padding: 16px 18px;
            border-radius: 6px;
        }

        .info-card-title,
        .personal-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 11px;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 700;
        }

        .info-card-title .material-symbols-outlined,
        .personal-section-title .material-symbols-outlined {
            color: var(--profile-accent);
            font-size: 17px;
        }

        .profile-details {
            margin: 0;
        }

        .profile-detail-row {
            display: grid;
            grid-template-columns: minmax(110px, 40%) minmax(0, 1fr);
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid var(--profile-border);
        }

        .profile-detail-row:first-child {
            padding-top: 0;
        }

        .profile-detail-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .profile-detail-label {
            color: var(--profile-muted);
            font-size: 11px;
            font-weight: 400;
        }

        .profile-detail-value {
            overflow-wrap: anywhere;
            color: var(--profile-text);
            font-size: 11px;
            font-weight: 600;
        }

        .personal-extra-grid p {
            margin: 0;
            color: var(--profile-text);
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .employee-profile .profile-table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .employee-profile .profile-table thead th {
            padding: 10px 12px;
            border-bottom-color: var(--profile-border);
            background: var(--profile-surface-soft);
            color: var(--profile-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .employee-profile .profile-table tbody td {
            padding: 12px;
            color: var(--profile-text);
            font-size: 12px;
        }

        .employee-profile .profile-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .profile-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding: 24px 12px;
            color: var(--profile-muted);
            text-align: center;
        }

        .profile-empty-state .material-symbols-outlined {
            font-size: 28px;
        }

        .employee-profile .progress {
            border-radius: 999px;
            background: var(--profile-surface-soft);
        }

        .employee-profile .progress-bar {
            border-radius: 999px;
            background: var(--profile-accent);
        }

        .employee-profile .btn {
            border-radius: 4px;
        }

        .employee-profile .modal-content {
            overflow: hidden;
            border-color: var(--profile-border);
            border-radius: 6px;
        }

        @media (max-width: 1399.98px) {
            .personal-summary {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .personal-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .profile-hero::before {
                inset: 14px auto 14px 0;
            }

            .profile-hero-content {
                padding: 14px 14px 14px 16px;
            }

            .profile-hero-main {
                flex-basis: 100%;
                align-items: flex-start;
                gap: 10px;
            }

            .profile-avatar {
                width: 42px;
                height: 42px;
                flex-basis: 42px;
                border-radius: 5px;
            }

            .profile-name {
                font-size: clamp(20px, 5vw, 25px);
            }

            .profile-offboarding-countdown {
                width: 100%;
                min-width: 0;
                align-items: flex-start;
                text-align: left;
            }

            .profile-nav {
                gap: 2px;
                padding: 5px;
            }

            .profile-nav .nav-link {
                min-height: 38px;
                gap: 6px;
                padding: 6px 9px;
                font-size: 10px;
            }

            .profile-panel-heading,
            .profile-panel-content {
                padding: 16px;
            }

            .personal-summary {
                grid-template-columns: 1fr;
            }

            .personal-sections,
            .personal-extra-grid {
                grid-template-columns: 1fr;
                grid-auto-rows: auto;
            }

            .personal-extra-grid .is-wide {
                grid-column: auto;
            }

            .profile-detail-row {
                grid-template-columns: minmax(100px, 42%) minmax(0, 1fr);
                gap: 7px;
            }
        }
    </style>

    @php
        $canViewContractDocument = auth()->check();
        $inactive = in_array($karyawan->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true);
        $isOffboarding = $karyawan->status === 'OFFBOARDING';
        $isActiveEmployee = $karyawan->status === 'AKTIF';
        $statusLabel = match ($karyawan->status) {
            'ONBOARDING' => 'Onboarding',
            'OFFBOARDING' => 'Offboarding',
            'AKTIF' => 'Aktif',
            default => 'Tidak Aktif',
        };
        $personal = $karyawan->personal;
        $startDate = $karyawan->tglmasuk ? \Carbon\Carbon::parse($karyawan->tglmasuk) : null;
        $contractEnd = $karyawan->kontrak_berakhir ? \Carbon\Carbon::parse($karyawan->kontrak_berakhir) : null;
        $daysToEnd = $contractEnd
            ? now()->startOfDay()->diffInDays($contractEnd->copy()->startOfDay(), false)
            : null;
        $contractDaysRemaining = $daysToEnd !== null && $daysToEnd >= 0 ? $daysToEnd : null;
        $contractDaysOverdue = $daysToEnd !== null && $daysToEnd < 0 ? abs($daysToEnd) : null;
        $contractEndsSoon = $contractDaysRemaining !== null && $contractDaysRemaining < 30;
        $serviceDuration = $startDate
            ? $startDate->diff(now())->format('%y tahun %m bulan %d hari')
            : 'Belum diisi';
        $profilePersonal = [
            'Identitas Dasar' => [
                'Nama Lengkap' => $karyawan->nama ?: 'Belum diisi',
                'Nomor Induk Kependudukan (NIK)' => $personal?->nik ?: 'Belum diisi',
                'Tempat dan Tanggal Lahir' => trim(implode(', ', array_filter([
                    $personal?->tempat_lahir,
                    $personal?->tanggal_lahir?->format('d M Y'),
                ]))) ?: 'Belum diisi',
                'Jenis Kelamin' => $personal?->jenis_kelamin ?: 'Belum diisi',
                'Status Perkawinan' => $personal?->status_pernikahan ?: 'Belum diisi',
                'Agama' => $personal?->agama ?: 'Belum diisi',
                'Golongan Darah' => $personal?->golongan_darah ?: 'Belum diisi',
            ],
            'Kontak dan Alamat' => [
                'Nomor Telepon' => $personal?->no_telepon ?: 'Belum diisi',
                'Email Pribadi' => $personal?->email_pribadi ?: 'Belum diisi',
                'Alamat Domisili' => $personal?->alamat ?: 'Belum diisi',
                'Alamat KTP' => $personal?->alamat_ktp ?: 'Belum diisi',
            ],
            'Kontak Darurat' => [
                'Nama Kontak' => $personal?->nama_kontak_darurat ?: 'Belum diisi',
                'Hubungan' => $personal?->hubungan_kontak_darurat ?: 'Belum diisi',
                'Nomor Telepon' => $personal?->telepon_kontak_darurat ?: 'Belum diisi',
            ],
            'Informasi Perbankan' => [
                'Nama Bank' => $personal?->nama_bank ?: 'Belum diisi',
                'Cabang Bank' => $personal?->cabang_bank ?: 'Belum diisi',
                'Nomor Rekening' => $personal?->nomor_rekening ?: 'Belum diisi',
                'Nama Pemilik Rekening' => $personal?->nama_pemilik_rekening ?: 'Belum diisi',
            ],
        ];
        $profileEmployee = [
            'Informasi Pekerjaan' => [
                'Nomor Pokok Karyawan (NPK)' => $karyawan->npk ?: 'Belum diisi',
                'Status Karyawan' => $statusLabel,
                'Departemen' => $karyawan->departement ?: 'Belum diisi',
                'Jabatan' => $karyawan->jabatan ?: 'Belum diisi',
                'Golongan Jabatan' => $karyawan->golonganjabatan ?: 'Belum diisi',
                'Bagian' => $karyawan->bagian ?: 'Belum diisi',
                'Tanggal Masuk' => $startDate?->format('d M Y') ?: 'Belum diisi',
                'Kontrak Berakhir' => $contractEnd?->format('d M Y') ?: 'Belum diisi',
                'Dokumen Kontrak' => $karyawan->dokumen_kontrak ? 'Dokumen tersimpan' : 'Belum diunggah',
            ],
        ];
        $profileEducation = $personal?->pendidikan;
        $profileExperience = $personal?->pengalaman_kerja;
        $profileAdditional = $personal?->informasi_tambahan;
        $completedOnboarding = $karyawan->onboardingAssignments->where('status', 'selesai')->count();
        $totalOnboarding = $karyawan->onboardingAssignments->count();
        $completedOffboarding = $karyawan->offboardingAssignments->where('status', 'selesai')->count();
        $totalOffboarding = $karyawan->offboardingAssignments->count();
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y employee-profile">
        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2" role="status" aria-live="polite">
                <i class="bx bx-check-circle" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Karyawan &amp; Departemen</div>
                <h4 class="fw-bold mb-1">Profil Karyawan</h4>
            </div>
            <div class="d-flex flex-wrap gap-2 ms-auto">
                <a href="{{ route('karyawan.index') }}" class="btn btn-label-secondary btn-sm text-nowrap">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">arrow_back</span>
                    Kembali ke Daftar Karyawan
                </a>
                @if ($karyawan->status === 'AKTIF')
                    <button type="button" class="btn btn-label-danger btn-sm text-nowrap" data-bs-toggle="modal"
                        data-bs-target="#startOffboardingModal">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">logout</span>
                        Mulai Offboarding
                    </button>
                @endif
                <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-label-primary btn-sm text-nowrap">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">edit</span>
                    Edit profil
                </a>
            </div>
        </div>

        <section class="card profile-hero mb-3" aria-label="Ringkasan karyawan">
            <div class="card-body profile-hero-content">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 gap-md-4">
                    <div class="profile-hero-main">
                        <div class="profile-avatar" aria-hidden="true"><i class="bx bx-user"></i></div>
                        <div class="profile-identity-copy">
                            <div class="profile-name mb-2">{{ $karyawan->nama ?: 'Nama belum diisi' }}</div>
                            <div class="profile-meta-badges">
                                <span class="profile-status {{ $isActiveEmployee ? '' : ($inactive ? 'is-inactive' : 'is-onboarding') }}">
                                    <span class="status-dot" aria-hidden="true"></span>
                                    Karyawan {{ $statusLabel }}
                                </span>
                                @if ($karyawan->jabatan)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">work</span>
                                        {{ $karyawan->jabatan }}
                                    </span>
                                @endif
                                @if ($karyawan->departement)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">domain</span>
                                        {{ $karyawan->departement }}
                                    </span>
                                @endif
                                @if ($karyawan->npk)
                                    <span class="badge profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                                        NPK: {{ $karyawan->npk }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($isOffboarding)
                        <div class="profile-offboarding-countdown {{ $daysToEnd !== null && $daysToEnd <= 0 ? 'is-urgent' : '' }}"
                            role="status" aria-live="polite">
                            <small class="countdown-label">HARI TERAKHIR KERJA</small>
                            @if ($daysToEnd === null)
                                <strong>Tanggal kontrak belum diisi</strong>
                            @elseif ($daysToEnd > 0)
                                <strong>H-{{ $daysToEnd }}</strong>
                                <small>{{ $contractEnd->format('d M Y') }}</small>
                            @elseif ($daysToEnd === 0)
                                <strong>HARI INI</strong>
                                <small>{{ $contractEnd->format('d M Y') }}</small>
                            @else
                                <strong>Lewat {{ abs($daysToEnd) }} hari</strong>
                                <small>{{ $contractEnd->format('d M Y') }}</small>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <nav class="profile-nav mb-3" aria-label="Bagian profil karyawan" role="tablist">
            <button class="nav-link active" id="employeePersonalTab" data-bs-toggle="tab" data-bs-target="#employeePersonalPanel"
                type="button" role="tab" aria-controls="employeePersonalPanel" aria-selected="true">
                <span class="material-symbols-outlined" aria-hidden="true">person</span>Data Pribadi
            </button>
            <button class="nav-link" id="employeeWorkTab" data-bs-toggle="tab" data-bs-target="#employeeWorkPanel"
                type="button" role="tab" aria-controls="employeeWorkPanel" aria-selected="false">
                <span class="material-symbols-outlined" aria-hidden="true">badge</span>Pekerjaan
            </button>
            @if ($karyawan->status === 'ONBOARDING')
                <button class="nav-link" id="employeeOnboardingTab" data-bs-toggle="tab" data-bs-target="#employeeOnboardingPanel"
                    type="button" role="tab" aria-controls="employeeOnboardingPanel" aria-selected="false">
                    <span class="material-symbols-outlined" aria-hidden="true">checklist</span>Onboarding
                </button>
            @endif
            @if ($karyawan->offboardingRecord)
                <button class="nav-link" id="employeeOffboardingTab" data-bs-toggle="tab" data-bs-target="#employeeOffboardingPanel"
                    type="button" role="tab" aria-controls="employeeOffboardingPanel" aria-selected="false">
                    <span class="material-symbols-outlined" aria-hidden="true">assignment_return</span>Offboarding
                </button>
            @endif
            <button class="nav-link" id="employeeTrainingTab" data-bs-toggle="tab" data-bs-target="#employeeTrainingPanel"
                type="button" role="tab" aria-controls="employeeTrainingPanel" aria-selected="false">
                <span class="material-symbols-outlined" aria-hidden="true">school</span>Pelatihan
            </button>
        </nav>

        <div class="tab-content">
            <section class="tab-pane fade show active" id="employeePersonalPanel" role="tabpanel" aria-labelledby="employeePersonalTab" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon">
                            <span class="material-symbols-outlined" aria-hidden="true">person</span>
                        </div>
                        <div class="profile-panel-heading-copy">
                            <h5 class="profile-panel-title">Data Pribadi</h5>
                            <p class="profile-panel-description">Informasi identitas, alamat, dan kontak karyawan.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        <div class="personal-summary">
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true"><span class="material-symbols-outlined">event_available</span></span>
                                <div>
                                    <div class="personal-summary-label">Tanggal Masuk</div>
                                    <p class="personal-summary-value">{{ $startDate?->format('d M Y') ?: 'Belum diisi' }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true"><span class="material-symbols-outlined">event_busy</span></span>
                                <div>
                                    <div class="personal-summary-label">Kontrak Berakhir</div>
                                    <p class="personal-summary-value">{{ $contractEnd?->format('d M Y') ?: 'Belum diisi' }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon {{ $contractDaysOverdue !== null || $contractDaysRemaining === 0 || $contractEndsSoon ? 'is-alert' : '' }}" aria-hidden="true">
                                    <span class="material-symbols-outlined">{{ $contractDaysOverdue !== null || $contractDaysRemaining === 0 || $contractEndsSoon ? 'warning' : 'hourglass_bottom' }}</span>
                                </span>
                                <div>
                                    <div class="personal-summary-label">Sisa Kontrak</div>
                                    @if ($daysToEnd === null)
                                        <p class="personal-summary-value text-danger">Belum diisi</p>
                                        <span class="small text-muted">Tanggal akhir belum ditentukan</span>
                                    @elseif ($contractDaysOverdue !== null)
                                        <p class="personal-summary-value text-danger">Sudah berakhir</p>
                                        <span class="small text-danger">Berakhir {{ $contractDaysOverdue }} hari lalu</span>
                                    @elseif ($contractDaysRemaining === 0)
                                        <p class="personal-summary-value text-danger">Hari ini</p>
                                        <span class="small text-danger">Kontrak berakhir hari ini</span>
                                    @else
                                        <p class="personal-summary-value {{ $contractEndsSoon ? 'text-danger' : '' }}">{{ $contractDaysRemaining }} hari</p>
                                        <span class="small text-muted">tersisa</span>
                                    @endif
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true"><span class="material-symbols-outlined">schedule</span></span>
                                <div>
                                    <div class="personal-summary-label">Masa Kerja</div>
                                    <p class="personal-summary-value">{{ $serviceDuration }}</p>
                                </div>
                            </div>
                            <div class="personal-summary-item">
                                <span class="personal-summary-icon" aria-hidden="true"><span class="material-symbols-outlined">badge</span></span>
                                <div>
                                    <div class="personal-summary-label">Status Karyawan</div>
                                    <p class="personal-summary-value">{{ $statusLabel }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="personal-sections">
                            @foreach ($profilePersonal as $group => $fields)
                                <section class="info-card">
                                    <h6 class="info-card-title">
                                        <span class="material-symbols-outlined" aria-hidden="true">
                                            {{ match ($group) {
                                                'Identitas Dasar' => 'id_card',
                                                'Kontak dan Alamat' => 'location_on',
                                                'Kontak Darurat' => 'contact_phone',
                                                default => 'account_balance',
                                            } }}
                                        </span>
                                        {{ $group }}
                                    </h6>
                                    <dl class="profile-details">
                                        @foreach ($fields as $label => $value)
                                            <div class="profile-detail-row">
                                                <dt class="profile-detail-label">{{ $label }}</dt>
                                                <dd class="profile-detail-value mb-0">{{ $value }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                </section>
                            @endforeach
                        </div>
                        <div class="personal-extra-grid">
                            <section class="info-card">
                                <h6 class="info-card-title"><span class="material-symbols-outlined" aria-hidden="true">workspace_premium</span>Pendidikan</h6>
                                <p>{{ $profileEducation ?: 'Belum ada informasi pendidikan.' }}</p>
                            </section>
                            <section class="info-card">
                                <h6 class="info-card-title"><span class="material-symbols-outlined" aria-hidden="true">work_history</span>Pengalaman Kerja</h6>
                                <p>{{ $profileExperience ?: 'Belum ada informasi pengalaman kerja.' }}</p>
                            </section>
                            <section class="info-card is-wide">
                                <h6 class="info-card-title"><span class="material-symbols-outlined" aria-hidden="true">info</span>Informasi Tambahan</h6>
                                <p>{{ $profileAdditional ?: 'Belum ada informasi tambahan.' }}</p>
                            </section>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tab-pane fade" id="employeeWorkPanel" role="tabpanel" aria-labelledby="employeeWorkTab" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon">
                            <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                        </div>
                        <div class="profile-panel-heading-copy">
                            <h5 class="profile-panel-title">Pekerjaan</h5>
                            <p class="profile-panel-description">Informasi jabatan, departemen, dan fasilitas karyawan.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        <div class="row g-3">
                            @foreach ($profileEmployee as $group => $fields)
                                <div class="col-lg-6">
                                    <section class="info-card">
                                        <h6 class="info-card-title">
                                            <span class="material-symbols-outlined" aria-hidden="true">work</span>
                                            {{ $group }}
                                        </h6>
                                        <dl class="profile-details">
                                            @foreach ($fields as $label => $value)
                                                <div class="profile-detail-row">
                                                    <dt class="profile-detail-label">{{ $label }}</dt>
                                                    <dd class="profile-detail-value mb-0">
                                                        @if ($label === 'Dokumen Kontrak' && $karyawan->dokumen_kontrak && $canViewContractDocument)
                                                            <a href="{{ route('karyawan.contract-document', $karyawan) }}"
                                                                target="_blank" rel="noopener">
                                                                <i class="bx bx-file me-1" aria-hidden="true"></i>Lihat dokumen
                                                            </a>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </section>
                                </div>
                            @endforeach
                            <div class="col-12">
                                <section class="info-card" id="employee-facilities" tabindex="-1"
                                    aria-labelledby="employee-facilities-heading">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                        <h6 class="info-card-title mb-0" id="employee-facilities-heading">
                                            <span class="material-symbols-outlined" aria-hidden="true">apparel</span>
                                            Asset dan Fasilitas
                                        </h6>
                                        @unless ($inactive)
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                                                <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">add</span>
                                                Tambah Asset
                                            </button>
                                        @endunless
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover profile-table">
                                            <thead>
                                                <tr>
                                                    <th>Asset</th>
                                                    <th>Kode</th>
                                                    <th>Tanggal Pemberian</th>
                                                    <th>Kondisi</th>
                                                    <th>Tanggal Pengembalian</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($karyawan->facilities as $facility)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $facility->asset?->name ?? $facility->nama_fasilitas ?? 'Asset' }}</td>
                                                        <td>{{ $facility->asset?->code ?? $facility->nomor_aset ?? '—' }}</td>
                                                        <td>{{ $facility->tanggal_pemberian?->format('d M Y') ?? '—' }}</td>
                                                        <td>{{ $facility->kondisi ?: '—' }}</td>
                                                        <td>{{ $facility->tanggal_pengembalian?->format('d M Y') ?? '—' }}</td>
                                                        <td>{{ $facility->keterangan ?: '—' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6">
                                                            <div class="profile-empty-state">
                                                                <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
                                                                <span>Belum ada asset yang diberikan.</span>
                                                            </div>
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
            </section>

            @if ($karyawan->status === 'ONBOARDING')
                <section class="tab-pane fade" id="employeeOnboardingPanel" role="tabpanel" aria-labelledby="employeeOnboardingTab" tabindex="0">
                    <div class="profile-panel">
                        <div class="profile-panel-heading">
                            <div class="profile-panel-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                            </div>
                            <div class="profile-panel-heading-copy">
                                <h5 class="profile-panel-title">Onboarding</h5>
                                <p class="profile-panel-description">Daftar tugas onboarding dan status pengerjaan karyawan.</p>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" id="onboardingFacilityShortcut" class="btn btn-outline-primary btn-sm"
                                    aria-controls="employeeWorkPanel">
                                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px"
                                        aria-hidden="true">apparel</span>
                                    Lihat Fasilitas
                                </button>
                                @if ($availableOnboardingTasks->isNotEmpty())
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#addOnboardingTaskModal">
                                        Tambah Tugas
                                    </button>
                                @endif
                                <a href="{{ route('onboarding.index') }}" class="btn btn-outline-primary btn-sm">
                                    Kelola onboarding
                                </a>
                            </div>
                        </div>
                        <div class="profile-panel-content">
                            @if ($totalOnboarding > 0)
                                @php($onboardingProgress = (int) round(($completedOnboarding / $totalOnboarding) * 100))
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>{{ $completedOnboarding }} dari {{ $totalOnboarding }} tugas selesai</span>
                                        <span>{{ $onboardingProgress }}%</span>
                                    </div>
                                    <div class="progress" style="height:8px" role="progressbar"
                                        aria-label="Progress onboarding" aria-valuenow="{{ $onboardingProgress }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $onboardingProgress }}%"></div>
                                    </div>
                                </div>
                            @endif
                            @unless ($inactive)
                                <form action="{{ route('onboarding.karyawan.statuses', $karyawan) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="table-responsive">
                                        <table class="table table-hover profile-table">
                                            <thead><tr><th>Tugas</th><th>Status</th><th>Perbarui Status</th></tr></thead>
                                            <tbody>
                                                @forelse ($karyawan->onboardingAssignments as $assignment)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $assignment->onboardingTask?->nama_task ?: 'Task tidak ditemukan' }}</td>
                                                        <td>
                                                            <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                                {{ ucfirst($assignment->status) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                                aria-label="Status tugas {{ $assignment->onboardingTask?->nama_task }}">
                                                                <option value="belum selesai" @selected($assignment->status === 'belum selesai')>Belum selesai</option>
                                                                <option value="selesai" @selected($assignment->status === 'selesai')>Selesai</option>
                                                            </select>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3">
                                                            <div class="profile-empty-state">
                                                                <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                                                                <span>Belum ada tugas onboarding untuk karyawan ini.</span>
                                                                <a href="{{ route('onboarding.index') }}">Buka pengelolaan onboarding</a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    @if ($totalOnboarding > 0)
                                        <div class="d-flex justify-content-end mt-3">
                                            <button class="btn btn-outline-primary" type="submit">Simpan Perubahan</button>
                                        </div>
                                    @endif
                                </form>
                            @endif
                            <p class="form-text text-end mt-2 mb-0">
                                Persetujuan akhir onboarding dilakukan HR dari halaman Onboarding.
                            </p>
                        </div>
                    </div>
                    @if ($availableOnboardingTasks->isNotEmpty())
                        <div class="modal fade profile-modal" id="addOnboardingTaskModal" tabindex="-1"
                            aria-labelledby="addOnboardingTaskModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('onboarding.karyawan.assign', $karyawan) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addOnboardingTaskModalLabel">Tambah Tugas Onboarding</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="onboarding-task-select" class="form-label">Pilih tugas</label>
                                            <select id="onboarding-task-select" name="onboarding_task_id" class="form-select" required>
                                                <option value="" disabled selected>Pilih tugas onboarding</option>
                                                @foreach ($availableOnboardingTasks as $task)
                                                    <option value="{{ $task->id }}"
                                                        @selected((string) old('onboarding_task_id') === (string) $task->id)>
                                                        {{ $task->nama_task }}
                                                    </option>
                                                @endforeach
                                            </select>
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
                </section>
            @endif

            @if ($karyawan->offboardingRecord)
                <section class="tab-pane fade" id="employeeOffboardingPanel" role="tabpanel" aria-labelledby="employeeOffboardingTab" tabindex="0">
                    <div class="profile-panel">
                        <div class="profile-panel-heading">
                            <div class="profile-panel-icon">
                                <span class="material-symbols-outlined" aria-hidden="true">assignment_return</span>
                            </div>
                            <div class="profile-panel-heading-copy">
                                <h5 class="profile-panel-title">Offboarding</h5>
                                <p class="profile-panel-description">
                                    {{ $karyawan->status === 'OFFBOARDING'
                                        ? 'Selesaikan checklist sebelum tanggal kerja terakhir dan persetujuan akhir HR.'
                                        : 'Riwayat checklist dan data pengunduran diri karyawan ini.' }}
                                </p>
                            </div>
                            @if ($karyawan->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addOffboardingTaskModal">
                                    Tambah Tugas
                                </button>
                            @endif
                            @if ($karyawan->status === 'OFFBOARDING')
                                <a href="{{ route('offboarding.index') }}" class="btn btn-outline-primary btn-sm">
                                    Kelola offboarding
                                </a>
                            @endif
                        </div>
                        <div class="profile-panel-content">
                            <div class="row g-3 mb-4">
                                <div class="col-sm-6 col-lg-4">
                                    <div class="personal-summary-item">
                                        <div class="personal-summary-label">Tanggal Pengajuan</div>
                                        <p class="personal-summary-value">
                                            {{ $karyawan->offboardingRecord->tanggal_pengajuan?->format('d M Y') ?: 'Belum diisi' }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="personal-summary-item">
                                        <div class="personal-summary-label">Hari Kerja Terakhir</div>
                                        <p class="personal-summary-value">{{ $contractEnd?->format('d M Y') ?: 'Belum diisi' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-4">
                                    <div class="personal-summary-item">
                                        <div class="personal-summary-label">Catatan HR</div>
                                        <p class="personal-summary-value">{{ $karyawan->offboardingRecord->catatan ?: 'Tidak ada catatan' }}</p>
                                    </div>
                                </div>
                            </div>
                            @if ($totalOffboarding > 0)
                                @php($offboardingProgress = (int) round(($completedOffboarding / $totalOffboarding) * 100))
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>{{ $completedOffboarding }} dari {{ $totalOffboarding }} tugas selesai</span>
                                        <span>{{ $offboardingProgress }}%</span>
                                    </div>
                                    <div class="progress" style="height:8px" role="progressbar"
                                        aria-label="Progress offboarding" aria-valuenow="{{ $offboardingProgress }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $offboardingProgress }}%"></div>
                                    </div>
                                </div>
                            @endif
                            @php($canUpdateOffboarding = $karyawan->status === 'OFFBOARDING')
                            @if ($canUpdateOffboarding)
                                <form id="offboardingStatusesForm" action="{{ route('offboarding.karyawan.statuses', $karyawan) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')
                            @endif
                                <div class="table-responsive">
                                    <table class="table table-hover profile-table">
                                        <thead>
                                            <tr>
                                                <th>Tugas</th>
                                                <th>Status</th>
                                                @if ($canUpdateOffboarding)
                                                    <th>Perbarui Status</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($karyawan->offboardingAssignments as $assignment)
                                                <tr>
                                                    <td class="fw-semibold">{{ $assignment->offboardingTask?->nama_task ?: 'Task tidak ditemukan' }}</td>
                                                    <td>
                                                        <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                            {{ ucfirst($assignment->status) }}
                                                        </span>
                                                    </td>
                                                    @if ($canUpdateOffboarding)
                                                        <td>
                                                            <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                                aria-label="Status tugas {{ $assignment->offboardingTask?->nama_task }}">
                                                                <option value="belum selesai" @selected($assignment->status === 'belum selesai')>Belum selesai</option>
                                                                <option value="selesai" @selected($assignment->status === 'selesai')>Selesai</option>
                                                            </select>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $canUpdateOffboarding ? 3 : 2 }}">
                                                        <div class="profile-empty-state">
                                                            <span class="material-symbols-outlined" aria-hidden="true">assignment_return</span>
                                                            <span>Belum ada tugas offboarding untuk karyawan ini.</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @if ($canUpdateOffboarding)
                                </form>
                            @endif
                            @if ($canUpdateOffboarding && $totalOffboarding > 0)
                                    <div class="d-flex justify-content-end mt-3">
                                        <button type="submit" form="offboardingStatusesForm" class="btn btn-outline-primary">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                    <p class="form-text text-end mt-2 mb-0">
                                        Simpan checklist di sini. Persetujuan akhir dilakukan HR dari halaman Offboarding.
                                    </p>
                                    @if (! $contractEnd)
                                        <p class="form-text text-end mt-2 mb-0">
                                            Lengkapi tanggal kontrak berakhir pada profil karyawan sebelum HR menyetujui offboarding.
                                        </p>
                                    @elseif ($contractEnd->isFuture())
                                        <p class="form-text text-end mt-2 mb-0">
                                            Persetujuan HR tersedia mulai {{ $contractEnd->format('d M Y') }}.
                                        </p>
                                    @endif
                            @endif
                        </div>
                    </div>
                    @if ($karyawan->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                        <div class="modal fade profile-modal" id="addOffboardingTaskModal" tabindex="-1"
                            aria-labelledby="addOffboardingTaskModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('offboarding.karyawan.assign', $karyawan) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addOffboardingTaskModalLabel">Tambah Tugas Offboarding</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="offboarding-task-select" class="form-label">Pilih tugas</label>
                                            <select id="offboarding-task-select" name="offboarding_task_id" class="form-select" required>
                                                <option value="" disabled selected>Pilih tugas Offboarding</option>
                                                @foreach ($availableOffboardingTasks as $task)
                                                    <option value="{{ $task->id }}">{{ $task->nama_task }}</option>
                                                @endforeach
                                            </select>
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
                </section>
            @endif

            <section class="tab-pane fade" id="employeeTrainingPanel" role="tabpanel" aria-labelledby="employeeTrainingTab" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon">
                            <span class="material-symbols-outlined" aria-hidden="true">school</span>
                        </div>
                        <div class="profile-panel-heading-copy">
                            <h5 class="profile-panel-title">Pelatihan</h5>
                            <p class="profile-panel-description">Riwayat pelatihan dan hasil evaluasi karyawan.</p>
                        </div>
                        @unless ($inactive)
                            <button type="button" class="btn btn-outline-primary btn-sm ms-auto"
                                data-training-result-open data-bs-toggle="modal" data-bs-target="#trainingResultModal"
                                @disabled($karyawan->trainingParticipants->isEmpty())>
                                Isi Hasil Pelatihan
                            </button>
                        @endunless
                    </div>
                    <div class="profile-panel-content">
                        <div class="table-responsive">
                            <table class="table table-hover profile-table">
                            <thead>
                                <tr>
                                    <th>Pelatihan</th>
                                    <th>Pre-test</th>
                                    <th>Post-test</th>
                                    <th>Hasil Pelatihan</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @forelse ($karyawan->trainingParticipants as $participant)
                                        <tr>
                                            <td>
                                            <a class="fw-semibold text-decoration-none"
                                                href="{{ route('training.show', $participant->training) }}">
                                                {{ $participant->training?->nama_pelatihan ?: 'Pelatihan tidak ditemukan' }}
                                            </a>
                                            @if ($participant->training?->tanggal_aktual)
                                                <div class="text-muted small">
                                                    {{ $participant->training->tanggal_aktual->format('d M Y') }}
                                                </div>
                                            @endif
                                            </td>
                                        <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}</td>
                                        <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}</td>
                                        <td>{{ $participant->hasil_training }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                        <td colspan="4">
                                                <div class="profile-empty-state">
                                                    <span class="material-symbols-outlined" aria-hidden="true">school</span>
                                                <span>Belum ada pelatihan yang ditugaskan kepada karyawan ini.</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <p class="form-text mt-3 mb-0">
                            Nilai menggunakan rentang 0–100. Data boleh dikosongkan jika belum tersedia.
                        </p>
                        @if ($inactive && $karyawan->trainingParticipants->isNotEmpty())
                            <p class="form-text mt-2 mb-0">Karyawan tidak aktif. Hasil pelatihan hanya dapat dilihat.</p>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>

    @if ($karyawan->status === 'AKTIF')
        <div class="modal fade" id="startOffboardingModal" tabindex="-1" aria-labelledby="startOffboardingModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('offboarding.karyawan.start', $karyawan) }}" method="POST">
                        @csrf
                        <input type="hidden" name="_form" value="start-offboarding">
                        <div class="modal-header">
                            <h5 class="modal-title" id="startOffboardingModalLabel">Mulai Offboarding</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small">
                                Catat pengunduran diri yang sudah diterima HR. Tugas aktif akan dibuat sebagai checklist karyawan.
                            </p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="tanggal_pengajuan" class="form-label">
                                        Tanggal pengajuan <span class="text-danger">*</span>
                                    </label>
                                    <input id="tanggal_pengajuan" type="date" name="tanggal_pengajuan"
                                        class="form-control @error('tanggal_pengajuan') is-invalid @enderror"
                                        value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                                        max="{{ now()->toDateString() }}" required>
                                    @error('tanggal_pengajuan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if ($contractEnd)
                                    <div class="col-md-6">
                                        <div class="form-label mb-1">Hari kerja terakhir</div>
                                        <div class="fw-semibold">{{ $contractEnd->format('d M Y') }}</div>
                                        <div class="form-text">Mengikuti tanggal kontrak berakhir.</div>
                                    </div>
                                @else
                                    <div class="col-12">
                                        <div class="alert alert-warning mb-0" role="alert">
                                            Tanggal kontrak berakhir belum diisi.
                                            <a href="{{ route('karyawan.edit', $karyawan) }}">Lengkapi profil karyawan</a>
                                            sebelum memulai offboarding.
                                        </div>
                                    </div>
                                @endif
                                @error('kontrak_berakhir')
                                    <div class="col-12">
                                        <div class="text-danger small" role="alert">{{ $message }}</div>
                                    </div>
                                @enderror
                                <div class="col-12">
                                    <label for="offboarding_note" class="form-label">Catatan HR</label>
                                    <textarea id="offboarding_note" name="catatan" rows="3"
                                        class="form-control @error('catatan') is-invalid @enderror"
                                        maxlength="2000">{{ old('catatan') }}</textarea>
                                    @error('catatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Contoh: tanggal surat diterima atau catatan masa pemberitahuan.</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger" @disabled(! $contractEnd)>
                                Mulai Offboarding
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @unless ($inactive)
        <div class="modal fade" id="addFacilityModal" tabindex="-1" aria-labelledby="addFacilityModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('karyawan.facilities.store', $karyawan) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addFacilityModalLabel">Berikan Asset</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="facility_asset" class="form-label">Asset <span class="text-danger">*</span></label>
                                <select id="facility_asset" name="asset_id" class="form-select" required>
                                    <option value="">Pilih asset</option>
                                    @foreach ($assets as $asset)
                                        <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="facility_date" class="form-label">Tanggal Pemberian</label>
                                    <input id="facility_date" type="date" name="tanggal_pemberian" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="facility_condition" class="form-label">Kondisi</label>
                                    <input id="facility_condition" name="kondisi" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="facility_return_date" class="form-label">Tanggal Pengembalian</label>
                                    <input id="facility_return_date" type="date" name="tanggal_pengembalian" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label for="facility_note" class="form-label">Keterangan</label>
                                    <textarea id="facility_note" name="keterangan" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Asset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endunless

    @unless ($inactive)
        <div class="modal fade profile-modal" id="trainingResultModal" tabindex="-1"
            aria-labelledby="trainingResultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="trainingResultForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="trainingParticipantId" name="training_participant_id">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title" id="trainingResultModalLabel">Hasil Pelatihan</h5>
                                <div class="text-muted small" id="trainingResultName"></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="trainingResultParticipant" class="form-label">
                                    Pelatihan <span class="text-danger" aria-hidden="true">*</span>
                                </label>
                                <select id="trainingResultParticipant" class="form-select" required>
                                    <option value="">Pilih pelatihan</option>
                                    @foreach ($karyawan->trainingParticipants as $participant)
                                        <option value="{{ $participant->id }}"
                                            data-url="{{ route('karyawan.training-participants.update', [$karyawan, $participant]) }}"
                                            data-name="{{ $participant->training?->nama_pelatihan }}"
                                            data-pre-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}"
                                            data-post-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}"
                                            data-result="{{ $participant->hasil_training }}">
                                            {{ $participant->training?->nama_pelatihan ?: 'Pelatihan tidak ditemukan' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="trainingResultPreTest" class="form-label">
                                        Nilai Pre-test <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input id="trainingResultPreTest" type="number" name="nilai_pre_test"
                                        min="0" max="100" step="0.01" class="form-control" required>
                                </div>
                                <div class="col-6">
                                    <label for="trainingResultPostTest" class="form-label">
                                        Nilai Post-test <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <input id="trainingResultPostTest" type="number" name="nilai_post_test"
                                        min="0" max="100" step="0.01" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label for="trainingResultText" class="form-label">
                                        Hasil Pelatihan <span class="text-danger" aria-hidden="true">*</span>
                                    </label>
                                    <textarea id="trainingResultText" name="hasil_training" rows="4"
                                        maxlength="5000" class="form-control" required
                                        placeholder="Tuliskan hal yang didapat dari pelatihan"></textarea>
                                </div>
                            </div>
                            <div class="form-text mt-2">Semua kolom wajib diisi.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endunless

    <script>
        @if ($errors->has('asset_id') || $errors->has('tanggal_pemberian') || $errors->has('kondisi') || $errors->has('tanggal_pengembalian') || $errors->has('keterangan'))
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('addFacilityModal')).show();
            });
        @endif
        @if ($errors->any() && old('_form') === 'start-offboarding')
            document.addEventListener('DOMContentLoaded', function () {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('startOffboardingModal')).show();
            });
        @endif

        const onboardingFacilityShortcut = document.getElementById('onboardingFacilityShortcut');
        if (onboardingFacilityShortcut) {
            onboardingFacilityShortcut.addEventListener('click', function () {
                const employeeTab = document.getElementById('employeeWorkTab');
                const facilitySection = document.getElementById('employee-facilities');
                const focusFacilitySection = function () {
                    facilitySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    facilitySection.focus({ preventScroll: true });
                };

                if (employeeTab.classList.contains('active')) {
                    focusFacilitySection();
                    return;
                }

                employeeTab.addEventListener('shown.bs.tab', focusFacilitySection, { once: true });
                bootstrap.Tab.getOrCreateInstance(employeeTab).show();
            });
        }

        @unless ($inactive)
        const trainingResultModal = document.getElementById('trainingResultModal');
        const trainingResultForm = document.getElementById('trainingResultForm');
        const trainingResultParticipant = document.getElementById('trainingResultParticipant');

        function fillTrainingResultForm(option) {
            if (!option || !option.value) {
                trainingResultForm.removeAttribute('action');
                document.getElementById('trainingParticipantId').value = '';
                document.getElementById('trainingResultName').textContent = '';
                document.getElementById('trainingResultPreTest').value = '';
                document.getElementById('trainingResultPostTest').value = '';
                document.getElementById('trainingResultText').value = '';
                return;
            }

            trainingResultForm.action = option.dataset.url;
            document.getElementById('trainingParticipantId').value = option.value;
            document.getElementById('trainingResultName').textContent = option.dataset.name;
            document.getElementById('trainingResultPreTest').value = option.dataset.preTest || '';
            document.getElementById('trainingResultPostTest').value = option.dataset.postTest || '';
            document.getElementById('trainingResultText').value = option.dataset.result || '';
        }

        trainingResultParticipant.addEventListener('change', function () {
            fillTrainingResultForm(trainingResultParticipant.selectedOptions[0]);
        });

        document.querySelectorAll('[data-training-result-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                trainingResultParticipant.value = '';
                fillTrainingResultForm(null);
            });
        });

        @if ($errors->any() && old('training_participant_id'))
            document.addEventListener('DOMContentLoaded', function () {
                const participantId = @json((string) old('training_participant_id'));
                const option = Array.from(trainingResultParticipant.options)
                    .find(function (item) {
                        return item.value === participantId;
                    });
                if (option) {
                    trainingResultParticipant.value = participantId;
                    fillTrainingResultForm(option);
                    document.getElementById('trainingResultPreTest').value = @json(old('nilai_pre_test', ''));
                    document.getElementById('trainingResultPostTest').value = @json(old('nilai_post_test', ''));
                    document.getElementById('trainingResultText').value = @json(old('hasil_training', ''));
                    bootstrap.Modal.getOrCreateInstance(trainingResultModal).show();
                }
            });
        @endif
        @endunless
    </script>
@endsection
