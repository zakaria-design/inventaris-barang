<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\History;
use Illuminate\Support\Facades\Auth;


class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';
    protected $fillable = [
        'nama_barang',
        'id_barcode',
        'nama_gedung',
        'harga',
        'sumber_dana',
        'tanggal_pembelian',
        'foto',
        'lokasi',
        'kondisi',
        'biaya_perbaikan',
        'bukti_transaksi',
    ];

  protected static function booted()
    {
        // 1. Log saat barang baru ditambahkan
        static::created(function ($inventory) {
            History::create([
                'activity' => "Menambahkan aset baru: {$inventory->nama_barang} dengan kode {$inventory->id_barcode}",
                'executor' => Auth::user()?->name ?? 'System',
            ]);
        });

        // 2. Log saat terjadi perubahan (Update)
        static::updated(function ($inventory) {
            $changes = [];
            $executorName = Auth::user()?->name ?? 'System';

            // ======================================================================
            // LOG BARANG RUSAK / PROSES PEMBAYARAN PERBAIKAN (BarangRusakController)
            // ======================================================================
            if ($inventory->isDirty('kondisi') && $inventory->getOriginal('kondisi') === 'Dalam Perbaikan') {
                
                // KONDISI A: Perbaikan Selesai (Kondisi berubah jadi Normal)
                if ($inventory->kondisi === 'Normal') {
                    // Format nominal ke Rupiah untuk tampilan log yang cantik
                    $nominal = 'Rp ' . number_format($inventory->biaya_perbaikan ?? 0, 0, ',', '.');
                    
                    $changes[] = "Aset {$inventory->id_barcode} ({$inventory->nama_barang}) sudah selesai diperbaiki dengan nominal {$nominal}";
                } 
                
                // KONDISI B: Perbaikan Gagal (Kondisi berubah jadi Rusak Parah)
                elseif ($inventory->kondisi === 'Rusak Parah') {
                    $changes[] = "Aset {$inventory->id_barcode} ({$inventory->nama_barang}) gagal diperbaiki karena rusak berat";
                }
            }

            // ======================================================================
            // LOG DISTRIBUSI & MUTASI LOKASI (LokasiBarangController / DistribusiController)
            // ======================================================================
            if (empty($changes) && ($inventory->isDirty('nama_gedung') || $inventory->isDirty('lokasi'))) {
                $gedungLama = $inventory->getOriginal('nama_gedung');
                $lokasiLama = $inventory->getOriginal('lokasi') ?? '-';
                $gedungBaru = $inventory->nama_gedung;
                $lokasiBaru = $inventory->lokasi;

                if (is_null($gedungLama)) {
                    $changes[] = "Aset [{$inventory->id_barcode}] - {$inventory->nama_barang}: Mendistribusikan aset ke {$gedungBaru} (Ruang: {$lokasiBaru})";
                } else {
                    $changes[] = "Aset [{$inventory->id_barcode}] - {$inventory->nama_barang}: Mengubah lokasi barang dari {$gedungLama} (Ruang: {$lokasiLama}) menjadi ke {$gedungBaru} (Ruang: {$lokasiBaru})";
                }
            }

            // ======================================================================
            // LOG STANDAR LAINNYA (Kondisi Umum / Foto)
            // ======================================================================
            if (empty($changes)) {
                if ($inventory->isDirty('foto')) {
                    // Cek lokasi gedung dan ruangan aset saat ini
                    if ($inventory->nama_gedung && $inventory->lokasi) {
                        $infoLokasi = "di {$inventory->nama_gedung} (Ruang: {$inventory->lokasi})";
                    } else {
                        $infoLokasi = "di Gudang Utama/Belum Didistribusikan";
                    }

                    $changes[] = "Aset [{$inventory->id_barcode}] - {$inventory->nama_barang} {$infoLokasi}: Mengunggah foto dokumentasi fisik untuk aset ini";
                }
                
                // Menangkap perubahan kondisi dari luar modul perbaikan (misal: baru dilaporkan rusak)
                if ($inventory->isDirty('kondisi') && $inventory->kondisi !== 'Normal' && $inventory->kondisi !== 'Rusak Parah') {
                    $oldKondisi = $inventory->getOriginal('kondisi') ?? 'Baik';
                    $changes[] = "Aset [{$inventory->id_barcode}] - {$inventory->nama_barang}: Mengubah kondisi dari '{$oldKondisi}' menjadi '{$inventory->kondisi}'";
                }
            }

            // Eksekusi Simpan Log Ke Table historys
            if (count($changes) > 0) {
                History::create([
                    'activity' => implode(', ', $changes),
                    'executor' => $executorName,
                ]);
            }
        });

        // 3. Log saat barang dihapus
        static::deleted(function ($inventory) {
            History::create([
                'activity' => "Menghapus aset: {$inventory->nama_barang} (Kode: {$inventory->id_barcode})",
                'executor' => Auth::user()?->name ?? 'System',
            ]);
        });
    }
}

