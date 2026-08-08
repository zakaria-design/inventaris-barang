<script setup>
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2'; // <--- 1. IMPORT SWEETALERT2
import { computed, watch } from 'vue';

const props = defineProps({
  show: Boolean,
  item: Object
});

const emit = defineEmits(['close']);

const form = useForm({
  nama_gedung: '',
  lokasi: ''
});

// Pemetaan data ruangan untuk masing-masing gedung
const listRuangan = {
  'Gedung A': [
    'ruangan guru', 
    'ruangan kepala sekolah', 
    'ruangan tata usaha', 
    'Gudang peralatan', 
    'ruang Kesehatan', 
    'ruang tamu'
  ],
  'Gedung B': [
    'lab computer', 
    'lab Kimia', 
    'lab IPA', 
    'perpustakaan', 
    'Gudang peralatan olahraga', 
    'kelas 7A', 
    'kelas 7B', 
    'kelas 7C'
  ],
  'Gedung C': [
    'kelas 8A', 
    'kelas 8B', 
    'kelas 8C', 
    'kelas 9A', 
    'kelas 9B', 
    'kelas 9C'
  ]
};

// Computed property untuk mendapatkan opsi ruangan secara dinamis
const opsiRuanganTersedia = computed(() => {
  return listRuangan[form.nama_gedung] || [];
});

// Menjaga agar form terisi saat modal dibuka
watch(() => props.item, (newItem) => {
  if (newItem) {
    form.nama_gedung = newItem.nama_gedung || '';
    form.lokasi = newItem.lokasi || '';
  }
});

// Jika gedung diubah, reset input ruangan
watch(() => form.nama_gedung, (newGedung, oldGedung) => {
  if (oldGedung !== undefined && oldGedung !== '') {
    form.lokasi = '';
  }
});

const submitDistribusi = () => {
  form.put(`/distribusi-barang/${props.item.id}`, {
    onSuccess: () => {
      emit('close');
      
      // SweetAlert2 Elegan: Kotak kecil, font mikro, tanpa auto-close, dengan tombol
      Swal.fire({
        title: 'Distribusi Berhasil',
        text: `Barang telah ditempatkan di ${form.nama_gedung} — ${form.lokasi}.`,
        icon: 'success', // Tetap menggunakan warna hijau bawaan SweetAlert2
        showConfirmButton: true, // Tombol dimunculkan kembali
        confirmButtonText: 'Selesai',
        background: '#ffffff',
        
        // Desain custom agar layout box dan tombol tetap berukuran kecil & slim
        customClass: {
          popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
          title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
          htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
          confirmButton: 'bg-green-600 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-green-900 transition-colors border-0 outline-none focus:ring-0'
        },
        buttonsStyling: false // Mematikan style tombol default agar class Tailwind di atas bekerja penuh
      });
    },
    onError: () => {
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
          confirmButton: 'bg-green-800 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-slate-900 transition-colors border-0 outline-none focus:ring-0'
        },
        buttonsStyling: false
      });
    }
  });

};
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
    <div class="w-full max-w-md bg-white border border-outline-variant/50 rounded-2xl shadow-xl overflow-hidden">

      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-green-500/10 text-green-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">move_group</span>
          </div>
          <div>
            <h5 class="font-bold text-sm text-slate-800 tracking-tight">Atur & Kelola Lokasi Aset</h5>
            <p class="text-[11px] text-slate-400 font-medium">Distribusikan unit inventaris</p>
          </div>
        </div>
        <button @click="emit('close')" type="button" class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg transition-colors focus:outline-none">
            x
        </button>
      </div>
      
      <form @submit.prevent="submitDistribusi">
        <div class="p-5 space-y-3.5 bg-slate-50/50">
          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Nama Barang</label>
            <input type="text" :value="item?.nama_barang" class="w-full bg-slate-200/60 px-3 py-2 rounded-lg border border-slate-300/60 text-slate-700 text-xs font-medium focus:outline-none cursor-not-allowed select-none" readonly />
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Pilih Gedung</label>
            <select v-model="form.nama_gedung" required class="w-full bg-white px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-xs focus:ring-1 focus:ring-black focus:border-black outline-none">
              <option value="" disabled>-- Pilih Kompleks Gedung --</option>
              <option value="Gedung A">Gedung A</option>
              <option value="Gedung B">Gedung B</option>
              <option value="Gedung C">Gedung C</option>
            </select>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Ruangan</label>
            
            <select v-model="form.lokasi" 
                    required 
                    :disabled="!form.nama_gedung"
                    class="w-full bg-white px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-xs focus:ring-1 focus:ring-black focus:border-black outline-none disabled:bg-slate-100 disabled:cursor-not-allowed">
              <option value="" disabled>
                {{ form.nama_gedung ? '-- Pilih Ruangan --' : 'Silakan pilih gedung terlebih dahulu' }}
              </option>
              <option v-for="ruang in opsiRuanganTersedia" :key="ruang" :value="ruang">
                {{ ruang }}
              </option>
            </select>
          </div>
        </div>
        
        <div class="px-5 py-3 border-t border-outline-variant/30 flex justify-end gap-2 bg-slate-100">
          <button type="button" @click="emit('close')" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md font-medium text-xs hover:bg-gray-400 transition-colors">
            Batal
          </button>
          <button type="submit" :disabled="form.processing" class="bg-green-600 text-white px-4 py-2 rounded-md font-medium text-xs hover:bg-green-700 transition-colors disabled:opacity-50">
            Simpan Tujuan
          </button>
        </div>
      </form>

    </div>
  </div>
</template>