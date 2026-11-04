<?php

use App\Models\NewLembur;
use App\Models\NewLemburDetail;
use App\Models\LemburActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::dropIfExists('new_lembur_details');
    Schema::dropIfExists('new_lembur');
    Schema::dropIfExists('karyawans');

    Schema::create('karyawans', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->string('status')->default('AKTIF');
        $table->timestamps();
    });

    Schema::create('new_lembur', function ($table) {
        $table->id();
        $table->date('tgllembur')->nullable();
        $table->boolean('is_hari_besar')->default(false);
        $table->unsignedBigInteger('created_by')->nullable();
        $table->string('pemberiperintah')->nullable();
        $table->timestamps();
    });

    Schema::create('new_lembur_details', function ($table) {
        $table->id();
        $table->unsignedBigInteger('new_lembur_id');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('namakaryawan')->nullable();
        $table->string('jabatan')->nullable();
        $table->dateTime('mulai')->nullable();
        $table->string('istirahat')->nullable();
        $table->dateTime('berakhir')->nullable();
        $table->string('pekerjaan')->nullable();
        $table->string('keteranganpekerjaan')->nullable();
        $table->string('hasillembur')->nullable();
        $table->string('unit')->nullable();
        $table->string('status')->nullable();
        $table->string('note')->nullable();
        $table->timestamps();
    });
});

function newlemburPayload(array $overrides = []): array
{
    // Tanggal lembur untuk user non-HRGA maksimal H-1 (kemarin),
    // jadi payload uji memakai tanggal kemarin secara dinamis.
    $tgl = now()->subDay()->toDateString();

    $payload = array_merge([
        'tgllembur' => $tgl,
        'status' => 'Waiting',
        'pemberiperintah' => 'Manajer HRD',
        'namakaryawan' => ['Budi Santoso'],
        'departement' => ['Produksi'],
        'jabatan' => ['Operator'],
        'mulai' => [$tgl.'T08:00'],
        'istirahat' => [60],
        'berakhir' => [$tgl.'T11:00'],
        'pekerjaan' => ['Packing'],
        'unit' => ['PCS'],
        'hasillembur' => ['120 dus'],
        'keteranganpekerjaan' => ['Selesai tepat waktu'],
    ], $overrides);

    // Fixture master untuk pengajuan sukses; fixture yang sudah dibuat tes tetap dipakai.
    foreach (is_array($payload['namakaryawan'] ?? null) ? array_unique($payload['namakaryawan']) : [] as $name) {
        if (!is_string($name) || DB::table('karyawans')->where('nama', $name)->exists()) {
            continue;
        }

        DB::table('karyawans')->insert([
            'nama' => $name,
            'npk' => 'TEST-'.strtoupper(substr(sha1($name), 0, 8)),
            'departement' => 'Produksi',
            'jabatan' => 'Operator',
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return $payload;
}

/**
 * Buat user uji dengan role & departemen tertentu untuk simulasi alur approval:
 * - role "user" + departemen tertentu = pengaju
 * - role "kadept" + departemen tertentu = approver tahap 1
 * - departemen "HRGA"                = HRD (approver tahap 2 / final)
 */
function newlemburUser(string $roles = 'user', string $departement = 'Produksi'): User
{
    return User::factory()->create([
        'roles' => $roles,
        'departement' => $departement,
    ]);
}

it('menyimpan lembur non staff sebagai header beserta detailnya', function () {
    $user = newlemburUser();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload())
        ->assertRedirect(route('newlembur.index'));

    $this->assertDatabaseHas('new_lembur', [
        'tgllembur' => now()->subDay()->toDateString(),
        'created_by' => $user->id,
        'pemberiperintah' => 'Manajer HRD',
    ]);
    $this->assertDatabaseHas('new_lembur_details', [
        'namakaryawan' => 'Budi Santoso',
        'departement' => 'Produksi',
        'istirahat' => '60',
        'status' => 'Waiting',
    ]);
    $this->actingAs($user)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('2,00')
        ->assertSee('Pemberi Perintah')
        ->assertSee('Created By')
        ->assertSee('Manajer HRD')
        ->assertSee($user->name);
    expect(NewLembur::with('creator')->firstOrFail()->creator->name)->toBe($user->name);
});

it('menyimpan hari besar dan menghitung kategori LH untuk non staff', function () {
    $user = newlemburUser();
    $date = now()->subDay()->toDateString();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload([
            'is_hari_besar' => '1',
            'mulai' => [$date.'T08:00'],
            'istirahat' => [0],
            'berakhir' => [$date.'T15:00'],
        ]))
        ->assertRedirect(route('newlembur.index'));

    $header = NewLembur::firstOrFail();
    expect($header->is_hari_besar)->toBeTrue();

    $this->actingAs($user)
        ->get(route('newlembur.edit', $header->id))
        ->assertOk()
        ->assertSee('checked', false);

    $this->actingAs($user)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('LH')
        ->assertSee('title="Hari Besar">B', false);

    $this->actingAs($user)
        ->put(route('newlembur.update', $header->id), newlemburPayload([
            'mulai' => [$date.'T08:00'],
            'istirahat' => [0],
            'berakhir' => [$date.'T15:00'],
        ]))
        ->assertRedirect(route('newlembur.index'));

    expect($header->fresh()->is_hari_besar)->toBeFalse();

    $this->actingAs($user)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertDontSee('title="Hari Besar">B', false);
});

it('mencatat pembuat, perubahan data, dan status lembur non-staff', function () {
    $requester = newlemburUser('user', 'Produksi');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload())
        ->assertRedirect(route('newlembur.index'));

    $header = NewLembur::with('details')->firstOrFail();
    $createdLog = LemburActivityLog::where('module', 'nonstaff')->where('event_type', 'created')->firstOrFail();
    expect($createdLog->user_id)->toBe($requester->id)
        ->and($createdLog->employee_name)->toBe('Budi Santoso')
        ->and($createdLog->changes['Mulai']['new'])->toContain('08:00');

    $this->actingAs($requester)->put(route('newlembur.update', $header->id), newlemburPayload([
        'pekerjaan' => ['Pekerjaan Baru'],
        'berakhir' => [$date.'T12:00'],
    ]))->assertRedirect(route('newlembur.index'));

    $editLog = LemburActivityLog::where('module', 'nonstaff')->where('event_type', 'updated')->firstOrFail();
    expect($editLog->changes['Pekerjaan']['old'])->toBe('Packing')
        ->and($editLog->changes['Pekerjaan']['new'])->toBe('Pekerjaan Baru')
        ->and($editLog->changes['Berakhir']['new'])->toContain('12:00');

    $detail = $header->fresh()->details()->firstOrFail();
    $this->actingAs(newlemburUser('kadept', 'Produksi'))
        ->put(route('newlembur.status', $detail->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect();

    expect(LemburActivityLog::where('module', 'nonstaff')->where('event_type', 'status')
        ->latest('id')->firstOrFail()->changes['Status'])->toBe([
            'old' => 'Waiting',
            'new' => 'Waiting List',
        ]);

    $this->actingAs($requester)
        ->get(route('lembur-activity-logs.index', ['module' => 'nonstaff']))
        ->assertOk()
        ->assertSee($requester->name)
        ->assertSee('Pekerjaan Baru')
        ->assertSee('Activity Log Lembur');
});

it('menampilkan export non-staff untuk Kadept dan menolak pengaju biasa', function () {
    $requester = newlemburUser();
    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload());
    $kadept = newlemburUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('href="'.route('newlembur.export').'"', false);

    $this->actingAs($requester)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertDontSee('href="'.route('newlembur.export').'"', false);

    $this->actingAs($requester)
        ->get(route('newlembur.export'))
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Hanya HRD dan Kadept yang dapat mengekspor data lembur.');
});

it('mengambil NPK non staff dari master karyawan dan menampilkannya saat edit', function () {
    DB::table('karyawans')->insert([
        'nama' => 'Budi Santoso',
        'npk' => 'NPK-1001',
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $user = newlemburUser();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload(['npk' => ['NPK-PALSU']]))
        ->assertRedirect(route('newlembur.index'));

    $this->assertDatabaseHas('new_lembur_details', [
        'namakaryawan' => 'Budi Santoso',
        'npk' => 'NPK-1001',
    ]);

    $this->actingAs($user)
        ->get(route('newlembur.edit', NewLembur::firstOrFail()->id))
        ->assertOk()
        ->assertSee('value="NPK-1001"', false);

    $this->actingAs($user)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('NPK-1001');
});

it('menolak pengajuan non staff jika NPK master karyawan kosong', function () {
    DB::table('karyawans')->insert([
        'nama' => 'Budi Santoso',
        'npk' => null,
        'departement' => 'Produksi',
        'jabatan' => 'Operator',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload())
        ->assertSessionHasErrors('npk.0');

    expect(NewLembur::count())->toBe(0);
});

it('membatasi datalist karyawan non staff sesuai departemen kecuali HRD', function () {
    DB::table('karyawans')->insert([
        'nama' => 'Karyawan HRGA',
        'npk' => 'NPK-HRGA',
        'departement' => 'HRGA',
        'jabatan' => 'Staff HRGA',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $user = newlemburUser('user', 'Produksi');
    $payload = newlemburPayload();

    $this->actingAs($user)
        ->get(route('newlembur.create'))
        ->assertOk()
        ->assertSee('value="Budi Santoso"', false)
        ->assertDontSee('value="Karyawan HRGA"', false);

    $this->actingAs($user)
        ->post(route('newlembur.store'), $payload)
        ->assertRedirect(route('newlembur.index'));

    $this->actingAs($user)
        ->get(route('newlembur.edit', NewLembur::firstOrFail()->id))
        ->assertOk()
        ->assertSee('value="Budi Santoso"', false)
        ->assertDontSee('value="Karyawan HRGA"', false);

    $hrd = newlemburUser('user', 'HRGA');
    $this->actingAs($hrd)
        ->get(route('newlembur.create'))
        ->assertOk()
        ->assertSee('value="Budi Santoso"', false)
        ->assertSee('value="Karyawan HRGA"', false);
});

it('menggunakan satu ID header untuk beberapa detail non staff dalam satu pengajuan', function () {
    $user = newlemburUser();
    $date = now()->subDay()->toDateString();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload([
            'namakaryawan' => ['Budi Santoso', 'Siti Aminah'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Operator', 'Operator'],
            'mulai' => [$date.'T08:00', $date.'T09:00'],
            'istirahat' => [0, 0],
            'berakhir' => [$date.'T10:00', $date.'T11:00'],
        ]))
        ->assertRedirect(route('newlembur.index'));

    $header = NewLembur::with('details')->firstOrFail();
    $details = $header->details;

    expect(NewLembur::count())->toBe(1)
        ->and($details)->toHaveCount(2)
        ->and($details->pluck('new_lembur_id')->unique()->all())->toBe([$header->id])
        ->and($details->pluck('id')->unique())->toHaveCount(2);

    $this->actingAs($user)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('ID Group')
        ->assertSee('>'.$header->id.'</td>', false);
});

it('menampilkan Waiting List kepada kadept dan menyembunyikan Waiting dari HRD non staff', function () {
    $requester = newlemburUser();
    $date = now()->subDay()->toDateString();
    $names = ['Antrian Kadept', 'Antrian HRD', 'Sudah Disetujui'];

    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload([
        'namakaryawan' => $names,
        'departement' => ['Produksi', 'Produksi', 'Produksi'],
        'jabatan' => ['Operator', 'Operator', 'Operator'],
        'mulai' => [$date.'T08:00', $date.'T09:00', $date.'T10:00'],
        'istirahat' => [0, 0, 0],
        'berakhir' => [$date.'T08:30', $date.'T09:30', $date.'T10:30'],
    ]))->assertRedirect(route('newlembur.index'));

    $details = NewLemburDetail::all()->keyBy('namakaryawan');
    $details['Antrian HRD']->update(['status' => 'Waiting List']);
    $details['Sudah Disetujui']->update(['status' => 'Approve']);

    $kadeptResponse = $this->actingAs(newlemburUser('kadept', 'Produksi'))
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('Antrian Kadept')
        ->assertSee('Antrian HRD')
        ->assertSee('Sudah Disetujui')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 2 && $stats['approve'] === 1);
    preg_match('/<select name="status"[^>]*>(.*?)<\\/select>/s', $kadeptResponse->getContent(), $filterOptions);
    $this->assertStringContainsString('value="Waiting List"', $filterOptions[1] ?? '');

    $hrdResponse = $this->actingAs(newlemburUser('dept', 'HRGA'))
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertDontSee('Antrian Kadept')
        ->assertSee('Antrian HRD')
        ->assertSee('Sudah Disetujui')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 1 && $stats['approve'] === 1);
    preg_match('/<select name="status"[^>]*>(.*?)<\\/select>/s', $hrdResponse->getContent(), $filterOptions);
    $this->assertStringNotContainsString('value="Waiting"', $filterOptions[1] ?? '');

    $this->actingAs($requester)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('Antrian Kadept')
        ->assertSee('Antrian HRD')
        ->assertSee('Sudah Disetujui')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 2 && $stats['approve'] === 1);

    $this->actingAs(newlemburUser('kadept', 'Produksi'))
        ->get(route('newlembur.index', ['status' => 'Waiting List']))
        ->assertOk()
        ->assertSee('Antrian HRD');

    $this->actingAs(newlemburUser('dept', 'HRGA'))
        ->get(route('newlembur.index', ['status' => 'Waiting']))
        ->assertOk()
        ->assertDontSee('Antrian Kadept');
});

it('memfilter baris departemen dalam satu header dan memproses status per detail non staff', function () {
    $requester = newlemburUser('user', 'Prodev');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)
        ->post(route('newlembur.store'), newlemburPayload([
            'namakaryawan' => ['Karyawan HRGA', 'Karyawan Prodev'],
            'departement' => ['HRGA', 'Prodev'],
            'jabatan' => ['Operator HRGA', 'Operator Prodev'],
            'mulai' => [$date.'T08:00', $date.'T08:00'],
            'istirahat' => [0, 0],
            'berakhir' => [$date.'T15:00', $date.'T15:00'],
        ]))
        ->assertRedirect(route('newlembur.index'));

    $header = NewLembur::with('details')->firstOrFail();
    $hrgaDetail = $header->details->firstWhere('departement', 'HRGA');
    $prodevDetail = $header->details->firstWhere('departement', 'Prodev');

    $this->actingAs($requester)
        ->get(route('newlembur.index', ['departement' => 'HRGA']))
        ->assertOk()
        ->assertSee('Karyawan Prodev')
        ->assertDontSee('Karyawan HRGA')
        ->assertSee('disabled aria-label="Departemen terkunci"', false)
        ->assertSee('name="departement" value="Prodev"', false)
        ->assertViewHas('stats', fn ($stats) => $stats['karyawan'] === 1 && $stats['waiting'] === 1);

    $kadept = newlemburUser('kadept', 'Prodev');
    $this->actingAs($kadept)
        ->put(route('newlembur.status', $hrgaDetail->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Pengajuan ini bukan milik departemen Anda.');

    $this->actingAs($kadept)
        ->put(route('newlembur.status', $prodevDetail->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect();

    expect($prodevDetail->fresh()->status)->toBe('Waiting List')
        ->and($hrgaDetail->fresh()->status)->toBe('Waiting');

    $hrd = newlemburUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->put(route('newlembur.status', $prodevDetail->id), ['newStatus' => 'Approve'])
        ->assertRedirect();

    expect($prodevDetail->fresh()->status)->toBe('Approve')
        ->and($hrgaDetail->fresh()->status)->toBe('Waiting');

    $this->actingAs($hrd)
        ->get(route('newlembur.index', ['departement' => 'Prodev', 'status' => 'Approve']))
        ->assertOk()
        ->assertSee('Karyawan Prodev')
        ->assertDontSee('Karyawan HRGA')
        ->assertViewHas('stats', fn ($stats) => $stats['karyawan'] === 1 && $stats['approve'] === 1);
});

it('menolak jadwal lembur yang sama untuk karyawan pada tanggal yang sama', function () {
    $user = newlemburUser();

    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload());

    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload())
        ->assertSessionHasErrors('mulai.0');

    expect(NewLembur::count())->toBe(1);
});

it('mengizinkan karyawan yang sama lembur lagi pada tanggal sama dengan jam berbeda', function () {
    $user = newlemburUser();
    $tgl = now()->subDay()->toDateString();

    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload());
    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload([
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
    ]))->assertRedirect(route('newlembur.index'));

    expect(NewLemburDetail::count())->toBe(2);
});

it('mengizinkan karyawan sama dalam satu pengajuan jika jadwal kedua dimulai setelah jadwal pertama selesai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'namakaryawan' => ['Budi Santoso', 'Budi Santoso'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Operator', 'Operator'],
            'mulai' => [$tgl.'T08:00', $tgl.'T13:00'],
            'berakhir' => [$tgl.'T11:00', $tgl.'T16:00'],
            'istirahat' => [60, 0],
        ]))->assertRedirect(route('newlembur.index'));

    expect(NewLemburDetail::count())->toBe(2);
});

it('menolak jadwal baris kedua yang dimulai sebelum jadwal karyawan yang sama selesai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'namakaryawan' => ['Budi Santoso', 'Budi Santoso'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Operator', 'Operator'],
            'mulai' => [$tgl.'T08:00', $tgl.'T10:00'],
            'berakhir' => [$tgl.'T11:00', $tgl.'T13:00'],
            'istirahat' => [0, 0],
        ]))->assertSessionHasErrors('mulai.1');

    expect(NewLembur::count())->toBe(0);
});

it('menolak jam selesai lebih kecil jika tanggalnya masih sama dengan tanggal mulai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'mulai' => [$tgl.'T22:00'],
            'berakhir' => [$tgl.'T02:00'],
            'istirahat' => [0],
        ]))->assertSessionHasErrors('berakhir.0');

    expect(NewLembur::count())->toBe(0);
});

it('menolak mulai yang berbeda tanggal dengan tgllembur', function () {
    $tgl = now()->subDay()->toDateString();
    $hariIni = now()->toDateString();

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $tgl,
            'mulai' => [$hariIni.'T08:00'],
            'berakhir' => [$hariIni.'T11:00'],
        ]))->assertSessionHasErrors('mulai.0');

    expect(NewLembur::count())->toBe(0);
});

it('menerima lembur lewat tengah malam (mulai tgl sama, berakhir besok)', function () {
    $tgl = now()->subDay()->toDateString();
    $hariIni = now()->toDateString();
    $user = newlemburUser();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $tgl,
            'mulai' => [$tgl.'T22:00'],
            'berakhir' => [$hariIni.'T01:00'],
            'istirahat' => [0],
        ]))->assertRedirect(route('newlembur.index'));

    $this->actingAs($user)->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('3,00');
});

it('mengunci tanggal dan pemberi perintah saat edit lembur non staff', function () {
    $user = newlemburUser();

    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();
    $originalDate = $header->tgllembur;
    $originalCommandGiver = $header->pemberiperintah;

    $this->actingAs($user)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Siti Aminah'],
        'jabatan' => ['Operator Produksi'],
        'istirahat' => [30],
        'tgllembur' => now()->toDateString(),
        'pemberiperintah' => 'Pak Andi',
        'status' => null,
    ]))->assertRedirect(route('newlembur.index'));

    expect($header->details()->count())->toBe(1);

    $detail = $header->details()->first();
    expect($detail->namakaryawan)->toBe('Siti Aminah')
        ->and($detail->jabatan)->toBe('Operator Produksi')
        ->and($detail->status)->toBe('Waiting');

    expect($header->fresh()->tgllembur)->toBe($originalDate)
        ->and($header->fresh()->pemberiperintah)->toBe($originalCommandGiver);
    $this->actingAs($user)->get(route('newlembur.index'))->assertOk()->assertSee('2,50');

    $editResponse = $this->actingAs($user)
        ->get(route('newlembur.edit', $header->id))
        ->assertOk()
        ->assertSee('value="'.$originalCommandGiver.'"', false);
    $this->assertMatchesRegularExpression('/<input id="tgllembur" type="date"[^>]*disabled[^>]*>/', $editResponse->getContent());
    $this->assertMatchesRegularExpression(
        '/<input type="hidden" name="tgllembur"\s+value="'.preg_quote($originalDate, '/').'">/',
        $editResponse->getContent()
    );
    $this->assertMatchesRegularExpression('/<input id="pemberiperintah" type="text"[^>]*readonly[^>]*>/', $editResponse->getContent());
});

it('menolak update ke jadwal karyawan yang sama pada tanggal dan jam yang sama', function () {
    $user = newlemburUser();
    $tgl = now()->subDay()->toDateString();

    // Buat dua pengajuan di tanggal sama dengan karyawan berbeda.
    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload([
        'namakaryawan' => ['Budi Santoso'],
        'departement' => ['Produksi'],
        'jabatan' => ['Operator'],
        'mulai' => [$tgl.'T08:00'],
        'berakhir' => [$tgl.'T11:00'],
        'istirahat' => [60],
    ]));

    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload([
        'namakaryawan' => ['Siti Aminah'],
        'departement' => ['Produksi'],
        'jabatan' => ['Operator'],
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
        'istirahat' => [0],
    ]));

    // Ambil header pengajuan kedua (Siti Aminah).
    $header = NewLembur::orderByDesc('id')->first();

    // Coba ubah Siti Aminah menjadi Budi Santoso pada tanggal yang sama → harus ditolak.
    $this->actingAs($user)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Budi Santoso'],
        'jabatan' => ['Operator'],
        'istirahat' => [0],
        'status' => null,
    ]))->assertSessionHasErrors('mulai.0');

    expect($header->details()->first()->namakaryawan)->toBe('Siti Aminah');
});

it('menjalankan alur approval: kadept meneruskan ke HRD lalu HRD menyetujui tanpa fitur hapus', function () {
    // 1) Pengaju (role user) membuat pengajuan -> status Waiting.
    $requester = newlemburUser();
    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();
    expect($header->details()->first()->status)->toBe('Waiting');

    // 2) Kadept departemen yang sama meneruskan ke HRD -> Waiting List.
    $kadept = newlemburUser('kadept', 'Produksi');
    $detailId = $header->details()->firstOrFail()->id;
    $this->actingAs($kadept)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('status-pill-button status-trigger', false)
        ->assertSee('class="status-row-trigger" tabindex="0"', false)
        ->assertSee('data-url="'.route('newlembur.status', $detailId).'"', false)
        ->assertSee('href="'.route('newlembur.edit', $header->id).'"', false)
        ->assertDontSee('aria-label="Hapus pengajuan #'.$header->id.'"', false)
        ->assertDontSee('bx-dots-vertical-rounded', false);
    $this->actingAs($kadept)->get(route('newlembur.edit', $header->id))->assertOk();
    $this->actingAs($kadept)->put(route('newlembur.status', $detailId), ['newStatus' => 'Waiting List'])
        ->assertRedirect();
    expect($header->fresh()->details()->first()->status)->toBe('Waiting List');
    $this->actingAs($kadept)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertSee('Waiting List')
        ->assertSee('href="'.route('newlembur.edit', $header->id).'"', false)
        ->assertSee('aria-label="Edit pengajuan #'.$header->id.'"', false);
    $this->actingAs($kadept)->get(route('newlembur.edit', $header->id))->assertOk();

    // 3) HRD (departemen HRGA) menyetujui -> Approve.
    $hrd = newlemburUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('data-url="'.route('newlembur.status', $detailId).'"', false)
        ->assertDontSee('bx-trash', false)
        ->assertDontSee('bx-dots-vertical-rounded', false);
    $this->actingAs($hrd)->put(route('newlembur.status', $detailId), ['newStatus' => 'Approve'])
        ->assertRedirect();
    expect($header->fresh()->details()->first()->status)->toBe('Approve');

    // Endpoint hapus sudah tidak tersedia untuk siapa pun.
    $this->actingAs($hrd)->delete('/newlembur/'.$header->id)
        ->assertMethodNotAllowed();

    expect(NewLembur::count())->toBe(1)
        ->and(NewLemburDetail::count())->toBe(1);
});

it('kadept mengedit Waiting dan Waiting List non-staff departemennya tanpa mengubah departemen lain', function () {
    $requester = newlemburUser('user', 'Produksi');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload([
        'namakaryawan' => ['Karyawan Produksi', 'Karyawan HRGA'],
        'departement' => ['Produksi', 'HRGA'],
        'jabatan' => ['Operator', 'Operator'],
        'mulai' => [$date.'T08:00', $date.'T09:00'],
        'istirahat' => [0, 0],
        'berakhir' => [$date.'T08:30', $date.'T09:30'],
    ]))->assertRedirect(route('newlembur.index'));

    $header = NewLembur::with('details')->firstOrFail();
    $otherDepartmentDetail = $header->details->firstWhere('departement', 'HRGA');
    $otherDepartmentDetail->update(['status' => 'Approve']);
    $kadept = newlemburUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlembur.edit', $header->id))
        ->assertOk()
        ->assertViewHas('lembur', fn ($lembur) =>
            json_decode($lembur->namakaryawan, true) === ['Karyawan Produksi']
            && json_decode($lembur->departement, true) === ['Produksi']
        );

    $this->actingAs($kadept)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Karyawan Produksi Diubah'],
        'departement' => ['Produksi'],
        'jabatan' => ['Operator'],
        'istirahat' => [0],
        'berakhir' => [$date.'T08:45'],
    ]))->assertRedirect(route('newlembur.index'));

    $details = $header->fresh()->details;
    expect($details->firstWhere('departement', 'Produksi')->namakaryawan)->toBe('Karyawan Produksi Diubah')
        ->and($details->firstWhere('departement', 'HRGA')->namakaryawan)->toBe('Karyawan HRGA')
        ->and($details->firstWhere('departement', 'HRGA')->status)->toBe('Approve');

    $details->firstWhere('departement', 'Produksi')->update(['status' => 'Waiting List']);

    $this->actingAs($kadept)
        ->get(route('newlembur.edit', $header->id))
        ->assertOk()
        ->assertViewHas('lembur', fn ($lembur) => $lembur->status === 'Waiting List');

    $this->actingAs($kadept)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Karyawan Produksi Diubah Lagi'],
        'departement' => ['Produksi'],
        'jabatan' => ['Operator'],
        'istirahat' => [0],
        'berakhir' => [$date.'T08:50'],
    ]))->assertRedirect(route('newlembur.index'));

    $details = $header->fresh()->details;
    expect($details->firstWhere('departement', 'Produksi')->namakaryawan)->toBe('Karyawan Produksi Diubah Lagi')
        ->and($details->firstWhere('departement', 'Produksi')->status)->toBe('Waiting List')
        ->and($details->firstWhere('departement', 'HRGA')->status)->toBe('Approve');
});

it('melarang pengaju mengubah status sendiri (self-approve)', function () {
    $user = newlemburUser();
    $this->actingAs($user)->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();

    $this->actingAs($user)->put(route('newlembur.status', $header->id), ['newStatus' => 'Approve'])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Anda tidak diizinkan mengubah status pengajuan.');

    expect($header->fresh()->details()->first()->status)->toBe('Waiting');
});

it('melarang kadept menyetujui langsung ke status Approve', function () {
    $this->actingAs(newlemburUser())->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();

    $kadept = newlemburUser('kadept', 'Produksi');
    $this->actingAs($kadept)->put(route('newlembur.status', $header->id), ['newStatus' => 'Approve'])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Kadept hanya dapat meneruskan ke HRD atau menolak pengajuan.');
});

it('melarang kadept memproses pengajuan departemen lain', function () {
    // Pengajuan milik departemen QA, tapi kadept-nya dari Produksi.
    $this->actingAs(newlemburUser('user', 'QA'))
        ->post(route('newlembur.store'), newlemburPayload(['departement' => ['QA']]));
    $header = NewLembur::firstOrFail();

    $kadeptProduksi = newlemburUser('kadept', 'Produksi');
    $this->actingAs($kadeptProduksi)->put(route('newlembur.status', $header->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Pengajuan ini bukan milik departemen Anda.');

    expect($header->fresh()->details()->first()->status)->toBe('Waiting');
});

it('bulk approve meneruskan Waiting oleh kadept dan menyetujui Waiting List oleh HRD', function () {
    $requester = newlemburUser();
    $tgl = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload());
    $this->actingAs($requester)->post(route('newlembur.store'), newlemburPayload([
        'namakaryawan' => ['Bulk Non Staff'],
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
    ]));

    $detailIds = NewLemburDetail::orderBy('id')->pluck('id')->all();
    $kadept = newlemburUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('bulkApproveForm', false)
        ->assertSee('name="detail_ids[]"', false);

    NewLemburDetail::findOrFail($detailIds[1])->update(['departement' => 'QA']);
    $this->actingAs($kadept)
        ->post(route('newlembur.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message');
    expect(NewLemburDetail::findOrFail($detailIds[0])->status)->toBe('Waiting');

    NewLemburDetail::findOrFail($detailIds[1])->update(['departement' => 'Produksi']);

    // Bulk approve harus all-or-nothing jika pilihan memiliki status yang berbeda.
    NewLemburDetail::findOrFail($detailIds[1])->update(['status' => 'Approve']);
    $this->actingAs($kadept)
        ->post(route('newlembur.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message');
    expect(NewLemburDetail::findOrFail($detailIds[0])->status)->toBe('Waiting');

    NewLemburDetail::findOrFail($detailIds[1])->update(['status' => 'Waiting']);
    $this->actingAs($kadept)
        ->post(route('newlembur.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('success', '2 pengajuan berhasil diproses menjadi Waiting List.');
    expect(NewLemburDetail::whereIn('id', $detailIds)->pluck('status')->unique()->all())->toBe(['Waiting List']);

    $hrd = newlemburUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->post(route('newlembur.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('success', '2 pengajuan berhasil diproses menjadi Approve.');
    expect(NewLemburDetail::whereIn('id', $detailIds)->pluck('status')->unique()->all())->toBe(['Approve']);
});

it('menolak jadwal karyawan yang sama jika jam mulai dan selesai sama dalam satu pengajuan', function () {
    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'namakaryawan' => ['Budi Santoso', 'Budi Santoso'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Operator', 'Operator'],
            'mulai' => [now()->subDay()->toDateString().'T08:00', now()->subDay()->toDateString().'T08:00'],
            'berakhir' => [now()->subDay()->toDateString().'T11:00', now()->subDay()->toDateString().'T11:00'],
            'istirahat' => [60, 0],
        ]))->assertSessionHasErrors('mulai.1');

    expect(NewLembur::count())->toBe(0);
});

it('mengizinkan tanggal lembur hari ini dan masa depan untuk user non-HRGA', function () {
    $user = newlemburUser();
    $today = now()->toDateString();

    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $today,
            'mulai' => [$today.'T08:00'],
            'berakhir' => [$today.'T11:00'],
        ]))->assertRedirect(route('newlembur.index'));

    $future = now()->addDay()->toDateString();
    $this->actingAs($user)
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $future,
            'mulai' => [$future.'T08:00'],
            'berakhir' => [$future.'T11:00'],
        ]))->assertRedirect(route('newlembur.index'));

    expect(NewLembur::count())->toBe(2);
});

it('mengizinkan HRGA menginput tanggal lembur hari ini', function () {
    $hrd = newlemburUser('dept', 'HRGA');

    $this->actingAs($hrd)
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => now()->toDateString(),
            'mulai' => [now()->toDateString().'T08:00'],
            'berakhir' => [now()->toDateString().'T11:00'],
        ]))->assertRedirect(route('newlembur.index'));

    expect(NewLembur::count())->toBe(1);
});

it('menolak backdate lebih dari H-1 untuk user non-HRGA', function () {
    $tgl = now()->subDays(2)->toDateString();

    $this->actingAs(newlemburUser())
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $tgl,
            'mulai' => [$tgl.'T08:00'],
            'berakhir' => [$tgl.'T11:00'],
        ]))->assertSessionHasErrors('tgllembur');

    expect(NewLembur::count())->toBe(0);
});

it('mengizinkan HRGA backdate lebih dari H-1', function () {
    $hrd = newlemburUser('dept', 'HRGA');
    $tgl = now()->subDays(5)->toDateString();

    $this->actingAs($hrd)
        ->post(route('newlembur.store'), newlemburPayload([
            'tgllembur' => $tgl,
            'mulai' => [$tgl.'T08:00'],
            'berakhir' => [$tgl.'T11:00'],
        ]))->assertRedirect(route('newlembur.index'));

    expect(NewLembur::count())->toBe(1);
});

it('melarang pengaju mengedit pengajuan milik user lain di departemen sama', function () {
    // Dua pengaju berbeda di departemen yang sama.
    $userA = newlemburUser('user', 'Produksi');
    $userB = newlemburUser('user', 'Produksi');

    $this->actingAs($userA)->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();

    expect($header->created_by)->toBe($userA->id);

    // userB mencoba mengedit pengajuan milik userA (status Waiting) -> ditolak.
    $this->actingAs($userB)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Siti Aminah'],
        'jabatan' => ['Operator'],
        'istirahat' => [0],
        'status' => null,
    ]))->assertRedirect(route('newlembur.index'))
        ->assertSessionHas('access_denied_message', 'Anda hanya dapat mengubah pengajuan yang Anda buat sendiri.');

    expect($header->fresh()->details()->first()->namakaryawan)->toBe('Budi Santoso');

    $this->actingAs($userB)
        ->followingRedirects()
        ->get(route('newlembur.edit', $header->id))
        ->assertOk()
        ->assertSee('id="accessDeniedModal"', false)
        ->assertSee('Anda hanya dapat mengubah pengajuan yang Anda buat sendiri.');
});

it('pengaju dapat melihat pengajuan milik user lain di departemen yang sama', function () {
    $userA = newlemburUser('user', 'Produksi');
    $userB = newlemburUser('user', 'Produksi');

    $this->actingAs($userA)->post(route('newlembur.store'), newlemburPayload());

    // userB tetap bisa melihat daftar departemen Produksi,
    // termasuk pengajuan milik userA (yang tidak bisa dieditnya).
    $this->actingAs($userB)
        ->get(route('newlembur.index'))
        ->assertOk()
        ->assertSee('Budi Santoso');
});

it('kadept yang membuat lembur langsung berstatus Waiting List', function () {
    $kadept = newlemburUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->post(route('newlembur.store'), newlemburPayload())
        ->assertRedirect(route('newlembur.index'));

    expect(NewLembur::firstOrFail()->details()->first()->status)->toBe('Waiting List');
});

it('HRD yang membuat lembur langsung berstatus Waiting List', function () {
    $hrd = newlemburUser('dept', 'HRGA');

    $this->actingAs($hrd)
        ->post(route('newlembur.store'), newlemburPayload())
        ->assertRedirect(route('newlembur.index'));

    expect(NewLembur::firstOrFail()->details()->first()->status)->toBe('Waiting List');
});

it('dept yang membuat lembur tetap berstatus Waiting', function () {
    $dept = newlemburUser('dept', 'Produksi');

    $this->actingAs($dept)
        ->post(route('newlembur.store'), newlemburPayload())
        ->assertRedirect(route('newlembur.index'));

    expect(NewLembur::firstOrFail()->details()->first()->status)->toBe('Waiting');
});

it('dept dapat mengedit pengajuannya sendiri saat Waiting', function () {
    $dept = newlemburUser('dept', 'Produksi');

    $this->actingAs($dept)->post(route('newlembur.store'), newlemburPayload());
    $header = NewLembur::firstOrFail();

    $this->actingAs($dept)->put(route('newlembur.update', $header->id), newlemburPayload([
        'namakaryawan' => ['Siti Aminah'],
        'jabatan' => ['Operator'],
        'istirahat' => [30],
        'pemberiperintah' => 'Pak Budi',
        'status' => null,
    ]))->assertRedirect(route('newlembur.index'));

    $detail = $header->fresh()->details()->first();
    expect($detail->namakaryawan)->toBe('Siti Aminah')
        ->and($header->fresh()->created_by)->toBe($dept->id)
        ->and($header->fresh()->pemberiperintah)->toBe('Manajer HRD');
});
