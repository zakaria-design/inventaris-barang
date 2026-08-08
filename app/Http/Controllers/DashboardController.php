<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // 1. Hitung total berdasarkan pencarian agar card statistika sinkron
        $totalBarangQuery = Inventory::query();
        if (!empty($search)) {
            $totalBarangQuery->where('nama_barang', 'like', '%' . $search . '%');
        }
        $totalBarangAll = $totalBarangQuery->count();

        // 2. Query dasar untuk tabel terkelompok (Group By)
        $query = Inventory::select(
            'nama_barang',
            DB::raw('COUNT(*) as total_stok'),
            DB::raw('MAX(tanggal_pembelian) as tanggal_pembelian'),
            DB::raw('SUM(harga) as total_nominal_aset'),
            DB::raw('MAX(kondisi) as kondisi')
        );

        if (!empty($search)) {
            $query->where('nama_barang', 'like', '%' . $search . '%');
        }

        $inventories = $query->groupBy('nama_barang')
                             ->paginate(5)
                             ->withQueryString(); 

        // 3. Ambil data akumulasi kondisi barang
        $totalRusak = Inventory::where('kondisi', 'rusak')->count();
        $totalPerbaikan = Inventory::where('kondisi', 'perbaikan')->count();

        // Kirim data langsung ke komponen Vue via Inertia
        return Inertia::render('Dashboard/index', [
            'title'          => 'Dashboard Utama',
            'inventories'    => $inventories,
            'filters'        => $request->only(['search']),
            'totalBarangAll' => $totalBarangAll,
            'totalRusak'     => $totalRusak,
            'totalPerbaikan' => $totalPerbaikan
        ]);
    }

    public function store(Request $request)
    {
        // Bersihkan titik format nominal mata uang sebelum divalidasi
        if ($request->has('total_biaya') && !empty($request->total_biaya)) {
            $cleanBiaya = str_replace('.', '', $request->total_biaya);
            $request->merge(['total_biaya' => $cleanBiaya]);
        } else {
            $request->merge(['total_biaya' => null]);
        }

        $request->validate([
            'nama_barang'       => 'required|string|max:255',
            'total_barang'      => 'required|integer|min:1',
            'jenis_transaksi'   => 'required|in:pembelian,stok',
            'tanggal_pembelian' => 'required|date',
            'total_biaya'       => 'nullable|numeric|min:0', 
            'sumber_dana'       => 'required|string|max:255',
            'bukti_transaksi'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $totalBarang = $request->total_barang;
        $totalBiaya  = $request->total_biaya ?? 0;
        $hargaSatuan = $totalBiaya > 0 ? ($totalBiaya / $totalBarang) : 0;
        
        $pathBukti = null;
        if ($request->hasFile('bukti_transaksi')) {
            $pathBukti = $request->file('bukti_transaksi')->store('bukti_transaksi', 'public');
        }

        for ($i = 0; $i < $totalBarang; $i++) {
            do {
                $angkaAcak  = str_pad(mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
                $kodeBarang = 'ZKR-' . $angkaAcak;
                $kodeSudahAda = Inventory::where('id_barcode', $kodeBarang)->exists();
            } while ($kodeSudahAda);

            Inventory::create([
                'nama_barang'       => $request->nama_barang,
                'id_barcode'        => $kodeBarang,
                'harga'             => $hargaSatuan > 0 ? $hargaSatuan : null,
                'sumber_dana'       => $request->sumber_dana,
                'tanggal_pembelian' => $request->tanggal_pembelian, 
                'bukti_transaksi'   => $pathBukti,
            ]);
        }

        return redirect()->back()->with('success', 'Transaksi berhasil disimpan satu per satu!');
    }
}