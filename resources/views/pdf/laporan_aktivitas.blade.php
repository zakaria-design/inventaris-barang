<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aktivitas Log Aset</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #334155; margin: 0; padding: 0; font-size: 12px; }
        
        /* Kop Laporan Pendidikan */
        .kop-container { border-bottom: 3px double #1e293b; padding-bottom: 12px; margin-bottom: 20px; display: table; width: 100%; }
        .logo-sekolah { display: table-cell; width: 12%; vertical-align: middle; }
        .logo-sekolah img { width: 65px; height: auto; }
        .text-kop { display: table-cell; width: 88%; vertical-align: middle; padding-left: 10px; }
        .text-kop h2 { margin: 0; font-size: 16px; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; }
        .text-kop h3 { margin: 3px 0 0 0; font-size: 13px; color: #475569; font-weight: normal; }
        .text-kop p { margin: 4px 0 0 0; font-size: 10px; color: #64748b; }

        /* Meta Info Subjudul */
        .title-laporan { text-align: center; font-size: 14px; font-weight: bold; color: #0f172a; margin-bottom: 5px; text-transform: uppercase; }
        .sub-laporan { text-align: center; font-size: 11px; color: #64748b; margin-bottom: 20px; }

        /* Grid Kompak Ringkasan Kondisi (4 Kolom Card Ramping) */
        .stats-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 25px; }
        .card-stat { background: #ffffff; border: 1px solid #e2e8f0; padding: 10px; text-align: left; border-radius: 6px; width: 25%; }
        .card-title { font-size: 9px; text-transform: uppercase; color: #94a3b8; font-weight: bold; letter-spacing: 0.3px; }
        .card-value { font-size: 18px; font-weight: bold; color: #0f172a; margin-top: 2px; }

        /* Struktur Kategori Card Panjang */
        .category-block { margin-bottom: 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
        .category-header { padding: 8px 12px; font-weight: bold; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        
        /* Skema Warna Header Label Sesuai Kategori */
        .bg-distribusi { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }
        .bg-mutasi { background: #eff6ff; color: #1e40af; border-left: 4px solid #3b82f6; }
        .bg-hapus { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }
        .bg-foto { background: #faf5ff; color: #6b21a8; border-left: 4px solid #a855f7; }
        .bg-gagal { background: #fff7ed; color: #9a3412; border-left: 4px solid #f97316; }
        .bg-perbaikan { background: #f6fee7; color: #3f6212; border-left: 4px solid #84cc16; }

        .logo-sekolah img {
        width: 80px;
        height: auto;
        display: block;
        }

        /* Tabel List Item di Dalam Blok Kategori */
        .item-table { width: 100%; border-collapse: collapse; }
        .item-table th { background: #f8fafc; padding: 7px 12px; font-size: 10px; text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        .item-table td { padding: 8px 12px; font-size: 11px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .badge-code { font-family: monospace; background: #f1f5f9; color: #334155; padding: 2px 4px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        
        /* Total Section Footer */
        .total-box { text-align: right; padding: 10px 12px; background: #f8fafc; font-size: 12px; font-weight: bold; border-top: 1px solid #e2e8f0; color: #0f172a; }
        .empty-text { padding: 15px; text-align: center; color: #94a3b8; font-style: italic; font-size: 11px; }
    </style>
</head>
<body>

    <div class="kop-container">
        <div class="logo-sekolah">
            <img src="{{ public_path('images/logo sekolah.jpg') }}" alt="Logo Instansi">
        </div>
        <div class="text-kop">
            <h2>DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA BOGOR</h2>
            <h3>SMP INFORMATIKA </h3>
            <p>Jl. Gunung Maloko No. 123 Rumpin-Bogor, Telp: (021) 555-1234 | Email: info@smp_informatika.sch.id</p>
        </div>
    </div>

    <div class="title-laporan">Laporan Ringkasan Aktivitas Aset</div>
    <div class="sub-laporan">Periode Rekam Jejak Data: <strong>{{ $periodeText }}</strong></div>

    <table class="stats-table">
        <tr>
            <td class="card-stat" style="border-top: 3px solid #3b82f6;">
                <div class="card-title">Total Barang</div>
                <div class="card-value">{{ number_format($stats['total_barang'], 0, ',', '.') }}</div>
            </td>
            <td class="card-stat" style="border-top: 3px solid #f59e0b;">
                <div class="card-title">Barang Rusak</div>
                <div class="card-value">{{ number_format($stats['total_rusak'], 0, ',', '.') }}</div>
            </td>
            <td class="card-stat" style="border-top: 3px solid #ef4444;">
                <div class="card-title">Rusak Parah</div>
                <div class="card-value">{{ number_format($stats['total_rusak_berat'], 0, ',', '.') }}</div>
            </td>
            <td class="card-stat" style="border-top: 3px solid #a855f7;">
                <div class="card-title">Dalam Perbaikan</div>
                <div class="card-value">{{ number_format($stats['dalam_perbaikan'], 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    @php
        $styles = [
            'Distribusi' => 'bg-distribusi', 'Mutasi' => 'bg-mutasi', 'Data Dihapus' => 'bg-hapus',
            'Upload Foto' => 'bg-foto', 'Perbaikan Gagal' => 'bg-gagal', 'Perbaikan' => 'bg-perbaikan'
        ];
    @endphp

    @foreach($kategoriLogs as $namaKategori => $logs)
        <div class="category-block">
            <div class="category-header {{ $styles[$namaKategori] }}">
                 {{ $namaKategori }} ({{ $logs->count() }} Data)
            </div>
            
            @if($logs->count() > 0)
                <table class="item-table">
                    <thead>
                        <tr>
                            <th style="width: 15%">Waktu / Jam</th>
                            <th style="width: 18%">Identitas Aset</th>
                            <th style="width: 50%">Deskripsi Detail Riwayat Singkat</th>
                            <th style="width: 17%; text-align: right;">{{ $namaKategori === 'Perbaikan' ? 'Biaya Perbaikan' : 'Operator' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $item)
                            <tr>
                                <td style="color: #64748b;">{{ $item['formatted_time'] }} WIB</td>
                                <td>
                                    @if($item['kode_barang'])
                                        <span class="badge-code">{{ $item['kode_barang'] }}</span>
                                    @else
                                        <span style="color: #94a3b8;">-</span>
                                    @endif
                                </td>
                                <td style="color: #334155; line-height: 1.4;">
                                    {{ $item['raw_activity'] }}
                                </td>
                                <td style="text-align: right; font-weight: {{ $namaKategori === 'Perbaikan' ? 'bold' : 'normal' }};">
                                    @if($namaKategori === 'Perbaikan')
                                        <span style="color: #166534;">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</span>
                                    @else
                                        <span style="color: #475569;">{{ $item['executor'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($namaKategori === 'Perbaikan')
                    <div class="total-box">
                        Subtotal Anggaran Pengeluaran Perbaikan: 
                        <span style="color: #15803d; font-size: 13px; margin-left: 10px;">Rp {{ number_format($totalNominalPerbaikan, 0, ',', '.') }}</span>
                    </div>
                @endif
            @else
                <div class="empty-text">Tidak ada log aktivitas kategori {{ $namaKategori }} terdeteksi untuk hari ini.</div>
            @endif
        </div>
    @endforeach

</body>
</html>