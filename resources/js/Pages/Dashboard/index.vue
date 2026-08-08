
<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { router } from '@inertiajs/vue3'; // <--- 1. AKTIFKAN IMPORT INI
import { ref, watch } from 'vue';
import ModalForm from './ModalForm.vue';

    // Definisikan properti data yang dilempar dari controller Laravel
    const props = defineProps({
      title: String,
      inventories: Object,
      filters: Object,
      totalBarangAll: Number,
      totalRusak: Number,
      totalPerbaikan: Number
    });

    // Pastikan state mengambil data filter awal dari backend agar text input tidak hilang setelah reload
    const search = ref(props.filters?.search || '');
    const showModal = ref(false);

    // Mengamati perubahan input pencarian dengan Debounce dari router Inertia
    watch(search, (value) => {
      // 2. Gunakan URL string langsung '/dashboard' (sesuai index Anda) untuk menghindari error Ziggy Route
      router.get('/dashboard', { search: value }, {
        preserveState: true, // Menjaga state ketikan user agar tidak hilang
        replace: true        // Mencegah penumpukan riwayat history back di browser
      });
    });

    const handleReset = () => {
      search.value = '';
    };

    // Logika pemetaan kategori & Google Icon berdasarkan kemiripan nama teks
    const getCategoryInfo = (itemName) => {
      const namaLower = itemName ? itemName.toLowerCase() : '';
      
      if (namaLower.includes('laptop')) return { name: 'Laptop', icon: 'laptop_mac' };
      if (namaLower.includes('komputer') || namaLower.includes('computer') || namaLower.includes('server')) return { name: 'Komputer & Server', icon: 'desktop_windows' };
      if (namaLower.includes('meja')) return { name: 'Meja', icon: 'table_restaurant' };
      if (namaLower.includes('kursi')) return { name: 'Kursi', icon: 'chair' };
      if (namaLower.includes('printer') || namaLower.includes('scanner') || namaLower.includes('fotokopi')) return { name: 'Peralatan Cetak', icon: 'print' };
      if (namaLower.includes('papan tulis') || namaLower.includes('penghapus papan') || namaLower.includes('spidol')) return { name: 'Alat Tulis & Papan', icon: 'edit_note' };
      if (namaLower.includes('lemari') || namaLower.includes('rak buku')) return { name: 'Lemari & Rak', icon: 'shelves' };
      if (namaLower.includes('proyektor') || namaLower.includes('tv') || namaLower.includes('televisi')) return { name: 'Multimedia Display', icon: 'co_present' };
      if (namaLower.includes('speaker') || namaLower.includes('sound') || namaLower.includes('mikrofon')) return { name: 'Audio / Sound', icon: 'volume_up' };
      if (namaLower.includes('kipas angin') || namaLower.includes('ac')) return { name: 'Pendingin Ruangan', icon: 'mode_fan' };
      if (namaLower.includes('router') || namaLower.includes('switch') || namaLower.includes('kabel lan')) return { name: 'Perangkat Jaringan', icon: 'router' };
      if (namaLower.includes('tempat sampah') || namaLower.includes('sapu') || namaLower.includes('pel')) return { name: 'Alat Kebersihan', icon: 'mop' };
      if (namaLower.includes('buku pelajaran') || namaLower.includes('buku referensi')) return { name: 'Pustaka & Buku', icon: 'menu_book' };
      if (namaLower.includes('bola') || namaLower.includes('raket') || namaLower.includes('olahraga')) return { name: 'Alat Olahraga', icon: 'sports_soccer' };
      if (namaLower.includes('cctv') || namaLower.includes('apar')) return { name: 'Keamanan & Keselamatan', icon: 'security' };
      
      return { name: 'Lainnya', icon: 'box' };
    };

    // Helper format nominal rupiah
    const formatRupiah = (value) => {
      if (!value) return '-';
      return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
    };

    // Helper format penanggalan indonesia baku
    const formatDate = (dateString) => {
      if (!dateString) return '-';
      const date = new Date(dateString);
      return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    };
</script>

<template>
   <AuthenticatedLayout>
      <main class="flex-grow max-w-[1440px] mx-auto w-full space-y-6">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mt-2">
          <div>
            <h1 class="font-bold text-xl text-on-surface whitespace-nowrap">Dashboard Inventaris Sekolah</h1>
            <p class="text-sm text-slate-500 max-w-2xl">
              Kelola dan pantau semua aset pendidikan Anda secara efisien.
            </p>
          </div>
          <div class="flex justify-end gap-2 w-full md:w-auto">
            <button @click="showModal = true" class="flex items-center gap-1 bg-blue-500 text-white px-4 py-2 rounded-lg font-medium text-xs shadow-sm hover:bg-blue-600 transition-all active:scale-95">
              <span class="material-symbols-outlined text-sm mr-1">box_add</span>
              Tambah Inventaris
            </button>
          </div>
        </div>

        <!-- card -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          
          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
            <div>
              <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Total Barang</p>
              <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ totalBarangAll }}</h2>
              <p class="text-[11px] text-emerald-600 font-semibold flex items-center mt-1">
                <span class="material-symbols-outlined text-[14px] mr-1">trending_up</span> aktif di sistem
              </p>
            </div>
            <div class="bg-emerald-100 p-2 rounded-lg text-emerald-700">
              <span class="material-symbols-outlined text-xl">inventory_2</span>
            </div>
          </div>
          
          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
            <div>
              <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Kategori</p>
              <h2 class="text-2xl font-bold text-gray-900 mt-1">19</h2>
              <p class="text-[11px] text-gray-500 mt-1">Tersebar di 3 gedung</p>
            </div>
            <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
              <span class="material-symbols-outlined text-xl">category</span>
            </div>
          </div>
          
          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
            <div>
              <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Barang Rusak</p>
              <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ totalRusak }}</h2>
              <p class="text-[11px] text-red-600 font-semibold mt-1">Menunggu Perbaikan</p>
            </div>
            <div class="bg-red-100 p-2 rounded-lg text-red-600">
              <span class="material-symbols-outlined text-xl">computer_cancel</span>
            </div>
          </div>
          
          <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between transition-all duration-300 hover:-translate-y-1.5 hover:shadow-md">
            <div>
              <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Dalam Perbaikan</p>
              <h2 class="text-2xl font-bold text-gray-900 mt-1">{{ totalPerbaikan }}</h2>
              <p class="text-[11px] text-gray-500 mt-1">Proses Perbaikan</p>
            </div>
            <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
              <span class="material-symbols-outlined text-xl">build</span>
            </div>
          </div>

        </section>

        <!-- table -->
        <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
          <div class="p-4 flex flex-col md:flex-row gap-4 justify-between border-b border-gray-100 items-center">
            <div class="flex items-center bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 w-full md:w-72 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all">
              <span class="material-symbols-outlined text-gray-400 mr-2 text-xl">search</span>
              <input v-model="search" type="text" placeholder="Cari nama barang..." class="bg-transparent border-none focus:ring-0 text-sm w-full p-0 focus:outline-none text-gray-700 placeholder-gray-400" />
            </div>
            <button v-if="search" @click="handleReset" class="px-4 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
              Reset Pencarian
            </button>
          </div>

          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 whitespace-nowrap">
              <thead class="bg-cyan-100">
                <tr>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Item Name</th>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Category</th>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Tanggal Pembelian</th>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Stock</th>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Status</th>
                  <th class="px-4 md:px-6 py-3.5 text-left text-[10px] md:text-xs font-bold text-gray-800 tracking-wider">Nominal Aset</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100 bg-white">
                <tr v-for="(item, idx) in inventories.data" :key="idx" class="hover:bg-slate-100 transition-colors">
                  
                  <td class="px-4 md:px-6 py-3 text-xs md:text-sm">
                    <div class="flex items-center gap-2 md:gap-3">
                      <div class="w-8 h-8 md:w-9 md:h-9 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center border border-amber-100 shadow-sm shrink-0">
                        <span class="material-symbols-outlined text-base md:text-lg">{{ getCategoryInfo(item.nama_barang).icon }}</span>
                      </div>
                      <span class="font-medium text-gray-800 text-[11px] md:text-sm truncate">{{ item.nama_barang }}</span>
                    </div>
                  </td>
                  
                  <td class="px-4 md:px-6 py-3 text-[11px] md:text-sm text-gray-500">
                    {{ getCategoryInfo(item.nama_barang).name }}
                  </td>
                  
                  <td class="px-4 md:px-6 py-3 text-[11px] md:text-sm font-mono text-gray-500">
                    {{ formatDate(item.tanggal_pembelian) }}
                  </td>
                  
                  <td class="px-4 md:px-6 py-3 text-[11px] md:text-sm text-gray-800 font-medium">
                    {{ item.total_stok }} Unit
                  </td>
                  
                  <td class="px-4 md:px-6 py-3">
                    <span v-if="item.total_stok > 0" class="bg-emerald-50 text-emerald-700 border border-emerald-100 px-2 md:px-2.5 py-0.5 rounded-full text-[9px] md:text-[11px] font-semibold uppercase">Tersedia</span>
                    <span v-else class="bg-rose-50 text-rose-700 border border-rose-100 px-2 md:px-2.5 py-0.5 rounded-full text-[9px] md:text-[11px] font-semibold uppercase">Habis</span>
                  </td>
                  
                  <td class="px-4 md:px-6 py-3 text-[11px] md:text-sm text-gray-900 font-semibold">
                    {{ formatRupiah(item.total_nominal_aset) }}
                  </td>

                </tr>
                
                <tr v-if="inventories.data.length === 0">
                  <td colspan="6" class="px-4 md:px-6 py-10 text-center text-xs md:text-sm text-gray-400">
                    Tidak ada data inventaris ditemukan.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="p-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100 bg-slate-50/50 text-xs text-gray-500">
            <div>
              Menampilkan <span class="font-semibold text-gray-800">{{ inventories.from || 0 }}</span> sampai <span class="font-semibold text-gray-800">{{ inventories.to || 0 }}</span> dari <span class="font-semibold text-gray-800">{{ inventories.total }}</span> data
            </div>
            <div class="flex items-center gap-1">
              <button v-for="(link, lIdx) in inventories.links" :key="lIdx" 
                      @click="link.url ? router.get(link.url, { search: search }, { preserveState: true }) : null"
                      v-html="link.label"
                      :disabled="!link.url"
                      :class="[
                        'px-3 py-1.5 rounded-md text-xs font-medium transition-all',
                        link.active ? 'bg-black text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50',
                        !link.url ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer'
                      ]" />
            </div>
          </div>
        </section>
      </main>

  <ModalForm :show="showModal" @close="showModal = false" />
  </AuthenticatedLayout>
</template>