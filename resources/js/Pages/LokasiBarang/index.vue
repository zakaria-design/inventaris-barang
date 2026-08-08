


<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';
import ModalScan from './ModalScan.vue';
import ModalUpdate from './ModalUpdate.vue';

// Tambahkan fungsi ini di bagian script setup halaman utama Anda
const refreshTabelData = () => {
    router.reload({ 
        preserveScroll: true,
        preserveState: true 
    });
};

// Tambahkan state kontrol untuk Modal Scan
const isModalScanOpen = ref(false);

// Fungsi ketika QR Code sukses terbaca
const handleScanSuccess = (hasilBarcode) => {
    // Masukkan hasil scan ke kolom form pencarian
    filterForm.search = hasilBarcode;
    
    // Langsung eksekusi pencarian data ke server Laravel
    handleFilter();
    
    // Beri notifikasi kecil yang elegan bahwa data ditemukan
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: `Barcode terbaca: ${hasilBarcode}`,
        showConfirmButton: false,
        timer: 2000
    });
};

// Mendefinisikan properti kiriman dari controller Laravel
const props = defineProps({
    title: String,
    inventories: Object,
    filters: Object,
    stats: Object,
    listGedung: Array,
    listRuangan: Array
});

// State Kontrol Modal
const isModalOpen = ref(false);
const selectedBarang = ref(null);

// Fungsi menangkap klik tombol Edit dari baris tabel
const bukaModalEdit = (item) => {
    selectedBarang.value = item;
    isModalOpen.value = true;
};

// State untuk form pencarian & filter
const filterForm = useForm({
    search: props.filters.search || '',
    gedung: props.filters.gedung || '',
    lokasi: props.filters.lokasi || ''
});

// Fungsi pembantu memformat mata uang rupiah
const formatRupiah = (value) => {
    if (!value) return 'Rp 0';
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(value);
};

// Fungsi pembantu memformat tanggal
const formatTanggal = (dateString) => {
    if (!dateString) return '-';
    const opsi = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', opsi);
};

// Fungsi eksekusi filter menggunakan URL string langsung (Tanpa Ziggy)
const handleFilter = () => {
    filterForm.get('/lokasi-barang', {
        preserveState: true,
        preserveScroll: true
    });
};

// Reset ruangan jika pilihan gedung dikosongkan
watch(() => filterForm.gedung, (newGedung) => {
    if (!newGedung) {
        filterForm.lokasi = '';
    }
    handleFilter();
});

// logika untuk hapus data
// Pastikan object alert disesuaikan dengan tema halaman Anda
const elegantSmallAlert = {
    popup: 'rounded-xl p-4 max-w-xs md:max-w-sm',
    title: 'text-base font-bold text-slate-800 pt-2',
    htmlContainer: 'text-xs text-slate-500 my-2',
    confirmButton: 'px-5 py-1.5 text-xs font-semibold text-white bg-rose-600 rounded-lg shadow-sm mr-2',
    cancelButton: 'px-5 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 rounded-lg shadow-sm'
};

const konfirmasiHapus = (item) => {
    Swal.fire({
        title: 'Hapus Barang?',
        text: `Apakah Anda yakin ingin menghapus "${item.nama_barang}" dari sistem?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        customClass: elegantSmallAlert,
        buttonsStyling: false // Memaksa SweetAlert menggunakan style tailwind di atas
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading sebentar
            Swal.fire({
                title: 'Memproses...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            // Kirim request DELETE ke Laravel (Sesuaikan dengan rute Anda)
            router.delete(`/lokasi-barang/destroy/${item.id}`, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Data barang berhasil dihapus.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        customClass: elegantSmallAlert
                    });
                },
                onError: () => {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menghapus data.',
                        icon: 'error',
                        customClass: elegantSmallAlert
                    });
                }
            });
        }
    });
};
</script>

<template>
   <AuthenticatedLayout>
  <div class="">
      <div class="mb-8">
           <h1 class="font-bold text-xl text-on-surface whitespace-nowrap">Manajemen Lokasi Barang</h1>
            <p class="text-sm text-slate-500 max-w-2xl">
                Kelola dan pantau semua lokasi aset pendidikan Anda secara efisien.
            </p>
      </div>

      <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
              <div>
                  <p class="font-semibold text-slate-700 uppercase tracking-wider text-[11px]">Nama Gedung</p>
                  <h2 class="text-lg font-bold text-blue-600 mt-2 truncate max-w-[150px]">{{ stats.nama_gedung }}</h2>
                  <p class="text-[11px] text-emerald-600 font-semibold flex items-center mt-2 h-4">
                      <span class="material-symbols-outlined text-[14px] mr-1">trending_up</span> aktif di sistem
                  </p>
              </div>
              <div class="bg-blue-50 p-3 rounded-xl text-blue-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-2xl">apartment</span>
              </div>
          </div>
          
          <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
              <div>
                  <p class="font-semibold text-slate-700 uppercase tracking-wider text-[11px]">Jumlah Ruangan</p>
                  <h2 class="text-lg font-black text-blue-600 mt-2">{{ stats.jumlah_ruangan }}</h2>
                  <p class="text-[11px] text-slate-400 mt-2 h-4">Terdaftar di gedung</p>
              </div>
              <div class="bg-amber-50 p-3 rounded-xl text-amber-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-2xl">category</span>
              </div>
          </div>
          
          <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
              <div>
                  <p class="font-semibold text-slate-700 uppercase tracking-wider text-[11px]">Jumlah Barang</p>
                  <h2 class="text-lg font-black text-blue-600 mt-2">{{ stats.jumlah_barang }}</h2>
                  <p class="text-[11px] text-slate-400 mt-2 h-4">Total unit aset</p>
              </div>
              <div class="bg-indigo-50 p-3 rounded-xl text-indigo-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-2xl">deployed_code_update</span>
              </div>
          </div>

          <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
              <div>
                  <p class="font-semibold text-slate-700 uppercase tracking-wider text-[11px]">Kondisi Barang</p>
                  <h2 class="text-sm font-bold text-blue-600 mt-2.5 bg-slate-50 px-2 py-0.5 rounded border border-slate-100 inline-block">{{ stats.kondisi }}</h2>
                  <p class="text-[11px] text-rose-600 font-semibold flex items-center mt-2 h-4">Kondisi Aset</p>
              </div>
              <div class="bg-rose-50 p-3 rounded-xl text-rose-600 flex items-center justify-center">
                  <span class="material-symbols-outlined text-2xl">computer_cancel</span>
              </div>
          </div>
      </section>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 p-4 border-b border-slate-50">
              
              <div class="flex flex-1 gap-3 max-w-xl">
                  <div class="w-1/2">
                      <select v-model="filterForm.gedung" @change="handleFilter" class="w-full bg-slate-50 border border-slate-200 text-slate-700 py-1.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                          <option value="">-- Pilih Gedung --</option>
                          <option v-for="g in listGedung" :key="g" :value="g">{{ g }}</option>
                      </select>
                  </div>
                  <div class="w-1/2">
                      <select v-model="filterForm.lokasi" @change="handleFilter" :disabled="!filterForm.gedung" class="w-full bg-slate-50 border border-slate-200 text-slate-700 py-1.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition disabled:opacity-50 disabled:text-slate-400">
                          <option value="">-- Pilih Ruangan --</option>
                          <option v-for="l in listRuangan" :key="l" :value="l">{{ l }}</option>
                      </select>
                  </div>
              </div>

              <div class="w-full md:w-auto">
                  <form @submit.prevent="handleFilter" class="flex gap-2 w-full">
                      <div class="relative w-full md:w-64">
                          <input type="text" v-model="filterForm.search" placeholder="Cari nama atau barcode..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 py-1.5 pl-9 pr-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                              <span class="material-symbols-outlined text-sm">search</span>
                          </div>
                      </div>
                      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-2.5 py-1.5 rounded-lg shadow-sm transition duration-150 flex items-center justify-center">
                          <span class="material-symbols-outlined">youtube_searched_for</span>
                      </button>
                      <button type="button" @click="isModalScanOpen = true" class="bg-amber-500 hover:bg-amber-600 text-white font-medium px-2.5 py-1.5 rounded-lg shadow-sm transition duration-150 flex items-center justify-center" title="Scan Barcode">
                          <span class="material-symbols-outlined">qr_code_scanner</span>
                      </button>
                  </form>
              </div>
          </div>

          <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse whitespace-nowrap">
                  <thead>
                      <tr class="bg-cyan-100 border-b border-slate-100 text-slate-900 text-[11px] md:text-xs font-bold tracking-wider">
                          <th class="py-3 px-6 text-center w-16">No</th>
                          <th class="py-3 px-6">Nama Barang</th>
                          <th class="py-3 px-6">Gedung</th>
                          <th class="py-3 px-6">Lokasi</th>
                          <th class="py-3 px-6 text-center">Nominal Asset</th>
                          <th class="py-3 px-6 text-center">Sumber Dana</th>
                          <th class="py-3 px-6">Tanggal Pembelian</th>
                          <th class="py-3 px-6 text-center">Aksi</th>
                      </tr>
                  </thead>
                  <tbody class="text-slate-700 text-xs md:text-sm divide-y divide-slate-100">
                      <tr v-for="(item, index) in inventories.data" :key="item.id" class="hover:bg-slate-50 transition-colors">
                          <td class="py-3 px-6 text-center text-[11px] md:text-sm text-slate-400">
                              {{ (inventories.current_page - 1) * inventories.per_page + index + 1 }}
                          </td>
                          <td class="py-3 px-6 font-medium text-slate-900">
                              <div class="flex flex-col">
                                  <span>{{ item.nama_barang }}</span>
                                  <span class="text-[10px] text-blue-500 font-mono">{{ item.id_barcode || 'No Barcode' }}</span>
                              </div>
                          </td>
                          <td class="py-3 px-6">{{ item.nama_gedung || '-' }}</td>
                          <td class="py-3 px-6">
                              <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[11px]">{{ item.lokasi || '-' }}</span>
                          </td>
                          <td class="py-3 px-6 text-center font-mono font-semibold">{{ formatRupiah(item.harga) }}</td>
                          <td class="py-3 px-6 text-center"><span class="text-xs uppercase bg-indigo-50 text-indigo-700 font-medium px-2 py-0.5 rounded">{{ item.sumber_dana || '-' }}</span></td>
                          <td class="py-3 px-6">{{ formatTanggal(item.tanggal_pembelian) }}</td>
                          <td class="py-3 px-6 text-center">
                              <div class="flex items-center justify-center gap-2">
                                  <button @click="bukaModalEdit(item)" class="text-green-600 hover:text-green-800" title="Edit">
                                      <span class="material-symbols-outlined text-base md:text-xl">edit_square</span>
                                  </button>
                                  |
                                  <button 
                                      v-if="$page.props.auth.user.role === 'admin'" 
                                      @click="konfirmasiHapus(item)"
                                      class="text-rose-600 hover:text-rose-800" 
                                      title="Hapus">
                                      <span class="material-symbols-outlined">delete</span>
                                  </button>
                                </div>
                          </td>
                      </tr>
                      
                      <tr v-if="inventories.data.length === 0">
                          <td colspan="8" class="py-10 text-center text-slate-400 text-xs md:text-sm">
                              Tidak ada data inventaris berdasarkan lokasi yang dicari.
                          </td>
                      </tr>
                  </tbody>
              </table>
          </div>

          <div v-if="inventories.links.length > 3" class="bg-white px-6 py-4 border-t border-slate-200 flex items-center justify-between">
              <div class="text-xs text-slate-500">
                  Menampilkan {{ inventories.from || 0 }} sampai {{ inventories.to || 0 }} dari {{ inventories.total }} data
              </div>
              <div class="flex items-center gap-1">
                  <Link 
                      v-for="(link, k) in inventories.links" 
                      :key="k"
                      :href="link.url || '#'"
                      v-html="link.label"
                      class="px-2.5 py-1 text-xs rounded border transition-colors"
                      :class="[
                          link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50',
                          !link.url ? 'opacity-40 cursor-not-allowed' : ''
                      ]"
                  />
              </div>
          </div>
      </div>
  </div>
  <ModalUpdate 
    :show="isModalOpen" 
    :barang="selectedBarang" 
    @close="isModalOpen = false" 
    @success="refreshTabelData" 
  />

  <ModalScan 
    :show="isModalScanOpen"
    @close="isModalScanOpen = false"
    @scan-success="handleScanSuccess"
  />
  </AuthenticatedLayout>
</template>