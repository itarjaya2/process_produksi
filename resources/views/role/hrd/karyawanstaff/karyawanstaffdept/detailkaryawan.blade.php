@extends('layouts.main')

@section('page-title', 'Profil Karyawan')

@section('main-content')
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <style>
        .employee-profile {
            --profile-accent: #696cff;
            --profile-text: #414352;
            --profile-muted: #8590a0;
            --profile-border: #eceef2;
        }

        .profile-flash-success {
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
        }

        .profile-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid #dfe3e8;
            background: #fff;
        }

        .profile-hero::after {
            position: absolute;
            top: -90px;
            right: -35px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(105, 108, 255, .04);
            content: "";
            pointer-events: none;
        }

        .profile-hero-content {
            position: relative;
            z-index: 1;
        }

        .profile-offboarding-countdown {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
            text-align: right;
        }

        .profile-offboarding-countdown strong {
            color: #946200;
            font-size: 25px;
            line-height: 1.2;
        }

        .profile-offboarding-countdown small {
            color: #697a8d;
            font-size: 11px;
            font-weight: 500;
        }

        .profile-offboarding-countdown .countdown-label {
            color: #697a8d;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            line-height: 1.2;
        }

        .profile-offboarding-countdown.is-urgent strong {
            color: #b42318;
        }

        .profile-avatar {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--profile-accent);
            color: #fff;
            font-size: 24px;
        }

        .profile-name {
            color: var(--profile-text);
            font-size: clamp(24px, 3.5vw, 32px);
            font-weight: 700;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .profile-meta {
            color: #697a8d;
            font-size: 13px;
        }

        .profile-meta-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 12px;
        }

        .profile-meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
        }

        .profile-meta-badge .material-symbols-outlined {
            font-size: 14px;
        }

        .profile-status,
        .item-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .profile-status {
            padding: 6px 11px;
            border: 1px solid #c3e6cb;
            background: #f0faf4;
            color: #218838;
            font-size: 12px;
        }

        .profile-status.is-inactive {
            border-color: #f5c6cb;
            background: #fff5f5;
            color: #c82333;
        }

        .profile-status.is-onboarding {
            border-color: #ffecb5;
            background: #fff9e8;
            color: #9a6b00;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .profile-nav {
            display: flex;
            flex-wrap: nowrap;
            justify-content: flex-start;
            gap: 8px;
            overflow-x: auto;
            padding: 7px 10px;
            border: 1px solid var(--profile-border);
            border-radius: 10px;
            background: #fff;
            scrollbar-width: thin;
        }

        .profile-nav .nav-link {
            display: inline-flex;
            flex: 0 0 auto;
            min-height: 42px;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 8px;
            color: #666b79;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .profile-nav .nav-link:hover,
        .profile-nav .nav-link:focus:not(.active) {
            border-color: transparent;
            background: transparent;
            color: var(--profile-accent);
        }

        .profile-nav .nav-link.active {
            border-color: #e2e3fd;
            background: #f0f1ff;
            color: var(--profile-accent);
        }

        .profile-nav .material-symbols-outlined {
            flex: 0 0 18px;
            font-size: 18px;
        }

        .profile-nav .nav-link:focus-visible {
            outline: 2px solid var(--profile-accent);
            outline-offset: 2px;
        }

        .profile-panel {
            min-height: 350px;
            border: 1px solid var(--profile-border);
            border-radius: 10px;
            background: #fff;
            scroll-margin-top: 20px;
        }

        .profile-panel-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--profile-border);
        }

        .profile-panel-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #f0f1ff;
            color: var(--profile-accent);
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
            padding: 24px 30px 28px;
        }

        .info-card {
            height: 100%;
            padding: 16px 18px;
            border: 1px solid #eff0f3;
            border-radius: 9px;
            background: #fff;
        }

        .info-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 11px;
            color: #525665;
            font-size: 12px;
            font-weight: 700;
        }

        .info-card-title .material-symbols-outlined {
            color: var(--profile-accent);
            font-size: 17px;
        }

        .profile-details {
            margin: 0;
        }

        .profile-detail-row {
            display: grid;
            grid-template-columns: minmax(115px, 40%) minmax(0, 1fr);
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #f0f1f4;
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
            font-size: 12px;
        }

        .profile-detail-value {
            overflow-wrap: anywhere;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 600;
        }

        .personal-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: stretch;
            gap: 10px;
            margin: 0 0 16px;
        }

        .personal-summary-item,
        .personal-section {
            min-width: 0;
            height: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border: 1px solid var(--profile-border);
            border-radius: 8px;
            background: #fff;
        }

        .personal-summary-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
            min-width: 0;
            color: var(--profile-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .personal-summary-label .material-symbols-outlined {
            flex: 0 0 18px;
            color: var(--profile-accent);
            font-size: 18px;
        }

        .personal-summary-value {
            margin: 0;
            color: var(--profile-text);
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .personal-sections {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 1fr;
            align-items: stretch;
            gap: 12px;
        }

        .personal-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 7px;
            color: var(--profile-text);
            font-size: 12px;
            font-weight: 700;
        }

        .personal-section-title .material-symbols-outlined {
            flex: 0 0 18px;
            color: var(--profile-accent);
            font-size: 18px;
        }

        .personal-section .profile-detail-row {
            grid-template-columns: minmax(105px, 38%) minmax(0, 1fr);
            gap: 10px;
            padding: 7px 0;
        }

        .personal-section .profile-detail-label,
        .personal-section .profile-detail-value {
            font-size: 11px;
            line-height: 1.4;
        }

        .personal-extra-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: stretch;
            gap: 12px;
            margin-top: 12px;
        }

        .personal-section p {
            margin: 0;
            color: var(--profile-text);
            font-size: 12px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .personal-section.is-wide {
            grid-column: 1 / -1;
        }

        .item-status {
            padding: 4px 8px;
        }

        .item-status.is-ready {
            background: #f0faf4;
            color: #218838;
        }

        .item-status.is-info {
            background: #f0f1ff;
            color: #5559cc;
        }

        .profile-table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .profile-table thead th {
            padding: 10px 12px;
            border-bottom-color: var(--profile-border);
            background: #f8f8fb;
            color: var(--profile-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .profile-table tbody td {
            padding: 12px;
            border-bottom-color: #f0f1f4;
            color: var(--profile-text);
            font-size: 12px;
        }

        .profile-table tbody tr:last-child td {
            border-bottom: 0;
        }

        @media (max-width: 575.98px) {
            .profile-avatar {
                width: 46px;
                height: 46px;
                flex-basis: 46px;
                border-radius: 12px;
            }

            .profile-nav {
                justify-content: flex-start;
                gap: 2px;
                padding: 5px;
            }

            .profile-nav .nav-link {
                min-height: 38px;
                gap: 6px;
                padding: 6px 9px;
                font-size: 10px;
            }

            .profile-nav .nav-link .material-symbols-outlined {
                flex-basis: 16px;
                font-size: 17px;
            }

            .profile-panel-heading {
                padding: 17px;
            }

            .profile-panel-content {
                padding: 16px;
            }

            .personal-summary-item,
            .personal-section {
                padding: 10px;
            }

            .personal-summary-value {
                font-size: 14px;
            }

            .personal-sections {
                grid-template-columns: 1fr;
                grid-auto-rows: auto;
            }

            .personal-extra-grid {
                grid-template-columns: 1fr;
            }

            .personal-section.is-wide {
                grid-column: auto;
            }

            .personal-section .profile-detail-row {
                grid-template-columns: minmax(100px, 40%) minmax(0, 1fr);
                gap: 7px;
            }

            .profile-detail-row {
                grid-template-columns: minmax(100px, 42%) minmax(0, 1fr);
                gap: 8px;
            }
        }

        @media (max-width: 420px) {
            .personal-summary {
                grid-template-columns: 1fr;
                gap: 7px;
            }
        }

    </style>

    @php
        $isActiveEmployee = $karyawanstaff->status === 'AKTIF';
        $isInactiveEmployee = in_array($karyawanstaff->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true);
        $employeeStatusLabel = match ($karyawanstaff->status) {
            'ONBOARDING' => 'Onboarding',
            'AKTIF' => 'Aktif',
            'OFFBOARDING' => 'Offboarding',
            'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
            default => 'Belum diisi',
        };
        $personal = $karyawanstaff->personal;
        $lastWorkingDay = $offboardingRecord?->tanggal_kerja_terakhir;
        $isOffboarding = $karyawanstaff->status === 'OFFBOARDING' && $offboardingRecord;
        $daysUntilLastWorkingDay = $isOffboarding && $lastWorkingDay?->isAfter(today())
            ? today()->diffInDays($lastWorkingDay)
            : null;
        $isLastWorkingDayToday = $isOffboarding && $lastWorkingDay?->isToday();
        $daysSinceLastWorkingDay = $isOffboarding && $lastWorkingDay?->isBefore(today())
            ? $lastWorkingDay->diffInDays(today())
            : null;
        $profilePersonal = [
            'Identitas Dasar' => [
                'Nama Lengkap' => $karyawanstaff->nama ?: 'Belum diisi',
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
                'Nomor Pokok Karyawan (NPK)' => $karyawanstaff->npk ?: 'Belum diisi',
                'Status Karyawan' => match ($karyawanstaff->status) {
                    'AKTIF' => 'Aktif',
                    'ONBOARDING' => 'Onboarding',
                    'OFFBOARDING' => 'Offboarding',
                    'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
                    default => 'Belum diisi',
                },
                'Departemen' => $karyawanstaff->departement ?: 'Belum diisi',
                'Jabatan' => $karyawanstaff->jabatan ?: 'Belum diisi',
                'Tanggal Masuk Kerja' => $karyawanstaff->tmk
                    ? \Carbon\Carbon::parse($karyawanstaff->tmk)->format('d M Y')
                    : 'Belum diisi',
                'kontrak Berakhir' => $karyawanstaff->kontrak_berakhir
                    ? \Carbon\Carbon::parse($karyawanstaff->kontrak_berakhir)->format('d M Y')
                    : 'Belum diisi',
            ],
        ];

        $profileEducation = $personal?->pendidikan;
        $profileExperience = $personal?->pengalaman_kerja;
        $profileAdditional = $personal?->informasi_tambahan;
        $profileFacilities = $karyawanstaff->facilities;
        $serviceDuration = $karyawanstaff->tmk
            ? \Carbon\Carbon::parse($karyawanstaff->tmk)->diff(now())->format('%y tahun %m bulan')
            : 'Belum diisi';

        $profileTabs = [
            ['id' => 'personal', 'label' => 'Personal', 'icon' => 'person'],
            ['id' => 'employee', 'label' => 'Employee', 'icon' => 'badge'],
        ];
        if ($karyawanstaff->status === 'ONBOARDING') {
            $profileTabs[] = ['id' => 'onboarding', 'label' => 'Onboarding', 'icon' => 'checklist'];
        }
        if ($karyawanstaff->status === 'OFFBOARDING' && $offboardingRecord) {
            $profileTabs[] = ['id' => 'offboarding', 'label' => 'Offboarding', 'icon' => 'assignment_return'];
        }
        $profileTabs[] = ['id' => 'training', 'label' => 'Training', 'icon' => 'school'];
        $completedOnboardingTasks = $karyawanstaff->onboardingAssignments
            ->where('status', 'selesai')
            ->count();
        $totalOnboardingTasks = $karyawanstaff->onboardingAssignments->count();
        $completedOffboardingTasks = $karyawanstaff->offboardingAssignments
            ->where('status', 'selesai')
            ->count();
        $totalOffboardingTasks = $karyawanstaff->offboardingAssignments->count();
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y employee-profile">
        @if (session('success'))
            <div class="alert profile-flash-success d-flex align-items-center gap-2" role="status" aria-live="polite">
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

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Karyawan &amp; Departemen</div>
                <h4 class="fw-bold mb-0">Profil Karyawan</h4>
            </div> 
            
            <div class="d-flex gap-2">
                @if ($karyawanstaff->status === 'AKTIF')
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#startOffboardingModal">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:17px" aria-hidden="true">logout</span>
                        Mulai Offboarding
                    </button>
                @endif
                <a href="{{ route('staff.edit', $karyawanstaff->id) }}" class="btn btn-primary btn-sm">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px">edit</span>
                    Edit
                </a>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:17px">arrow_back</span>
                    Kembali
                </a>
            </div>
        </div>

        <section class="card profile-hero mb-3" aria-label="Ringkasan karyawan">
            <div class="card-body p-4 profile-hero-content">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 gap-md-4">
                    <div class="d-flex align-items-center flex-wrap gap-3 gap-md-4 flex-grow-1">
                        <div class="profile-avatar" aria-hidden="true"><i class="bx bx-user"></i></div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <div class="profile-name mb-0">{{ $karyawanstaff->nama ?: 'Nama belum diisi' }}</div>
                                <span class="profile-status {{ $isActiveEmployee ? '' : (in_array($karyawanstaff->status, ['ONBOARDING', 'OFFBOARDING'], true) ? 'is-onboarding' : 'is-inactive') }}">
                                    <span class="status-dot" aria-hidden="true"></span>
                                    Karyawan {{ $employeeStatusLabel }}
                                </span>
                            </div>
                            <div class="profile-meta-badges">
                                @if ($karyawanstaff->jabatan)
                                    <span class="badge bg-label-primary profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">work</span>
                                        {{ $karyawanstaff->jabatan }}
                                    </span>
                                @endif
                                @if ($karyawanstaff->departement)
                                    <span class="badge bg-label-primary profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">domain</span>
                                        {{ $karyawanstaff->departement }}
                                    </span>
                                @endif
                                @if ($karyawanstaff->npk)
                                    <span class="badge bg-label-primary profile-meta-badge">
                                        <span class="material-symbols-outlined" aria-hidden="true">badge</span>
                                        NPK: {{ $karyawanstaff->npk }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($isOffboarding)
                        <div class="profile-offboarding-countdown {{ $isLastWorkingDayToday || $daysSinceLastWorkingDay !== null ? 'is-urgent' : '' }}"
                            role="status" aria-live="polite">
                            <small class="countdown-label">HARI TERAKHIR KERJA</small>
                            @if ($daysUntilLastWorkingDay !== null)
                                <strong>H-{{ $daysUntilLastWorkingDay }}</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @elseif ($isLastWorkingDayToday)
                                <strong>HARI INI</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @else
                                <strong>Lewat {{ $daysSinceLastWorkingDay }} hari</strong>
                                <small>{{ $lastWorkingDay->format('d M Y') }}</small>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <nav class="profile-nav mb-3" aria-label="Bagian profil karyawan" role="tablist">
            @foreach ($profileTabs as $index => $tab)
                <button
                    class="nav-link {{ $index === 0 ? 'active' : '' }}"
                    id="tab-{{ $tab['id'] }}"
                    data-bs-toggle="tab"
                    data-bs-target="#panel-{{ $tab['id'] }}"
                    type="button"
                    role="tab"
                    aria-controls="panel-{{ $tab['id'] }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                    <span class="material-symbols-outlined" aria-hidden="true">{{ $tab['icon'] }}</span>
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </nav>

        <div class="tab-content">
            <section class="tab-pane fade show active" id="panel-personal" role="tabpanel"
                aria-labelledby="tab-personal" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined">person</span></div>
                        <div>
                            <h5 class="profile-panel-title">Personal</h5>
                            <p class="profile-panel-description">Informasi identitas, alamat, dan kontak karyawan.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        <div class="personal-summary">
                            <div class="personal-summary-item">
                                <div class="personal-summary-label">
                                    <span class="material-symbols-outlined" aria-hidden="true">event_available</span>
                                    Tanggal Masuk Kerja
                                </div>
                                <p class="personal-summary-value">{{ $karyawanstaff->tmk ? \Carbon\Carbon::parse($karyawanstaff->tmk)->format('d M Y') : 'Belum diisi' }}</p>
                            </div>
                            <div class="personal-summary-item">
                                <div class="personal-summary-label">Masa Kerja</div>
                                <p class="personal-summary-value">{{ $serviceDuration }}</p>
                            </div>
                            <div class="personal-summary-item">
                                <div class="personal-summary-label">Status Karyawan</div>
                                <p class="personal-summary-value">{{ match ($karyawanstaff->status) {
                                    'ONBOARDING' => 'Onboarding',
                                    'AKTIF' => 'Aktif',
                                    'OFFBOARDING' => 'Offboarding',
                                    'TIDAK AKTIF', 'TIDAKAKTIF' => 'Tidak Aktif',
                                    default => 'Belum diisi',
                                } }}</p>
                            </div>
                        </div>
                        <div class="personal-sections">
                            @foreach ($profilePersonal as $group => $fields)
                                <section class="personal-section">
                                    <h6 class="personal-section-title">
                                        <span class="material-symbols-outlined" aria-hidden="true">
                                            {{ match ($group) {
                                                'Identitas Dasar' => 'id_card',
                                                'Kontak dan Alamat' => 'location_on',
                                                'Kontak Darurat' => 'contact_phone',
                                                'Informasi Perbankan' => 'account_balance',
                                                default => 'person',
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
                            <section class="personal-section">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined">workspace_premium</span>
                                    Pendidikan
                                </h6>
                                <p>{{ $profileEducation ?: 'Belum ada informasi pendidikan.' }}</p>
                            </section>
                            <section class="personal-section">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined">work_history</span>
                                    Pengalaman Kerja
                                </h6>
                                <p>{{ $profileExperience ?: 'Belum ada informasi pengalaman kerja.' }}</p>
                            </section>
                            <section class="personal-section is-wide">
                                <h6 class="info-card-title">
                                    <span class="material-symbols-outlined">info</span>
                                    Informasi Tambahan
                                </h6>
                                <p>{{ $profileAdditional ?: 'Belum ada informasi tambahan.' }}</p>
                            </section>
                        </div>
                    </div>
                </div>
            </section>

            <section class="tab-pane fade" id="panel-employee" role="tabpanel"
                aria-labelledby="tab-employee" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined">badge</span></div>
                        <div>
                            <h5 class="profile-panel-title">Employee</h5>
                            <p class="profile-panel-description">Informasi pekerjaan untuk karyawan yang dipilih.</p>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        <div class="row g-3">
                            @foreach ($profileEmployee as $group => $fields)
                                <div class="col-lg-6">
                                    <div class="info-card">
                                        <h6 class="info-card-title">
                                            <span class="material-symbols-outlined">{{ $loop->first ? 'work' : 'description' }}</span>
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
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-12">
                                <section class="info-card" id="employee-facilities" tabindex="-1"
                                    aria-labelledby="employee-facilities-heading">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                        <h6 class="info-card-title mb-0" id="employee-facilities-heading">
                                            <span class="material-symbols-outlined">apparel</span>
                                            Fasilitas
                                        </h6>
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                                            <span class="material-symbols-outlined align-middle me-1" style="font-size:17px">add</span>
                                            Tambah Fasilitas
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table profile-table">
                                            <thead>
                                                <tr><th>Asset</th><th>Kode Asset</th><th>Tanggal Pemberian</th><th>Kondisi</th><th>Tanggal Pengembalian</th><th>Keterangan</th></tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($profileFacilities as $facility)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $facility->asset?->name ?: '—' }}</td>
                                                        <td>{{ $facility->asset?->code ?: '—' }}</td>
                                                        <td>{{ $facility->tanggal_pemberian?->format('d M Y') }}</td>
                                                        <td>{{ $facility->kondisi ?: '—' }}</td>
                                                        <td>{{ $facility->tanggal_pengembalian?->format('d M Y') ?: '—' }}</td>
                                                        <td>{{ $facility->keterangan ?: '—' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="6" class="text-center text-muted">Belum ada data fasilitas.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
            </section>

            @if ($karyawanstaff->status === 'ONBOARDING')
                <section class="tab-pane fade" id="panel-onboarding" role="tabpanel"
                    aria-labelledby="tab-onboarding" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined">checklist</span></div>
                        <div class="flex-grow-1">
                            <h5 class="profile-panel-title">Onboarding</h5>
                            <p class="profile-panel-description">Daftar task onboarding dan status pengerjaan karyawan.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" id="onboardingFacilityShortcut"
                                class="btn btn-outline-primary btn-sm" aria-controls="panel-employee">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:17px"
                                    aria-hidden="true">apparel</span>
                                Lihat Fasilitas
                            </button>
                            @if ($availableOnboardingTasks->isNotEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addOnboardingTaskModal">
                                    Tambah Task
                                </button>
                            @endif
                            <a href="{{ route('onboarding.index') }}" class="btn btn-outline-primary btn-sm">Kelola onboarding</a>
                        </div>
                    </div>
                    <div class="profile-panel-content">
                        @if ($totalOnboardingTasks > 0)
                            @php
                                $onboardingProgress = (int) round(
                                    ($completedOnboardingTasks / $totalOnboardingTasks) * 100
                                );
                            @endphp
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>{{ $completedOnboardingTasks }} dari {{ $totalOnboardingTasks }} task selesai</span>
                                    <span>{{ $onboardingProgress }}%</span>
                                </div>
                                <div class="progress" style="height: 8px" role="progressbar"
                                    aria-label="Progress onboarding"
                                    aria-valuenow="{{ $onboardingProgress }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar" style="width: {{ $onboardingProgress }}%"></div>
                                </div>
                            </div>
                        @endif
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            <form id="onboardingStatusesForm"
                                action="{{ route('onboarding.staff.statuses', $karyawanstaff) }}" method="POST">
                                @csrf
                                @method('PATCH')
                        @endif
                        <div class="table-responsive">
                            <table class="table profile-table">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Status</th>
                                        <th>Perbarui Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($karyawanstaff->onboardingAssignments as $assignment)
                                        <tr>
                                            <td class="fw-semibold">{{ $assignment->onboardingTask->nama_task }}</td>
                                            <td>
                                                <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                    {{ ucfirst($assignment->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                    aria-label="Status task {{ $assignment->onboardingTask->nama_task }}">
                                                    <option value="belum selesai" {{ $assignment->status === 'belum selesai' ? 'selected' : '' }}>Belum selesai</option>
                                                    <option value="selesai" {{ $assignment->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                Belum ada task onboarding untuk karyawan ini.
                                                <a href="{{ route('onboarding.index') }}">Buka pengelolaan onboarding</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            </form>
                        @endif
                        @if ($karyawanstaff->onboardingAssignments->isNotEmpty())
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="submit" form="onboardingStatusesForm"
                                    class="btn btn-outline-primary">Simpan</button>
                                @if ($completedOnboardingTasks === $totalOnboardingTasks && $totalOnboardingTasks > 0)
                                    <form action="{{ route('onboarding.staff.approve', $karyawanstaff) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-primary">Approve &amp; Jadikan Aktif</button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                @if ($availableOnboardingTasks->isNotEmpty())
                    <div class="modal fade" id="addOnboardingTaskModal" tabindex="-1"
                        aria-labelledby="addOnboardingTaskModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('onboarding.staff.assign', $karyawanstaff) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addOnboardingTaskModalLabel">Tambah Task Onboarding</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label for="onboarding-task-select" class="form-label">Pilih task</label>
                                        <select id="onboarding-task-select" name="onboarding_task_id" class="form-select" required>
                                            <option value="" disabled selected>Pilih task onboarding</option>
                                            @foreach ($availableOnboardingTasks as $task)
                                                <option value="{{ $task->id }}" @selected((string) old('onboarding_task_id') === (string) $task->id)>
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

            @if ($offboardingRecord)
                <section class="tab-pane fade" id="panel-offboarding" role="tabpanel"
                    aria-labelledby="tab-offboarding" tabindex="0">
                    <div class="profile-panel">
                        <div class="profile-panel-heading">
                            <div class="profile-panel-icon"><span class="material-symbols-outlined" aria-hidden="true">assignment_return</span></div>
                            <div class="flex-grow-1">
                                <h5 class="profile-panel-title">Offboarding</h5>
                                <p class="profile-panel-description">
                                    {{ $karyawanstaff->status === 'OFFBOARDING'
                                        ? 'Selesaikan checklist sebelum tanggal kerja terakhir dan persetujuan akhir HR.'
                                        : 'Riwayat checklist dan data pengunduran diri karyawan ini.' }}
                                </p>
                            </div>
                            @if ($karyawanstaff->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#addOffboardingTaskModal">
                                    Tambah Task
                                </button>
                            @endif
                            @if ($karyawanstaff->status === 'OFFBOARDING')
                                <a href="{{ route('offboarding.index') }}" class="btn btn-outline-primary btn-sm">Kelola offboarding</a>
                            @endif
                        </div>
                        <div class="profile-panel-content">
                            @if ($offboardingRecord)
                                <div class="row g-3 mb-4">
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Tanggal Pengajuan</div>
                                            <p class="personal-summary-value">{{ $offboardingRecord->tanggal_pengajuan->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Hari Kerja Terakhir</div>
                                            <p class="personal-summary-value">{{ $offboardingRecord->tanggal_kerja_terakhir->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-4">
                                        <div class="personal-summary-item">
                                            <div class="personal-summary-label">Catatan HR</div>
                                            <p class="personal-summary-value">{{ $offboardingRecord->catatan ?: 'Tidak ada catatan' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($totalOffboardingTasks > 0)
                                @php
                                    $offboardingProgress = (int) round(
                                        ($completedOffboardingTasks / $totalOffboardingTasks) * 100
                                    );
                                @endphp
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>{{ $completedOffboardingTasks }} dari {{ $totalOffboardingTasks }} task selesai</span>
                                        <span>{{ $offboardingProgress }}%</span>
                                    </div>
                                    <div class="progress" style="height:8px" role="progressbar"
                                        aria-label="Progress offboarding"
                                        aria-valuenow="{{ $offboardingProgress }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width:{{ $offboardingProgress }}%"></div>
                                    </div>
                                </div>
                            @endif

                            @if ($karyawanstaff->status === 'OFFBOARDING')
                                <form id="offboardingStatusesForm"
                                    action="{{ route('offboarding.staff.statuses', $karyawanstaff) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                            @endif
                            <div class="table-responsive">
                                @php($canUpdateOffboarding = $karyawanstaff->status === 'OFFBOARDING')
                                    <table class="table profile-table">
                                        <thead>
                                            <tr>
                                                <th>Task</th>
                                                <th>Status</th>
                                                @if ($canUpdateOffboarding)
                                                    <th>Perbarui Status</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($karyawanstaff->offboardingAssignments as $assignment)
                                                <tr>
                                                    <td class="fw-semibold">{{ $assignment->offboardingTask->nama_task }}</td>
                                                    <td>
                                                        <span class="item-status {{ $assignment->status === 'selesai' ? 'is-ready' : 'is-info' }}">
                                                            {{ ucfirst($assignment->status) }}
                                                        </span>
                                                    </td>
                                                    @if ($canUpdateOffboarding)
                                                        <td>
                                                            <select name="statuses[{{ $assignment->id }}]" class="form-select form-select-sm"
                                                                aria-label="Status task {{ $assignment->offboardingTask->nama_task }}">
                                                                <option value="belum selesai" @selected($assignment->status === 'belum selesai')>Belum selesai</option>
                                                                <option value="selesai" @selected($assignment->status === 'selesai')>Selesai</option>
                                                            </select>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $canUpdateOffboarding ? 3 : 2 }}" class="text-center text-muted">
                                                        Belum ada task. Tambahkan task melalui pengelolaan Offboarding.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                            </div>
                            @if ($karyawanstaff->status === 'OFFBOARDING')
                            </form>
                            @endif

                            @if ($karyawanstaff->status === 'OFFBOARDING' && $totalOffboardingTasks > 0)
                                <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                                    <button type="submit" form="offboardingStatusesForm" class="btn btn-outline-primary">
                                        Simpan Checklist
                                    </button>
                                    @if ($completedOffboardingTasks === $totalOffboardingTasks)
                                        <form action="{{ route('offboarding.staff.complete', $karyawanstaff) }}" method="POST"
                                            onsubmit="return confirm('Selesaikan offboarding dan ubah status karyawan menjadi Tidak Aktif?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary"
                                                @disabled($offboardingRecord?->tanggal_kerja_terakhir?->isFuture())>
                                                Selesaikan Offboarding
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                @if ($offboardingRecord?->tanggal_kerja_terakhir?->isFuture())
                                    <p class="form-text text-end mt-2 mb-0">
                                        Status menjadi Tidak Aktif setelah {{ $offboardingRecord->tanggal_kerja_terakhir->format('d M Y') }}.
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>
                    @if ($karyawanstaff->status === 'OFFBOARDING' && $availableOffboardingTasks->isNotEmpty())
                        <div class="modal fade" id="addOffboardingTaskModal" tabindex="-1"
                            aria-labelledby="addOffboardingTaskModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('offboarding.staff.assign', $karyawanstaff) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addOffboardingTaskModalLabel">Tambah Task Offboarding</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="offboarding-task-select" class="form-label">Pilih task</label>
                                            <select id="offboarding-task-select" name="offboarding_task_id" class="form-select" required>
                                                <option value="" disabled selected>Pilih task offboarding</option>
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

            <section class="tab-pane fade" id="panel-training" role="tabpanel"
                aria-labelledby="tab-training" tabindex="0">
                <div class="profile-panel">
                    <div class="profile-panel-heading">
                        <div class="profile-panel-icon"><span class="material-symbols-outlined">school</span></div>
                        <div>
                            <h5 class="profile-panel-title">Training</h5>
                            <p class="profile-panel-description">Daftar training dan isian hasil yang diperoleh karyawan.</p>
                        </div>
                        @unless ($isInactiveEmployee)
                            <button type="button" class="btn btn-outline-primary btn-sm ms-auto"
                                data-training-result-open
                                data-bs-toggle="modal" data-bs-target="#trainingResultModal"
                                @disabled($karyawanstaff->trainingParticipants->isEmpty())>
                                Isi Hasil Training
                            </button>
                        @endunless
                    </div>
                    <div class="profile-panel-content">
                        <div class="table-responsive">
                            <table class="table profile-table">
                                <thead>
                                    <tr>
                                        <th>Training</th>
                                        <th>Pre-test</th>
                                        <th>Post-test</th>
                                        <th>Hasil Training</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($karyawanstaff->trainingParticipants as $participant)
                                        <tr>
                                            <td>
                                                <a class="fw-semibold text-decoration-none"
                                                    href="{{ route('training.show', $participant->training) }}">
                                                    {{ $participant->training->nama_pelatihan }}
                                                </a>
                                                <div class="text-muted small">
                                                    {{ $participant->training->tanggal_aktual->format('d M Y') }}
                                                </div>
                                            </td>
                                            <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}</td>
                                            <td>{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}</td>
                                            <td>{{ $participant->hasil_training }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                Belum ada training yang ditugaskan kepada karyawan ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <p class="form-text mt-3 mb-0">
                            Nilai menggunakan rentang 0–100. Data boleh dikosongkan jika belum tersedia.
                        </p>
                        @if ($isInactiveEmployee && $karyawanstaff->trainingParticipants->isNotEmpty())
                            <p class="form-text mt-2 mb-0">Karyawan tidak aktif. Hasil training hanya dapat dilihat.</p>
                        @endif
                    </div>
                </div>

            </section>

        </div>

        @if ($karyawanstaff->status === 'AKTIF')
            <div class="modal fade" id="startOffboardingModal" tabindex="-1"
                aria-labelledby="startOffboardingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('offboarding.staff.start', $karyawanstaff) }}" method="POST">
                            @csrf
                            <input type="hidden" name="_form" value="start-offboarding">
                            <div class="modal-header">
                                <h5 class="modal-title" id="startOffboardingModalLabel">Mulai Offboarding</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-muted small">
                                    Catat pengunduran diri yang sudah diterima HR. Task aktif akan dibuat sebagai checklist karyawan.
                                </p>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="offboardingRequestDate" class="form-label">Tanggal pengajuan <span class="text-danger">*</span></label>
                                        <input id="offboardingRequestDate" type="date" name="tanggal_pengajuan"
                                            class="form-control @error('tanggal_pengajuan') is-invalid @enderror"
                                            value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                                            max="{{ now()->toDateString() }}" required>
                                        @error('tanggal_pengajuan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="offboardingLastDate" class="form-label">Hari kerja terakhir <span class="text-danger">*</span></label>
                                        <input id="offboardingLastDate" type="date" name="tanggal_kerja_terakhir"
                                            class="form-control @error('tanggal_kerja_terakhir') is-invalid @enderror"
                                            value="{{ old('tanggal_kerja_terakhir') }}" required>
                                        @error('tanggal_kerja_terakhir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="offboardingNotes" class="form-label">Catatan HR</label>
                                        <textarea id="offboardingNotes" name="catatan" rows="3"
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
                                <button type="submit" class="btn btn-danger">Mulai Offboarding</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <div class="modal fade" id="addFacilityModal" tabindex="-1"
            aria-labelledby="addFacilityModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('staff.facilities.store', $karyawanstaff) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addFacilityModalLabel">Tautkan Asset ke Karyawan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="facility-asset" class="form-label">Asset</label>
                                <select id="facility-asset" name="asset_id" class="form-select" required>
                                    <option value="">Pilih asset</option>
                                    @foreach ($assets as $asset)
                                        <option value="{{ $asset->id }}" @selected((string) old('asset_id') === (string) $asset->id)>
                                            {{ $asset->name }} ({{ $asset->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @if ($assets->isEmpty())
                                    <div class="form-text">Belum ada asset. Tambahkan asset terlebih dahulu di halaman Asset.</div>
                                @endif
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="facility-issued-date" class="form-label">Tanggal pemberian</label>
                                    <input id="facility-issued-date" type="date" name="tanggal_pemberian"
                                        class="form-control" value="{{ old('tanggal_pemberian') }}">
                                    @error('tanggal_pemberian')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="facility-condition" class="form-label">Kondisi</label>
                                    <input id="facility-condition" type="text" name="kondisi" maxlength="50"
                                        class="form-control" value="{{ old('kondisi') }}">
                                    @error('kondisi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="facility-return-date" class="form-label">Tanggal pengembalian</label>
                                    <input id="facility-return-date" type="date" name="tanggal_pengembalian"
                                        class="form-control" value="{{ old('tanggal_pengembalian') }}">
                                    @error('tanggal_pengembalian')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="facility-notes" class="form-label">Keterangan</label>
                                    <textarea id="facility-notes" name="keterangan" rows="3" maxlength="2000"
                                        class="form-control">{{ old('keterangan') }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" @disabled($assets->isEmpty())>Simpan Fasilitas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @unless ($isInactiveEmployee)
        <div class="modal fade" id="trainingResultModal" tabindex="-1"
            aria-labelledby="trainingResultModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="trainingResultForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="trainingParticipantId" name="training_participant_id">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title" id="trainingResultModalLabel">Hasil Training</h5>
                                <div class="text-muted small" id="trainingResultName"></div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="trainingResultParticipant" class="form-label">Training</label>
                                <select id="trainingResultParticipant" class="form-select" required>
                                    <option value="">Pilih training</option>
                                    @foreach ($karyawanstaff->trainingParticipants as $participant)
                                        <option value="{{ $participant->id }}"
                                            data-url="{{ route('staff.training-participants.update', [$karyawanstaff, $participant]) }}"
                                            data-name="{{ $participant->training->nama_pelatihan }}"
                                            data-pre-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_pre_test) }}"
                                            data-post-test="{{ \App\Models\TrainingParticipant::formatScore($participant->nilai_post_test) }}"
                                            data-result="{{ $participant->hasil_training }}">
                                            {{ $participant->training->nama_pelatihan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="trainingResultPreTest" class="form-label">Nilai Pre-test</label>
                                    <input id="trainingResultPreTest" type="number" name="nilai_pre_test"
                                        min="0" max="100" step="0.01" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label for="trainingResultPostTest" class="form-label">Nilai Post-test</label>
                                    <input id="trainingResultPostTest" type="number" name="nilai_post_test"
                                        min="0" max="100" step="0.01" class="form-control">
                                </div>
                                <div class="col-12">
                                    <label for="trainingResultText" class="form-label">Hasil Training</label>
                                    <textarea id="trainingResultText" name="hasil_training" rows="4"
                                        maxlength="5000" class="form-control"
                                        placeholder="Tuliskan hal yang didapat dari training"></textarea>
                                </div>
                            </div>
                            <div class="form-text mt-2">Nilai boleh dikosongkan jika belum tersedia.</div>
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
    </div>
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
                const employeeTab = document.getElementById('tab-employee');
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

        @unless ($isInactiveEmployee)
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
