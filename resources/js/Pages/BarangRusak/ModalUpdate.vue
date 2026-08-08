<script setup>
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2'; // <-- 1. Import SweetAlert2 di sini
import { watch } from 'vue';

const props = defineProps({
    isOpen: Boolean,
    item: Object
});

const emit = defineEmits(['close']);

const form = useForm({
    kondisi: ''
});

watch(() => props.item, (newItem) => {
    if (newItem) {
        form.kondisi = newItem.kondisi;
    }
}, { immediate: true });

const submit = () => {
    form.put(`/barang-rusak/${props.item.id}`, {
        onSuccess: () => {
            closeModal();
            
            // 2. SweetAlert2 Elegan: Sukses Update Kondisi
            Swal.fire({
                title: 'Pembaruan Berhasil',
                text: `${props.item.nama_barang} sekarang berstatus Kondisi: ${form.kondisi}.`,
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
            // 3. SweetAlert2 Elegan: Gagal Update Kondisi
            Swal.fire({
                title: 'Gagal Memproses',
                text: 'Silakan periksa kembali koneksi atau kelengkapan data.',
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
    form.clearErrors();
    emit('close');
};
</script>

<template>
    <transition
        enter-active-class="transition ease-out duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            
            <transition
                enter-active-class="transition ease-out duration-300"
                enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                leave-active-class="transition ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            >
                <div class="bg-white w-full max-w-md border border-slate-100 shadow-2xl rounded-2xl overflow-hidden transform transition-all">
                    
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined">build</span>
                            </div>
                            <div>
                                <h5 class="font-bold text-sm text-slate-800 tracking-tight">Ubah Kondisi Aset</h5>
                                <p class="text-[11px] text-slate-400 font-medium">Perbarui status kelayakan unit inventaris</p>
                            </div>
                        </div>
                        <button @click="closeModal" type="button" class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg transition-colors focus:outline-none">
                            &times;
                        </button>
                    </div>
                    
                    <form @submit.prevent="submit">
                        <div class="p-6 space-y-4">
                            
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-2.5">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="font-medium text-slate-400">ID Barcode</span>
                                    <span class="font-mono font-bold text-slate-700">{{ item?.id_barcode || '-' }}</span>
                                </div>
                                <div class="border-t border-slate-200/60 my-1"></div>
                                <div class="text-xs">
                                    <span class="font-medium text-slate-400 block mb-0.5">Nama Aset / Barang</span>
                                    <span class="font-semibold text-slate-800 block truncate">{{ item?.nama_barang }}</span>
                                </div>
                                <div class="border-t border-slate-200/60 my-1"></div>
                                <div class="text-xs">
                                    <span class="font-medium text-slate-400 block mb-0.5">Lokasi Terdaftar</span>
                                    <span class="font-medium text-slate-600 block truncate">
                                        {{ item?.nama_gedung ? `${item.nama_gedung} (${item.lokasi || '-'})` : '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="pt-1">
                                <label for="modal_kondisi" class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center gap-1">
                                    Status Kondisi Terbaru <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <select id="modal_kondisi" v-model="form.kondisi" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl bg-white text-sm text-slate-800 focus:ring-4 focus:ring-slate-900/5 focus:border-slate-900 outline-none cursor-pointer transition-all appearance-none font-medium">
                                        <option value="Rusak">Rusak </option>
                                        <option value="Dalam Perbaikan">Dalam Perbaikan </option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                                    </div>
                                </div>
                                <span v-if="form.errors.kondisi" class="text-[11px] text-rose-500 font-medium mt-1 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[13px]">error</span> {{ form.errors.kondisi }}
                                </span>
                            </div>

                        </div>

                        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/70 flex gap-2.5 justify-end">
                            <button @click="closeModal" type="button" class="px-4 py-2 border border-slate-200 text-slate-600 bg-white rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors focus:outline-none">
                                Batal
                            </button>
                            <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-800 transition-all shadow-md shadow-slate-900/10 disabled:opacity-50 flex items-center gap-1.5">
                                <span v-if="form.processing" class="animate-spin rounded-full h-3 w-3 border-2 border-white border-b-transparent"></span>
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </transition>
        </div>
    </transition>
</template>