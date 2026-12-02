<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * LemburKategoriService
 *
 * Logika bisnis untuk menentukan kategori lembur (L1 / L2 / LM / LH / S4)
 * berdasarkan durasi, hari pelaksanaan, golongan, dan nama karyawan.
 *

 */
class LemburKategoriService
{
    public const EXPORT_CATEGORY_CODES = ['L1', 'L2', 'LM', 'LH', 'S4'];

    // ── Kode kategori lembur, dihitung on-the-fly oleh service ──
    public const KATEGORI_L1 = 'L1'; // Lembur umum di bawah 7 jam
    public const KATEGORI_L2 = 'L2'; // Lembur karyawan khusus di bawah 7 jam
    public const KATEGORI_LM = 'LM'; // Lembur tepat 7 jam di hari Minggu
    public const KATEGORI_LH = 'LH'; // Lembur tepat 7 jam pada libur hari besar
    public const KATEGORI_S4 = 'S4'; // Longshift (hari biasa)

    // ── Golongan karyawan ──
    public const GOLONGAN_NONSTAFF = 'nonstaff';
    public const GOLONGAN_STAFF = 'staff';

    /**
     * Daftar nama karyawan khusus kategori L2.
     * Nama dinormalisasi ke huruf kecil tanpa spasi berlebih.
     */
    private const KARYAWAN_KHUSUS = [
        'bambang',
        'nuruf affandi',
        'sodiqin',
    ];

    private const MENIT_PER_JAM = 60;
    private const MENIT_7_JAM = 7 * self::MENIT_PER_JAM;   // 420 menit = 7 jam
    private const S4_STAFF_MIN = 5 * self::MENIT_PER_JAM;   // 300 menit = 5 jam (batas bawah S4 staff)

    /**
     * Tentukan kategori lembur untuk satu baris karyawan.
     *
     * Kategori bisa lebih dari satu (mis. 9 jam = S4 untuk 7 jam + L1 untuk 2 jam),
     * sehingga hasil mengembalikan daftar segmen beserta string gabungannya.
     *
     * @param Carbon      $mulai     Waktu mulai lembur.
     * @param Carbon      $berakhir  Waktu selesai lembur.
     * @param int         $istirahat Durasi istirahat dalam menit.
     * @param string      $golongan  Golongan karyawan (nonstaff / staff).
     * @param string|null $nama      Nama karyawan (untuk deteksi karyawan khusus L2).
     * @param bool        $isHariBesar Penanda libur hari besar dari pengajuan.
     *
     * @return array{
     *     kategori: string,
     *     segments: array<int, array{kategori: string, menit: int, jam: float}>,
     *     total_menit: int,
     *     jam_desimal: float,
     *     is_minggu: bool,
     *     is_hari_besar: bool,
     *     is_khusus: bool
     * }
     */
    public function determine(
        Carbon $mulai,
        Carbon $berakhir,
        int $istirahat = 0,
        string $golongan = self::GOLONGAN_NONSTAFF,
        ?string $nama = null,
        bool $isHariBesar = false
    ): array {
        // Normalisasi golongan agar perbandingan tidak terpengaruh kapital/spasi.
        $golongan = $this->normalizeGolongan($golongan);

        // Durasi kerja bersih = selisih mulai-berakhir dikurangi istirahat (minimal 0).
        $menitKerja = (int) round($mulai->diffInMinutes($berakhir, false));
        $totalMenit = max(0, $menitKerja - max(0, $istirahat));
        $jamDesimal = round($totalMenit / self::MENIT_PER_JAM, 4);

        // Penanda hari dan karyawan khusus yang menentukan cabang kategori.
        $isMinggu = $mulai->isSunday();
        $isKhusus = $this->isKaryawanKhusus($nama);

        // Resolusi segmen kategori (bisa lebih dari satu untuk longshift).
        $segments = $this->resolveSegments($isMinggu, $isKhusus, $golongan, $totalMenit, $isHariBesar);

        // String gabungan untuk ditampilkan, mis. "S4 + L1".
        $kategori = implode(' + ', array_column($segments, 'kategori'));

        return [
            'kategori' => $kategori,
            'segments' => $segments,
            'total_menit' => $totalMenit,
            'jam_desimal' => $jamDesimal,
            'is_minggu' => $isMinggu,
            'is_hari_besar' => $isHariBesar,
            'is_khusus' => $isKhusus,
        ];
    }

    /**
     * Kelompokkan durasi segmen untuk kolom kategori pada file export.
     *
     * @param array<int, array{kategori: string, menit: int, jam: float}> $segments
     * @return array<string, float>
     */
    public function segmentHoursByCategory(array $segments): array
    {
        $hours = array_fill_keys(self::EXPORT_CATEGORY_CODES, 0.0);

        foreach ($segments as $segment) {
            $category = $segment['kategori'];

            if (!array_key_exists($category, $hours)) {
                throw new \LogicException('Kategori lembur '.$category.' belum memiliki kolom export.');
            }

            $hours[$category] += $segment['jam'];
        }

        return $hours;
    }

    /**
     * L1/L2 berisi jam, sedangkan LM/LH/S4 menjadi penanda kategori di export.
     *
     * @param array<int, array{kategori: string, menit: int, jam: float}> $segments
     * @return array<string, float|int>
     */
    public function exportValuesByCategory(array $segments): array
    {
        $values = $this->segmentHoursByCategory($segments);

        foreach ([self::KATEGORI_L1, self::KATEGORI_L2] as $category) {
            $values[$category] = round($values[$category], 2);
        }

        foreach ([self::KATEGORI_LM, self::KATEGORI_LH, self::KATEGORI_S4] as $category) {
            $values[$category] = $values[$category] > 0 ? 1 : 0;
        }

        return $values;
    }

    /**
     * Periksa apakah nama karyawan termasuk daftar karyawan khusus (L2).
     */
    public function isKaryawanKhusus(?string $nama): bool
    {
        $nama = $this->normalizeNama($nama);

        return $nama !== '' && in_array($nama, self::KARYAWAN_KHUSUS, true);
    }

    /**
     * Resolusi inti kategori lembur berdasarkan aturan bisnis.
     *
     * Pemecahan dua segmen berlaku untuk:
     * - Longshift (hari biasa) > 7 jam: S4 (7 jam) + L1/L2 (sisa).
     * - Lembur Minggu > 7 jam: LM (7 jam) + L1/L2 (sisa).
     * - Libur hari besar mengikuti pembagian LM, dengan kode dasar LH.
     *
     * @return array<int, array{kategori: string, menit: int, jam: float}>
     */
    private function resolveSegments(
        bool $isMinggu,
        bool $isKhusus,
        string $golongan,
        int $totalMenit,
        bool $isHariBesar = false
    ): array
    {
        // Hari besar mengikuti alokasi Minggu, tetapi memakai kode LH.
        if ($isMinggu || $isHariBesar) {
            $kategoriLibur = $isHariBesar ? self::KATEGORI_LH : self::KATEGORI_LM;

            // Add LM for staff on sunday    
            if (
                !$isHariBesar
                && $isMinggu
                && $golongan === self::GOLONGAN_STAFF
                && $totalMenit >= self::S4_STAFF_MIN
                && $totalMenit < self::MENIT_7_JAM
            ) {
                return [$this->segment(self::KATEGORI_LM, $totalMenit)];
            }

            if ($totalMenit === self::MENIT_7_JAM) {
                return [$this->segment($kategoriLibur, self::MENIT_7_JAM)];
            }

            if ($totalMenit > self::MENIT_7_JAM) {
                $sisaMenit = $totalMenit - self::MENIT_7_JAM;

                return [
                    $this->segment($kategoriLibur, self::MENIT_7_JAM),
                    $this->segment($isKhusus ? self::KATEGORI_L2 : self::KATEGORI_L1, $sisaMenit),
                ];
            }

            return [$this->segment($isKhusus ? self::KATEGORI_L2 : self::KATEGORI_L1, $totalMenit)];
        }

        // Cabang 2: hari biasa, durasi lebih dari 7 jam → S4 (7 jam) + sisa L1/L2.
        if ($totalMenit > self::MENIT_7_JAM) {
            $sisaMenit = $totalMenit - self::MENIT_7_JAM;

            return [
                $this->segment(self::KATEGORI_S4, self::MENIT_7_JAM),
                $this->segment($isKhusus ? self::KATEGORI_L2 : self::KATEGORI_L1, $sisaMenit),
            ];
        }

        // Cabang 3: hari biasa, tepat 7 jam = S4 (berlaku untuk staff & non-staff).
        if ($totalMenit === self::MENIT_7_JAM) {
            return [$this->segment(self::KATEGORI_S4, self::MENIT_7_JAM)];
        }

        // Cabang 4: hari biasa, durasi 5-7 jam untuk staff = S4.
        if ($golongan === self::GOLONGAN_STAFF && $totalMenit >= self::S4_STAFF_MIN) {
            return [$this->segment(self::KATEGORI_S4, $totalMenit)];
        }

        // Sisa kondisi (< 5 jam staff, atau non-staff < 7 jam) jatuh ke L1/L2.
        return [$this->segment($isKhusus ? self::KATEGORI_L2 : self::KATEGORI_L1, $totalMenit)];
    }

    /**
     * Bangun satu segmen kategori dengan menit dan jam desimalnya.
     *
     * @return array{kategori: string, menit: int, jam: float}
     */
    private function segment(string $kategori, int $menit): array
    {
        return [
            'kategori' => $kategori,
            'menit' => $menit,
            'jam' => round($menit / self::MENIT_PER_JAM, 4),
        ];
    }

    /**
     * Normalisasi golongan: apa pun selain "staff" dianggap "nonstaff".
     */
    private function normalizeGolongan(string $golongan): string
    {
        return strtolower(trim($golongan)) === self::GOLONGAN_STAFF
            ? self::GOLONGAN_STAFF
            : self::GOLONGAN_NONSTAFF;
    }

    /**
     * Normalisasi nama ke huruf kecil tanpa spasi berlebih.
     */
    private function normalizeNama(?string $nama): string
    {
        return strtolower(trim((string) $nama));
    }
}
