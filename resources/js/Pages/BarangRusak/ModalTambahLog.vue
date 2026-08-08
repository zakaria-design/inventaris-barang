<script setup>
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    isOpen: Boolean
});

const emit = defineEmits(['close']);

// Mapping Ruangan sesuai instruksi
const gedungRuanganMap = {
    'Gedung A': ['ruangan guru', 'ruangan kepala sekolah', 'ruangan tata usaha', 'Gudang peralatan', 'ruang Kesehatan', 'ruang tamu'],
    'Gedung B': ['lab computer', 'lab Kimia', 'lab IPA', 'perpustakaan', 'Gudang peralatan olahraga', 'kelas 7A', 'kelas 7B', 'kelas 7C'],
    'Gedung C': ['kelas 8A', 'kelas 8B', 'kelas 8C', 'kelas 9A', 'kelas 9B', 'kelas 9C']
};

// State Lokal Dropdown
const selectedGedung = ref('');
const selectedRuangan = ref('');
const listBarang = ref([]);
const isLoadingBarang = ref(false);

const form = useForm({
    barang_id: '',
    kondisi: 'Rusak'
});

// Dropdown 2: Tergantung Gedung
const availableRuangan = computed(() => {
    return selectedGedung.value ? gedungRuanganMap[selectedGedung.value] : [];
});

// Watcher: Reset ruangan jika gedung ganti
watch(selectedGedung, () => {
    selectedRuangan.value = '';
    listBarang.value = [];
    form.barang_id = '';
});

// Watcher: Fetch Barang jika ruangan dipilih
watch(selectedRuangan, async (newRuangan) => {
    form.barang_id = '';
    if (newRuangan) {
        isLoadingBarang.value = true;
        try {
            const response = await axios.get(`/api/fetch-barang/${encodeURIComponent(newRuangan)}`);
            listBarang.value = response.data;
        } catch (error) {
            console.error("Error fetching barang:", error);
        } finally {
            isLoadingBarang.value = false;
        }
    } else {
        listBarang.value = [];
    }
});

const submit = () => {
    // Cari text nama barang dari listBarang untuk ditampilkan di alert
    const barangTerpilih = listBarang.value.find(b => b.id === form.barang_id);
    const namaBarangText = barangTerpilih ? barangTerpilih.nama_barang : 'Aset';

    form.post('/barang-rusak/store', {
        onSuccess: () => {
            closeModal();
            
            // ALERT SUKSES KUSTOM MODERN
            Swal.fire({
                title: 'Update Kondisi Berhasil',
                text: `${namaBarangText} kini telah diperbarui dengan status: ${form.kondisi}.`,
                icon: 'success',
                showConfirmButton: true,
                confirmButtonText: 'Selesai',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
                    title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
                    htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
                    confirmButton: 'bg-green-600 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-green-700 transition-colors border-0 outline-none focus:ring-0'
                },
                buttonsStyling: false
            });
        },
        onError: () => {
            // ALERT GAGAL KUSTOM MODERN
            Swal.fire({
                title: 'Gagal Memproses',
                text: 'Silakan periksa kembali data nominal atau koneksi sistem.',
                icon: 'error',
                showConfirmButton: true,
                confirmButtonText: 'Coba Lagi',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
                    title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
                    htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
                    confirmButton: 'bg-red-600 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-red-700 transition-colors border-0 outline-none focus:ring-0'
                },
                buttonsStyling: false
            });
        }
    });
};

const closeModal = () => {
    selectedGedung.value = '';
    selectedRuangan.value = '';
    form.reset();
    emit('close');
};
</script>

<template>
    <transition enter-active-class="duration-300 ease-out" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="duration-200 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
        <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all">
                
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">box_add</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Tambah Log Kerusakan</h3>
                            <p class="text-[11px] text-slate-400">Pilih aset yang mengalami kendala</p>
                        </div>
                    </div>
                    <button @click="closeModal" class="text-slate-400 hover:text-slate-600 focus:outline-none">&times;</button>
                </div>

                <form @submit.prevent="submit">
                    <div class="p-6 space-y-4">
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Gedung</label>
                            <select v-model="selectedGedung" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-white text-sm focus:ring-4 focus:ring-green-500/5 focus:border-green-500 outline-none transition-all appearance-none">
                                <option value="" disabled>-- Pilih Gedung --</option>
                                <option value="Gedung A">Gedung A</option>
                                <option value="Gedung B">Gedung B</option>
                                <option value="Gedung C">Gedung C</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Ruangan</label>
                            <select v-model="selectedRuangan" :disabled="!selectedGedung" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-white text-sm focus:ring-4 focus:ring-green-500/5 focus:border-green-500 outline-none transition-all appearance-none disabled:bg-slate-50 disabled:cursor-not-allowed">
                                <option value="" disabled>-- Pilih Ruangan --</option>
                                <option v-for="ruang in availableRuangan" :key="ruang" :value="ruang">{{ ruang }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                Pilih Barang / Aset 
                                <span v-if="isLoadingBarang" class="ml-2 text-green-500 animate-pulse text-[10px] normal-case font-medium">(Memuat...)</span>
                            </label>
                            <select v-model="form.barang_id" :disabled="!selectedRuangan || listBarang.length === 0" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-white text-sm focus:ring-4 focus:ring-green-500/5 focus:border-green-500 outline-none transition-all appearance-none disabled:bg-slate-50">
                                <option value="" disabled>{{ selectedRuangan && listBarang.length === 0 ? 'Tidak ada barang tersedia' : '-- Pilih Barang --' }}</option>
                                <option v-for="brg in listBarang" :key="brg.id" :value="brg.id">
                                    {{ brg.nama_barang }} - {{ brg.id_barcode || 'No Barcode' }}
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kondisi Kerusakan</label>
                            <select v-model="form.kondisi" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-sm font-semibold text-rose-600 focus:ring-4 focus:ring-rose-500/5 focus:border-rose-500 outline-none transition-all appearance-none">
                                <option value="Rusak">Rusak</option>
                                <option value="Rusak Parah">Rusak Parah</option>
                            </select>
                        </div>

                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex gap-2.5 justify-end">
                        <button type="button" @click="closeModal" class="px-4 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700 transition-colors">Batal</button>
                        <button type="submit" :disabled="form.processing || !form.barang_id" class="px-5 py-2 bg-green-600 text-white rounded-xl text-xs font-bold hover:bg-green-700 transition-all shadow-lg shadow-green-600/20 disabled:opacity-50">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Log' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </transition>
</template>