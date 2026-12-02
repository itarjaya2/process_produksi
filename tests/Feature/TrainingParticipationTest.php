<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Schema::dropIfExists('training_participants');
    Schema::dropIfExists('trainings');
    Schema::dropIfExists('offboarding_task_karyawan');
    Schema::dropIfExists('offboarding_records');
    Schema::dropIfExists('offboarding_tasks');
    Schema::dropIfExists('onboarding_task_karyawan');
    Schema::dropIfExists('onboarding_tasks');
    Schema::dropIfExists('facilities');
    Schema::dropIfExists('personal');
    Schema::dropIfExists('assets');
    Schema::dropIfExists('departemens');
    Schema::dropIfExists('karyawans');
    Schema::dropIfExists('karyawanstaffs');

    Schema::create('karyawanstaffs', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->date('tmk')->nullable();
        $table->string('status')->default('AKTIF');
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
        $table->string('status')->default('AKTIF');
        $table->timestamps();
    });

    Schema::create('departemens', function ($table) {
        $table->id();
        $table->string('nama_departemen')->unique();
        $table->timestamps();
    });

    Schema::create('personal', function ($table) {
        $table->id();
        $table->unsignedBigInteger('karyawanstaff_id')->nullable();
        $table->unsignedBigInteger('karyawan_id')->nullable();
        $table->timestamps();
    });

    Schema::create('facilities', function ($table) {
        $table->id();
        $table->unsignedBigInteger('karyawanstaff_id')->nullable();
        $table->unsignedBigInteger('karyawan_id')->nullable();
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

    $trainingsMigration = require base_path('database/migrations/2026_10_09_083200_create_trainings_table.php');
    $trainingsMigration->up();
    $participantsMigration = require base_path('database/migrations/2026_10_17_000000_create_training_participants_table.php');
    $participantsMigration->up();
    $onboardingMigration = require base_path('database/migrations/2026_10_14_000000_create_onboarding_tables.php');
    $onboardingMigration->up();
    $offboardingMigration = require base_path('database/migrations/2026_10_23_000000_create_offboarding_tables.php');
    $offboardingMigration->up();
    $nonStaffMigration = require base_path('database/migrations/2026_12_01_000000_add_nonstaff_employee_workflows.php');
    $nonStaffMigration->up();
    $staffContractEndMigration = require base_path('database/migrations/2026_11_30_151000_add_kontrak_berakhir_to_karyawanstaffs_table.php');
    $staffContractEndMigration->up();
    $contractDocumentMigration = require base_path('database/migrations/2026_12_02_012000_add_contract_documents_to_employees.php');
    $contractDocumentMigration->up();
});

test('HRD can create a training with participants and see the participant list', function () {
    $firstStaffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'npk' => '1001',
        'departement' => 'HRD',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $secondStaffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Budi',
        'npk' => '1002',
        'departement' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSeeInOrder(['List Karyawan', 'Departemen', 'Asset', 'Training'])
        ->assertSee('href="'.route('training.index').'"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSee('class="nav-link active"', false)
        ->assertSee('Daftar hanya menampilkan karyawan berstatus aktif')
        ->assertSee('Ayu')
        ->assertSee('Budi');

    $response = $this->post(route('training.store'), [
        '_form' => 'create',
        'nama_pelatihan' => 'Pelatihan K3',
        'tema' => 'Keselamatan Kerja',
        'tanggal_aktual' => '2026-10-17',
        'lokasi' => 'Ruang Training',
        'karyawanstaff_ids' => [$firstStaffId, $secondStaffId],
    ]);

    $trainingId = DB::table('trainings')->value('id');
    $response->assertRedirect(route('training.show', $trainingId));
    $this->assertDatabaseCount('training_participants', 2);
    $this->assertDatabaseHas('training_participants', [
        'training_id' => $trainingId,
        'karyawanstaff_id' => $firstStaffId,
    ]);

    $this->get(route('training.show', $trainingId))
        ->assertOk()
        ->assertSee('Ayu')
        ->assertSee('Budi')
        ->assertSee('Jumlah Peserta')
        ->assertSee('Rata-rata Nilai')
        ->assertDontSee('Status Isian')
        ->assertDontSee('Isian lengkap');

    DB::table('training_participants')
        ->where('training_id', $trainingId)
        ->where('karyawanstaff_id', $firstStaffId)
        ->update(['nilai_pre_test' => 80, 'nilai_post_test' => 90]);
    DB::table('training_participants')
        ->where('training_id', $trainingId)
        ->where('karyawanstaff_id', $secondStaffId)
        ->update(['nilai_pre_test' => 60]);

    $this->get(route('training.show', $trainingId))
        ->assertOk()
        ->assertSee('70')
        ->assertSee('90')
        ->assertSee('Nilai kosong tidak dihitung.');

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSee('Total Peserta')
        ->assertSee('aria-label="2 peserta"', false)
        ->assertSee('href="'.route('training.show', $trainingId).'"', false)
        ->assertSee('title="Detail training"', false)
        ->assertSee('visibility</span>', false)
        ->assertSee('training-action-btn js-edit-training', false)
        ->assertSee('training-action-btn js-delete-training', false);
});

test('training participant choices only include active employees and keep inactive history on edit', function () {
    $activeStaffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Aktif Staff',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $inactiveStaffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Arsip Staff',
        'status' => 'TIDAK AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $activeEmployeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Aktif Non Staff',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $inactiveEmployeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Arsip Non Staff',
        'status' => 'TIDAK AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSee('Aktif Staff')
        ->assertSee('Aktif Non Staff')
        ->assertDontSee('Arsip Staff')
        ->assertDontSee('Arsip Non Staff');

    $this->from(route('training.index'))
        ->post(route('training.store'), [
            '_form' => 'create',
            'nama_pelatihan' => 'Pelatihan Peserta Aktif',
            'tanggal_aktual' => '2026-10-17',
            'karyawanstaff_ids' => [$inactiveStaffId],
            'karyawan_ids' => [$inactiveEmployeeId],
        ])
        ->assertSessionHasErrors(['karyawanstaff_ids.0', 'karyawan_ids.0']);

    $this->post(route('training.store'), [
        '_form' => 'create',
        'nama_pelatihan' => 'Pelatihan Peserta Aktif',
        'tanggal_aktual' => '2026-10-17',
        'karyawanstaff_ids' => [$activeStaffId],
        'karyawan_ids' => [$activeEmployeeId],
    ])->assertRedirect();

    $trainingId = DB::table('trainings')->where('nama_pelatihan', 'Pelatihan Peserta Aktif')->value('id');
    DB::table('training_participants')->insert([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $inactiveStaffId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('training_participants')->insert([
        'training_id' => $trainingId,
        'karyawan_id' => $inactiveEmployeeId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->put(route('training.update', $trainingId), [
        '_form' => 'edit',
        'nama_pelatihan' => 'Pelatihan Peserta Aktif',
        'tanggal_aktual' => '2026-10-17',
        'karyawanstaff_ids' => [$activeStaffId],
        'karyawan_ids' => [$activeEmployeeId],
    ])->assertRedirect(route('training.index'));

    $this->assertDatabaseHas('training_participants', [
        'training_id' => $trainingId,
        'karyawanstaff_id' => $inactiveStaffId,
    ]);
    $this->assertDatabaseHas('training_participants', [
        'training_id' => $trainingId,
        'karyawan_id' => $inactiveEmployeeId,
    ]);
});

test('HRD can add a non-staff employee to training and update results from their profile', function () {
    $employeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Dina Non Staff',
        'npk' => '2001',
        'departement' => 'Produksi',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('training.store'), [
        '_form' => 'create',
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'karyawan_ids' => [$employeeId],
    ])->assertRedirect();

    $trainingId = DB::table('trainings')->value('id');
    $participantId = DB::table('training_participants')
        ->where('training_id', $trainingId)
        ->value('id');

    $this->assertDatabaseHas('training_participants', [
        'id' => $participantId,
        'karyawan_id' => $employeeId,
        'karyawanstaff_id' => null,
    ]);

    $this->get(route('training.show', $trainingId))
        ->assertOk()
        ->assertSee('Dina Non Staff')
        ->assertSee('Non Staff')
        ->assertSee(route('karyawan.show', $employeeId), false);

    $this->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee('profile-hero', false)
        ->assertSee('aria-label="Bagian profil karyawan"', false)
        ->assertSee('Data Pribadi')
        ->assertSee('Pekerjaan')
        ->assertSee('Pelatihan')
        ->assertSee('Pelatihan K3')
        ->assertSee('Isi Hasil Pelatihan')
        ->assertSee('id="trainingResultParticipant"', false)
        ->assertSee('training_participant_id', false);

    $this->put(route('karyawan.training-participants.update', [$employeeId, $participantId]), [
        'nilai_pre_test' => 60,
        'nilai_post_test' => 90,
        'hasil_training' => 'Memahami materi.',
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $this->assertDatabaseHas('training_participants', [
        'id' => $participantId,
        'nilai_pre_test' => 60,
        'nilai_post_test' => 90,
        'hasil_training' => 'Memahami materi.',
    ]);

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSee('Dina Non Staff')
        ->assertSee('data-employee-participants="'.$employeeId.'"', false);
});

test('new non-staff employees complete onboarding and offboarding through the shared workflow pages', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $onboardingTaskId = DB::table('onboarding_tasks')->insertGetId([
        'nama_task' => 'Pengenalan area kerja',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('karyawan.store'), [
        'nama' => 'Rudi Non Staff',
        'npk' => '3001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2010-01-01',
        'kontrak_berakhir' => '2020-01-01',
    ])->assertRedirect();

    $employeeId = DB::table('karyawans')->where('npk', '3001')->value('id');
    $assignmentId = DB::table('onboarding_task_karyawan')
        ->where('karyawan_id', $employeeId)
        ->where('onboarding_task_id', $onboardingTaskId)
        ->value('id');

    $this->assertDatabaseHas('karyawans', ['id' => $employeeId, 'status' => 'ONBOARDING']);
    $this->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee('employeeOnboardingTab', false)
        ->assertSee('aria-label="Progress onboarding"', false)
        ->assertSee('Pengenalan area kerja')
        ->assertSee('Lihat Fasilitas')
        ->assertSee('Kelola onboarding')
        ->assertSee('Persetujuan akhir onboarding dilakukan HR')
        ->assertDontSee('Setujui Onboarding');
    $this->get(route('karyawan.index'))
        ->assertOk()
        ->assertSee('Rudi Non Staff')
        ->assertSee('Onboarding')
        ->assertSee('GOLONGAN')
        ->assertSee('PROGRESS TASK')
        ->assertSee('0/1 task', false)
        ->assertSee(route('karyawan.show', $employeeId), false);
    $this->get(route('onboarding.index'))
        ->assertOk()
        ->assertSee('Rudi Non Staff')
        ->assertSee(route('karyawan.show', $employeeId), false);

    $this->patch(route('onboarding.karyawan.statuses', $employeeId), [
        'statuses' => [$assignmentId => 'selesai'],
    ])->assertRedirect(route('karyawan.show', $employeeId));
    $this->patch(route('onboarding.karyawan.approve', $employeeId))
        ->assertRedirect(route('onboarding.index'));
    $this->assertDatabaseHas('karyawans', ['id' => $employeeId, 'status' => 'AKTIF']);

    DB::table('karyawans')->where('id', $employeeId)->update(['kontrak_berakhir' => now()->toDateString()]);
    $this->post(route('offboarding.karyawan.start', $employeeId), [
        'tanggal_pengajuan' => now()->toDateString(),
        'catatan' => 'Akhir kontrak.',
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $this->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee('employeeOffboardingTab', false)
        ->assertSee('employeeOffboardingPanel', false)
        ->assertSee('Tanggal Pengajuan')
        ->assertSee('Catatan HR')
        ->assertSee('Kelola offboarding')
        ->assertSee('Persetujuan akhir dilakukan HR dari halaman Offboarding.');
    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('Rudi Non Staff')
        ->assertSee(route('karyawan.show', $employeeId), false);

    $offboardingAssignmentIds = DB::table('offboarding_task_karyawan')
        ->where('karyawan_id', $employeeId)
        ->pluck('id')
        ->all();
    $this->patch(route('offboarding.karyawan.statuses', $employeeId), [
        'statuses' => array_fill_keys($offboardingAssignmentIds, 'selesai'),
    ])->assertRedirect(route('karyawan.show', $employeeId));
    $this->patch(route('offboarding.karyawan.approve', $employeeId))
        ->assertRedirect(route('offboarding.index'));
    $this->assertDatabaseHas('karyawans', ['id' => $employeeId, 'status' => 'TIDAK AKTIF']);
    $this->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee('employeeOffboardingTab', false)
        ->assertSee('employeeOffboardingPanel', false)
        ->assertSee('Riwayat checklist dan data pengunduran diri karyawan ini.')
        ->assertSee('Tanggal Pengajuan')
        ->assertSee('Catatan HR')
        ->assertSee('Akhir kontrak.')
        ->assertDontSee('Kelola offboarding');
});

test('new staff and non-staff can upload contract documents from the create form', function () {
    Storage::fake('local');
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $staffId = null;
    $this->get(route('staff.index'))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="dokumen_kontrak"', false);
    $this->post(route('staff.store'), [
        'nama' => 'Staff Baru',
        'npk' => 'STAFF-DOC-01',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2026-01-01',
        'dokumen_kontrak' => UploadedFile::fake()->createWithContent(
            'kontrak-staff-baru.pdf',
            "%PDF-1.4\nstaff contract"
        ),
    ])->assertRedirect();
    $staffId = DB::table('karyawanstaffs')->where('npk', 'STAFF-DOC-01')->value('id');
    $staffDocumentPath = DB::table('karyawanstaffs')->where('id', $staffId)->value('dokumen_kontrak');
    expect($staffDocumentPath)->toStartWith("employee-contracts/staff/{$staffId}/");
    Storage::disk('local')->assertExists($staffDocumentPath);

    $this->get(route('karyawan.index'))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="dokumen_kontrak"', false);
    $this->post(route('karyawan.store'), [
        'nama' => 'Non-Staff Baru',
        'npk' => 'NONSTAFF-DOC-01',
        'departement' => 'Produksi',
        'jabatan' => 'Supervisor',
        'golonganjabatan' => 'A',
        'bagian' => 'Assembly',
        'tglmasuk' => '2026-01-01',
        'dokumen_kontrak' => UploadedFile::fake()->createWithContent(
            'kontrak-nonstaff-baru.pdf',
            "%PDF-1.4\nnon-staff contract"
        ),
    ])->assertRedirect();
    $employeeId = DB::table('karyawans')->where('npk', 'NONSTAFF-DOC-01')->value('id');
    $employeeDocumentPath = DB::table('karyawans')->where('id', $employeeId)->value('dokumen_kontrak');
    expect($employeeDocumentPath)->toStartWith("employee-contracts/karyawan/{$employeeId}/");
    Storage::disk('local')->assertExists($employeeDocumentPath);
});

test('non-staff profile editing preserves omitted assets and saves facility rows when provided', function () {
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $employeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Ari Non Staff',
        'npk' => '4001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $assetId = DB::table('assets')->insertGetId([
        'name' => 'Laptop',
        'code' => 'L-001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('karyawan.facilities.store', $employeeId), [
        'asset_id' => $assetId,
        'tanggal_pemberian' => '2026-01-01',
        'kondisi' => 'Baik',
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $facilityId = DB::table('facilities')->where('karyawan_id', $employeeId)->value('id');
    $this->get(route('karyawan.edit', $employeeId))
        ->assertOk()
        ->assertSee('Data utama karyawan')
        ->assertSee('Data personal')
        ->assertSee('Golongan')
        ->assertSee('Fasilitas')
        ->assertSee('profile[facilities][0][asset_id]', false)
        ->assertSee('Laptop');

    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Ari Non Staff',
        'npk' => '4001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'status' => 'AKTIF',
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $this->assertDatabaseHas('facilities', [
        'id' => $facilityId,
        'karyawan_id' => $employeeId,
        'asset_id' => $assetId,
    ]);

    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Ari Non Staff',
        'npk' => '4001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'status' => 'AKTIF',
        'profile' => [
            'facilities' => [[
                'id' => $facilityId,
                'asset_id' => $assetId,
                'tanggal' => '2026-01-02',
                'kondisi' => 'Perlu diperiksa',
                'tanggal_pengembalian' => null,
                'catatan' => 'Diperbarui melalui edit profil.',
            ]],
        ],
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $this->assertDatabaseHas('facilities', [
        'id' => $facilityId,
        'asset_id' => $assetId,
        'tanggal_pemberian' => '2026-01-02',
        'kondisi' => 'Perlu diperiksa',
        'keterangan' => 'Diperbarui melalui edit profil.',
    ]);
});

test('authenticated users can view contract documents for both employee types', function () {
    Storage::fake('local');
    DB::table('departemens')->insert([
        'nama_departemen' => 'Produksi',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Sari Staff',
        'npk' => '5001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $employeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Dina Non Staff',
        'npk' => '5002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.edit', $staffId))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="dokumen_kontrak"', false);
    $this->get(route('karyawan.edit', $employeeId))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('name="dokumen_kontrak"', false);

    $staffDocument = UploadedFile::fake()->createWithContent('kontrak-staff.pdf', "%PDF-1.4\nstaff contract");
    $this->put(route('staff.update', $staffId), [
        'nama' => 'Sari Staff',
        'npk' => '5001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'dokumen_kontrak' => $staffDocument,
    ])->assertRedirect(route('staff.show', $staffId));

    $employeeDocument = UploadedFile::fake()->createWithContent('kontrak-nonstaff.pdf', "%PDF-1.4\nnonstaff contract");
    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Dina Non Staff',
        'npk' => '5002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'dokumen_kontrak' => $employeeDocument,
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $staffPath = DB::table('karyawanstaffs')->where('id', $staffId)->value('dokumen_kontrak');
    $employeePath = DB::table('karyawans')->where('id', $employeeId)->value('dokumen_kontrak');
    Storage::disk('local')->assertExists($staffPath);
    Storage::disk('local')->assertExists($employeePath);

    $hrUser = \App\Models\User::factory()->create([
        'roles' => 'dept',
        'departement' => 'HRGA',
    ]);
    $this->actingAs($hrUser)->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Dokumen Kontrak')
        ->assertSee(route('staff.contract-document', $staffId), false);
    $this->actingAs($hrUser)->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee('Dokumen Kontrak')
        ->assertSee(route('karyawan.contract-document', $employeeId), false);

    $productionUser = \App\Models\User::factory()->create([
        'roles' => 'dept',
        'departement' => 'Produksi',
    ]);
    $this->actingAs($productionUser)->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee(route('staff.contract-document', $staffId), false);
    $this->get(route('karyawan.show', $employeeId))
        ->assertOk()
        ->assertSee(route('karyawan.contract-document', $employeeId), false);
    $this->get(route('staff.contract-document', $staffId))
        ->assertOk();
    $this->get(route('karyawan.contract-document', $employeeId))
        ->assertOk();

    $this->actingAs($hrUser)->get(route('staff.contract-document', $staffId))
        ->assertOk();
    $this->get(route('karyawan.contract-document', $employeeId))
        ->assertOk();

    $this->put(route('staff.update', $staffId), [
        'nama' => 'Sari Staff',
        'npk' => '5001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'tmk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
    ])->assertRedirect(route('staff.show', $staffId));
    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('dokumen_kontrak'))->toBe($staffPath);

    $this->actingAs(\App\Models\User::factory()->create(['roles' => 'manager']))
        ->get(route('karyawan.contract-document', $employeeId))
        ->assertOk();
    $this->get(route('staff.contract-document', $staffId))
        ->assertOk();

    $invalidDocument = UploadedFile::fake()->createWithContent('kontrak.txt', 'not a contract document');
    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Dina Non Staff',
        'npk' => '5002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'dokumen_kontrak' => $invalidDocument,
    ])->assertSessionHasErrors('dokumen_kontrak');
    expect(DB::table('karyawans')->where('id', $employeeId)->value('dokumen_kontrak'))->toBe($employeePath);
    Storage::disk('local')->assertExists($employeePath);

    $previousEmployeePath = $employeePath;
    $replacementDocument = UploadedFile::fake()->createWithContent(
        'kontrak-nonstaff-baru.pdf',
        "%PDF-1.4\nreplacement contract"
    );
    $this->put(route('karyawan.update', $employeeId), [
        'nama' => 'Dina Non Staff',
        'npk' => '5002',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'golonganjabatan' => 'A',
        'bagian' => 'Perakitan',
        'tglmasuk' => '2020-01-01',
        'kontrak_berakhir' => '2026-12-31',
        'status' => 'AKTIF',
        'dokumen_kontrak' => $replacementDocument,
    ])->assertRedirect(route('karyawan.show', $employeeId));

    $replacementPath = DB::table('karyawans')->where('id', $employeeId)->value('dokumen_kontrak');
    expect($replacementPath)->not->toBe($previousEmployeePath);
    Storage::disk('local')->assertMissing($previousEmployeePath);
    Storage::disk('local')->assertExists($replacementPath);
    Storage::disk('local')->assertExists($staffPath);
});

test('non-staff workflow schema can be rolled back when no non-staff workflow records exist', function () {
    $migration = require base_path('database/migrations/2026_12_01_000000_add_nonstaff_employee_workflows.php');

    $migration->down();
    expect(Schema::hasColumn('training_participants', 'karyawan_id'))->toBeFalse()
        ->and(Schema::hasColumn('onboarding_task_karyawan', 'karyawan_id'))->toBeFalse()
        ->and(Schema::hasColumn('offboarding_task_karyawan', 'karyawan_id'))->toBeFalse()
        ->and(Schema::hasColumn('offboarding_records', 'karyawan_id'))->toBeFalse()
        ->and(Schema::hasColumn('karyawans', 'kontrak_berakhir'))->toBeFalse();

    $migration->up();
    expect(Schema::hasColumn('training_participants', 'karyawan_id'))->toBeTrue()
        ->and(Schema::hasColumn('onboarding_task_karyawan', 'karyawan_id'))->toBeTrue()
        ->and(Schema::hasColumn('offboarding_task_karyawan', 'karyawan_id'))->toBeTrue()
        ->and(Schema::hasColumn('offboarding_records', 'karyawan_id'))->toBeTrue()
        ->and(Schema::hasColumn('karyawans', 'kontrak_berakhir'))->toBeTrue();
});

test('HRD can edit training participants without clearing existing participant data', function () {
    $staffIds = collect(['Ayu', 'Budi', 'Cici'])
        ->map(fn ($name) => DB::table('karyawanstaffs')->insertGetId([
            'nama' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    $employeeId = DB::table('karyawans')->insertGetId([
        'nama' => 'Dina Non Staff',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $trainingId = DB::table('trainings')->insertGetId([
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $existingParticipantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffIds[0],
        'nilai_pre_test' => 60,
        'nilai_post_test' => 90,
        'hasil_training' => 'Memahami materi.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $existingEmployeeParticipantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawan_id' => $employeeId,
        'nilai_pre_test' => 70,
        'nilai_post_test' => 85,
        'hasil_training' => 'Materi dipahami.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSee('type="checkbox"', false)
        ->assertSee('data-staff-participants="'.$staffIds[0].'"', false)
        ->assertSee('data-employee-participants="'.$employeeId.'"', false);

    $this->put(route('training.update', $trainingId), [
        '_form' => 'edit',
        'nama_pelatihan' => 'Pelatihan K3',
        'tema' => 'Keselamatan Kerja',
        'tanggal_aktual' => '2026-10-17',
        'lokasi' => 'Ruang Training',
        'karyawanstaff_ids' => [$staffIds[0], $staffIds[2]],
        'karyawan_ids' => [$employeeId],
    ])->assertRedirect(route('training.index'));

    $this->assertDatabaseCount('training_participants', 3);
    $this->assertDatabaseHas('training_participants', [
        'id' => $existingParticipantId,
        'nilai_pre_test' => 60,
        'nilai_post_test' => 90,
        'hasil_training' => 'Memahami materi.',
    ]);
    $this->assertDatabaseHas('training_participants', [
        'id' => $existingEmployeeParticipantId,
        'nilai_pre_test' => 70,
        'nilai_post_test' => 85,
        'hasil_training' => 'Materi dipahami.',
    ]);
    $this->assertDatabaseHas('training_participants', [
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffIds[2],
    ]);
    $this->assertDatabaseMissing('training_participants', [
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffIds[1],
    ]);
});

test('HRD can upload a training syllabus and keep it when editing without a replacement', function () {
    Storage::fake('public');
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('training.store'), [
        '_form' => 'create',
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'karyawanstaff_ids' => [$staffId],
        'silabus' => UploadedFile::fake()->create('silabus.pdf', 120, 'application/pdf'),
    ])->assertRedirect();

    $training = DB::table('trainings')->first();
    expect($training->silabus)->not->toBeNull();
    Storage::disk('public')->assertExists($training->silabus);

    $this->get(route('training.show', $training->id))
        ->assertOk()
        ->assertSee('Lihat Silabus');

    $this->get(route('training.index'))
        ->assertOk()
        ->assertSee('Lihat silabus')
        ->assertSee(
            'href="'.Storage::disk('public')->url($training->silabus).'"',
            false
        );

    $this->put(route('training.update', $training->id), [
        '_form' => 'edit',
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'karyawanstaff_ids' => [$staffId],
    ])->assertRedirect(route('training.index'));

    $this->assertDatabaseHas('trainings', [
        'id' => $training->id,
        'silabus' => $training->silabus,
    ]);
    Storage::disk('public')->assertExists($training->silabus);

    $previousSilabus = $training->silabus;
    $this->put(route('training.update', $training->id), [
        '_form' => 'edit',
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'karyawanstaff_ids' => [$staffId],
        'silabus' => UploadedFile::fake()->create('silabus-baru.pdf', 150, 'application/pdf'),
    ])->assertRedirect(route('training.index'));

    $replacementSilabus = DB::table('trainings')->where('id', $training->id)->value('silabus');
    expect($replacementSilabus)->not->toBe($previousSilabus);
    Storage::disk('public')->assertMissing($previousSilabus);
    Storage::disk('public')->assertExists($replacementSilabus);
});

test('HRD can update a staff training record from the staff profile', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'npk' => '1001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $trainingId = DB::table('trainings')->insertGetId([
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $participantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Pelatihan K3')
        ->assertSee('id="trainingResultModal"', false)
        ->assertSee('Isi Hasil Pelatihan')
        ->assertSee('id="trainingResultParticipant"', false)
        ->assertSee('data-training-result-open')
        ->assertSee('name="nilai_pre_test"', false);

    $this->put(route('staff.training-participants.update', [$staffId, $participantId]), [
        'nilai_pre_test' => 0,
        'nilai_post_test' => 85.5,
        'hasil_training' => 'Memahami prosedur keselamatan kerja.',
    ])->assertRedirect(route('staff.show', $staffId));

    $this->assertDatabaseHas('training_participants', [
        'id' => $participantId,
        'nilai_pre_test' => 0,
        'nilai_post_test' => 85.5,
        'hasil_training' => 'Memahami prosedur keselamatan kerja.',
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('>0</td>', false)
        ->assertSee('>85.5</td>', false)
        ->assertSee('data-post-test="85.5"', false)
        ->assertSee('Memahami prosedur keselamatan kerja.');
});

test('updating a staff training record requires all result fields', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'npk' => '1001',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $trainingId = DB::table('trainings')->insertGetId([
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $participantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->from(route('staff.show', $staffId))
        ->put(route('staff.training-participants.update', [$staffId, $participantId]), [
            'nilai_pre_test' => '',
            'nilai_post_test' => '',
            'hasil_training' => '',
        ])
        ->assertSessionHasErrors(['nilai_pre_test', 'nilai_post_test', 'hasil_training']);

    $this->assertDatabaseHas('training_participants', [
        'id' => $participantId,
        'nilai_pre_test' => null,
        'nilai_post_test' => null,
        'hasil_training' => null,
    ]);
});

test('inactive employees cannot edit training results from their profile', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'status' => 'TIDAK AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $trainingId = DB::table('trainings')->insertGetId([
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $participantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffId,
        'nilai_pre_test' => 70,
        'nilai_post_test' => 80,
        'hasil_training' => 'Sudah memahami materi.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Pelatihan K3')
        ->assertSee('Sudah memahami materi.')
        ->assertSee('Hasil pelatihan hanya dapat dilihat.')
        ->assertDontSee('Isi Hasil Pelatihan')
        ->assertDontSee('id="trainingResultModal"', false);

    $this->from(route('staff.show', $staffId))
        ->put(route('staff.training-participants.update', [$staffId, $participantId]), [
            'nilai_pre_test' => 95,
            'nilai_post_test' => 100,
            'hasil_training' => 'Diubah setelah karyawan tidak aktif.',
        ])
        ->assertSessionHasErrors('training');

    $this->assertDatabaseHas('training_participants', [
        'id' => $participantId,
        'nilai_pre_test' => 70,
        'nilai_post_test' => 80,
        'hasil_training' => 'Sudah memahami materi.',
    ]);
});

test('training score formatting omits unnecessary trailing zeroes', function () {
    expect(\App\Models\TrainingParticipant::formatScore('90.00'))->toBe('90')
        ->and(\App\Models\TrainingParticipant::formatScore('85.50'))->toBe('85.5')
        ->and(\App\Models\TrainingParticipant::formatScore(null))->toBe('');
});

test('training scores must be between zero and one hundred', function () {
    $staffId = DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Ayu',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $trainingId = DB::table('trainings')->insertGetId([
        'nama_pelatihan' => 'Pelatihan K3',
        'tanggal_aktual' => '2026-10-17',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $participantId = DB::table('training_participants')->insertGetId([
        'training_id' => $trainingId,
        'karyawanstaff_id' => $staffId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->from(route('staff.show', $staffId))
        ->put(route('staff.training-participants.update', [$staffId, $participantId]), [
            'nilai_pre_test' => 101,
            'nilai_post_test' => 50,
            'hasil_training' => 'Selesai',
        ])
        ->assertSessionHasErrors('nilai_pre_test');

    $this->assertDatabaseHas('training_participants', ['id' => $participantId]);
    $this->assertDatabaseMissing('training_participants', [
        'id' => $participantId,
        'nilai_pre_test' => 101,
    ]);
});

test('demo training seeder creates trainings and sample participant records idempotently', function () {
    foreach (['Ayu', 'Budi'] as $index => $name) {
        DB::table('karyawanstaffs')->insert([
            'nama' => $name,
            'npk' => (string) (1001 + $index),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $seeder = app(Database\Seeders\HrisTrainingSeeder::class);
    $seeder->run();
    DB::table('training_participants')
        ->where('karyawanstaff_id', 1)
        ->update(['nilai_pre_test' => 90, 'nilai_post_test' => 90]);
    $seeder->run();

    $this->assertDatabaseCount('trainings', 3);
    $this->assertDatabaseCount('training_participants', 6);
    $this->assertDatabaseHas('training_participants', [
        'karyawanstaff_id' => 1,
        'nilai_pre_test' => 0,
        'nilai_post_test' => 0,
    ]);
    $this->assertDatabaseHas('training_participants', [
        'karyawanstaff_id' => 2,
        'nilai_pre_test' => null,
    ]);
});