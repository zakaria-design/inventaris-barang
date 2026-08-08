<script setup>
        import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2'; // <--- Import SweetAlert2 di sini

        const props = defineProps({
        show: Boolean
        });

        const emit = defineEmits(['close']);

        // Dapatkan tanggal hari ini dalam format YYYY-MM-DD
        const today = new Date().toISOString().split('T')[0];

        // Inisialisasi State Form Menggunakan Inertia Form Helper
        const form = useForm({
        nama_barang: '',
        total_barang: '',
        jenis_transaksi: '',
        tanggal_pembelian: today,
        total_biaya: '',
        sumber_dana: '',
        bukti_transaksi: null
        });

        // Fungsi pemformatan nominal mata uang rupiah saat mengetik
        const formatCurrencyInput = (event) => {
        let value = event.target.value.replace(/\D/g, "");
        form.total_biaya = value ? new Intl.NumberFormat('id-ID').format(value) : '';
        };

        // notifikasi sweet alert
        const submitForm = () => {
        form.transform((data) => ({
            ...data,
            total_biaya: data.total_biaya ? data.total_biaya.replace(/\./g, '') : null
        })).post('/dashboard/store', { 
            preserveScroll: true,
        onSuccess: () => {
        form.reset();
        emit('close');

        // Tampilkan Notifikasi Sukses SweetAlert2 Tepat di Tengah Layar
          Swal.fire({
            title: 'Transaksi Berhasil!',
            text: 'Data inventaris baru Anda telah sukses disimpan ke sistem.',
            icon: 'success', // Menggunakan warna hijau bawaan SweetAlert2
            showConfirmButton: true,
            confirmButtonText: 'Selesai',
            background: '#ffffff',
            
            // Pembaruan class agar berukuran kecil, ramping, dan elegan
            customClass: {
                popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
                title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
                htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
                confirmButton: 'bg-green-600 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-green-800 transition-colors border-0 outline-none focus:ring-0'
            },
            buttonsStyling: false // Wajib dimatikan agar tombol bg-black Tailwind diterapkan
        });
        },
        onError: (errors) => {
            console.log("Terjadi kegagalan validasi backend:", errors);
            
            Swal.fire({
                title: 'Gagal Menyimpan',
                text: 'Periksa kembali data inputan Anda.',
                icon: 'error',
                showConfirmButton: true,
                confirmButtonText: 'Coba Lagi',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
                    title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
                    htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
                    confirmButton: 'bg-slate-800 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-slate-900 transition-colors border-0 outline-none focus:ring-0'
                },
                buttonsStyling: false
            });
        }
        });
        };
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-x-hidden overflow-y-auto bg-slate-900/40 backdrop-blur-sm">
    
    <div class="relative w-full max-w-md bg-slate-100 rounded-2xl shadow-2xl border border-gray-100 overflow-hidden transform transition-all">
      
      <!-- <div class="px-5 py-4 flex items-center justify-between bg-black text-white">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-lg">box_add</span>
          <h5 class="font-bold text-sm">Input Data Inventaris Baru</h5>
        </div>
        <button @click="emit('close')" type="button" class="text-gray-400 hover:text-white transition-colors p-1 rounded-lg flex items-center justify-center border-0 bg-transparent outline-none">
          <span class="material-symbols-outlined text-base">close</span>
        </button>
      </div> -->

      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined">box_add</span>
          </div>
          <div>
            <h5 class="font-bold text-sm text-slate-800 tracking-tight">Tambah Aset & Inventaris Baru</h5>
            <p class="text-[11px] text-slate-400 font-medium">Tambahkan unit inventaris baru kedalam sistem</p>
          </div>
        </div>
        <button @click="emit('close')" type="button" class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg transition-colors focus:outline-none">
            x
        </button>
      </div>
      
      <form @submit.prevent="submitForm">
        <div class="p-5 space-y-4 bg-slate-50/40 max-h-[70vh] overflow-y-auto">
          
          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Nama Barang</label>
            <input v-model="form.nama_barang" type="text" required placeholder="Contoh: Komputer" class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm" />
            <span v-if="form.errors.nama_barang" class="text-xs text-red-500 mt-1 block">{{ form.errors.nama_barang }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Total Barang (Kuantitas)</label>
            <input v-model="form.total_barang" type="number" min="1" required placeholder="Contoh: 5" class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm" />
            <span v-if="form.errors.total_barang" class="text-xs text-red-500 mt-1 block">{{ form.errors.total_barang }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Jenis Transaksi</label>
            <select v-model="form.jenis_transaksi" required class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm">
              <option value="" disabled>-- Pilih Jenis Transaksi --</option>
              <option value="pembelian">Pembelian</option>
              <option value="stok">Stok</option>
            </select>
            <span v-if="form.errors.jenis_transaksi" class="text-xs text-red-500 mt-1 block">{{ form.errors.jenis_transaksi }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Tanggal Pembelian</label>
            <input v-model="form.tanggal_pembelian" type="date" required class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm" />
            <span v-if="form.errors.tanggal_pembelian" class="text-xs text-red-500 mt-1 block">{{ form.errors.tanggal_pembelian }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Sumber Dana</label>
            <input v-model="form.sumber_dana" type="text" required placeholder="Contoh: Dana BOS" class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm" />
            <span v-if="form.errors.sumber_dana" class="text-xs text-red-500 mt-1 block">{{ form.errors.sumber_dana }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Total Biaya</label>
            <input :value="form.total_biaya" @input="formatCurrencyInput" type="text" placeholder="Boleh kosong jika hanya tambah stok" class="w-full bg-white px-3 py-2 rounded-lg border border-gray-200 text-gray-800 text-xs focus:ring-1 focus:ring-black focus:border-black shadow-sm" />
            <div class="text-[10px] text-gray-400 mt-1 leading-relaxed">Nilai akan dibagi otomatis berdasarkan kuantitas barang</div>
            <span v-if="form.errors.total_biaya" class="text-xs text-red-500 mt-1 block">{{ form.errors.total_biaya }}</span>
          </div>

          <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-800 mb-1">Bukti Transaksi</label>
            <input @input="form.bukti_transaksi = $event.target.files[0]" type="file" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
            <span v-if="form.errors.bukti_transaksi" class="text-xs text-red-500 mt-1 block">{{ form.errors.bukti_transaksi }}</span>
          </div>

        </div>

        <div class="px-5 py-3 bg-gray-50 border-t border-white flex items-center justify-end gap-2">
          <button @click="emit('close')" type="button" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-600 bg-gray-200 hover:bg-gray-300 transition-colors">
            Batal
          </button>
          <button type="submit" :disabled="form.processing" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-all disabled:opacity-50">
            {{ form.processing ? 'Menyimpan...' : 'Simpan Data' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>