<?php

use App\Models\TimeOff;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

beforeEach(function () {
    if (!Schema::hasTable('karyawans')) {
        Schema::create('karyawans', function ($table) {
            $table->id();
            $table->string('nama');
            $table->string('npk')->nullable();
            $table->string('departement')->nullable();
            $table->string('jabatan')->nullable();
            $table->timestamps();
        });
    }

    if (!Schema::hasTable('karyawanstaffs')) {
        Schema::create('karyawanstaffs', function ($table) {
            $table->id();
            $table->string('nama');
            $table->string('npk')->nullable();
            $table->string('departement')->nullable();
            $table->string('jabatan')->nullable();
            $table->timestamps();
        });
    }
});

function timeoffUser(string $role = 'user', string $department = 'Produksi'): User
{
    return User::factory()->create([
        'roles' => $role,
        'departement' => $department,
    ]);
}

function timeoffEmployee(string $npk, string $name, string $department): int
{
    return DB::table('karyawans')->insertGetId([
        'npk' => $npk,
        'nama' => $name,
        'departement' => $department,
        'jabatan' => 'Operator',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

function timeoffRequest(int $employeeId, string $status, ?int $creatorId = null): TimeOff
{
    return TimeOff::query()->create([
        'karyawan_id' => $employeeId,
        'status' => $status,
        'jenis' => 'C',
        'tanggal_mulai' => '2026-11-13',
        'tanggal_berakhir' => '2026-11-13',
        'keterangan' => 'Uji akses '.$status.' '.uniqid(),
        'created_by' => $creatorId,
    ]);
}

it('membatasi seluruh halaman Time Off untuk pengguna yang sudah login', function () {
    $this->get(route('timeoff.index'))->assertRedirect(route('login'));
});

it('membatasi daftar ke departemen sendiri dan menyembunyikan Waiting dari HRD', function () {
    $waitingId = timeoffEmployee('P-01', 'Karyawan Menunggu', 'Produksi');
    $waitingListId = timeoffEmployee('P-02', 'Karyawan Menunggu Lanjutan', 'Produksi');
    $qaId = timeoffEmployee('Q-01', 'Karyawan QA', 'QA');
    timeoffRequest($waitingId, 'Waiting');
    timeoffRequest($waitingListId, 'Waiting List');
    timeoffRequest($qaId, 'Waiting List');

    $this->actingAs(timeoffUser('dept', 'Produksi'))
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('title="Karyawan Menunggu"', false)
        ->assertSee('title="Karyawan Menunggu Lanjutan"', false)
        ->assertDontSee('title="Karyawan QA"', false)
        ->assertDontSee('value="Q-01"', false);

    $this->actingAs(timeoffUser('manager', 'Management'))
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertDontSee('title="Karyawan Menunggu"', false)
        ->assertSee('title="Karyawan Menunggu Lanjutan"', false)
        ->assertSee('title="Karyawan QA"', false)
        ->assertSee('value="Q-01"', false);
});

it('mengekspor data time off sesuai filter dan cakupan departemen', function () {
    $productionEmployeeId = timeoffEmployee('P-20', 'Karyawan Produksi Export', 'Produksi');
    $qaEmployeeId = timeoffEmployee('Q-20', 'Karyawan QA Export', 'QA');
    $productionRequest = timeoffRequest($productionEmployeeId, 'Waiting List');
    $qaRequest = timeoffRequest($qaEmployeeId, 'Waiting List');

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertDontSee('href="'.route('timeoff.export').'"', false);

    $this->actingAs(timeoffUser('kadept', 'Produksi'))
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('href="'.route('timeoff.export').'"', false);

    $response = $this->actingAs(timeoffUser('kadept', 'Produksi'))
        ->get(route('timeoff.export', ['jenis' => 'C']));

    $response->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    $tempPath = tempnam(sys_get_temp_dir(), 'timeoff-export-');
    try {
        file_put_contents($tempPath, $response->streamedContent());
        $sheet = IOFactory::load($tempPath)->getActiveSheet();
        expect($sheet->getCell('A1')->getValue())->toBe('ID')
            ->and($sheet->getCell('B2')->getValue())->toBe('Karyawan Produksi Export')
            ->and($sheet->getCell('E2')->getValue())->toBe('C')
            ->and($sheet->getCell('I2')->getValue())->toBe('1 hari')
            ->and($sheet->getCell('B3')->getValue())->toBeNull();
    } finally {
        @unlink($tempPath);
    }

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->get(route('timeoff.export'))
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message', 'Hanya HRD dan Kadept yang dapat mengekspor data izin.');

    expect($productionRequest->status)->toBe('Waiting List')
        ->and($qaRequest->status)->toBe('Waiting List');
});

it('menampilkan pembuat pengajuan pada tabel dan export', function () {
    $employeeId = timeoffEmployee('P-21', 'Karyawan Pembuat', 'Produksi');
    $creator = timeoffUser('user', 'Produksi');
    timeoffRequest($employeeId, 'Waiting List', $creator->id);

    $this->actingAs(timeoffUser('manager', 'Management'))
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('Dibuat Oleh')
        ->assertSee($creator->name);

    $response = $this->actingAs(timeoffUser('manager', 'Management'))
        ->get(route('timeoff.export'));
    $response->assertOk();

    $tempPath = tempnam(sys_get_temp_dir(), 'timeoff-export-');
    try {
        file_put_contents($tempPath, $response->streamedContent());
        $sheet = IOFactory::load($tempPath)->getActiveSheet();
        expect($sheet->getCell('L1')->getValue())->toBe('DIBUAT OLEH')
            ->and($sheet->getCell('L2')->getValue())->toBe($creator->name);
    } finally {
        @unlink($tempPath);
    }
});

it('membatasi karyawan yang dapat dipilih dan mencegah pengajuan lintas departemen', function () {
    timeoffEmployee('Q-02', 'Karyawan QA', 'QA');
    $user = timeoffUser('user', 'Produksi');

    $this->actingAs($user)
        ->post(route('timeoff.store'), [
            'npk' => 'Q-02',
            'employee_type' => 'karyawan',
            'jenis' => 'C',
            'tanggal_mulai' => '2026-11-13',
            'tanggal_berakhir' => '2026-11-13',
            'keterangan' => 'Uji lintas departemen',
        ])
        ->assertSessionHasErrors('npk');

    expect(TimeOff::query()->count())->toBe(0);
});

it('menetapkan status awal menurut role pembuat pengajuan', function () {
    timeoffEmployee('P-04', 'Karyawan Produksi', 'Produksi');
    $payload = [
        'npk' => 'P-04',
        'employee_type' => 'karyawan',
        'jenis' => 'C',
        'tanggal_mulai' => '2026-11-13',
        'tanggal_berakhir' => '2026-11-13',
        'keterangan' => 'Uji status awal',
    ];

    $requester = timeoffUser('dept', 'Produksi');
    $this->actingAs($requester)->post(route('timeoff.store'), $payload)
        ->assertRedirect(route('timeoff.index'));
    $this->assertDatabaseHas('time_offs', [
        'created_by' => $requester->id,
        'status' => 'Waiting',
    ]);

    $kadept = timeoffUser('kadept', 'Produksi');
    $payload['keterangan'] = 'Uji status awal Kadept';
    $this->actingAs($kadept)->post(route('timeoff.store'), $payload)
        ->assertRedirect(route('timeoff.index'));
    $this->assertDatabaseHas('time_offs', [
        'created_by' => $kadept->id,
        'status' => 'Waiting List',
    ]);

    $manager = timeoffUser('manager', 'Management');
    $payload['keterangan'] = 'Uji status awal manager';
    $this->actingAs($manager)->post(route('timeoff.store'), $payload)
        ->assertRedirect(route('timeoff.index'));
    $this->assertDatabaseHas('time_offs', [
        'created_by' => $manager->id,
        'status' => 'Waiting List',
    ]);
});

it('menyimpan kode jenis dari daftar datar dan menolak jenis yang tidak didukung', function () {
    timeoffEmployee('P-06', 'Karyawan Produksi', 'Produksi');
    $user = timeoffUser('user', 'Produksi');
    $payload = [
        'npk' => 'P-06',
        'employee_type' => 'karyawan',
        'jenis' => 'SKD',
        'tanggal_mulai' => '2026-11-13',
        'tanggal_berakhir' => '2026-11-14',
        'keterangan' => 'Sakit dengan keterangan dokter',
    ];

    $this->actingAs($user)
        ->post(route('timeoff.store'), $payload)
        ->assertRedirect(route('timeoff.index'));

    $this->assertDatabaseHas('time_offs', [
        'karyawan_id' => DB::table('karyawans')->where('npk', 'P-06')->value('id'),
        'jenis' => 'SKD',
    ]);

    $this->actingAs($user)
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('id="timeOffJenis" name="jenis"', false)
        ->assertSee('value="SKD"', false)
        ->assertSee('Sakit dengan keterangan dokter', false)
        ->assertSeeInOrder([
            '<td class="text-body" title="Sakit dengan keterangan dokter">',
            'SKD',
            '</td>',
        ], false)
        ->assertDontSee('<optgroup', false)
        ->assertDontSee('value="PA"', false)
        ->assertDontSee('value="A"', false);

    $payload['jenis'] = 'PA';
    $this->actingAs($user)
        ->post(route('timeoff.store'), $payload)
        ->assertSessionHasErrors('jenis');
});

it('menerapkan aturan tanggal dan setengah hari pada kode Izin Khusus', function () {
    timeoffEmployee('P-07', 'Karyawan Produksi', 'Produksi');
    $payload = [
        'npk' => 'P-07',
        'employee_type' => 'karyawan',
        'jenis' => 'IK',
        'half_day_type' => 'before_break',
        'tanggal_mulai' => '2026-11-13',
        'tanggal_berakhir' => '2026-11-15',
        'keterangan' => 'Izin khusus setengah hari',
    ];

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->post(route('timeoff.store'), $payload)
        ->assertRedirect(route('timeoff.index'));

    $this->assertDatabaseHas('time_offs', [
        'jenis' => 'IK',
        'half_day_type' => 'before_break',
    ]);

    $savedRequest = TimeOff::query()->where('jenis', 'IK')->firstOrFail();
    expect($savedRequest->tanggal_berakhir->toDateString())->toBe('2026-11-13');
});

it('menerapkan alur status Kadept lalu HRD dan memblokir departemen lain', function () {
    $employeeId = timeoffEmployee('P-02', 'Karyawan Produksi', 'Produksi');
    $request = timeoffRequest($employeeId, 'Waiting');

    $this->actingAs(timeoffUser('kadept', 'QA'))
        ->from(route('timeoff.index'))
        ->put(route('timeoff.status', $request), ['newStatus' => 'Waiting List'])
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');
    expect($request->fresh()->status)->toBe('Waiting');

    $kadept = timeoffUser('kadept', 'Produksi');
    $this->actingAs($kadept)
        ->from(route('timeoff.index'))
        ->put(route('timeoff.status', $request), ['newStatus' => 'Approve'])
        ->assertSessionHas('access_denied_message');
    expect($request->fresh()->status)->toBe('Waiting');

    $this->actingAs($kadept)
        ->from(route('timeoff.index'))
        ->put(route('timeoff.status', $request), ['newStatus' => 'Waiting List'])
        ->assertRedirect(route('timeoff.index'));
    expect($request->fresh()->status)->toBe('Waiting List');

    $this->actingAs(timeoffUser('dept', 'HRGA'))
        ->from(route('timeoff.index'))
        ->put(route('timeoff.status', $request), ['newStatus' => 'Approve'])
        ->assertRedirect(route('timeoff.index'));
    expect($request->fresh()->status)->toBe('Approve');
});

it('memproses bulk approve Kadept dan HRD hanya pada status tahap masing-masing', function () {
    $employeeOneId = timeoffEmployee('P-10', 'Karyawan Produksi 1', 'Produksi');
    $employeeTwoId = timeoffEmployee('P-11', 'Karyawan Produksi 2', 'Produksi');
    $firstRequest = timeoffRequest($employeeOneId, 'Waiting');
    $secondRequest = timeoffRequest($employeeTwoId, 'Waiting');
    $kadept = timeoffUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('timeOffBulkApproveForm', false)
        ->assertSee('name="time_off_ids[]"', false);

    $this->actingAs($kadept)
        ->post(route('timeoff.bulk-approve'), [
            'time_off_ids' => [$firstRequest->id, $secondRequest->id],
        ])
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('success');

    expect($firstRequest->fresh()->status)->toBe('Waiting List')
        ->and($secondRequest->fresh()->status)->toBe('Waiting List');

    $hrd = timeoffUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->post(route('timeoff.bulk-approve'), [
            'time_off_ids' => [$firstRequest->id, $secondRequest->id],
        ])
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('success');

    expect($firstRequest->fresh()->status)->toBe('Approve')
        ->and($secondRequest->fresh()->status)->toBe('Approve');
});

it('menolak bulk approve yang tidak berwenang atau mencampur pengajuan di luar cakupan', function () {
    $productionEmployeeId = timeoffEmployee('P-12', 'Karyawan Produksi', 'Produksi');
    $qaEmployeeId = timeoffEmployee('Q-12', 'Karyawan QA', 'QA');
    $productionRequest = timeoffRequest($productionEmployeeId, 'Waiting');
    $qaRequest = timeoffRequest($qaEmployeeId, 'Waiting');

    $this->actingAs(timeoffUser('kadept', 'Produksi'))
        ->post(route('timeoff.bulk-approve'), [
            'time_off_ids' => [$productionRequest->id, $qaRequest->id],
        ])
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');

    expect($productionRequest->fresh()->status)->toBe('Waiting')
        ->and($qaRequest->fresh()->status)->toBe('Waiting');

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->post(route('timeoff.bulk-approve'), [
            'time_off_ids' => [$productionRequest->id],
        ])
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');

    expect($productionRequest->fresh()->status)->toBe('Waiting');
});

it('hanya mengizinkan requester mengedit pengajuan miliknya dan mengembalikan Revisi ke Waiting', function () {
    $employeeId = timeoffEmployee('P-03', 'Karyawan Produksi', 'Produksi');
    $requester = timeoffUser('user', 'Produksi');
    $otherRequester = timeoffUser('user', 'Produksi');
    $request = timeoffRequest($employeeId, 'Revisi', $requester->id);
    $payload = [
        'npk' => 'P-03',
        'employee_type' => 'karyawan',
        'jenis' => 'C',
        'tanggal_mulai' => '2026-11-14',
        'tanggal_berakhir' => '2026-11-14',
        'keterangan' => 'Keterangan diperbarui',
    ];

    $this->actingAs($otherRequester)
        ->from(route('timeoff.index'))
        ->put(route('timeoff.update', $request), $payload)
        ->assertSessionHas('access_denied_message');
    expect($request->fresh()->status)->toBe('Revisi');

    $this->actingAs($requester)
        ->put(route('timeoff.update', $request), $payload)
        ->assertRedirect(route('timeoff.index'));
    expect($request->fresh()->status)->toBe('Waiting');
});

it('mengizinkan Kadept mengedit Revisi departemennya dan mengembalikannya ke Waiting List', function () {
    $productionEmployeeId = timeoffEmployee('P-13', 'Karyawan Produksi', 'Produksi');
    $qaEmployeeId = timeoffEmployee('Q-13', 'Karyawan QA', 'QA');
    $kadept = timeoffUser('kadept', 'Produksi');
    $request = timeoffRequest($productionEmployeeId, 'Revisi', $kadept->id);
    $otherDepartmentRequest = timeoffRequest($qaEmployeeId, 'Revisi', $kadept->id);
    $payload = [
        'npk' => 'P-13',
        'employee_type' => 'karyawan',
        'jenis' => 'C',
        'tanggal_mulai' => '2026-11-15',
        'tanggal_berakhir' => '2026-11-15',
        'keterangan' => 'Revisi Kadept sudah diperbaiki',
    ];

    $this->actingAs($kadept)
        ->get(route('timeoff.index'))
        ->assertOk()
        ->assertSee('data-id="'.$request->id.'"', false);

    $this->actingAs($kadept)
        ->put(route('timeoff.update', $request), $payload)
        ->assertRedirect(route('timeoff.index'));

    expect($request->fresh()->status)->toBe('Waiting List')
        ->and($request->fresh()->keterangan)->toBe('Revisi Kadept sudah diperbaiki');

    $this->actingAs($kadept)
        ->put(route('timeoff.update', $otherDepartmentRequest), $payload)
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');

    expect($otherDepartmentRequest->fresh()->status)->toBe('Revisi');
});

it('mengembalikan Revisi ke Waiting List saat manager mengedit pengajuan', function () {
    $employeeId = timeoffEmployee('P-14', 'Karyawan Produksi', 'Produksi');
    $manager = timeoffUser('manager', 'Management');
    $request = timeoffRequest($employeeId, 'Revisi');
    $payload = [
        'npk' => 'P-14',
        'employee_type' => 'karyawan',
        'jenis' => 'C',
        'tanggal_mulai' => '2026-11-16',
        'tanggal_berakhir' => '2026-11-16',
        'keterangan' => 'Revisi diperbaiki manager',
    ];

    $this->actingAs($manager)
        ->put(route('timeoff.update', $request), $payload)
        ->assertRedirect(route('timeoff.index'));

    expect($request->fresh()->status)->toBe('Waiting List')
        ->and($request->fresh()->keterangan)->toBe('Revisi diperbaiki manager');
});

it('menyajikan bukti secara inline hanya kepada pengguna yang berhak atas departemennya', function () {
    Storage::fake('public');
    $employeeId = timeoffEmployee('P-05', 'Karyawan Produksi', 'Produksi');
    $request = timeoffRequest($employeeId, 'Waiting');
    $request->update(['file_bukti' => 'time-offs/proof.txt']);
    Storage::disk('public')->put('time-offs/proof.txt', 'timeoff-proof-body');

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->get(route('timeoff.proof', $request))
        ->assertOk()
        ->assertSee('timeoff-proof-body', false);

    $this->actingAs(timeoffUser('user', 'QA'))
        ->from(route('timeoff.index'))
        ->get(route('timeoff.proof', $request))
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');
});

it('menampilkan formulir cetak hanya kepada HRD atau pengguna departemen karyawan', function () {
    $employeeId = timeoffEmployee('P-08', 'Karyawan Produksi', 'Produksi');
    $request = timeoffRequest($employeeId, 'Waiting');

    $this->actingAs(timeoffUser('user', 'Produksi'))
        ->get(route('timeoff.print', $request))
        ->assertOk()
        ->assertSee('FORM IZIN')
        ->assertSee('Karyawan Produksi')
        ->assertSee('ATASAN LANGSUNG / KADEPT')
        ->assertSee('HRD')
        ->assertSee('PEMERIKSAAN SATPAM')
        ->assertSee('TANGGAL IZIN')
        ->assertDontSee('ALASAN / KEPERLUAN')
        ->assertDontSee('Menunggu persetujuan');

    $this->actingAs(timeoffUser('user', 'QA'))
        ->from(route('timeoff.index'))
        ->get(route('timeoff.print', $request))
        ->assertRedirect(route('timeoff.index'))
        ->assertSessionHas('access_denied_message');
});
