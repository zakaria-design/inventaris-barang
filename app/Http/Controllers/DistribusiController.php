<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Inertia\Inertia;

// class DistribusiController extends Controller
// {
//     public function distribusi() {
//         return Inertia::render('Distribusi', ['title' => 'Data Distribusi']);
//     }
// }

// <?php

// namespace App\Http\Controllers;

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\Inventory; 
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DistribusiController extends Controller
{
    public function index()
    {
        // Data untuk tabel (yang belum didistribusikan)
        $inventories = Inventory::whereNull('nama_gedung')
                                ->whereNull('lokasi')
                                ->get();

        // Ambil data agregat per gedung (A, B, C)
        $kapasitasMaksimal = [
            'Gedung A' => 100,
            'Gedung B' => 200,
            'Gedung C' => 200,
        ];

        $gedungData = Inventory::selectRaw('nama_gedung, COUNT(*) as total_unit')
            ->whereIn('nama_gedung', ['Gedung A', 'Gedung B', 'Gedung C'])
            ->groupBy('nama_gedung')
            ->get()
            ->keyBy('nama_gedung');

        $summaryGedung = [];
        $icons = [
            'Gedung A' => 'warehouse',
            'Gedung B' => 'corporate_fare',
            'Gedung C' => 'local_convenience_store'
        ];

        foreach (['Gedung A', 'Gedung B', 'Gedung C'] as $namaGedung) {
            $totalUnit = isset($gedungData[$namaGedung]) ? $gedungData[$namaGedung]->total_unit : 0;
            $max = $kapasitasMaksimal[$namaGedung];
            
            $persentase = $max > 0 ? round(($totalUnit / $max) * 100) : 0;

            $summaryGedung[] = [
                'nama' => $namaGedung,
                'total_unit' => $totalUnit,
                'persentase' => $persentase,
                'icon' => $icons[$namaGedung],
                'is_critical' => $persentase >= 90, 
                'tren' => $namaGedung == 'Gedung C' ? '-2%' : ($namaGedung == 'Gedung B' ? '+12%' : '+5%')
            ];
        }

        // Render menggunakan Inertia
        return Inertia::render('Distribusi/index', [
            'inventories' => $inventories,
            'summaryGedung' => $summaryGedung
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_gedung' => 'required|string|in:Gedung A,Gedung B,Gedung C',
            'lokasi'      => 'required|string',
        ]);

        $inventory = Inventory::findOrFail($id);
        $inventory->update([
            'nama_gedung' => $request->nama_gedung,
            'lokasi'      => $request->lokasi,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil didistribusikan ke ' . $request->nama_gedung);
    }

    public function uploadFoto(Request $request, $id)
    {
        $request->validate([
            'foto_base64' => 'required|string',
        ]);

        $inventory = Inventory::findOrFail($id);
        $imageData = $request->foto_base64;

        $replace = substr($imageData, 0, strpos($imageData, ',') + 1); 
        $image = str_replace($replace, '', $imageData); 
        $image = str_replace(' ', '+', $image); 
        
        $imageName = 'barang_' . $id . '_' . time() . '.jpg';
        Storage::disk('public')->put('uploads/barang/' . $imageName, base64_decode($image));

        $inventory->update([
            'foto' => 'uploads/barang/' . $imageName
        ]);

        return redirect()->back()->with('success', 'Foto barang berhasil disimpan!');
    }

    public function generateBarcode($id)
    {
        $inventory = Inventory::findOrFail($id);

        if (empty($inventory->id_barcode)) {
            do {
                $angkaAcak = str_pad(mt_rand(0, 999), 3, '0', STR_PAD_LEFT);
                $kodeUnik = 'ZKR-' . $angkaAcak;
                $sudahAda = Inventory::where('id_barcode', $kodeUnik)->exists();
            } while ($sudahAda);

            $inventory->id_barcode = $kodeUnik;
            $inventory->save();
        }

        $qrCodeImage = QrCode::format('svg')
            ->size(150)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($inventory->id_barcode);

        $filename = 'qrcode-' . $inventory->id_barcode . '.svg';

        return response($qrCodeImage)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
