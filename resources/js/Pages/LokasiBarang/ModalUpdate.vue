<script setup>
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, watch } from 'vue';

const props = defineProps({
    show: Boolean,
    barang: Object
});

const emit = defineEmits(['close', 'success']);

const dataRuanganEdit = {
    "Gedung A": ['ruangan guru', 'ruangan kepala sekolah', 'ruangan tata usaha', 'Gudang peralatan', 'ruang Kesehatan', 'ruang tamu'],
    "Gedung B": ['lab computer', 'lab Kimia', 'lab IPA', 'perpustakaan', 'Gudang peralatan olahraga', 'kelas 7A', 'kelas 7B', 'kelas 7C'],
    "Gedung C": ['kelas 8A', 'kelas 8B', 'kelas 8C', 'kelas 9A', 'kelas 9B', 'kelas 9C']
};

const elegantSmallAlert = {
    popup: 'rounded-xl p-4 max-w-xs md:max-w-sm',
    title: 'text-base font-bold text-slate-800 pt-2',
    htmlContainer: 'text-xs text-slate-500 my-2',
    confirmButton: 'px-5 py-1.5 text-xs font-semibold text-white bg-blue-600 rounded-lg shadow-sm'
};

const form = useForm({
    id: null,
    nama_barang: '',
    id_barcode: '',
    nama_gedung: '',
    lokasi: '',
    foto: null 
});

const previewFotoUrl = ref(null);
const fileInput = ref(null);
const listRuangan = ref([]);

// Watcher tunggal dengan opsi deep & immediate untuk sinkronisasi data secara presisi
watch(() => props.barang, (newBarang) => {
    if (newBarang) {
        form.id = newBarang.id;
        form.nama_barang = newBarang.nama_barang;
        form.id_barcode = newBarang.id_barcode || '';
        form.nama_gedung = newBarang.nama_gedung || '';
        
        updateListRuangan(form.nama_gedung);
        form.lokasi = newBarang.lokasi || '';

        form.foto = null; 
        
        if (newBarang.foto) {
            // Ditambahkan timestamp agar preview selalu segar setelah upload baru sukses
            previewFotoUrl.value = `/storage/${newBarang.foto}?t=${new Date().getTime()}`;
        } else {
            previewFotoUrl.value = null;
        }
    }
}, { immediate: true, deep: true });

watch(() => form.nama_gedung, (newGedung) => {
    updateListRuangan(newGedung);
    if (props.barang && props.barang.nama_gedung !== newGedung) {
        form.lokasi = '';
    }
});

const updateListRuangan = (gedung) => {
    listRuangan.value = gedung && dataRuanganEdit[gedung] ? dataRuanganEdit[gedung] : [];
};

const triggerKamera = () => {
    fileInput.value.click();
};

const handleFotoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.foto = file; 
        const reader = new FileReader();
        reader.onload = (el) => {
            previewFotoUrl.value = el.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const submitUpdate = () => {
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Sedang memperbarui data logistik.',
        allowOutsideClick: false,
        customClass: { popup: 'rounded-xl p-4 max-w-xs', title: 'text-sm font-bold text-slate-800 pt-2', htmlContainer: 'text-xs text-slate-500' },
        didOpen: () => { Swal.showLoading(); }
    });

    form.post(`/lokasi-barang/update/${form.id}`, {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data barang telah diperbarui.',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: elegantSmallAlert
            }).then(() => {
                emit('success');
                closeModal();
            });
        },
        onError: () => {
            Swal.fire({ title: 'Error!', text: 'Terjadi kegagalan saat menyimpan data.', icon: 'error', customClass: elegantSmallAlert });
        }
    });
};

const closeModal = () => {
    form.reset();
    previewFotoUrl.value = null;
    emit('close');
};
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm transition-opacity">
        <div class="w-full max-w-md bg-white border-0 rounded-2xl shadow-xl overflow-hidden transform transition-all">

            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-green-500/10 text-green-600 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined">build</span>
                    </div>
                        <div>
                            <h5 class="font-bold text-sm text-slate-800 tracking-tight">Update lokasi & Detail Aset</h5>
                            <p class="text-[11px] text-slate-400 font-medium">Perbarui status unit inventaris</p>
                        </div>
                    </div>
                <button @click="closeModal" type="button" class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg transition-colors focus:outline-none">
                    &times;
                </button>
            </div>

            <form @submit.prevent="submitUpdate">
                <div class="p-4 space-y-4 text-xs md:text-sm">
                    
                    <div>
                        <label class="block text-slate-700 font-semibold mb-1">Nama Barang</label>
                        <input type="text" v-model="form.nama_barang" disabled class="w-full bg-slate-100 border border-slate-200 text-slate-500 py-1.5 px-3 rounded-lg focus:outline-none opacity-70 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-slate-700 font-semibold mb-1">ID Barang / Barcode</label>
                        <input type="text" v-model="form.id_barcode" disabled class="w-full bg-slate-100 border border-slate-200 text-slate-500 py-1.5 px-3 rounded-lg focus:outline-none opacity-70 cursor-not-allowed">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-slate-700 font-semibold mb-1">Pilih Gedung</label>
                            <select v-model="form.nama_gedung" required class="w-full bg-slate-50 border border-slate-200 text-slate-700 py-1.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                <option value="">-- Pilih --</option>
                                <option value="Gedung A">Gedung A</option>
                                <option value="Gedung B">Gedung B</option>
                                <option value="Gedung C">Gedung C</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-700 font-semibold mb-1">Pilih Ruangan</label>
                            <select v-model="form.lokasi" :disabled="listRuangan.length === 0" required class="w-full bg-slate-50 border border-slate-200 text-slate-700 py-1.5 px-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition disabled:opacity-50">
                                <option value="">-- Pilih Ruangan --</option>
                                <option v-for="ruangan in listRuangan" :key="ruangan" :value="ruangan">{{ ruangan }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-slate-700 font-semibold mb-1">Ambil / Update Foto Barang</label>
                        <div class="flex items-center gap-3">
                            <input type="file" ref="fileInput" @change="handleFotoChange" accept="image/*" capture="environment" class="hidden">
                            
                            <button type="button" @click="triggerKamera" class="bg-blue-50 text-blue-600 hover:bg-blue-100 font-medium text-xs px-3 py-2 rounded-lg border border-blue-200 flex items-center gap-2 transition duration-150">
                                <span class="material-symbols-outlined text-sm">photo_camera</span> Ambil Foto Kamera
                            </button>
                            <span class="text-xs text-slate-400 italic truncate max-w-[200px]">
                                {{ form.foto ? form.foto.name : 'Belum ada foto baru diambil' }}
                            </span>
                        </div>
                        
                        <div v-if="previewFotoUrl" class="mt-2">
                            <p class="text-[11px] text-slate-400 mb-1">Pratinjau Foto:</p>
                            <img :src="previewFotoUrl" alt="Preview" class="w-20 h-20 object-cover rounded-lg border border-slate-200">
                        </div>
                    </div>

                </div>

                <div class="border-t border-slate-100 p-3 flex justify-end gap-2">
                    <button type="button" @click="closeModal" class="px-4 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition shadow-sm">Batal</button>
                    <button type="submit" :disabled="form.processing" class="px-4 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm disabled:opacity-50">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</template>