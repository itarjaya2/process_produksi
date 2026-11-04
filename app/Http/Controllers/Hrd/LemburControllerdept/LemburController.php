<?php

namespace App\Http\Controllers\Hrd\LemburControllerdept;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Lembur;
use Illuminate\Http\Request;
use DateTime;

class LemburController extends Controller
{
    
    public function indexapprove(Request $request){
    $query = Lembur::query();
    $karyawan = Karyawan::all();
    $applyPagination = true; // Variable untuk menentukan apakah paginasi akan diterapkan

    // Filter berdasarkan pencarian ID atau produk
    if ($request->has('search')) {
        $searchValue = $request->input('search');
        $query->where(function($q) use ($searchValue) {
            $q->where('id', $searchValue)
              ->orWhere('namakaryawan', 'like', '%' . $searchValue . '%')
              ->orWhere('departement', 'like', '%' . $searchValue . '%');
        });
    }
    $query->where('status', 'Approve');

    // Terapkan pengurutan berdasarkan ID secara descending
    $query->orderByDesc('id');
     if ($request->has('tgl_mulai') && $request->has('tgl_akhir')) {
        $tglMulai = $request->input('tgl_mulai');
        $tglAkhir = $request->input('tgl_akhir');
        $query->where('status', 'Approve')
              ->whereBetween('tgllembur', [$tglMulai, $tglAkhir]);
        // Nonaktifkan paginasi jika ada filter
        $applyPagination = false;
    }
     if ($request->has('departement')) {
        $departement = $request->input('departement');
        if ($departement !== 'ALL') {
            // Gunakan JSON_CONTAINS untuk memeriksa apakah departemen yang diminta ada dalam data JSON
            $query->whereRaw('JSON_CONTAINS(departement, ?)', ['"' . $departement . '"']);
        }
    }
    // Terapkan paginasi jika tidak ada filter
    $lemburs = $applyPagination ? $query->orderByDesc('id')->paginate(10) : $query->get();

    return view('role.hrd.lembur.lemburdept.listapprove', compact('lemburs', 'karyawan', 'applyPagination'));
    }
    
    
    public function indexdeclined(Request $request){
    // Memulai query pada model Lembur
    $query = Lembur::query();
    
    // Memeriksa apakah ada parameter pencarian dalam request
    if ($request->has('search')) {
        
        $query->where(function($q) use ($searchValue) {
            $q->where('id', $searchValue)
              ->orWhere('namakaryawan', 'like', '%' . $searchValue . '%')
              ->orWhere('departement', 'like', '%' . $searchValue . '%');
        });
    }

    // Mengurutkan hasil query berdasarkan id secara descending
    $query->orderByDesc('id');

    // Menambahkan kondisi untuk status 'Declined'
    $query->where('status', 'Declined');

    // Melakukan paginasi hasil query
    $lemburs = $query->paginate(10);
    
    // Mengembalikan tampilan dengan data lembur yang telah difilter
    return view('role.hrd.lembur.lemburdept.listdeclined', compact('lemburs'));
}
    public function indexrevisi(Request $request){
    // Memulai query pada model Lembur
    $query = Lembur::query();
    
    // Memeriksa apakah ada parameter pencarian dalam request
    if ($request->has('search')) {
        
        $query->where(function($q) use ($searchValue) {
            $q->where('id', $searchValue)
              ->orWhere('namakaryawan', 'like', '%' . $searchValue . '%')
              ->orWhere('departement', 'like', '%' . $searchValue . '%');
        });
    }

    // Mengurutkan hasil query berdasarkan id secara descending
    $query->orderByDesc('id');

    // Menambahkan kondisi untuk status 'Declined'
    $query->where('status', 'Revisi');

    // Melakukan paginasi hasil query
    $lemburs = $query->paginate(10);
    
    // Mengembalikan tampilan dengan data lembur yang telah difilter
    return view('role.hrd.lembur.lemburdept.listrevisi', compact('lemburs'));
}
    
    
    public function index1(Request $request){
    $query = Lembur::query();
    $karyawan = Karyawan::all();
    $applyPagination = true; // Variable untuk menentukan apakah paginasi akan diterapkan
    
       $status = $request->input('status', null);
        if ($status) {
            $query->where('status', $status);
        }
         
        $departement = $request->input('departement', null);
        if ($departement) {
        // Gunakan whereJsonContains untuk mencari nilai di dalam kolom JSON
        $query->whereJsonContains('departement', $departement);
    }


    // Filter berdasarkan pencarian ID atau produk
    if ($request->has('search')) {
        $searchValue = $request->input('search');

        $query->where(function($q) use ($searchValue) {
            $q->where('id', $searchValue)
              ->orWhere('namakaryawan', 'like', '%' . $searchValue . '%')
              ->orWhere('departement', 'like', '%' . $searchValue . '%');
        });
    }

    


    // Terapkan pengurutan berdasarkan ID secara descending
    $query->orderByDesc('id');
    
    $query->whereIn('status', ['Waiting List','Revisi','Declined','Approve']);

    
    
     if ($request->has('tgl_mulai') && $request->has('tgl_akhir')) {
        $tglMulai = $request->input('tgl_mulai');
        $tglAkhir = $request->input('tgl_akhir');
        
        $query->where('status', 'Approve')
              ->whereBetween('tgllembur', [$tglMulai, $tglAkhir]);
        $applyPagination = false;
    }

    // Terapkan paginasi jika tidak ada filter
    $lemburs = $applyPagination ? $query->paginate(10) : $query->get();


    return view('role.hrd.lembur.lemburdept.listlemburhrd',compact('lemburs','karyawan','applyPagination','status'));
    }
    
    public function index(Request $request)
{
    $query = Lembur::query();
    $applyPagination = true;
    $karyawan = Karyawan::all();

    // filter berdasarkan departemen user login
    $userDepartement = auth()->user()->departement;
    $query->whereJsonContains('departement', $userDepartement);

    // filter pencarian nama (JSON)
    if ($request->has('search')) {
        $searchValue = strtoupper($request->input('search'));

        // cari record lembur yang JSON-nya mengandung nama tersebut
        $query->whereRaw("JSON_CONTAINS(namakaryawan, JSON_QUOTE(?), '$')", [$searchValue]);
        $applyPagination = false;
    }

    // filter tanggal lembur
    if ($request->has('tgl_mulai') && $request->has('tgl_akhir')) {
        $tglMulai = $request->input('tgl_mulai');
        $tglAkhir = $request->input('tgl_akhir');
        $query->whereBetween('tgllembur', [$tglMulai, $tglAkhir]);
        $applyPagination = false;
    }

    $query->orderByDesc('id');
    $lemburs = $applyPagination ? $query->paginate(5) : $query->get();

    // 🔽 hanya ambil nama yg cocok di setiap record
    if ($request->has('search')) {
        $searchValue = strtoupper($request->input('search'));

        $lemburs = $lemburs->map(function ($item) use ($searchValue) {
            $namas = json_decode($item->namakaryawan, true);
            $jabatans = json_decode($item->jabatan, true);
            $departements = json_decode($item->departement, true);
            $mulais = json_decode($item->mulai, true);
            $istirahats = json_decode($item->istirahat, true);
            $berakhirs = json_decode($item->berakhir, true);
            $hasillemburs = json_decode($item->hasillembur, true);
            $totaljams = json_decode($item->totaljam, true);
            $keteranganpekerjaans = json_decode($item->keteranganpekerjaan, true);
            $units = json_decode($item->unit, true);
            $pekerjaans = json_decode($item->pekerjaan, true);

            // buat array gabungan dulu
            $combined = array_map(null, $namas, $jabatans, $departements, $mulais, $istirahats, $berakhirs, $hasillemburs, $totaljams, $keteranganpekerjaans, $units, $pekerjaans);

            // filter hanya baris yang namanya sama persis dengan search
            $filtered = array_filter($combined, function ($row) use ($searchValue) {
                return strtoupper($row[0]) === $searchValue;
            });

            // decode ulang hasil filter ke JSON agar view tidak error
            $filtered = array_map(fn($row) => array_values($row), $filtered);

            // update nilai JSON di objek agar view tetap bisa decode seperti biasa
            $item->namakaryawan = json_encode(array_column($filtered, 0));
            $item->jabatan = json_encode(array_column($filtered, 1));
            $item->departement = json_encode(array_column($filtered, 2));
            $item->mulai = json_encode(array_column($filtered, 3));
            $item->istirahat = json_encode(array_column($filtered, 4));
            $item->berakhir = json_encode(array_column($filtered, 5));
            $item->hasillembur = json_encode(array_column($filtered, 6));
            $item->totaljam = json_encode(array_column($filtered, 7));
            $item->keteranganpekerjaan = json_encode(array_column($filtered, 8));
            $item->unit = json_encode(array_column($filtered, 9));
            $item->pekerjaan = json_encode(array_column($filtered, 10));

            return $item;
        });
    }

    return view('role.hrd.lembur.lemburdept.listlembur', compact('lemburs', 'karyawan', 'applyPagination'));
}

    
    public function store(Request $request){
        // Validasi jika namakaryawan sudah diinput di hari yang sama
        foreach ($request->namakaryawan as $namakaryawan) {
            $existingLembur = Lembur::whereJsonContains('namakaryawan', $namakaryawan)
                ->whereDate('tgllembur', $request->tgllembur)
                ->first();
        
            if ($existingLembur) {
                return redirect()->back()->withErrors([
                    'namakaryawan' => 'Karyawan ' . $namakaryawan . ' sudah diinput pada hari ini.'
                ]);
            }
        }

    
        // Proses penyimpanan data
        $lembur = new Lembur;
        $lembur->tgllembur = $request->tgllembur;
        $lembur->departement = json_encode($request->departement);
        $lembur->namakaryawan = json_encode($request->namakaryawan);
        $lembur->jabatan = json_encode($request->jabatan);
        $lembur->mulai = json_encode($request->mulai);
        $lembur->istirahat = json_encode($request->istirahat);
        $lembur->berakhir = json_encode($request->berakhir);
        
        $totalMenitArray = [];
        foreach ($request->mulai as $key => $mulai) {
            $mulaiObj = new DateTime($mulai);
            $berakhirObj = new DateTime($request->berakhir[$key]);
            $istirahat = $request->istirahat[$key]; // Waktu istirahat dalam menit
            $diff = $mulaiObj->diff($berakhirObj); // Selisih waktu mulai dan berakhir
    
            // Menghitung total menit
            $totalMenit = (($diff->h * 60) + $diff->i) - $istirahat;
    
            // Mengonversi total menit menjadi format "hh:mm"
            $totalJam = sprintf('%02d:%02d', floor($totalMenit / 60), $totalMenit % 60);
    
            // Menyimpan total jam ke dalam array
            $totalMenitArray[] = $totalJam;
        }
        // Mengencode total jam sebagai JSON
        $lembur->totaljam = json_encode($totalMenitArray);
        $lembur->pekerjaan = json_encode($request->pekerjaan);
        $lembur->keteranganpekerjaan = json_encode($request->keteranganpekerjaan);
        $lembur->hasillembur = json_encode($request->hasillembur);
        $lembur->unit= json_encode($request->unit);
        $lembur->pemberiperintah = $request->pemberiperintah;
        $lembur->status = $request->status;
        $lembur->save();
        
        return redirect()->back();
    }

    public function edit($id){
        $lembur = Lembur::find($id);
        return view('role.hrd.lembur.lemburdept.editlembur',compact('lembur'));
    }

    public function update(Request $request, $id){
        $lembur = Lembur::find($id);
        $lembur->departement = json_encode($request->departement);
        $lembur->namakaryawan = json_encode($request->namakaryawan);
        $lembur->jabatan = json_encode($request->jabatan);
        $lembur->mulai = json_encode($request->mulai);
        $lembur->istirahat = json_encode($request->istirahat);
        $lembur->berakhir = json_encode($request->berakhir);
        
        $totalMenitArray = [];
    foreach ($request->mulai as $key => $mulai) {
        $mulaiObj = new DateTime($mulai);
        $berakhirObj = new DateTime($request->berakhir[$key]);
        $istirahat = $request->istirahat[$key]; // Waktu istirahat dalam menit
        $diff = $mulaiObj->diff($berakhirObj); // Selisih waktu mulai dan berakhir

        // Menghitung total menit
        $totalMenit = (($diff->h * 60) + $diff->i) - $istirahat;

        // Mengonversi total menit menjadi format "hh:mm"
        $totalJam = sprintf('%02d:%02d', floor($totalMenit / 60), $totalMenit % 60);

        // Menyimpan total jam ke dalam array
        $totalMenitArray[] = $totalJam;
    }
    // Mengencode total jam sebagai JSON
        $lembur->totaljam = json_encode($totalMenitArray);
        $lembur->pekerjaan = json_encode($request->pekerjaan);
        $lembur->keteranganpekerjaan = json_encode($request->keteranganpekerjaan);
        $lembur->hasillembur = json_encode($request->hasillembur);
        $lembur->unit= json_encode($request->unit);
        $lembur->save();
        $request->session()->flash('success', 'Data lembur berhasil diperbarui.');
        return redirect()->back();
    }

    public function getdatakaryawan($kodekar)
    {
        $karyawan = Karyawan::where('nama', $kodekar)->first();
        if ($karyawan) {
            return response()->json(['jabatan' => $karyawan->jabatan, 'departement' => $karyawan->departement]);
        } else {
            return response()->json(['error' => 'Data customer tidak ditemukan.'], 404);
        }
    }
    
    public function destroy($id){
        $lembur = Lembur::findOrFail($id);
        $lembur-> delete();
        return redirect()->back();
    }
    
    public function updateStatusdepthrd(Request $request, $id)
    {
        $newStatus = $request->input('newStatus');
        $newNote = $request->input('note');
        $lembur = Lembur::find($id);
        if (!$lembur) {
            return redirect()->back()->with('error', 'Materialrequest tidak ditemukan.');
        }
        $lembur->status = $newStatus;
        $lembur->note = $newNote;
        $lembur->save();
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }
    
}
