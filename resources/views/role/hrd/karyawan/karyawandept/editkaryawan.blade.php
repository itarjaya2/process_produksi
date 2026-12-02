@extends('layouts.main')

@section('page-title', 'Edit Profil Karyawan')

@section('main-content')
    <style>
        .employee-edit-page {
            --edit-accent: var(--bs-primary);
            --edit-accent-soft: var(--bs-primary-bg-subtle);
            --edit-text: var(--bs-body-color);
            --edit-muted: var(--bs-secondary-color);
            --edit-border: var(--bs-border-color);
        }

        .employee-edit-hero {
            border: 1px solid var(--edit-border);
            background: var(--bs-paper-bg);
            box-shadow: var(--bs-box-shadow-sm);
        }

        .employee-edit-avatar {
            display: flex;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--edit-accent);
            color: var(--bs-white);
            font-size: 24px;
        }

        .employee-edit-name {
            color: var(--edit-text);
            font-size: 22px;
            font-weight: 700;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .employee-edit-identity {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 7px;
            background: var(--edit-accent-soft);
            color: var(--edit-accent);
            font-size: 11px;
            font-weight: 600;
        }

        .employee-edit-help {
            color: var(--edit-muted);
        }

        .profile-editor-accordion {
            --bs-accordion-border-color: var(--edit-border);
            --bs-accordion-border-radius: 12px;
            --bs-accordion-btn-focus-box-shadow: 0 0 0 .2rem var(--bs-primary-bg-subtle);
            --bs-accordion-active-bg: var(--bs-paper-bg);
            --bs-accordion-active-color: var(--edit-text);
        }

        .profile-editor-accordion .accordion-item {
            overflow: hidden;
            border-radius: 12px;
            background: var(--bs-paper-bg);
            box-shadow: var(--bs-box-shadow-sm);
        }

        .profile-editor-accordion .accordion-item + .accordion-item {
            margin-top: 8px;
        }

        .profile-editor-accordion .accordion-button {
            min-height: 50px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .profile-editor-accordion .accordion-button:not(.collapsed) {
            box-shadow: inset 0 -1px 0 var(--edit-border);
        }

        .profile-editor-accordion .accordion-button::after {
            width: 16px;
            height: 16px;
            background-size: 16px;
        }

        .edit-section-icon {
            display: inline-flex;
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            border-radius: 10px;
            background: var(--edit-accent-soft);
            color: var(--edit-accent);
            font-size: 19px;
        }

        .edit-section-title {
            display: block;
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 700;
        }

        .edit-section-description {
            display: block;
            color: var(--edit-muted);
            font-size: 12px;
            font-weight: 400;
        }

        .profile-editor-accordion .accordion-body {
            padding: 10px 16px;
            background: var(--bs-paper-bg);
        }

        .employee-edit-page #collapse-personal > .accordion-body {
            padding-top: 4px;
        }

        .employee-edit-page .form-label {
            margin-bottom: 2px;
            color: var(--edit-text);
            font-size: 11px;
            font-weight: 600;
        }

        .employee-edit-page .form-control,
        .employee-edit-page .form-select {
            min-height: 32px;
            border-color: var(--edit-border);
            border-radius: 8px;
            color: var(--edit-text);
            background-color: var(--bs-paper-bg);
            font-size: 12px;
        }

        .employee-edit-page textarea.form-control {
            min-height: auto;
        }

        .employee-edit-page .form-control:focus,
        .employee-edit-page .form-select:focus {
            border-color: var(--edit-accent);
            box-shadow: 0 0 0 .2rem var(--bs-primary-bg-subtle);
        }

        .employee-edit-page .form-control:disabled {
            background-color: var(--bs-secondary-bg);
            color: var(--bs-secondary-color);
        }

        .personal-form-section {
            padding-top: 8px;
            border-top: 1px solid var(--edit-border);
        }

        .personal-form-section-title {
            margin: 0 0 4px;
            color: var(--edit-text);
            font-size: 13px;
            font-weight: 700;
        }

        .facility-entry {
            padding: 10px;
            border: 1px solid var(--edit-border);
            border-radius: 10px;
            background: var(--bs-paper-bg);
        }

        .edit-actionbar {
            position: sticky;
            z-index: 5;
            bottom: 1rem;
            padding: 12px 16px;
            border: 1px solid var(--edit-border);
            border-radius: 12px;
            background: var(--bs-paper-bg);
            box-shadow: var(--bs-box-shadow);
        }

        @media (max-width: 575.98px) {
            .profile-editor-accordion .accordion-body {
                padding: 16px;
            }

            .profile-editor-accordion .accordion-button {
                padding: 14px;
            }

            .employee-edit-avatar {
                width: 46px;
                height: 46px;
                flex-basis: 46px;
            }

            .edit-actionbar {
                bottom: .5rem;
            }

            .edit-actionbar .btn {
                flex: 1 1 auto;
            }
        }
    </style>

    @php
        $personalData = old('profile.personal', [
            'nik' => $karyawan->personal?->nik,
            'birth_place' => $karyawan->personal?->tempat_lahir,
            'birth_date' => $karyawan->personal?->tanggal_lahir?->format('Y-m-d'),
            'gender' => $karyawan->personal?->jenis_kelamin,
            'marital_status' => $karyawan->personal?->status_pernikahan,
            'religion' => $karyawan->personal?->agama,
            'blood_type' => $karyawan->personal?->golongan_darah,
            'phone' => $karyawan->personal?->no_telepon,
            'email' => $karyawan->personal?->email_pribadi,
            'address' => $karyawan->personal?->alamat,
            'ktp_address' => $karyawan->personal?->alamat_ktp,
            'emergency_name' => $karyawan->personal?->nama_kontak_darurat,
            'emergency_relationship' => $karyawan->personal?->hubungan_kontak_darurat,
            'emergency_phone' => $karyawan->personal?->telepon_kontak_darurat,
            'bank_name' => $karyawan->personal?->nama_bank,
            'bank_branch' => $karyawan->personal?->cabang_bank,
            'bank_account_number' => $karyawan->personal?->nomor_rekening,
            'bank_account_name' => $karyawan->personal?->nama_pemilik_rekening,
            'education' => $karyawan->personal?->pendidikan,
            'experience' => $karyawan->personal?->pengalaman_kerja,
            'additional_information' => $karyawan->personal?->informasi_tambahan,
        ]);
        $profile = old('profile', []);
        $profile['facilities'] = old('profile.facilities', $karyawan->facilities
            ->map(fn ($facility) => [
                'id' => $facility->id,
                'asset_id' => $facility->asset_id,
                'tanggal' => $facility->tanggal_pemberian?->format('Y-m-d'),
                'kondisi' => $facility->kondisi,
                'tanggal_pengembalian' => $facility->tanggal_pengembalian?->format('Y-m-d'),
                'catatan' => $facility->keterangan,
            ])
            ->all() ?: [[]]);
        $openSection = 'main';
        if ($errors->any()) {
            $firstErrorKey = array_key_first($errors->messages());
            $errorSection = explode('.', $firstErrorKey)[1] ?? '';
            $openSection = in_array($errorSection, ['personal', 'facilities'], true)
                ? $errorSection
                : 'main';
        }
        $repeaters = [
            'facilities' => [
                ['name' => '', 'key' => 'id', 'type' => 'hidden'],
                ['name' => 'Asset', 'key' => 'asset_id', 'type' => 'select'],
                ['name' => 'Tanggal pemberian', 'key' => 'tanggal', 'type' => 'date'],
                ['name' => 'Kondisi', 'key' => 'kondisi', 'type' => 'text'],
                ['name' => 'Tanggal pengembalian', 'key' => 'tanggal_pengembalian', 'type' => 'date'],
                ['name' => 'Keterangan', 'key' => 'catatan', 'type' => 'text'],
            ],
        ];
        $editableStatuses = match ($karyawan->status) {
            'OFFBOARDING' => ['OFFBOARDING' => 'Offboarding'],
            'AKTIF' => ['AKTIF' => 'Aktif', 'TIDAK AKTIF' => 'Tidak Aktif'],
            'ONBOARDING' => ['ONBOARDING' => 'Onboarding', 'TIDAK AKTIF' => 'Tidak Aktif'],
            default => ['ONBOARDING' => 'Onboarding', 'AKTIF' => 'Aktif', 'TIDAK AKTIF' => 'Tidak Aktif'],
        };
        $selectedStatus = old('status', in_array($karyawan->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)
            ? 'TIDAK AKTIF'
            : $karyawan->status);
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y employee-edit-page">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <div class="small text-muted mb-1">HRD <span class="mx-1">/</span> Karyawan &amp; Departemen</div>
                <h4 class="fw-bold mb-0">Edit Profil Karyawan</h4>
            </div>
            <div class="d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-list-ul me-1" aria-hidden="true"></i>Kembali ke daftar karyawan
                </a>
                <a href="{{ route('karyawan.show', $karyawan->id) }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-arrow-back me-1" aria-hidden="true"></i>Kembali ke profil
                </a>
            </div>
        </div>

        <div class="card employee-edit-hero mb-2">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="employee-edit-avatar" aria-hidden="true"><i class="bx bx-user"></i></div>
                    <div>
                        <h1 class="employee-edit-name mb-1">{{ $karyawan->nama }}</h1>
                        <span class="employee-edit-identity">
                            <i class="bx bx-id-card" aria-hidden="true"></i>
                            NPK {{ $karyawan->npk }}
                        </span>
                    </div>
                </div>
                <p class="employee-edit-help small mb-0 mt-2">Pilih bagian yang ingin diperbarui. Bagian lain dapat dibuka kapan saja.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan.</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('karyawan.update', $karyawan->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="accordion profile-editor-accordion mb-2" id="profileEditorAccordion">
                <section class="accordion-item">
                    <h2 class="accordion-header" id="heading-main">
                        <button class="accordion-button {{ $openSection === 'main' ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-main"
                            aria-expanded="{{ $openSection === 'main' ? 'true' : 'false' }}" aria-controls="collapse-main">
                            <span class="edit-section-icon"><i class="bx bx-briefcase-alt-2" aria-hidden="true"></i></span>
                            <span>
                                <span class="edit-section-title">Data utama karyawan</span>
                                <span class="edit-section-description">Informasi pekerjaan dan identitas dasar</span>
                            </span>
                        </button>
                    </h2>
                    <div id="collapse-main" class="accordion-collapse collapse {{ $openSection === 'main' ? 'show' : '' }}"
                        aria-labelledby="heading-main" data-bs-parent="#profileEditorAccordion">
                        <div class="accordion-body">
                            <div class="row g-2">
                                <div class="col-md-6 col-xl">
                                    <label for="nama" class="form-label">Nama lengkap</label>
                                    <input id="nama" name="nama" class="form-control form-control-sm @error('nama') is-invalid @enderror"
                                        value="{{ old('nama', $karyawan->nama) }}" required>
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="npk" class="form-label">NPK</label>
                                    <input id="npk" name="npk" class="form-control form-control-sm @error('npk') is-invalid @enderror"
                                        value="{{ old('npk', $karyawan->npk) }}" required>
                                    @error('npk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="departement" class="form-label">Departemen</label>
                                    <select id="departement" name="departement"
                                        class="form-select form-select-sm @error('departement') is-invalid @enderror" required>
                                        <option value="">Pilih departemen</option>
                                        @foreach ($departements as $departement)
                                            <option value="{{ $departement }}"
                                                @selected(old('departement', $karyawan->departement) === $departement)>
                                                {{ $departement }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('departement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="jabatan" class="form-label">Jabatan</label>
                                    <input id="jabatan" name="jabatan" class="form-control form-control-sm @error('jabatan') is-invalid @enderror"
                                        value="{{ old('jabatan', $karyawan->jabatan) }}" required>
                                    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="golonganjabatan" class="form-label">Golongan</label>
                                    <input id="golonganjabatan" name="golonganjabatan"
                                        class="form-control form-control-sm @error('golonganjabatan') is-invalid @enderror"
                                        value="{{ old('golonganjabatan', $karyawan->golonganjabatan) }}" required>
                                    @error('golonganjabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="bagian" class="form-label">Bagian</label>
                                    <input id="bagian" name="bagian" class="form-control form-control-sm @error('bagian') is-invalid @enderror"
                                        value="{{ old('bagian', $karyawan->bagian) }}" required>
                                    @error('bagian')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="tglmasuk" class="form-label">Tanggal masuk</label>
                                    <input id="tglmasuk" type="date" name="tglmasuk"
                                        class="form-control form-control-sm @error('tglmasuk') is-invalid @enderror"
                                        value="{{ old('tglmasuk', $karyawan->tglmasuk ? \Carbon\Carbon::parse($karyawan->tglmasuk)->format('Y-m-d') : '') }}"
                                        required>
                                    @error('tglmasuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="kontrak_berakhir" class="form-label">
                                        Kontrak berakhir @if ($karyawan->status === 'OFFBOARDING')<span class="text-danger">*</span>@endif
                                    </label>
                                    <input id="kontrak_berakhir" type="date" name="kontrak_berakhir"
                                        class="form-control form-control-sm @error('kontrak_berakhir') is-invalid @enderror"
                                        value="{{ old('kontrak_berakhir', $karyawan->kontrak_berakhir ? \Carbon\Carbon::parse($karyawan->kontrak_berakhir)->format('Y-m-d') : '') }}"
                                        min="{{ old('tglmasuk', $karyawan->tglmasuk ? \Carbon\Carbon::parse($karyawan->tglmasuk)->format('Y-m-d') : '') }}"
                                        @required($karyawan->status === 'OFFBOARDING')>
                                    @error('kontrak_berakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">Kosongkan jika kontrak tidak memiliki tanggal akhir.</div>
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="dokumen_kontrak" class="form-label">Dokumen kontrak</label>
                                    @if ($karyawan->dokumen_kontrak)
                                        <div class="mb-1">
                                            <a href="{{ route('karyawan.contract-document', $karyawan) }}" target="_blank"
                                                rel="noopener" class="small">
                                                <i class="bx bx-file me-1" aria-hidden="true"></i>Lihat dokumen tersimpan
                                            </a>
                                        </div>
                                    @endif
                                    <input id="dokumen_kontrak" type="file" name="dokumen_kontrak"
                                        class="form-control form-control-sm @error('dokumen_kontrak') is-invalid @enderror"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    @error('dokumen_kontrak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">PDF, JPG, atau PNG. Maksimal 10 MB. Kosongkan untuk mempertahankan dokumen saat ini.</div>
                                </div>
                                <div class="col-md-6 col-xl">
                                    <label for="status" class="form-label">Status karyawan</label>
                                    <select id="status" name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                                        @foreach ($editableStatuses as $value => $label)
                                            <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">Status onboarding/offboarding diselesaikan melalui checklist.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="accordion-item">
                    <h2 class="accordion-header" id="heading-personal">
                        <button class="accordion-button {{ $openSection === 'personal' ? '' : 'collapsed' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse-personal"
                            aria-expanded="{{ $openSection === 'personal' ? 'true' : 'false' }}" aria-controls="collapse-personal">
                            <span class="edit-section-icon"><i class="bx bx-id-card" aria-hidden="true"></i></span>
                            <span>
                                <span class="edit-section-title">Data personal</span>
                                <span class="edit-section-description">Identitas, kontak, rekening, dan kontak darurat</span>
                            </span>
                        </button>
                    </h2>
                    <div id="collapse-personal" class="accordion-collapse collapse {{ $openSection === 'personal' ? 'show' : '' }}"
                        aria-labelledby="heading-personal" data-bs-parent="#profileEditorAccordion">
                        <div class="accordion-body">
                            <div class="row gx-2 gy-0 mt-0">
                                <div class="col-12">
                                    <h3 class="personal-form-section-title mb-1 lh-sm">Identitas diri</h3>
                                    <div class="row gx-2 gy-1 mt-0">
                                        <div class="col-md-6 col-xl">
                                            <label class="form-label" for="personal-name">Nama sesuai identitas</label>
                                            <input id="personal-name" class="form-control form-control-sm"
                                                value="{{ old('nama', $karyawan->nama) }}" disabled>
                                        </div>
                                        @foreach ([
                                            'nik' => ['NIK', 'text'],
                                            'birth_place' => ['Tempat lahir', 'text'],
                                            'birth_date' => ['Tanggal lahir', 'date'],
                                            'gender' => ['Jenis kelamin', 'text'],
                                            'marital_status' => ['Status perkawinan', 'text'],
                                            'religion' => ['Agama', 'text'],
                                            'blood_type' => ['Golongan darah', 'text'],
                                        ] as $key => [$label, $type])
                                            <div class="col-md-6 col-xl">
                                                <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                                <input id="personal-{{ $key }}" type="{{ $type }}"
                                                    name="profile[personal][{{ $key }}]"
                                                    class="form-control form-control-sm @error('profile.personal.'.$key) is-invalid @enderror"
                                                    value="{{ data_get($personalData, $key) }}">
                                                @error('profile.personal.'.$key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12 personal-form-section mt-2 pt-1">
                                    <h3 class="personal-form-section-title mt-0 mb-1 lh-sm">Kontak dan alamat</h3>
                                    <div class="row gx-2 gy-1 mt-0">
                                        @foreach ([
                                            'phone' => ['Nomor telepon', 'tel'],
                                            'email' => ['Email pribadi', 'email'],
                                        ] as $key => [$label, $type])
                                            <div class="col-md-6 col-xl-3">
                                                <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                                <input id="personal-{{ $key }}" type="{{ $type }}"
                                                    name="profile[personal][{{ $key }}]" class="form-control form-control-sm"
                                                    value="{{ data_get($personalData, $key) }}">
                                            </div>
                                        @endforeach
                                        <div class="col-md-6 col-xl-3">
                                            <label for="personal-address" class="form-label">Alamat domisili</label>
                                            <textarea id="personal-address" name="profile[personal][address]" class="form-control form-control-sm" rows="2">{{ data_get($personalData, 'address') }}</textarea>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                            <label for="personal-ktp-address" class="form-label">Alamat KTP</label>
                                            <textarea id="personal-ktp-address" name="profile[personal][ktp_address]" class="form-control form-control-sm" rows="2">{{ data_get($personalData, 'ktp_address') }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 personal-form-section mt-2 pt-1">
                                    <h3 class="personal-form-section-title mt-0 mb-1 lh-sm">Informasi rekening bank</h3>
                                    <div class="row gx-2 gy-1 mt-0">
                                        @foreach ([
                                            'bank_name' => 'Nama bank',
                                            'bank_branch' => 'Cabang bank',
                                            'bank_account_number' => 'Nomor rekening',
                                            'bank_account_name' => 'Nama pemilik rekening',
                                        ] as $key => $label)
                                            <div class="col-md-6 col-xl-3">
                                                <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                                <input id="personal-{{ $key }}" name="profile[personal][{{ $key }}]"
                                                    class="form-control form-control-sm" value="{{ data_get($personalData, $key) }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12 personal-form-section mt-2 pt-1">
                                    <h3 class="personal-form-section-title mt-0 mb-1 lh-sm">Pendidikan dan pengalaman</h3>
                                    <div class="row gx-2 gy-1 mt-0">
                                        @foreach ([
                                            'education' => 'Pendidikan',
                                            'experience' => 'Pengalaman kerja',
                                            'additional_information' => 'Informasi tambahan',
                                        ] as $key => $label)
                                            <div class="col-md-4">
                                                <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                                <input id="personal-{{ $key }}" name="profile[personal][{{ $key }}]"
                                                    class="form-control form-control-sm" value="{{ data_get($personalData, $key) }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="col-12 personal-form-section mt-2 pt-1">
                                    <h3 class="personal-form-section-title mt-0 mb-1 lh-sm">Kontak darurat</h3>
                                    <div class="row gx-2 gy-1 mt-0">
                                        @foreach ([
                                            'emergency_name' => 'Nama kontak darurat',
                                            'emergency_relationship' => 'Hubungan',
                                            'emergency_phone' => 'Telepon kontak darurat',
                                        ] as $key => $label)
                                            <div class="col-md-4">
                                                <label for="personal-{{ $key }}" class="form-label">{{ $label }}</label>
                                                <input id="personal-{{ $key }}" name="profile[personal][{{ $key }}]"
                                                    class="form-control form-control-sm" value="{{ data_get($personalData, $key) }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                @foreach (['facilities' => 'Fasilitas'] as $list => $title)
                    @php($rows = data_get($profile, $list, [[]]))
                    <section class="accordion-item" data-repeater="{{ $list }}">
                        <h2 class="accordion-header" id="heading-{{ $list }}">
                            <button class="accordion-button {{ $openSection === $list ? '' : 'collapsed' }}" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapse-{{ $list }}"
                                aria-expanded="{{ $openSection === $list ? 'true' : 'false' }}" aria-controls="collapse-{{ $list }}">
                                <span class="edit-section-icon"><i class="bx bx-package" aria-hidden="true"></i></span>
                                <span>
                                    <span class="edit-section-title">{{ $title }}</span>
                                    <span class="edit-section-description">Perlengkapan yang diberikan kepada karyawan</span>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse-{{ $list }}" class="accordion-collapse collapse {{ $openSection === $list ? 'show' : '' }}"
                            aria-labelledby="heading-{{ $list }}" data-bs-parent="#profileEditorAccordion">
                            <div class="accordion-body">
                                <div class="row gx-2 gy-2" data-rows="{{ $list }}" data-next-index="{{ count($rows) }}">
                                    @foreach ($rows as $index => $row)
                                        <div class="col-12 facility-entry" data-row>
                                            <div class="row gx-2 gy-1">
                                                @foreach ($repeaters[$list] as $field)
                                                    @if ($field['type'] === 'hidden')
                                                        <input type="hidden"
                                                            name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]"
                                                            value="{{ old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) }}">
                                                    @else
                                                        <div class="{{ $field['key'] === 'catatan' ? 'col-12 col-xl' : 'col-md-4 col-xl' }}">
                                                            <label class="form-label" for="facility-{{ $index }}-{{ $field['key'] }}">{{ $field['name'] }}</label>
                                                            @if ($field['type'] === 'select')
                                                                <select id="facility-{{ $index }}-{{ $field['key'] }}"
                                                                    class="form-select form-select-sm"
                                                                    name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]">
                                                                    <option value="">Pilih asset</option>
                                                                    @foreach ($assets as $asset)
                                                                        <option value="{{ $asset->id }}"
                                                                            @selected((string) old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) === (string) $asset->id)>
                                                                            {{ $asset->name }} ({{ $asset->code }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            @else
                                                                <input id="facility-{{ $index }}-{{ $field['key'] }}"
                                                                    type="{{ $field['type'] }}" class="form-control form-control-sm"
                                                                    name="profile[{{ $list }}][{{ $index }}][{{ $field['key'] }}]"
                                                                    value="{{ old('profile.'.$list.'.'.$index.'.'.$field['key'], data_get($row, $field['key'])) }}">
                                                            @endif
                                                        </div>
                                                    @endif
                                                @endforeach
                                                <div class="col-12 col-xl-auto align-self-end d-flex justify-content-end gap-1">
                                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                                                        data-add-row="{{ $list }}" aria-label="Tambah baris fasilitas" title="Tambah baris">
                                                        <i class="bx bx-plus" aria-hidden="true"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                                                        data-remove-row aria-label="Hapus baris fasilitas" title="Hapus baris">
                                                        <i class="bx bx-trash" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <template data-row-template="{{ $list }}">
                                    <div class="col-12 facility-entry" data-row>
                                        <div class="row gx-2 gy-1">
                                            @foreach ($repeaters[$list] as $field)
                                                @if ($field['type'] === 'hidden')
                                                    <input type="hidden" name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                                @else
                                                    <div class="{{ $field['key'] === 'catatan' ? 'col-12 col-xl' : 'col-md-4 col-xl' }}">
                                                        <label class="form-label" for="facility-__INDEX__-{{ $field['key'] }}">{{ $field['name'] }}</label>
                                                        @if ($field['type'] === 'select')
                                                            <select id="facility-__INDEX__-{{ $field['key'] }}" class="form-select form-select-sm"
                                                                name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                                                <option value="">Pilih asset</option>
                                                                @foreach ($assets as $asset)
                                                                    <option value="{{ $asset->id }}">{{ $asset->name }} ({{ $asset->code }})</option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <input id="facility-__INDEX__-{{ $field['key'] }}" type="{{ $field['type'] }}" class="form-control form-control-sm"
                                                                name="profile[{{ $list }}][__INDEX__][{{ $field['key'] }}]">
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                            <div class="col-12 col-xl-auto align-self-end d-flex justify-content-end gap-1">
                                                <button type="button" class="btn btn-sm btn-icon btn-outline-primary"
                                                    data-add-row="{{ $list }}" aria-label="Tambah baris fasilitas" title="Tambah baris">
                                                    <i class="bx bx-plus" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-icon btn-outline-danger"
                                                    data-remove-row aria-label="Hapus baris fasilitas" title="Hapus baris">
                                                    <i class="bx bx-trash" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="edit-actionbar d-flex justify-content-between align-items-center gap-2 mb-4">
                <span class="d-none d-sm-inline small text-muted">
                    <i class="bx bx-info-circle me-1" aria-hidden="true"></i>Periksa kembali perubahan sebelum disimpan.
                </span>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('karyawan.show', $karyawan->id) }}" class="btn btn-label-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-check me-1" aria-hidden="true"></i>Simpan perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('click', function (event) {
            const addButton = event.target.closest('[data-add-row]');
            if (addButton) {
                const list = addButton.dataset.addRow;
                const container = document.querySelector(`[data-rows="${list}"]`);
                const template = document.querySelector(`[data-row-template="${list}"]`);
                const index = Number(container.dataset.nextIndex);
                container.dataset.nextIndex = index + 1;
                container.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, index));
                return;
            }

            const removeButton = event.target.closest('[data-remove-row]');
            if (removeButton) {
                removeButton.closest('[data-row]').remove();
            }
        });
    </script>
@endsection
