<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class BarangRusakController extends Controller
{
    public function barangRusak(Request $request)
    {
    // 1. Tangkap input pencarian dari frontend (?search=...)
    $search = $request->input('search');

    // 2. Query dasar untuk logsRusak dengan kondisi 'Rusak' atau 'Dalam Perbaikan'
    $queryRusak = Inventory::whereIn('kondisi', ['Rusak', 'Dalam Perbaikan']);

    // JIKA USER MELAKUKAN PENCARIAN (Ketik manual / Hasil Scan Barcode)
    if ($search) {
        // Trim untuk menghapus spasi liar yang kadang terbawa saat kamera melakukan scan QR
        $cleanSearch = trim($search); 

        $queryRusak->where(function($q) use ($cleanSearch) {
            $q->where('nama_barang', 'LIKE', '%' . $cleanSearch . '%')
            // Diubah menggunakan LIKE agar jika user mengetik sebagian ID Barcode tetap muncul,
            // namun tetap instan mendeteksi hasil scan QR yang presisi.
            ->orWhere('id_barcode', 'LIKE', '%' . $cleanSearch . '%'); 
        });
    }

        // Eksekusi query logsRusak setelah difilter
        $logsRusak = $queryRusak->orderBy('updated_at', 'desc')->get();

        // ======================================================================
        // LOGIKA ASLI SEBELUMNYA (TETAP DIKEEPIN / TIDAK BERUBAH)
        // ======================================================================
        $dalamPerbaikanList = Inventory::where('kondisi', 'Dalam Perbaikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        $totalRusak = Inventory::where('kondisi', 'Rusak')->count();
        $rusakHariIni = Inventory::where('kondisi', 'Rusak')
            ->whereDate('updated_at', \Carbon\Carbon::today())
            ->count();
        $dalamPerbaikan = $dalamPerbaikanList->count();
        $totalBiaya = Inventory::sum('biaya_perbaikan') ?? 0;

        return Inertia::render('BarangRusak/index', [
            'title' => 'Barang Rusak & Perbaikan',
            'logsRusak' => $logsRusak,
            'dalamPerbaikanList' => $dalamPerbaikanList,
            'filters' => $request->only(['search']), // Mengirim balik status filter saat ini (opsional untuk frontend)
            'stats' => [
                'totalRusak' => $totalRusak,
                'rusakHariIni' => $rusakHariIni,
                'dalamPerbaikan' => $dalamPerbaikan,
                'totalBiaya' => (float) $totalBiaya,
            ]
        ]);
    }

   public function fetchBarangByRuangan($ruangan)
{
    // Ambil data barang berdasarkan ruangan (Case-Insensitive)
    $barang = Inventory::whereRaw('LOWER(lokasi) = ?', [strtolower($ruangan)])
        ->where(function($query) {
            $query->whereIn('kondisi', ['Normal', 'normal']) // Jika tertulis Normal / normal
                  ->orWhereNull('kondisi')                   // Jika kolomnya NULL
                  ->orWhere('kondisi', '');                  // Jika kolomnya string kosong ""
        })
        ->get(['id', 'nama_barang', 'id_barcode']);

    return response()->json($barang);
}

    public function storeLogBarangRusak(Request $request)
{
    $request->validate([
        // UBAH 'exists:inventories,id' MENJADI 'exists:inventory,id'
        'barang_id' => 'required|exists:inventory,id',
        'kondisi'   => 'required|in:Rusak,Rusak Parah',
    ]);

    // Cari barangnya berdasarkan ID
    $barang = Inventory::findOrFail($request->barang_id);

    // Update kondisi barang tersebut sesuai pilihan dropdown ke-4
    $barang->update([
        'kondisi' => $request->kondisi,
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Aset berhasil didaftarkan ke log kerusakan.');
}

    // update kondisi barang
   public function updateKondisi(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'required|in:Rusak,Dalam Perbaikan,Normal'
        ]);

        $inventory = Inventory::findOrFail($id);
        $inventory->update([
            'kondisi' => $request->kondisi
        ]);

        // Mengirim session flash 'success' ke frontend
        return redirect()->back()->with('success', 'Kondisi aset berhasil diperbarui!');
    }

    // update perbaikan
    public function prosesPembayaran(Request $request, $id)
    {
        // 1. Validasi input yang masuk
        $request->validate([
            'status_pembayaran' => 'required|in:selesai,gagal',
            'kondisi'           => 'required|in:Normal,Rusak Parah',
            'biaya_perbaikan'   => 'nullable|numeric',
        ]);

        // 2. Cari data inventaris berdasarkan ID
        $inventory = Inventory::findOrFail($id);

        // 3. Update data ke database
        $inventory->update([
            'kondisi'         => $request->kondisi,
            // Jika statusnya selesai gunakan biaya dari input, jika gagal set ke 0 atau NULL
            'biaya_perbaikan' => $request->status_pembayaran === 'selesai' ? $request->biaya_perbaikan : 0,
        ]);

        // 4. Kembali ke halaman sebelumnya dengan membawa sinyal sukses
        return redirect()->back()->with('success', 'Data pembayaran dan status aset berhasil disimpan!');
    }
}