<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class LokasiBarangController extends Controller
{
   public function lokasiBarang(Request $request)
{
    // 1. Ambil query pencarian dan filter dari request
    $search = $request->input('search');
    $selectedGedung = $request->input('gedung');
    $selectedLokasi = $request->input('lokasi'); 

    // 2. Query Utama dengan filter dinamis
    $query = Inventory::query();

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('nama_barang', 'like', "%{$search}%")
              ->orWhere('id_barcode', 'like', "%{$search}%");
        });
    }

    if ($selectedGedung) {
        $query->where('nama_gedung', $selectedGedung);
    }

    if ($selectedLokasi) {
        $query->where('lokasi', $selectedLokasi);
    }

    // --- PERBAIKAN: CLONE QUERY DI SINI SAAT MASIH BERSIH DARI MODIFIKASI COUNT ---
    $queryUntukStatistik = clone $query;

    // Ambil data hasil filter dengan pagination (10 data per halaman)
    $inventories = $query->latest('id')->paginate(10)->withQueryString();

    // 3. Kalkulasi data statistik menggunakan query yang sudah di-clone dengan aman
    $totalBarang = $queryUntukStatistik->count();
    $totalGedungAktif = $selectedGedung ? $selectedGedung : 'Semua Gedung';
    
    // Gunakan clone baru lagi untuk menghitung jumlah ruangan agar tidak merusak query utama
    $jumlahRuangan = (clone $queryUntukStatistik)->whereNotNull('lokasi')->distinct()->count('lokasi');

    // Menghitung kondisi barang (Baik / Rusak) dari data state dasar yang bersih
    $countBaik = (clone $queryUntukStatistik)->where(function ($q) {
        $q->where('kondisi', 'like', '%Baik%')
          ->orWhere('kondisi', 'like', '%Normal%')
          ->orWhereNull('kondisi')       
          ->orWhere('kondisi', '=', ''); 
    })->count();
    
    $countRusak = (clone $queryUntukStatistik)->where('kondisi', 'like', '%Rusak%')->count();

    // 4. Ambil daftar unik untuk list opsi select-option di UI
    $listGedung = Inventory::whereNotNull('nama_gedung')->distinct()->pluck('nama_gedung');
    
    $listRuanganQuery = Inventory::whereNotNull('lokasi');
    if ($selectedGedung) {
        $listRuanganQuery->where('nama_gedung', $selectedGedung);
    }
    $listRuangan = $listRuanganQuery->distinct()->pluck('lokasi');

    // 5. Kirim data ke Inertia Vue Component
    return Inertia::render('LokasiBarang/index', [
        'title' => 'Manajemen Lokasi Barang',
        'inventories' => $inventories,
        'filters' => [
            'search' => $search,
            'gedung' => $selectedGedung,
            'lokasi' => $selectedLokasi,
        ],
        'stats' => [
            'nama_gedung' => $totalGedungAktif,
            'jumlah_ruangan' => $jumlahRuangan . ' Ruangan',
            'jumlah_barang' => $totalBarang . ' Barang',
            'kondisi' => "Baik: {$countBaik} | Rusak: {$countRusak}"
        ],
        'listGedung' => $listGedung,
        'listRuangan' => $listRuangan
    ]);
}

    // update data
    public function update(Request $request, $id)
    {
        $barang = Inventory::findOrFail($id);

        // 1. Validasi input teks biasa
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_barcode'  => 'nullable|string|max:255',
            'nama_gedung' => 'required|string',
            'lokasi'      => 'required|string',
        ]);

        // 2. Siapkan data teks untuk diupdate
        $dataUpdate = [
            'nama_barang' => $request->nama_barang,
            'id_barcode'  => $request->id_barcode,
            'nama_gedung' => $request->nama_gedung,
            'lokasi'      => $request->lokasi,
        ];

        // 3. Logika Simpan Foto Khusus Laravel 12
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            if ($file && $file->isValid()) {
                
                // Hapus foto lama jika sebelumnya ada di database & storage
                if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
                    Storage::disk('public')->delete($barang->foto);
                }

                // Ambil ekstensi asli berkas (misal: jpg, png, webp)
                $ekstensi = $file->getClientOriginalExtension();
                
                // Susun nama file kustom sesuai keinginan Anda
                $namaFileKustom = 'barang_' . $barang->id . '_' . time() . '.' . $ekstensi;

                // Tentukan lokasi absolut folder tujuan di server: storage/app/public/uploads/barang
                $targetFolderAbsolut = storage_path('app/public/uploads/barang');

                // Pindahkan file secara native (Cara ini mem-bypass error Flysystem Adapter Laravel 12)
                $file->move($targetFolderAbsolut, $namaFileKustom);
                
                // Path yang disimpan ke database agar tetap sinkron dengan sistem asset() Anda
                $dataUpdate['foto'] = 'uploads/barang/' . $namaFileKustom;
            }
        }

        // 4. Eksekusi update data ke Database
        $barang->update($dataUpdate);

        // 5. Berikan respon balik ke Inertia
        return redirect()->back();
    }

    // hapus data
    public function destroy($id)
    {
        // PROTEKSI SISI SERVER: Pastikan hanya admin yang bisa mengeksekusi
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus data ini.');
        }

        $barang = Inventory::findOrFail($id);

        // Hapus file fisik foto di storage terlebih dahulu agar tidak jadi sampah server
        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }

        // Hapus data dari database
        $barang->delete();

        return redirect()->back();
    }
}