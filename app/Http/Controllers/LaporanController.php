<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\History;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Fungsi pembantu (helper) untuk memproses data mentah string activity menggunakan Regex
    private function parseLogData($rawLogs)
    {
        Carbon::setLocale('id');
        
        return $rawLogs->map(function ($log) {
            $activityText = $log->activity;
            $kodeBarang = null;
            $namaBarang = null;
            $nominal = 0;
            $kategori = 'Lainnya';

            // Ekstraksi Nominal Angka
            if (preg_match('/Rp\s?([0-9.,]+)/', $activityText, $matches)) {
                // Ubah string "50.000" menjadi integer 50000 agar bisa dijumlahkan
                $nominal = (int) str_replace(['.', ','], '', $matches[1]);
            }

            // Ekstraksi Kode & Nama Barang (Regex JIT)
            if (preg_match('/\[(ZKR-\d+)\]\s*-\s*([^:]+)/', $activityText, $matches)) {
                $kodeBarang = $matches[1];
                $namaBarang = trim($matches[2]);
            } elseif (preg_match('/(?:aset\s+baru:|Menghapus\s+aset:)\s*([a-zA-Z\s]+)(?:\(Kode:|dengan\s+kode)\s*(ZKR-\d+)/i', $activityText, $matches)) {
                $namaBarang = trim($matches[1]);
                $kodeBarang = $matches[2];
            } elseif (preg_match('/Aset\s+(ZKR-\d+)\s*\(([^)]+)\)/i', $activityText, $matches)) {
                $kodeBarang = $matches[1];
                $namaBarang = trim($matches[2]);
            }

            // Aturan Klasifikasi Kategori Laporan sesuai Permintaan
            if (stripos($activityText, 'mendistribusikan') !== false) {
                $kategori = 'Distribusi';
            } elseif (stripos($activityText, 'mengubah lokasi') !== false || stripos($activityText, 'memindahkan lokasi') !== false) {
                $kategori = 'Mutasi';
            } elseif (stripos($activityText, 'menghapus') !== false) {
                $kategori = 'Data Dihapus';
            } elseif (stripos($activityText, 'mengunggah foto') !== false) {
                $kategori = 'Upload Foto';
            } elseif (stripos($activityText, 'gagal diperbaiki') !== false) {
                $kategori = 'Perbaikan Gagal';
            } elseif (stripos($activityText, 'selesai diperbaiki') !== false || $nominal > 0) {
                $kategori = 'Perbaikan';
            }

            return [
                'id' => $log->id,
                'raw_activity' => $activityText, 
                'kode_barang' => $kodeBarang,
                'nama_barang' => $namaBarang,
                'nominal' => $nominal,
                'kategori' => $kategori,
                'executor' => $log->executor ?? 'System',
                'time_ago' => Carbon::parse($log->created_at)->diffForHumans(),
                'formatted_time' => Carbon::parse($log->created_at)->format('H:i'),
                'date' => Carbon::parse($log->created_at)->format('Y-m-d')
            ];
        });
    }

    public function laporan(Request $request)
    {
        // 1. Ambil statistik total kondisi inventory saat ini
        $stats = [
            'total_barang' => number_format(Inventory::count(), 0, ',', '.'),
            'total_rusak' => number_format(Inventory::where('kondisi', 'Rusak')->count(), 0, ',', '.'),
            'total_rusak_berat' => number_format(Inventory::where('kondisi', 'Rusak Parah')->count(), 0, ',', '.'),
            'dalam_perbaikan' => number_format(Inventory::where('kondisi', 'Dalam Perbaikan')->count(), 0, ',', '.'),
        ];

        // 2. Tangkap filter bulan & tanggal dari frontend (Default: hari ini)
        $bulan = $request->input('bulan', Carbon::today()->month);
        $tanggal = $request->input('tanggal', Carbon::today()->day);
        $tahun = Carbon::today()->year;

        $query = History::query();
        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }
        if ($tanggal) {
            $query->whereDay('created_at', $tanggal);
        }
        
        $rawLogs = $query->orderBy('created_at', 'desc')->get();
        $logs = $this->parseLogData($rawLogs);

        return Inertia::render('Laporan/index', [
            'title' => 'Laporan Ringkasan Aset',
            'stats' => $stats,
            'logsAktivitas' => $logs,
            'filters' => [
                'bulan' => (int)$bulan,
                'tanggal' => (int)$tanggal
            ]
        ]);
    }

    public function unduhPdf(Request $request)
    {
        $bulan = $request->input('bulan', Carbon::today()->month);
        $tanggal = $request->input('tanggal', Carbon::today()->day);
        $tahun = Carbon::today()->year;

        // Ambil data inventory statis
        $stats = [
            'total_barang' => Inventory::count(),
            'total_rusak' => Inventory::where('kondisi', 'Rusak')->count(),
            'total_rusak_berat' => Inventory::where('kondisi', 'Rusak Parah')->count(),
            'dalam_perbaikan' => Inventory::where('kondisi', 'Dalam Perbaikan')->count(),
        ];

        // Ambil data history sesuai filter
        $query = History::query();
        if ($bulan) $query->whereMonth('created_at', $bulan);
        if ($tanggal) $query->whereDay('created_at', $tanggal);
        
        $rawLogs = $query->orderBy('created_at', 'asc')->get();
        $processedLogs = $this->parseLogData($rawLogs);

        // Pengelompokan Data & Perhitungan Agregat Nominal untuk PDF
        $kategoriLogs = [
            'Distribusi' => $processedLogs->where('kategori', 'Distribusi'),
            'Mutasi' => $processedLogs->where('kategori', 'Mutasi'),
            'Data Dihapus' => $processedLogs->where('kategori', 'Data Dihapus'),
            'Upload Foto' => $processedLogs->where('kategori', 'Upload Foto'),
            'Perbaikan Gagal' => $processedLogs->where('kategori', 'Perbaikan Gagal'),
            'Perbaikan' => $processedLogs->where('kategori', 'Perbaikan'),
        ];

        // Hitung total pengeluaran perbaikan
        $totalNominalPerbaikan = $processedLogs->where('kategori', 'Perbaikan')->sum('nominal');

        $namaBulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $periodeText = ($tanggal ? $tanggal . ' ' : '') . $namaBulanIndo[$bulan] . ' ' . $tahun;

        // Generate DOMPDF view dengan data terklasifikasi
        $pdf = Pdf::loadView('pdf.laporan_aktivitas', [
            'stats' => $stats,
            'kategoriLogs' => $kategoriLogs,
            'totalNominalPerbaikan' => $totalNominalPerbaikan,
            'periodeText' => $periodeText
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Aset_' . str_replace(' ', '_', $periodeText) . '.pdf');
    }
}