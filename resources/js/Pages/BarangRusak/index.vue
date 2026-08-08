
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { computed, ref } from 'vue';
import ModalPembayaran from './ModalPembayaran.vue';
import ModalScanner from './ModalScanner.vue';
import ModalTambahLog from './ModalTambahLog.vue';
import ModalUpdate from './ModalUpdate.vue';

// State Kontrol Modal Scanner
const isScannerOpen = ref(false);
// state modal tambah log
const isAddModalOpen = ref(false);

// Fungsi menangani hasil scan sukses
const handleScanSuccess = (barcodeText) => {
    isScannerOpen.value = false; 
    searchQuery.value = barcodeText;
    
    // 2. Munculkan Alert di Pojok Kanan Atas
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end', // Bisa diganti: 'top-start', 'bottom-end', 'bottom-start'
        showConfirmButton: false,
        timer: 3000, // Hilang dalam 3 detik
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: 'success',
        title: 'Barcode Berhasil Dibaca!',
        text: `Mencari: ${barcodeText}`
    });

    doSearch(barcodeText);
};

const doSearch = (query) => {
    router.get('/barang-rusak', { search: query }, {
        preserveState: true, // Biar input text tidak hilang setelah reload data
        replace: true        // Mencegah penumpukan history browser berlebih
    });
};

// Menerima data kiriman dari Controller
const props = defineProps({
    title: String,
    logsRusak: Array,
    dalamPerbaikanList: Array,
    stats: Object
});

// --- State Kontrol Modal Pembayaran ---
const isPaymentModalOpen = ref(false);
const selectedPaymentItem = ref(null);

const openPaymentModal = (item) => {
    selectedPaymentItem.value = item;
    isPaymentModalOpen.value = true;
};

const closePaymentModal = () => {
    isPaymentModalOpen.value = false;
    selectedPaymentItem.value = null;
};

// --- State Kontrol Modal ---
const isModalOpen = ref(false);
const selectedItem = ref(null);

// Fungsi untuk memicu modal terbuka dan membawa data baris tabel
const openEditModal = (item) => {
    selectedItem.value = item;
    isModalOpen.value = true;
};

const closeEditModal = () => {
    isModalOpen.value = false;
    selectedItem.value = null;
};

// State pencarian logs
const searchQuery = ref('');


// Filter data log rusak secara realtime berdasarkan input search
const filteredLogsRusak = computed(() => {
    if (!searchQuery.value) return props.logsRusak;
    
    const query = searchQuery.value.toLowerCase();
    
    return props.logsRusak.filter(item => {
        return (
            // 1. Cari berdasarkan Nama Barang
            item.nama_barang.toLowerCase().includes(query) || 
            
            // 2. Cari berdasarkan Lokasi (jika ada)
            (item.lokasi && item.lokasi.toLowerCase().includes(query)) || 
            
            // 3. TAMBAHKAN INI: Cari berdasarkan ID Barcode (jika ada)
            (item.id_barcode && item.id_barcode.toLowerCase().includes(query))
        );
    });
});

// Helper formatting Rupiah
const formatRupiah = (value) => {
    if (!value) return '0';
    return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(value);
};

// Helper padding angka satuan (e.g., 5 -> "05")
const padZero = (num) => {
    return String(num).padStart(2, '0');
};

// Helper format tanggal singkat untuk list perbaikan
const formatTanggalSingkat = (dateString) => {
    if (!dateString) return '-';
    const opsi = { day: 'numeric', month: 'short', year: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', opsi);
};
</script>

<template>
  <AuthenticatedLayout>

    <Head :title="title" />

    <main>
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-md mb-xl">
            <div>
                <h1 class="font-bold text-xl text-on-surface whitespace-nowrap">Barang rusak dan perbaikan</h1>
                <p class="text-sm text-slate-500 max-w-2xl mb-5 ">Kelola dan atur barang rusak serta perbaikan.</p>          
            </div>
            <div class="flex gap-sm">
                <button @click="isAddModalOpen = true" class="flex items-center mb-4 gap-1 bg-green-600 text-white px-4 py-2 rounded-lg font-medium text-xs shadow-sm hover:bg-green-700 transition-all active:scale-95">
                     <span class="material-symbols-outlined text-sm mr-1">box_add</span>
                     Update Barang
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
            
            <div class="relative bg-white p-4 rounded-xl border border-outline-variant/60 shadow-sm flex items-center justify-between overflow-hidden transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">report_problem</span>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-bold text-on-surface-variant/80 uppercase tracking-wider">Total Aset Rusak</h3>
                        <p class="text-2xl font-extrabold text-slate-800 mt-0.5 tracking-tight">
                            {{ padZero(stats.totalRusak) }}
                        </p>
                        <div class="flex items-center gap-1 mt-1 text-[11px] text-rose-600 font-medium">
                            Membutuhkan tindakan
                        </div>
                    </div>
                </div>
                <span v-if="stats.rusakHariIni > 0" class="absolute top-3 right-3 text-[10px] font-semibold text-error bg-error/10 px-2 py-0.5 rounded-full border border-error/20">
                    +{{ stats.rusakHariIni }} hari ini
                </span>
            </div>

            <div class="relative bg-white p-4 rounded-xl border border-outline-variant/60 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">build</span>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-bold text-on-surface-variant/80 uppercase tracking-wider">Dalam Perbaikan</h3>
                        <p class="text-2xl font-extrabold text-slate-800 mt-0.5 tracking-tight">
                            {{ padZero(stats.dalamPerbaikan) }}
                        </p>
                        <div class="flex items-center gap-1 mt-1 text-[11px] text-amber-700 font-medium">
                            Aset aktif diproses
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative bg-white p-4 rounded-xl border border-outline-variant/60 shadow-sm flex items-center justify-between transform hover:-translate-y-1.5 hover:shadow-md transition-all duration-300 ease-out cursor-pointer">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">payments</span>
                    </div>
                    <div>
                        <h3 class="text-[11px] font-bold text-on-surface-variant/80 uppercase tracking-wider">Total Biaya Perbaikan</h3>
                        <p class="text-2xl font-extrabold text-slate-800 mt-0.5 tracking-tight">
                            <span class="text-base font-bold text-slate-400 dark:text-slate-500 mr-0.5">Rp</span>{{ formatRupiah(stats.totalBiaya) }}
                        </p>
                        <div class="flex items-center gap-1 mt-1 text-[11px] text-green-700 font-medium">
                            Akumulasi pengeluaran
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
                
                <div class="p-4 border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-md bg-surface-container-low/30">
                    <h2 class="text-lg font-bold text-primary">Log Pemeliharaan Aktif</h2>
                    
                    <div class="w-full md:w-auto">
                        <div class="relative flex items-center gap-2 w-full">
                            <div class="relative flex items-center flex-grow md:flex-initial">
                                <span class="material-symbols-outlined absolute left-3 text-gray-400 text-[20px]">search</span>
                                <input v-model="searchQuery" class="pl-9 pr-4 py-1.5 border border-outline-variant rounded-lg bg-surface text-sm focus:ring-2 focus:ring-secondary/15 focus:border-secondary outline-none w-full md:w-64" placeholder="Cari logs..." type="text" />
                            </div>
                            <button type="button" @click="isScannerOpen = true" class="flex items-center justify-center p-1.5 rounded-lg bg-cyan-200 border border-outline-variant text-on-surface hover:bg-cyan-300 transition-all shrink-0" title="Scan Barcode">
                                <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto flex-grow">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-cyan-100 text-xs font-bold text-slate-700">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Nama Aset</th>
                                <th class="px-4 py-3 font-semibold">Kondisi</th>
                                <th class="px-4 py-3 font-semibold">Lokasi</th>
                                <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant text-sm">
                            <tr v-for="item in filteredLogsRusak" :key="item.id" class="hover:bg-slate-50/80 transition-all duration-300 hover:translate-x-2 cursor-pointer">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800">{{ item.nama_barang }}</div>
                                    <div class="text-xs text-slate-400 font-mono">{{ item.id_barcode || 'No Barcode' }}</div>
                                </td>
                                
                                <td class="px-4 py-3">
                                    <span v-if="item.kondisi === 'Rusak'" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700 border border-rose-200">
                                        {{ item.kondisi }}
                                    </span>
                                    <span v-else-if="item.kondisi === 'Dalam Perbaikan'" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200">
                                        {{ item.kondisi }}
                                    </span>
                                    <span v-else class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ item.kondisi }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-slate-600">
                                    {{ item.nama_gedung || '-' }} <span v-if="item.lokasi">({{ item.lokasi }})</span>
                                </td>
                                <td class="px-4 py-3 flex items-center justify-center gap-2">
                                    <button type="button" @click="openEditModal(item)" class="text-amber-600 hover:bg-amber-50 p-1.5 rounded-lg transition-colors" title="Proses Perbaikan">
                                        <span class="material-symbols-outlined">edit_square</span>
                                    </button>
                                </td>
                            </tr>

                            <tr v-if="filteredLogsRusak.length === 0">
                                <td colspan="4" class="px-4 py-8 text-center text-slate-400 bg-slate-50/30">
                                    <div class="flex flex-col items-center justify-center gap-1">
                                        <span class="material-symbols-outlined text-slate-300 text-4xl">inventory_2</span>
                                        <p class="text-xs font-bold">Tidak ada log aset rusak atau perbaikan ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 bg-surface-container-low/30 border-t border-outline-variant flex justify-between items-center mt-auto">
                    <p class="text-xs text-slate-500">Menampilkan {{ filteredLogsRusak.length }} data aset rusak</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 border-b border-outline-variant flex justify-between items-center bg-cyan-100">
                    <h2 class="text-sm font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[18px]">build</span> Aset Dalam Perbaikan
                    </h2>
                    <button type="button" class="text-secondary hover:rotate-180 transition-transform duration-500 p-1 rounded-full hover:bg-slate-100" title="Refresh Data">
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                    </button>
                </div>
                
                <div class="p-4 flex-grow overflow-y-auto max-h-[450px]">
                    <div class="space-y-3">                                                                                                                            
                        
                        <div v-for="unit in dalamPerbaikanList" :key="unit.id" class="p-3 bg-white border border-slate-300 rounded-xl flex items-center justify-between gap-3 hover:border-cyan-500 hover:bg-slate-50/80 transition-all duration-300 hover:translate-x-2 cursor-pointer">
                            
                            <div class="flex items-center gap-3 min-w-0 flex-grow">
                                <button @click="openPaymentModal(unit)" type="button" class="w-8 h-8 rounded-lg bg-cyan-100 text-cyan-700 hover:bg-cyan-600 hover:text-white flex items-center justify-center shrink-0 transition-colors group" title="Ubah Status Perbaikan">
                                    <!-- <span class="material-symbols-outlined text-[18px] group-hover:scale-110 transition-transform">build_circle</span> -->
                                     <span class="material-symbols-outlined">send_money</span>
                                </button>

                                <div class="min-w-0">
                                    <h4 class="font-semibold text-sm text-slate-800 truncate">{{ unit.nama_barang }}</h4>
                                    <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">location_on</span> {{ unit.nama_gedung || 'Lokasi -' }}
                                    </p>
                                    <p v-if="unit.id_barcode" class="text-xs font-semibold text-green-800 mt-0.5 font-mono">
                                        ID: {{ unit.id_barcode }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right shrink-0 pl-2">
                                <span class="text-[10px] bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full block text-center">
                                    Diproses
                                </span>
                                <span class="text-[9px] text-slate-400 block mt-1">
                                    {{ formatTanggalSingkat(unit.updated_at) }}
                                </span>
                            </div>

                        </div>

                        <div v-if="dalamPerbaikanList.length === 0" class="flex flex-col items-center justify-center py-12 text-slate-400 gap-2">
                            <span class="material-symbols-outlined text-3xl text-slate-300">construction</span>
                            <p class="text-xs font-bold text-center">Tidak ada aset aktif dalam perbaikan</p>
                        </div>

                    </div>
                </div>
            </div>
            
        </div>

    </main>
  </AuthenticatedLayout>
   <ModalUpdate :isOpen="isModalOpen" :item="selectedItem" @close="closeEditModal" />
   <ModalTambahLog :isOpen="isAddModalOpen" @close="isAddModalOpen = false" />
   <ModalPembayaran :isOpen="isPaymentModalOpen" :item="selectedPaymentItem" @close="closePaymentModal" />
   <ModalUpdate :isOpen="isModalOpen" :item="selectedItem" @close="closeEditModal" />
   <ModalScanner :isOpen="isScannerOpen" @close="isScannerOpen = false" @scan-success="handleScanSuccess" />
</template>