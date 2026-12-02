<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    Schema::disableForeignKeyConstraints();
    Schema::dropIfExists('time_offs');
    Schema::dropIfExists('training_participants');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('facilities');
    Schema::dropIfExists('personal');
    Schema::dropIfExists('offboarding_task_karyawan');
    Schema::dropIfExists('offboarding_records');
    Schema::dropIfExists('offboarding_tasks');
    Schema::dropIfExists('onboarding_task_karyawan');
    Schema::dropIfExists('onboarding_tasks');
    Schema::dropIfExists('karyawanstaffs');
    Schema::dropIfExists('karyawans');
    Schema::dropIfExists('departemens');

    Schema::create('karyawanstaffs', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->date('tmk')->nullable();
        $table->date('kontrak_berakhir')->nullable();
        $table->string('status')->default('ONBOARDING');
        $table->timestamps();
    });

    Schema::create('training_participants', function ($table) {
        $table->id();
        $table->unsignedBigInteger('karyawanstaff_id');
    });

    Schema::create('departemens', function ($table) {
        $table->id();
        $table->string('nama_departemen')->unique();
        $table->timestamps();
    });

    Schema::create('karyawans', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->string('golonganjabatan')->nullable();
        $table->string('bagian')->nullable();
        $table->date('tglmasuk')->nullable();
        $table->date('kontrak_berakhir')->nullable();
        $table->string('status')->default('AKTIF');
        $table->timestamps();
    });

    Schema::create('personal', function ($table) {
        $table->id();
        $table->foreignId('karyawanstaff_id')->nullable()->unique();
        $table->foreignId('karyawan_id')->nullable()->unique();
        $table->string('tempat_lahir')->nullable();
        $table->date('tanggal_lahir')->nullable();
        $table->text('alamat')->nullable();
        $table->string('no_telepon')->nullable();
        $table->string('email_pribadi')->nullable();
        $table->string('agama')->nullable();
        $table->string('status_pernikahan')->nullable();
        $table->string('pendidikan')->nullable();
        $table->string('pengalaman_kerja')->nullable();
        $table->string('informasi_tambahan')->nullable();
        $table->string('nama_bank')->nullable();
        $table->string('nomor_rekening')->nullable();
        $table->string('nama_pemilik_rekening')->nullable();
        $table->string('cabang_bank')->nullable();
        $table->string('nik')->nullable();
        $table->string('jenis_kelamin')->nullable();
        $table->string('golongan_darah')->nullable();
        $table->text('alamat_ktp')->nullable();
        $table->string('nama_kontak_darurat')->nullable();
        $table->string('hubungan_kontak_darurat')->nullable();
        $table->string('telepon_kontak_darurat')->nullable();
        $table->timestamps();
    });

    Schema::create('facilities', function ($table) {
        $table->id();
        $table->foreignId('karyawanstaff_id')->nullable();
        $table->foreignId('karyawan_id')->nullable();
        $table->unsignedBigInteger('asset_id')->nullable();
        $table->date('tanggal_pemberian')->nullable();
        $table->string('kondisi')->nullable();
        $table->date('tanggal_pengembalian')->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });

    Schema::create('assets', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('code')->unique();
        $table->timestamps();
    });

    $migration = require base_path('database/migrations/2026_10_14_000000_create_onboarding_tables.php');
    $migration->up();
    $offboardingMigration = require base_path('database/migrations/2026_10_23_000000_create_offboarding_tables.php');
    $offboardingMigration->up();
    Schema::table('onboarding_task_karyawan', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::table('offboarding_task_karyawan', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::table('offboarding_records', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::enableForeignKeyConstraints();
});

afterEach(function () {
    Schema::disableForeignKeyConstraints();
    $offboardingMigration = require base_path('database/migrations/2026_10_23_000000_create_offboarding_tables.php');
    $offboardingMigration->down();
    $migration = require base_path('database/migrations/2026_10_14_000000_create_onboarding_tables.php');
    $migration->down();
    Schema::dropIfExists('time_offs');
    Schema::dropIfExists('training_participants');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('facilities');
    Schema::dropIfExists('personal');
    Schema::dropIfExists('karyawanstaffs');
    Schema::dropIfExists('karyawans');
    Schema::dropIfExists('departemens');
    Schema::enableForeignKeyConstraints();
});

test('onboarding page opens on employee tab before tasks tab', function () {
    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSeeInOrder(['Asset', 'Training', 'Onboarding', 'Offboarding'])
        ->assertSee('href="'.route('onboarding.index').'"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSeeInOrder(['id="onboardingStaffTab"', 'id="onboardingTasksTab"'])
        ->assertSee('class="tab-pane fade show active" id="onboardingStaffPanel"', false);
});

test('staff routes use the staff URL prefix and redirect legacy list links', function () {
    expect(route('staff.index'))->toEndWith('/staff')
        ->and(route('staff.export'))->toEndWith('/staff/export')
        ->and(route('staff.show', 12))->toEndWith('/staff/12')
        ->and(route('staff.edit', 12))->toEndWith('/staff/12/edit');

    $this->get('/staffmgr')->assertRedirect(route('staff.index'));
    $this->get('/staffmgr/12')->assertRedirect(route('staff.show', 12));
    $this->get('/staffmgr/12/edit')->assertRedirect(route('staff.edit', 12));
});

test('staff list shows contract dates together with remaining contract time', function () {
    $startDate = today()->subDays(10);
    $contractEndDate = today()->addDays(30);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Staff Masa Kontrak',
        'npk' => 'STAFF-CONTRACT-01',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => $startDate->toDateString(),
        'kontrak_berakhir' => $contractEndDate->toDateString(),
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.index'))
        ->assertOk()
        ->assertSee('MASA KONTRAK')
        ->assertSee('SISA KONTRAK')
        ->assertSee('Mulai:')
        ->assertSee('Berakhir:')
        ->assertSee($startDate->format('d M Y'))
        ->assertSee($contractEndDate->format('d M Y'))
        ->assertSee('30 hari');
});

test('non-staff list shows contract dates together with remaining contract time', function () {
    $startDate = today()->subDays(10);
    $contractEndDate = today()->addDays(30);
    DB::table('karyawans')->insert([
        'nama' => 'Non-Staff Masa Kontrak',
        'npk' => 'NONSTAFF-CONTRACT-01',
        'departement' => 'Produksi',
        'jabatan' => 'Supervisor',
        'golonganjabatan' => 'A',
        'bagian' => 'Assembly',
        'tglmasuk' => $startDate->toDateString(),
        'kontrak_berakhir' => $contractEndDate->toDateString(),
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('karyawan.index'))
        ->assertOk()
        ->assertSee('MASA KONTRAK')
        ->assertSee('SISA KONTRAK')
        ->assertSee('Mulai:')
        ->assertSee('Berakhir:')
        ->assertSee($startDate->format('d M Y'))
        ->assertSee($contractEndDate->format('d M Y'))
        ->assertSee('30 hari');
});

test('staff and non-staff lists can filter and sort by contract time remaining', function () {
    $employees = [
        ['suffix' => 'Expired', 'contract_end' => today()->subDay()],
        ['suffix' => 'Today', 'contract_end' => today()],
        ['suffix' => 'Soon', 'contract_end' => today()->addDays(10)],
        ['suffix' => 'Under 30', 'contract_end' => today()->addDays(29)],
        ['suffix' => 'Exactly 30', 'contract_end' => today()->addDays(30)],
        ['suffix' => 'Later', 'contract_end' => today()->addDays(60)],
        ['suffix' => 'Without End', 'contract_end' => null],
    ];

    foreach ($employees as $employee) {
        DB::table('karyawanstaffs')->insert([
            'nama' => 'Staff '.$employee['suffix'],
            'npk' => 'S-'.$employee['suffix'],
            'departement' => 'Produksi',
            'jabatan' => 'Operator',
            'tmk' => today()->subYear()->toDateString(),
            'kontrak_berakhir' => $employee['contract_end']?->toDateString(),
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('karyawans')->insert([
            'nama' => 'Non-Staff '.$employee['suffix'],
            'npk' => 'N-'.$employee['suffix'],
            'departement' => 'Produksi',
            'jabatan' => 'Supervisor',
            'golonganjabatan' => 'A',
            'bagian' => 'Assembly',
            'tglmasuk' => today()->subYear()->toDateString(),
            'kontrak_berakhir' => $employee['contract_end']?->toDateString(),
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    foreach ([
        ['index' => 'staff.index', 'export' => 'staff.export', 'prefix' => 'Staff'],
        ['index' => 'karyawan.index', 'export' => 'karyawan.export', 'prefix' => 'Non-Staff'],
    ] as $employeeType) {
        $this->get(route($employeeType['index']))
            ->assertOk()
            ->assertSee('<span class="badge bg-label-danger">Kontrak Berakhir</span>', false)
            ->assertDontSee('Lewat 1 hari')
            ->assertSee('<span class="badge bg-label-danger">Berakhir hari ini</span>', false)
            ->assertSee('<span class="badge bg-label-danger">10 hari</span>', false)
            ->assertSee('<span class="badge bg-label-danger">29 hari</span>', false)
            ->assertSee('<span class="badge bg-label-danger">30 hari</span>', false)
            ->assertSee('<span class="badge bg-label-success">60 hari</span>', false);

        $this->get(route($employeeType['index'], ['contract_filter' => 'ending_soon']))
            ->assertOk()
            ->assertSeeInOrder([
                $employeeType['prefix'].' Today',
                $employeeType['prefix'].' Soon',
                $employeeType['prefix'].' Under 30',
            ])
            ->assertSee($employeeType['prefix'].' Soon')
            ->assertDontSee($employeeType['prefix'].' Expired')
            ->assertDontSee($employeeType['prefix'].' Exactly 30')
            ->assertDontSee($employeeType['prefix'].' Later')
            ->assertDontSee($employeeType['prefix'].' Without End');

        $this->get(route($employeeType['index'], ['contract_filter' => 'expired']))
            ->assertOk()
            ->assertSee($employeeType['prefix'].' Expired')
            ->assertDontSee($employeeType['prefix'].' Today')
            ->assertDontSee($employeeType['prefix'].' Soon')
            ->assertDontSee($employeeType['prefix'].' Without End');

        $this->get(route($employeeType['index'], ['contract_filter' => 'remaining_asc']))
            ->assertOk()
            ->assertSeeInOrder([
                $employeeType['prefix'].' Today',
                $employeeType['prefix'].' Soon',
                $employeeType['prefix'].' Under 30',
                $employeeType['prefix'].' Exactly 30',
                $employeeType['prefix'].' Later',
                $employeeType['prefix'].' Without End',
            ])
            ->assertDontSee($employeeType['prefix'].' Expired');

        $this->get(route($employeeType['index'], ['contract_filter' => 'remaining_desc']))
            ->assertOk()
            ->assertSeeInOrder([
                $employeeType['prefix'].' Later',
                $employeeType['prefix'].' Soon',
                $employeeType['prefix'].' Expired',
                $employeeType['prefix'].' Without End',
            ]);

        $exportResponse = $this->get(route($employeeType['export'], ['contract_filter' => 'ending_soon']))
            ->assertOk();
        $tempPath = tempnam(sys_get_temp_dir(), 'contract-filter-export-');
        try {
            file_put_contents($tempPath, $exportResponse->streamedContent());
            $sheet = IOFactory::load($tempPath)->getActiveSheet();
            expect($sheet->getCell('B2')->getValue())->toBe($employeeType['prefix'].' Today')
                ->and($sheet->getCell('B3')->getValue())->toBe($employeeType['prefix'].' Soon')
                ->and($sheet->getCell('B4')->getValue())->toBe($employeeType['prefix'].' Under 30')
                ->and($sheet->getCell('B5')->getValue())->toBeNull();
        } finally {
            @unlink($tempPath);
        }

        $expiredExportResponse = $this->get(route($employeeType['export'], ['contract_filter' => 'expired']))
            ->assertOk();
        $expiredTempPath = tempnam(sys_get_temp_dir(), 'expired-contract-export-');
        try {
            file_put_contents($expiredTempPath, $expiredExportResponse->streamedContent());
            $sheet = IOFactory::load($expiredTempPath)->getActiveSheet();
            expect($sheet->getCell('B2')->getValue())->toBe($employeeType['prefix'].' Expired')
                ->and($sheet->getCell('B3')->getValue())->toBeNull();
        } finally {
            @unlink($expiredTempPath);
        }

        $ascendingExportResponse = $this->get(route($employeeType['export'], ['contract_filter' => 'remaining_asc']))
            ->assertOk();
        $ascendingTempPath = tempnam(sys_get_temp_dir(), 'ascending-contract-export-');
        try {
            file_put_contents($ascendingTempPath, $ascendingExportResponse->streamedContent());
            $sheet = IOFactory::load($ascendingTempPath)->getActiveSheet();
            expect($sheet->getCell('B2')->getValue())->toBe($employeeType['prefix'].' Today')
                ->and($sheet->getCell('B3')->getValue())->toBe($employeeType['prefix'].' Soon')
                ->and($sheet->getCell('B6')->getValue())->toBe($employeeType['prefix'].' Later')
                ->and($sheet->getCell('B7')->getValue())->toBe($employeeType['prefix'].' Without End')
                ->and($sheet->getCell('B8')->getValue())->toBeNull();
        } finally {
            @unlink($ascendingTempPath);
        }
    }
});

test('employee pages share staff and department navigation tabs', function () {
    $this->get(route('staff.index'))
        ->assertOk()
        ->assertSee('href="'.route('staff.export').'"', false)
        ->assertSeeInOrder([
            'List Karyawan',
            'Departemen',
            'Karyawan Staff',
            'Karyawan Non Staff',
            'Daftar Karyawan Staff',
        ])
        ->assertSee('aria-label="Navigasi data karyawan"', false)
        ->assertSee('aria-label="Jenis karyawan"', false)
        ->assertSee('class="nav-link active"', false);

    $this->get(route('departemen.index'))
        ->assertOk()
        ->assertSeeInOrder(['List Karyawan', 'Departemen', 'Manajemen Departemen'])
        ->assertSee('class="nav-link active"', false)
        ->assertDontSee('aria-label="Jenis karyawan"', false);

    $this->get(route('karyawan.index'))
        ->assertOk()
        ->assertSee('href="'.route('karyawan.export').'"', false)
        ->assertSee('aria-label="Navigasi data karyawan"', false)
        ->assertSee('aria-label="Jenis karyawan"', false)
        ->assertSee('Karyawan Non Staff')
        ->assertSee('class="nav-link active"', false);
});

test('employee exports include matching filters for staff and non-staff', function () {
    $contractEndDate = today()->addDays(3);

    DB::table('karyawanstaffs')->insert([
        [
            'nama' => 'Staff Cocok',
            'npk' => 'S-100',
            'departement' => 'Produksi',
            'jabatan' => 'Operator',
            'tmk' => '2026-10-15',
            'kontrak_berakhir' => $contractEndDate->toDateString(),
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama' => 'Staff Tidak Cocok',
            'npk' => 'S-101',
            'departement' => 'QA',
            'jabatan' => 'Operator',
            'tmk' => '2026-10-15',
            'kontrak_berakhir' => null,
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    DB::table('karyawans')->insert([
        [
            'nama' => 'Non-Staff Cocok',
            'npk' => 'N-100',
            'departement' => 'Produksi',
            'jabatan' => 'Supervisor',
            'golonganjabatan' => 'A',
            'bagian' => 'Assembly',
            'tglmasuk' => '2026-10-16',
            'kontrak_berakhir' => $contractEndDate->toDateString(),
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama' => 'Non-Staff Tidak Cocok',
            'npk' => 'N-101',
            'departement' => 'QA',
            'jabatan' => 'Supervisor',
            'golonganjabatan' => 'A',
            'bagian' => 'Assembly',
            'tglmasuk' => '2026-10-16',
            'kontrak_berakhir' => null,
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $staffResponse = $this->get(route('staff.export', [
        'search' => 'Staff Cocok',
        'departement' => 'Produksi',
        'status' => 'AKTIF',
    ]));
    $staffResponse->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    $tempPath = tempnam(sys_get_temp_dir(), 'staff-export-');
    try {
        file_put_contents($tempPath, $staffResponse->streamedContent());
        $sheet = IOFactory::load($tempPath)->getActiveSheet();
        expect($sheet->getCell('A1')->getValue())->toBe('ID')
            ->and($sheet->getCell('F1')->getValue())->toBe('MULAI KONTRAK')
            ->and($sheet->getCell('G1')->getValue())->toBe('KONTRAK BERAKHIR')
            ->and($sheet->getCell('H1')->getValue())->toBe('SISA KONTRAK')
            ->and($sheet->getCell('I1')->getValue())->toBe('STATUS')
            ->and($sheet->getCell('B2')->getValue())->toBe('Staff Cocok')
            ->and($sheet->getCell('C2')->getValue())->toBe('S-100')
            ->and($sheet->getCell('F2')->getValue())->toBe('15-10-2026')
            ->and($sheet->getCell('G2')->getValue())->toBe($contractEndDate->format('d-m-Y'))
            ->and($sheet->getCell('H2')->getValue())->toBe('3 hari')
            ->and($sheet->getCell('I2')->getValue())->toBe('AKTIF')
            ->and($sheet->getCell('B3')->getValue())->toBeNull();
    } finally {
        @unlink($tempPath);
    }

    $nonStaffResponse = $this->get(route('karyawan.export', [
        'search' => 'Non-Staff Cocok',
        'departement' => 'Produksi',
        'status' => 'AKTIF',
    ]));
    $nonStaffResponse->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    $tempPath = tempnam(sys_get_temp_dir(), 'nonstaff-export-');
    try {
        file_put_contents($tempPath, $nonStaffResponse->streamedContent());
        $sheet = IOFactory::load($tempPath)->getActiveSheet();
        expect($sheet->getCell('A1')->getValue())->toBe('ID')
            ->and($sheet->getCell('H1')->getValue())->toBe('MULAI KONTRAK')
            ->and($sheet->getCell('I1')->getValue())->toBe('KONTRAK BERAKHIR')
            ->and($sheet->getCell('J1')->getValue())->toBe('SISA KONTRAK')
            ->and($sheet->getCell('K1')->getValue())->toBe('STATUS')
            ->and($sheet->getCell('B2')->getValue())->toBe('Non-Staff Cocok')
            ->and($sheet->getCell('C2')->getValue())->toBe('N-100')
            ->and($sheet->getCell('H2')->getValue())->toBe('16-10-2026')
            ->and($sheet->getCell('I2')->getValue())->toBe($contractEndDate->format('d-m-Y'))
            ->and($sheet->getCell('J2')->getValue())->toBe('3 hari')
            ->and($sheet->getCell('K2')->getValue())->toBe('AKTIF')
            ->and($sheet->getCell('B3')->getValue())->toBeNull();
    } finally {
        @unlink($tempPath);
    }
});

test('onboarding employee table shows row numbers, NPK, and name search', function () {
    DB::table('departemens')->insert([
        [
            'nama_departemen' => 'Produksi',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama_departemen' => 'Logistik',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Rina',
        'npk' => '2001',
        'departement' => 'Produksi',
        'status' => 'ONBOARDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Budi',
        'npk' => '2002',
        'departement' => 'Tidak Terdaftar',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('id="onboardingStaffSearch"', false)
        ->assertSee('id="onboardingStaffDepartment"', false)
        ->assertSee('<option value="Produksi">Produksi</option>', false)
        ->assertSee('<option value="Logistik">Logistik</option>', false)
        ->assertDontSee('<option value="Tidak Terdaftar">Tidak Terdaftar</option>', false)
        ->assertSee('Cari karyawan berdasarkan nama atau NPK')
        ->assertSee('<th scope="col">No.</th>', false)
        ->assertSee('<th scope="col" class="ps-3">Karyawan</th>', false)
        ->assertSee('<th scope="col">NPK</th>', false)
        ->assertSee('data-staff-name="Rina"', false)
        ->assertDontSee('data-staff-name="Budi"', false)
        ->assertSee('data-staff-npk="2001"', false)
        ->assertSee('data-staff-department="Produksi"', false);
});

test('onboarding staff progress modal receives assigned task details', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Rina',
        'npk' => '2001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'status' => 'ONBOARDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $taskId = DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => 'Orientasi area kerja',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('onboarding_task_karyawan')->insert([
        'onboarding_task_id' => $taskId,
        'karyawanstaff_id' => $staffId,
        'status' => 'selesai',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('id="onboardingProgressModal"', false)
        ->assertSee('data-bs-target="#onboardingProgressModal"', false)
        ->assertSee('aria-label="Lihat progres onboarding Rina"', false)
        ->assertSee('data-completed="1"', false)
        ->assertSee('data-total="1"', false)
        ->assertSee('data-progress="100"', false)
        ->assertSee('data-approval-ready="1"', false)
        ->assertSee('id="onboardingApprovalButton"', false)
        ->assertSee('Orientasi area kerja');
});

test('HRD can manage master tasks from the onboarding tabs', function () {
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Ayu',
        'npk' => '1001',
        'departement' => 'HRD',
        'jabatan' => 'Staff HR',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Budi',
        'npk' => '1002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('Onboarding Karyawan')
        ->assertSeeInOrder(['id="onboardingStaffTab"', 'id="onboardingTasksTab"'])
        ->assertSee('class="tab-pane fade show active" id="onboardingStaffPanel"', false)
        ->assertSee('Departemen')
        ->assertSee('Jabatan')
        ->assertSee('HRD')
        ->assertSee('Staff HR')
        ->assertSee('Produksi')
        ->assertSee('Operator')
        ->assertDontSee('Status Task Karyawan');

    $this->post(route('onboarding.tasks.store'), ['nama_task' => 'Orientasi perusahaan'])
        ->assertRedirect(route('onboarding.index'));

    $taskId = DB::table('onboarding_tasks')->value('id');

    $this->put(route('onboarding.tasks.update', $taskId), [
        'nama_task' => 'Orientasi karyawan',
    ])->assertRedirect(route('onboarding.index'));

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('Orientasi karyawan')
        ->assertDontSee('onboarding.tasks.show')
        ->assertDontSee('bx-show', false);

    $this->get('/onboarding/tasks/'.$taskId)->assertStatus(405);

    expect(DB::table('onboarding_task_karyawan')->count())->toBe(0);
});

test('onboarding task seeder creates the requested tasks idempotently', function () {
    $seeder = app(Database\Seeders\OnboardingTaskSeeder::class);
    $seeder->run();
    $seeder->run();

    expect(DB::table('onboarding_tasks')->count())->toBe(3)
        ->and(DB::table('onboarding_tasks')->where('is_active', true)->count())->toBe(3);

    $this->assertDatabaseHas('onboarding_tasks', ['nama_task' => 'Induksi']);
    $this->assertDatabaseHas('onboarding_tasks', ['nama_task' => 'Pelengkapan Data']);
    $this->assertDatabaseHas('onboarding_tasks', ['nama_task' => 'Serah Terima Fasilitas']);
});

test('inactive master tasks cannot be assigned', function () {
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Citra',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $staffId = DB::table('karyawanstaffs')->value('id');
    $taskId = DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => 'Siapkan akses kerja',
        'is_active' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->from(route('staff.show', $staffId))
        ->post(route('onboarding.staff.assign', $staffId), [
            'onboarding_task_id' => $taskId,
        ])
        ->assertSessionHasErrors('onboarding_task_id');

    expect(DB::table('onboarding_task_karyawan')->count())->toBe(0);
});

test('HRD can add an active onboarding task from an employee profile', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Dewi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $taskId = DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => 'Pengenalan area kerja',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Tambah Task')
        ->assertSee('Pengenalan area kerja');

    $this->post(route('onboarding.staff.assign', $staffId), [
        'onboarding_task_id' => $taskId,
    ])->assertRedirect(route('staff.show', $staffId));

    expect(DB::table('onboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->where('onboarding_task_id', $taskId)
        ->value('status'))->toBe('belum selesai');

    $this->get(route('staff.show', $staffId))
        ->assertDontSee('Pilih task onboarding');

    $this->from(route('staff.show', $staffId))
        ->post(route('onboarding.staff.assign', $staffId), [
            'onboarding_task_id' => $taskId,
        ])
        ->assertSessionHasErrors('onboarding_task_id');

    expect(DB::table('onboarding_task_karyawan')->count())->toBe(1);
});

test('HRD can assign master assets to a staff profile', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Dewi',
        'npk' => '1001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $assetId = DB::table('assets')->insertGetId([
        'name' => 'Laptop Dell',
        'code' => 'LTP-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.index'))
        ->assertOk()
        ->assertSee(route('staff.edit', $staffId))
        ->assertDontSee('editEmployeeModal')
        ->assertDontSee('js-edit-employee');

    $this->get(route('staff.edit', $staffId))
        ->assertOk()
        ->assertSee('Laptop Dell')
        ->assertSee('LTP-001');

    $this->put(route('staff.update', $staffId), [
        'nama' => 'Dewi',
        'npk' => '1001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
        'status' => 'AKTIF',
        'profile' => [
            'facilities' => [[
                'asset_id' => $assetId,
                'tanggal' => '2026-10-17',
                'kondisi' => 'Baik',
                'catatan' => 'Diterima karyawan',
            ]],
        ],
    ])->assertRedirect(route('staff.show', $staffId));

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Laptop Dell')
        ->assertSee('LTP-001')
        ->assertSee('Diterima karyawan');

    expect(DB::table('facilities')->where('karyawanstaff_id', $staffId)->value('asset_id'))
        ->toBe($assetId);
});

test('HRD can link an asset directly from the employee detail page', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Rudi',
        'npk' => '1002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $assetId = DB::table('assets')->insertGetId([
        'name' => 'Laptop Lenovo',
        'code' => 'LTP-002',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Tambah Fasilitas')
        ->assertSee('Edit');

    $this->post(route('staff.facilities.store', $staffId), [
        'asset_id' => $assetId,
        'tanggal_pemberian' => '2026-10-17',
        'kondisi' => 'Baik',
        'keterangan' => 'Diserahkan langsung',
    ])->assertRedirect(route('staff.show', $staffId))
        ->assertSessionHas('success', 'Asset berhasil ditautkan ke karyawan.');

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Laptop Lenovo')
        ->assertSee('LTP-002')
        ->assertSee('Diserahkan langsung');

    expect(DB::table('facilities')->where('karyawanstaff_id', $staffId)->value('asset_id'))
        ->toBe($assetId);
});

test('new staff start in onboarding and cannot be activated without onboarding approval', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('staff.store'), [
        'nama' => 'Rina',
        'npk' => '2001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
    ])->assertRedirect();

    $staffId = DB::table('karyawanstaffs')->where('npk', '2001')->value('id');
    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('ONBOARDING');

    $this->get(route('staff.index', ['status' => 'ONBOARDING']))
        ->assertOk()
        ->assertSee('Rina')
        ->assertSee('Onboarding');

    $employeeData = [
        'nama' => 'Rina',
        'npk' => '2001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
    ];

    $this->from(route('staff.edit', $staffId))
        ->put(route('staff.update', $staffId), $employeeData + ['status' => 'AKTIF'])
        ->assertSessionHasErrors('status');
    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('ONBOARDING');

    $this->put(route('staff.update', $staffId), $employeeData + ['status' => 'TIDAK AKTIF'])
        ->assertRedirect(route('staff.show', $staffId));
    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('TIDAK AKTIF');
});

test('HRD can approve onboarding and activate an employee after every task is complete', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Lous',
        'status' => 'ONBOARDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $taskIds = collect(['Induksi', 'Pelengkapan Data'])->map(fn ($name) => DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => $name,
        'created_at' => now(),
        'updated_at' => now(),
    ]));

    foreach ($taskIds as $taskId) {
        DB::table('onboarding_task_karyawan')->insert([
            'onboarding_task_id' => $taskId,
            'karyawanstaff_id' => $staffId,
            'status' => 'selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Simpan Perubahan')
        ->assertSee('Simpan checklist di sini. Persetujuan akhir dilakukan HR dari halaman Onboarding.')
        ->assertDontSee('Approve & Jadikan Aktif');

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('data-approval-ready="1"', false)
        ->assertSee(route('onboarding.staff.approve', $staffId), false);

    $this->patch(route('onboarding.staff.approve', $staffId))
        ->assertRedirect(route('onboarding.index'))
        ->assertSessionHas('success', 'Onboarding disetujui. Status karyawan sekarang Aktif.');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('AKTIF');
});

test('HRD cannot approve onboarding until all tasks are complete', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Lous',
        'status' => 'ONBOARDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $taskId = DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => 'Induksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('onboarding_task_karyawan')->insert([
        'onboarding_task_id' => $taskId,
        'karyawanstaff_id' => $staffId,
        'status' => 'belum selesai',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertDontSee('Approve & Jadikan Aktif');

    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('data-approval-ready="0"', false);

    $this->from(route('staff.show', $staffId))
        ->patch(route('onboarding.staff.approve', $staffId))
        ->assertSessionHasErrors('approval');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('ONBOARDING');
});

test('HRD cannot approve onboarding when the employee has no assigned tasks', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Lous',
        'status' => 'ONBOARDING',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->from(route('staff.show', $staffId))
        ->patch(route('onboarding.staff.approve', $staffId))
        ->assertSessionHasErrors('approval');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('ONBOARDING');
});

test('active employees can be marked inactive from their edit forms', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Staff Resign',
        'npk' => 'STAFF-RESIGN',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2020-01-01',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $employeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Non-Staff Resign',
        'npk' => 'NONSTAFF-RESIGN',
        'departement' => 'Produksi',
        'jabatan' => 'Supervisor',
        'golonganjabatan' => 'A',
        'bagian' => 'Produksi',
        'tglmasuk' => '2020-01-01',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.edit', $staffId))
        ->assertOk()
        ->assertSee('value="TIDAK AKTIF"', false);
    $this->put(route('staff.update', $staffId), [
        'nama' => 'Staff Resign',
        'npk' => 'STAFF-RESIGN',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2020-01-01',
        'status' => 'TIDAK AKTIF',
    ])->assertRedirect(route('staff.show', $staffId));

    $this->get(route('karyawan.edit', $employeeId))
        ->assertOk()
        ->assertSee('value="TIDAK AKTIF"', false);
    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Non-Staff Resign',
        'npk' => 'NONSTAFF-RESIGN',
        'departement' => 'Produksi',
        'jabatan' => 'Supervisor',
        'golonganjabatan' => 'A',
        'bagian' => 'Produksi',
        'tglmasuk' => '2020-01-01',
        'status' => 'TIDAK AKTIF',
    ])->assertRedirect(route('karyawan.show', $employeeId));

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))
        ->toBe('TIDAK AKTIF')
        ->and(DB::table('karyawans')->where('id', $employeeId)->value('status'))
        ->toBe('TIDAK AKTIF');
});

test('new staff cannot reuse an NPK already assigned to staff or non-staff', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Staff Lama',
        'npk' => 'STAFF-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawans')->insert([
        'nama' => 'Non-Staff Lama',
        'npk' => 'NONSTAFF-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach (['STAFF-001', 'NONSTAFF-001'] as $npk) {
        $this->from(route('staff.index'))
            ->post(route('staff.store'), [
                'nama' => 'Staff Baru',
                'npk' => $npk,
                'departement' => 'Produksi',
                'jabatan' => 'Operator',
                'tmk' => '2026-10-15',
            ])
            ->assertSessionHasErrors('npk');
    }

    expect(DB::table('karyawanstaffs')->count())->toBe(1);
});

test('new non-staff cannot reuse an NPK already assigned to non-staff or staff', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawans')->insert([
        'nama' => 'Non-Staff Lama',
        'npk' => 'NONSTAFF-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Staff Lama',
        'npk' => 'STAFF-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach (['NONSTAFF-001', 'STAFF-001'] as $npk) {
        $this->from(route('karyawan.index'))
            ->post(route('karyawan.store'), [
                'nama' => 'Non-Staff Baru',
                'npk' => $npk,
                'departement' => 'Produksi',
                'jabatan' => 'Operator',
                'golonganjabatan' => 'A',
                'bagian' => 'Produksi',
                'tglmasuk' => '2026-10-15',
            ])
            ->assertSessionHasErrors('npk');
    }

    expect(DB::table('karyawans')->count())->toBe(1);
});

test('new staff are automatically assigned all active onboarding tasks', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $activeTaskIds = collect(['Lengkapi data', 'Induksi'])->map(fn ($name) => DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => $name,
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]));
    DB::table('onboarding_tasks')->insert([
        'nama_task' => 'Task nonaktif',
        'is_active' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('staff.store'), [
        'nama' => 'Nina',
        'npk' => '3001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-10-15',
    ])->assertRedirect();

    $staffId = DB::table('karyawanstaffs')->where('npk', '3001')->value('id');
    $assignments = DB::table('onboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->orderBy('onboarding_task_id')
        ->get();

    expect($assignments)->toHaveCount(2)
        ->and($assignments->pluck('onboarding_task_id')->all())->toBe($activeTaskIds->sort()->values()->all())
        ->and($assignments->pluck('status')->unique()->all())->toBe(['belum selesai']);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Lengkapi data')
        ->assertSee('Induksi')
        ->assertDontSee('Task nonaktif');
});
