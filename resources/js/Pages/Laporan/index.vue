<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

// PERBAIKAN: Menampung properti ke dalam variabel 'props' agar terbaca oleh state form ref di bawahnya
const props = defineProps({
  title: String,
  stats: Object,
  logsAktivitas: Array,
  filters: Object
})

const daftarBulan = [
  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]

/// 1. Sesuaikan sinkronisasi state form ref
const form = ref({
  bulan: props.filters.bulan || new Date().getMonth() + 1,
  // UBAH bagian ini: jika dari backend kosong/null, biarkan kosong "" (Semua Tanggal)
  tanggal: props.filters.tanggal !== undefined && props.filters.tanggal !== null ? props.filters.tanggal : ""
})

// Memicu pengiriman request filter via Inertia secara instan tanpa reload halaman penuh
const filterData = () => {
  router.get('/laporan', { 
    bulan: form.value.bulan, 
    tanggal: form.value.tanggal 
  }, { 
    preserveState: true,
    replace: true 
  })
}

// 2. Pastikan di fungsi bukaPdf juga mengirimkan nilai parameter tanggal yang sesuai
const bukaPdf = () => {
  const url = `/laporan/pdf?bulan=${form.value.bulan}&tanggal=${form.value.tanggal}`;
  const tabBaru = window.open(url, '_blank');
  if (tabBaru) {
    tabBaru.focus();
  }
}

// Fungsi pembersih string agar isi aktivitas di tengah tidak redundan mengulang kode/nama barang lagi
const formatActivityText = (text) => {
  if (!text) return ''
  
  // Menghapus awalan berulang seperti '"Aset [ZKR-897] - tong sampah:' jika ada, agar card terlihat rapi bersih
  let cleaned = text.replace(/^"?"?Aset\s*(?:\[?ZKR-\d+\]?|\(ZKR-\d+\))\s*(?:-\s*[^:]+|\([^)]+\))?:\s*/i, '')
  
  // Hilangkan tanda petik penutup di akhir string jika ada karena pecahan efek pembersihan
  cleaned = cleaned.replace(/"$/, '')
  
  // Jadikan huruf pertama kapital
  return cleaned.charAt(0).toUpperCase() + cleaned.slice(1)
}
</script>

<template>
  <AuthenticatedLayout>
    <div class="min-h-screen bg-slate-50 text-slate-800 relative overflow-x-hidden antialiased">
      
      <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/[0.03] rounded-full blur-[100px] pointer-events-none"></div>
      <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-purple-500/[0.03] rounded-full blur-[100px] pointer-events-none"></div>

      <main>
        
        <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-200 pb-6">
          <div class="space-y-1">
            <h1 class="font-bold text-2xl text-slate-900 tracking-tight">Laporan dan Log Aktivitas</h1>
            <p class="text-sm text-slate-500 max-w-2xl">
              Pantau ringkasan kalkulasi kondisi inventaris dan rekam jejak audit log aktivitas AssetFlow secara real-time.
            </p>
          </div>
          
          <div class="flex flex-wrap items-center gap-2.5 self-start md:self-center w-full md:w-auto">
            <div class="flex bg-white p-1 rounded-xl border border-slate-200 text-xs font-medium text-slate-600 shadow-sm w-full sm:w-auto items-center justify-between">
              
              <div class="flex flex-1 items-center min-w-0">
                <select 
                  v-model="form.tanggal" 
                  @change="filterData"
                  class="flex-1 bg-transparent border-none focus:ring-0 py-1 px-2 pr-8 text-xs font-semibold text-slate-700 cursor-pointer rounded-lg hover:bg-slate-50 min-w-[80px]"
                >
                  <option value="">Semua Tanggal</option>
                  <option v-for="d in 31" :key="d" :value="d">Tanggal {{ d }}</option>
                </select>

                <div class="w-px bg-slate-200 my-1.5 h-5 shrink-0 mx-1"></div>

                <select 
                  v-model="form.bulan" 
                  @change="filterData"
                  class="flex-1 bg-transparent border-none focus:ring-0 py-1 px-2 pr-8 text-xs font-semibold text-slate-700 cursor-pointer rounded-lg hover:bg-slate-50 min-w-[100px]"
                >
                  <option v-for="(nama, idx) in daftarBulan" :key="idx+1" :value="idx+1">{{ nama }}</option>
                </select>
              </div>

              <div class="w-px bg-slate-200 my-1.5 h-5 mr-1.5 ml-1 shrink-0"></div>

              <button 
                @click="bukaPdf"
                type="button"
                class="inline-flex items-center justify-center bg-rose-500 hover:bg-rose-600 text-white rounded-lg shadow-sm hover:shadow transition-all duration-150 shrink-0 border border-rose-600 cursor-pointer w-8 h-8 p-0 layout-button"
                title="Cetak PDF"
              >
                <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
              </button>

            </div>
          </div>
                   
        </header>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-6 mb-8">
          
          <div class="bg-white p-5 rounded-xl border border-slate-200/80 hover:border-blue-300 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] hover:shadow-md transform hover:-translate-y-1 transition-all duration-300 ease-in-out group flex items-center justify-between gap-4 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-10 h-10 rounded-lg bg-blue-50/80 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                <span class="material-symbols-outlined text-[20px]">inventory_2</span>
              </div>
              <div class="flex flex-col min-w-0">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Barang</p>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5 group-hover:text-blue-600 transition-colors">
                  {{ stats.total_barang }}
                </h2>
                <span class="text-[11px] text-slate-400 mt-0.5 truncate">Aset terdaftar di sistem</span>
              </div>
            </div>
          </div>

          <div class="bg-white p-5 rounded-xl border border-slate-200/80 hover:border-amber-300 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] hover:shadow-md transform hover:-translate-y-1 transition-all duration-300 ease-in-out group flex items-center justify-between gap-4 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-10 h-10 rounded-lg bg-amber-50/80 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0 group-hover:bg-amber-500 group-hover:text-white transition-all duration-300">
                <span class="material-symbols-outlined text-[20px]">warning</span>
              </div>
              <div class="flex flex-col min-w-0">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">Barang Rusak</p>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5 group-hover:text-amber-600 transition-colors">
                  {{ stats.total_rusak }}
                </h2>
                <span class="text-[11px] text-slate-400 mt-0.5 truncate">Butuh pengecekan rutin</span>
              </div>
            </div>
          </div>

          <div class="bg-white p-5 rounded-xl border border-slate-200/80 hover:border-rose-300 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] hover:shadow-md transform hover:-translate-y-1 transition-all duration-300 ease-in-out group flex items-center justify-between gap-4 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-10 h-10 rounded-lg bg-rose-50/80 border border-rose-100 flex items-center justify-center text-rose-600 shrink-0 group-hover:bg-rose-500 group-hover:text-white transition-all duration-300">
                <span class="material-symbols-outlined text-[20px]">heart_broken</span>
              </div>
              <div class="flex flex-col min-w-0">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">Rusak Parah</p>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5 group-hover:text-rose-600 transition-colors">
                  {{ stats.total_rusak_berat }}
                </h2>
                <span class="text-[11px] text-slate-400 mt-0.5 truncate">Prioritas ganti baru</span>
              </div>
            </div>
          </div>

          <div class="bg-white p-5 rounded-xl border border-slate-200/80 hover:border-purple-300 shadow-[0_2px_8px_-3px_rgba(0,0,0,0.05)] hover:shadow-md transform hover:-translate-y-1 transition-all duration-300 ease-in-out group flex items-center justify-between gap-4 cursor-pointer">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-10 h-10 rounded-lg bg-purple-50/80 border border-purple-100 flex items-center justify-center text-purple-600 shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-all duration-300">
                <span class="material-symbols-outlined text-[20px]">build</span>
              </div>
              <div class="flex flex-col min-w-0">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider truncate">Dalam Perbaikan</p>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5 group-hover:text-purple-600 transition-colors">
                  {{ stats.dalam_perbaikan }}
                </h2>
                <span class="text-[11px] text-slate-400 mt-0.5 truncate">Sedang ditangani teknisi</span>
              </div>
            </div>
          </div>

        </section>

        <section class="space-y-4">
          <div class="flex items-center justify-between px-2 py-1">
            <div class="flex items-center gap-2.5">
              <div class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></div>
              <h3 class="text-base font-bold text-slate-900 tracking-tight">Log Aktivitas Hari Ini</h3>
            </div>
            <span class="text-xs font-semibold bg-white text-slate-600 px-3 py-1 rounded-xl border border-slate-200 shadow-sm">
              {{ logsAktivitas.length }} Aktivitas Terekam
            </span>
          </div>
          
          <div class="space-y-3">
            <div 
              v-for="log in logsAktivitas" 
              :key="log.id" 
              class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 flex flex-col md:flex-row md:items-center justify-between gap-4 group relative"
            >
              <div class="flex items-center gap-3.5 min-w-0 md:min-w-[220px] md:shrink-0 w-full md:w-auto pb-3 md:pb-0 border-b border-slate-100 md:border-none">
                <div 
                  class="w-10 h-10 md:w-11 md:h-11 rounded-xl flex items-center justify-center shrink-0 border transition-all duration-300"
                  :class="{
                    'bg-blue-50 text-blue-600 border-blue-100 group-hover:bg-blue-600 group-hover:text-white': log.raw_activity.includes('lokasi') || log.raw_activity.includes('didistribusikan'),
                    'bg-emerald-50 text-emerald-600 border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white': log.raw_activity.includes('Menambahkan'),
                    'bg-purple-50 text-purple-600 border-purple-100 group-hover:bg-purple-600 group-hover:text-white': log.raw_activity.includes('foto'),
                    'bg-rose-50 text-rose-600 border-rose-100 group-hover:bg-rose-600 group-hover:text-white': log.raw_activity.includes('gagal') || log.raw_activity.includes('Menghapus'),
                    'bg-amber-50 text-amber-600 border-amber-100 group-hover:bg-amber-600 group-hover:text-white': !log.raw_activity.includes('lokasi') && !log.raw_activity.includes('didistribusikan') && !log.raw_activity.includes('Menambahkan') && !log.raw_activity.includes('foto') && !log.raw_activity.includes('gagal') && !log.raw_activity.includes('Menghapus')
                  }"
                >
                  <span v-if="log.raw_activity.includes('lokasi') || log.raw_activity.includes('didistribusikan')" class="material-symbols-outlined text-[20px] md:text-[22px]">near_me</span>
                  <span v-else-if="log.raw_activity.includes('Menambahkan')" class="material-symbols-outlined text-[20px] md:text-[22px]">add_box</span>
                  <span v-else-if="log.raw_activity.includes('foto')" class="material-symbols-outlined text-[20px] md:text-[22px]">image_search</span>
                  <span v-else-if="log.raw_activity.includes('gagal') || log.raw_activity.includes('Menghapus')" class="material-symbols-outlined text-[20px] md:text-[22px]">dangerous</span>
                  <span v-else class="material-symbols-outlined text-[20px] md:text-[22px]">build_circle</span>
                </div>

                <div class="flex flex-col min-w-0">
                  <span class="text-sm font-mono font-bold text-blue-600 tracking-tight">
                    {{ log.kode_barang || 'ZKR-???' }}
                  </span>
                  <span class="text-xs font-semibold text-slate-500 capitalize truncate">
                    {{ log.nama_barang || 'Umum / Buku' }}
                  </span>
                </div>
              </div>

              <div class="flex-grow min-w-0 w-full md:w-auto">
                <div class="flex flex-col">
                  <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                    <span class="material-symbols-outlined text-[13px]">schedule</span>
                    <span>{{ log.time_ago }}</span>
                    <span v-if="log.nominal" class="ml-1 bg-emerald-50 text-emerald-700 border border-emerald-200 px-1.5 py-0.2 rounded font-semibold text-[10px] md:text-xs">
                      Rp {{ Number(log.nominal).toLocaleString('id-ID') }}
                    </span>
                  </div>
                  <p class="text-sm font-medium text-slate-700 mt-1 leading-relaxed break-words md:truncate group-hover:text-slate-900 transition-colors">
                    {{ formatActivityText(log.raw_activity) }}
                  </p>
                </div>
              </div>

              <div class="shrink-0 text-left md:text-right w-full md:w-auto pt-2 md:pt-0 border-t border-slate-50 md:border-none flex md:block justify-end">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-600 group-hover:bg-slate-100 transition-colors">
                  <span class="material-symbols-outlined text-[14px] text-slate-400">person</span>
                  {{ log.executor }}
                </span>
              </div>
            </div>

            <div v-if="logsAktivitas.length === 0" class="bg-white px-6 py-16 text-center space-y-3 rounded-xl border border-slate-200 shadow-sm">
              <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center text-slate-400 mx-auto border border-slate-100">
                <span class="material-symbols-outlined">analytics</span>
              </div>
              <p class="text-sm text-slate-400 font-semibold">Belum ada riwayat aktivitas log terekam untuk hari ini.</p>
            </div>
          </div>
        </section>

      </main>
    </div>
  </AuthenticatedLayout>
</template>