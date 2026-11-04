<?php

use App\Services\LemburKategoriService;
use Carbon\Carbon;

function lemburKategoriService(): LemburKategoriService
{
    return new LemburKategoriService();
}

test('non staff hari biasa 6 jam 59 menit masuk L1', function () {
    $mulai = Carbon::parse('2026-11-02 17:00'); // Senin
    $berakhir = Carbon::parse('2026-11-02 23:59');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('L1')
        ->and($result['total_menit'])->toBe(419);
});

test('non staff hari biasa tepat 7 jam masuk S4', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-03 00:00');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('S4');
});

test('non staff hari biasa 7 jam 1 menit terpecah menjadi S4 + L1', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-03 00:01');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('S4 + L1');
});

test('staff hari biasa 5 sampai 7 jam masuk S4', function () {
    $service = lemburKategoriService();

    $mulai = Carbon::parse('2026-11-02 17:00');
    $limaJam = $service->determine($mulai, (clone $mulai)->addHours(5), 0, 'staff', 'Andi');
    $tujuhJam = $service->determine($mulai, (clone $mulai)->addHours(7), 0, 'staff', 'Andi');

    expect($limaJam['kategori'])->toBe('S4')
        ->and($tujuhJam['kategori'])->toBe('S4');
});

test('staff hari biasa di bawah 5 jam masuk L1 dan di atas 7 jam terpecah S4 + L1', function () {
    $service = lemburKategoriService();
    $mulai = Carbon::parse('2026-11-02 17:00');

    $empatJam = $service->determine($mulai, (clone $mulai)->addHours(4), 0, 'staff', 'Andi');
    $delapanJam = $service->determine($mulai, (clone $mulai)->addHours(8), 0, 'staff', 'Andi');

    expect($empatJam['kategori'])->toBe('L1')
        ->and($delapanJam['kategori'])->toBe('S4 + L1');
});

test('hari minggu tepat 7 jam masuk LM', function () {
    $mulai = Carbon::parse('2026-11-01 17:00'); // Minggu
    $berakhir = Carbon::parse('2026-11-02 00:00');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('LM')
        ->and($result['is_minggu'])->toBeTrue();
});

test('hari minggu di bawah 7 jam masuk L1', function () {
    $mulai = Carbon::parse('2026-11-01 17:00');
    $berakhir = Carbon::parse('2026-11-01 23:00');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('L1');
});

test('nama karyawan khusus masuk L2 walau durasi di bawah 7 jam', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-02 19:00');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Sodiqin');

    expect($result['kategori'])->toBe('L2')
        ->and($result['is_khusus'])->toBeTrue();
});

test('konversi menit ke desimal', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-02 18:45');

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['jam_desimal'])->toBe(1.75);
});

test('non staff 9 jam terpecah menjadi S4 (7 jam) + L1 (2 jam)', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-03 02:00'); // 9 jam

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('S4 + L1')
        ->and($result['segments'])->toHaveCount(2)
        ->and($result['segments'][0])->toMatchArray(['kategori' => 'S4', 'menit' => 420])
        ->and($result['segments'][1])->toMatchArray(['kategori' => 'L1', 'menit' => 120]);
});

test('staff 9 jam terpecah menjadi S4 (7 jam) + L1 (2 jam)', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-03 02:00'); // 9 jam

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'staff', 'Andi');

    expect($result['kategori'])->toBe('S4 + L1')
        ->and($result['segments'])->toHaveCount(2);
});

test('karyawan khusus 9 jam terpecah menjadi S4 + L2', function () {
    $mulai = Carbon::parse('2026-11-02 17:00');
    $berakhir = Carbon::parse('2026-11-03 02:00'); // 9 jam

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Sodiqin');

    expect($result['kategori'])->toBe('S4 + L2')
        ->and($result['segments'][1]['kategori'])->toBe('L2');
});

test('hari minggu 9 jam terpecah menjadi LM (7 jam) + L1 (2 jam)', function () {
    $mulai = Carbon::parse('2026-11-01 17:00'); // Minggu
    $berakhir = Carbon::parse('2026-11-02 02:00'); // 9 jam

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Andi');

    expect($result['kategori'])->toBe('LM + L1')
        ->and($result['segments'])->toHaveCount(2)
        ->and($result['segments'][0])->toMatchArray(['kategori' => 'LM', 'menit' => 420])
        ->and($result['segments'][1])->toMatchArray(['kategori' => 'L1', 'menit' => 120]);
});

test('hari minggu 9 jam karyawan khusus terpecah menjadi LM + L2', function () {
    $mulai = Carbon::parse('2026-11-01 17:00');
    $berakhir = Carbon::parse('2026-11-02 02:00'); // 9 jam

    $result = lemburKategoriService()->determine($mulai, $berakhir, 0, 'nonstaff', 'Sodiqin');

    expect($result['kategori'])->toBe('LM + L2');
});

test('hari besar memakai aturan LM dengan kode LH', function () {
    $service = lemburKategoriService();
    $mulai = Carbon::parse('2026-11-02 17:00'); // Senin

    $tujuhJam = $service->determine($mulai, (clone $mulai)->addHours(7), 0, 'nonstaff', 'Andi', true);
    $sembilanJam = $service->determine($mulai, (clone $mulai)->addHours(9), 0, 'nonstaff', 'Sodiqin', true);

    expect($tujuhJam['kategori'])->toBe('LH')
        ->and($tujuhJam['is_hari_besar'])->toBeTrue()
        ->and($sembilanJam['kategori'])->toBe('LH + L2')
        ->and($sembilanJam['segments'][0])->toMatchArray(['kategori' => 'LH', 'menit' => 420])
        ->and($sembilanJam['segments'][1])->toMatchArray(['kategori' => 'L2', 'menit' => 120]);
});

test('durasi tiap segmen dipetakan ke kolom export kategori terpisah', function () {
    $service = lemburKategoriService();
    $start = Carbon::parse('2026-11-02 17:00');
    $regularShift = $service->determine($start, (clone $start)->addHours(9), 0, 'nonstaff', 'Andi');
    $specialShift = $service->determine($start, (clone $start)->addHours(2), 0, 'nonstaff', 'Sodiqin');

    expect($service->segmentHoursByCategory($regularShift['segments']))->toBe([
        'L1' => 2.0,
        'L2' => 0.0,
        'LM' => 0.0,
        'LH' => 0.0,
        'S4' => 7.0,
    ])->and($service->segmentHoursByCategory($specialShift['segments']))->toBe([
        'L1' => 0.0,
        'L2' => 2.0,
        'LM' => 0.0,
        'LH' => 0.0,
        'S4' => 0.0,
    ]);
});

test('export menampilkan jam L1 L2 dan penanda untuk LM LH S4', function () {
    $service = lemburKategoriService();
    $start = Carbon::parse('2026-11-01 08:00');
    $sunday = $service->determine($start, (clone $start)->addHours(9), 0, 'nonstaff', 'Andi');
    $regular = $service->determine(
        Carbon::parse('2026-11-02 08:00'),
        Carbon::parse('2026-11-02 17:20'),
        0,
        'nonstaff',
        'Andi'
    );
    $holiday = $service->determine(
        Carbon::parse('2026-11-02 08:00'),
        Carbon::parse('2026-11-02 15:00'),
        0,
        'nonstaff',
        'Andi',
        true
    );

    expect($service->exportValuesByCategory($sunday['segments']))->toBe([
        'L1' => 2.0,
        'L2' => 0.0,
        'LM' => 1,
        'LH' => 0,
        'S4' => 0,
    ])->and($service->exportValuesByCategory($regular['segments']))->toBe([
        'L1' => 2.33,
        'L2' => 0.0,
        'LM' => 0,
        'LH' => 0,
        'S4' => 1,
    ])->and($service->exportValuesByCategory($holiday['segments']))->toBe([
        'L1' => 0.0,
        'L2' => 0.0,
        'LM' => 0,
        'LH' => 1,
        'S4' => 0,
    ]);
});
