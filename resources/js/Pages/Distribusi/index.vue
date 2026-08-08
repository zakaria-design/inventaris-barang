<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { onMounted, ref } from 'vue';
import ModalDistribusi from './ModalDistribusi.vue';
import ModalKamera from './ModalKamera.vue';

const props = defineProps({
  title: String,
  summaryGedung: {
    type: Array,
    default: () => []
  },
  inventories: {
    type: Array,
    default: () => []
  }
});

// State untuk mengontrol visibilitas modal secara reaktif
const isModalKameraOpen = ref(false);
const isModalDistribusiOpen = ref(false);
const activeItem = ref(null);

const openModalKamera = (item) => {
  activeItem.value = item;
  isModalKameraOpen.value = true;
};

const openModalDistribusi = (item) => {
  activeItem.value = item;
  isModalDistribusiOpen.value = true;
};

// Fungsi pembantu untuk memformat mata uang Rupiah
const formatRupiah = (angka) => {
  if (!angka) return '-';
  return 'Rp ' + Number(angka).toLocaleString('id-ID', { minimumFractionDigits: 0 });
};

// Fungsi pembantu untuk memformat tanggal teks Indonesia
const formatTanggal = (tanggalStr) => {
  if (!tanggalStr) return '-';
  const tanggal = new Date(tanggalStr);
  return tanggal.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

// Fungsi pemetaan kategori (Dipindahkan ke dalam script setup agar bisa dibaca template)
const getCategoryMeta = (namaBarang) => {
  const namaLower = (namaBarang || '').toLowerCase();
  let category = 'Lainnya'; 
  let icon = 'box';

  if (namaLower.includes('laptop')) { category = 'Laptop'; icon = 'laptop_mac'; }
  else if (namaLower.includes('komputer') || namaLower.includes('computer') || namaLower.includes('server')) { category = 'Komputer & Server'; icon = 'desktop_windows'; }
  else if (namaLower.includes('meja')) { category = 'Meja'; icon = 'table_restaurant'; }
  else if (namaLower.includes('kursi')) { category = 'Kursi'; icon = 'chair'; }
  else if (namaLower.includes('printer') || namaLower.includes('scanner') || namaLower.includes('fotokopi')) { category = 'Peralatan Cetak'; icon = 'print'; }
  else if (namaLower.includes('papan tulis') || namaLower.includes('penghapus papan') || namaLower.includes('spidol') || namaLower.includes('kapur')) { category = 'Alat Tulis & Papan'; icon = 'edit_note'; }
  else if (namaLower.includes('lemari kelas') || namaLower.includes('lemari arsip') || namaLower.includes('rak buku') || namaLower.includes('brankas')) { category = 'Lemari & Rak'; icon = 'shelves'; }
  else if (namaLower.includes('proyektor') || namaLower.includes('layar proyektor') || namaLower.includes('televisi') || namaLower.includes('tv')) { category = 'Multimedia Display'; icon = 'co_present'; }
  else if (namaLower.includes('speaker') || namaLower.includes('sound system') || namaLower.includes('mikrofon') || namaLower.includes('amplifier') || namaLower.includes('headset')) { category = 'Audio / Sound'; icon = 'volume_up'; }
  else if (namaLower.includes('kipas angin') || namaLower.includes('ac')) { category = 'Pendingin Ruangan'; icon = 'mode_fan'; }
  else if (namaLower.includes('router') || namaLower.includes('switch jaringan') || namaLower.includes('kabel lan')) { category = 'Perangkat Jaringan'; icon = 'router'; }
  else if (namaLower.includes('kabel roll') || namaLower.includes('bel sekolah') || namaLower.includes('genset')) { category = 'Fasilitas Listrik'; icon = 'electrical_services'; }
  else if (namaLower.includes('tempat sampah') || namaLower.includes('tong sampah') || namaLower.includes('sapu') || namaLower.includes('pel') || namaLower.includes('ember') || namaLower.includes('pengki') || namaLower.includes('pembersih') || namaLower.includes('lap kain') || namaLower.includes('vacuum')) { category = 'Alat Kebersihan'; icon = 'mop'; }
  else if (namaLower.includes('mikroskop') || namaLower.includes('gelas ukur') || namaLower.includes('tabung reaksi') || namaLower.includes('spiritus') || namaLower.includes('timbangan digital') || namaLower.includes('termometer') || namaLower.includes('pipet') || namaLower.includes('beaker') || namaLower.includes('organ tubuh') || namaLower.includes('skeleton')) { category = 'Alat Laboratorium'; icon = 'biotech'; }
  else if (namaLower.includes('buku pelajaran') || namaLower.includes('buku referensi') || namaLower.includes('majalah') || namaLower.includes('katalog')) { category = 'Pustaka & Buku'; icon = 'menu_book'; }
  else if (namaLower.includes('bola') || namaLower.includes('net') || namaLower.includes('raket') || namaLower.includes('shuttlecock') || namaLower.includes('matras') || namaLower.includes('peluit') || namaLower.includes('cone') || namaLower.includes('stopwatch') || namaLower.includes('ring basket') || namaLower.includes('gawang') || namaLower.includes('olahraga')) { category = 'Alat Olahraga'; icon = 'sports_soccer'; }
  else if (namaLower.includes('telepon') || namaLower.includes('absensi') || namaLower.includes('mimbar') || namaLower.includes('gorden') || namaLower.includes('karpet') || namaLower.includes('jam dinding') || namaLower.includes('scanner barcode')) { category = 'Perlengkapan Kantor & Aula'; icon = 'corporate_fare'; }
  else if (namaLower.includes('cctv') || namaLower.includes('apar') || namaLower.includes('p3k')) { category = 'Keamanan & Keselamatan'; icon = 'security'; }
  else if (namaLower.includes('mukena') || namaLower.includes('sandal')) { category = 'Perlengkapan Ibadah'; icon = 'mosque'; }

  return { category, icon };
};

// Menjaga fungsionalitas mikro-interaksi border kartu saat di-hover
onMounted(() => {
  document.querySelectorAll('.grid-cards > div').forEach(card => {
    card.addEventListener('mouseenter', () => {
      card.style.borderColor = '#0058be';
    });
    card.addEventListener('mouseleave', () => {
      card.style.borderColor = '#c6c6cd';
    });
  });
});
</script>

<template>
  <AuthenticatedLayout>
          <div class=" flex flex-col theme-custom-colors">
              <div class=" space-y-xxl max-w-container-max mx-auto w-full">
                  
                  <section>
                      <div class="flex flex-col gap-1 mb-4">
                          <h1 class="font-bold text-xl text-on-surface whitespace-nowrap">Manajemen Distribusi Barang</h1>
                            <p class="text-sm text-slate-500 max-w-2xl">
                                Kelola dan distribusikan semua aset pendidikan Anda secara efisien.
                            </p>
                      </div>
                      
                      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                          <div v-for="(gedung, index) in summaryGedung"
                              :key="index"
                              class="bg-white dark:bg-surface-container-lowest rounded-2xl border border-slate-200/70 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                              <div class="p-4">
                                  <div class="flex items-center gap-3">
                                      
                                      <!-- Icon -->
                                      <div :class="[
                                              gedung.is_critical
                                                  ? 'bg-red-100 text-red-600'
                                                  : 'bg-blue-100 text-blue-600',
                                              'w-12 h-12 rounded-xl flex items-center justify-center shrink-0']">
                                          <span
                                              class="material-symbols-outlined text-2xl">
                                              {{ gedung.icon }}
                                          </span>
                                      </div>

                                      <!-- Content -->
                                      <div class="flex-1 min-w-0">
                                          <p class="text-sm font-semibold text-slate-500 truncate">
                                              {{ gedung.nama }}
                                          </p>

                                          <div class="flex items-end gap-1">
                                              <h4 class="text-2xl font-bold text-slate-800">
                                                  {{ Number(gedung.total_unit).toLocaleString('id-ID') }}
                                              </h4>
                                              <span class="text-xs text-slate-500 mb-1">
                                                  Barang
                                              </span>
                                          </div>
                                      </div>
                                  </div>

                                  <!-- Progress -->
                                  <div class="mt-4">
                                      <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                          <div
                                              :class="[
                                                  gedung.is_critical
                                                      ? 'bg-red-500'
                                                      : 'bg-blue-500',
                                                  'h-full rounded-full transition-all duration-500'
                                              ]"
                                              :style="{ width: gedung.persentase + '%' }">
                                            </div>
                                      </div>

                                      <div class="flex justify-between items-center mt-2">
                                          <span class="text-xs text-slate-500">
                                              {{ gedung.persentase }}% Terisi
                                          </span>

                                          <span
                                              v-if="gedung.is_critical"
                                              class="px-2 py-0.5 text-[11px] font-medium rounded-full bg-red-100 text-red-600">
                                              Kritis
                                          </span>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      
                  </section>

                  <section>
                      <div class="flex items-center justify-between mb-lg">
                          <h3 class="font-bold text-md text-on-surface">Tabel Distribusi Barang</h3>
                      </div>

                      <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-[0px_4px_6px_-1px_rgba(0,0,0,0.05)] overflow-hidden">
                          <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse whitespace-nowrap">
                                <thead>
                                    <tr class="bg-cyan-100">
                                        <th class="px-4 md:px-lg py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-start">Nama Barang</th>
                                        <th class="px-4 md:px-lg py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-start">ID Barang</th>
                                        <th class="px-4 md:px-lg py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-start">Harga</th>
                                        <th class="px-4 md:px-lg py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-start">Sumber Dana</th>
                                        <th class="px-4 md:px-lg py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-start">Tanggal Pembelian</th>
                                        <th class="py-3 font-bold text-[10px] md:text-xs text-on-surface-variant text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr v-for="item in inventories" :key="item.id" class="hover:bg-slate-200 transition-colors">
                                        <td class="px-4 md:px-lg py-2.5 text-xs md:text-sm"> 
                                            <div class="flex items-center gap-2 md:gap-3">
                                                <div class="w-8 h-8 md:w-10 md:h-10 rounded bg-amber-100 flex items-center justify-center shrink-0">
                                                    <span class="material-symbols-outlined text-lg md:text-xl text-on-surface-variant" :data-icon="getCategoryMeta(item.nama_barang).icon">
                                                    {{ getCategoryMeta(item.nama_barang).icon }}
                                                    </span>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-on-surface text-[11px] md:text-sm">{{ item.nama_barang }}</p>
                                                    <p class="text-on-surface-variant text-[10px] md:text-xs text-secondary">{{ getCategoryMeta(item.nama_barang).category }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-4 md:px-lg py-2.5 text-[11px] md:text-sm font-mono font-bold text-blue-600">
                                            {{ item.id_barcode || 'Belum Di-generate' }}
                                        </td>

                                        <td class="px-4 md:px-lg py-2.5 text-[11px] md:text-sm font-mono text-on-surface-variant">
                                            {{ formatRupiah(item.harga) }}
                                        </td>

                                        <td class="px-4 md:px-lg py-2.5 text-[11px] md:text-sm"> 
                                            {{ item.sumber_dana || '-' }}
                                        </td>

                                        <td class="px-4 md:px-lg py-2.5 text-[11px] md:text-sm">
                                            {{ formatTanggal(item.tanggal_pembelian) }}
                                        </td>

                                        <td class="px-4 md:px-lg py-2.5 text-[11px] md:text-sm flex items-center justify-center gap-1 md:gap-2"> 
                                            <button type="button"
                                                @click="openModalKamera(item)"
                                                class="text-purple-500 hover:bg-purple-50 p-1.5 md:p-2 rounded-lg inline-flex items-center justify-center transition-colors"
                                                title="Ambil Gambar Barang">
                                                <span class="material-symbols-outlined text-base md:text-xl">photo_camera</span>
                                            </button>
                                            <span class="text-gray-300 text-xs">|</span>
                                            
                                            <a :href="`/distribusi-barang/${item.id}/barcode`" 
                                            class="text-blue-500 hover:bg-blue-50 p-1.5 md:p-2 rounded-lg inline-flex items-center justify-center transition-colors"
                                            title="Generate & Download QR Code">
                                            <span class="material-symbols-outlined text-base md:text-xl">qr_code</span>
                                            </a>
                                            <span class="text-gray-300 text-xs">|</span>
                                            
                                            <button type="button" 
                                                @click="openModalDistribusi(item)"
                                                class="text-green-600 hover:bg-green-50 p-1.5 md:p-2 rounded-lg inline-flex items-center justify-center transition-colors"
                                                title="Distribusikan Barang">
                                                <span class="material-symbols-outlined text-base md:text-xl">move_group</span>
                                            </button>
                                        </td>
                                    </tr>

                                    <tr v-if="inventories.length === 0">
                                        <td colspan="6" class="px-4 md:px-lg py-6 text-center text-on-surface-variant bg-surface-container-low/50">
                                            <div class="flex flex-col items-center justify-center gap-1">
                                                <span class="material-symbols-outlined text-outline-variant text-2xl md:text-4xl">tab_close_right</span>
                                                <p class="text-[10px] md:text-xs font-bold">Belum ada barang yang perlu didistribusikan</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                          <div class="px-lg py-4 bg-cyan-50 border-t border-outline-variant flex items-center justify-between"></div>
                      </div>
                  </section>
                  
              </div>
          </div>

          <ModalKamera 
            :show="isModalKameraOpen" 
            :item="activeItem" 
            @close="isModalKameraOpen = false" 
          />
          
          <ModalDistribusi 
            :show="isModalDistribusiOpen" 
            :item="activeItem" 
            @close="isModalDistribusiOpen = false" 
          />
  </AuthenticatedLayout>
</template>

<style>
/* Mapping Custom Spacing Token */
.theme-custom-colors {
  --on-primary-fixed: #131b2e;
  --surface-container: #eceef0;
  --on-error: #ffffff;
  --secondary-fixed-dim: #adc6ff;
  --inverse-primary: #bec6e0;
  --surface-container-lowest: #ffffff;
  --surface-container-high: #e6e8ea;
  --on-primary: #ffffff;
  --on-primary-fixed-variant: #3f465c;
  --surface-tint: #565e74;
  --background: #f7f9fb;
  --on-secondary-fixed: #001a42;
  --tertiary-fixed-dim: #b7c8e1;
  --secondary: #0058be;
  --primary-container: #131b2e;
  --secondary-container: #2170e4;
  --surface-bright: #f7f9fb;
  --on-secondary-container: #fefcff;
  --secondary-fixed: #d8e2ff;
  --surface: #f7f9fb;
  --on-background: #191c1e;
  --surface-container-highest: #e0e3e5;
  --on-tertiary-fixed: #0b1c30;
  --on-surface: #191c1e;
  --on-tertiary-fixed-variant: #38485d;
  --inverse-on-surface: #eff1f3;
  --on-tertiary-container: #75859d;
  --outline: #76777d;
  --tertiary: #000000;
  --surface-variant: #e0e3e5;
  --error: #ba1a1a;
  --inverse-surface: #2d3133;
  --on-secondary-fixed-variant: #004395;
  --tertiary-fixed: #d3e4fe;
  --on-tertiary: #ffffff;
  --outline-variant: #c6c6cd;
  --primary-fixed-dim: #bec6e0;
  --on-surface-variant: #45464d;
  --on-error-container: #93000a;
  --primary-fixed: #dae2fd;
  --primary: #000000;
  --on-secondary: #ffffff;
  --surface-dim: #d8dadc;
  --tertiary-container: #0b1c30;
  --error-container: #ffdad6;
  --on-primary-container: #7c839b;
  --surface-container-low: #f2f4f6;
}

.p-xl { padding: 32px; }
.space-y-xxl > :not([hidden]) ~ :not([hidden]) { margin-top: 48px; }
.max-w-container-max { max-width: 1440px; }
.mb-lg { margin-bottom: 24px; }
.gap-lg { gap: 24px; }
.p-md { padding: 16px; }
.gap-md { gap: 16px; }
.mb-xs { margin-bottom: 4px; }
.mt-sm { margin-top: 8px; }
.px-lg { padding-left: 24px; padding-right: 24px; }
.py-md { padding-top: 16px; padding-bottom: 16px; }
</style>