<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

// State untuk memicu animasi masuk (fade-in) setelah komponen dimuat
const isLoaded = ref(false);

onMounted(() => {
  setTimeout(() => {
    isLoaded.value = true;
  }, 100);
});
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-between overflow-hidden relative selection:bg-indigo-500/30 selection:text-indigo-200">
    
    <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] bg-indigo-900/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40vw] h-[40vw] bg-purple-900/10 rounded-full blur-[120px] pointer-events-none"></div>

    <header class="w-full max-w-7xl mx-auto px-6 h-20 flex items-center justify-between border-b border-slate-900 z-10 transition-all duration-1000 transform"
            :class="isLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4'">
      <div class="flex items-center gap-2">
        <span class="text-base font-bold tracking-[0.2em] text-indigo-400">SMP Informatika</span>
      </div>
      <div>
        <Link href="/login" class="text-xs font-medium text-slate-400 hover:text-white tracking-widest uppercase transition-colors">
          Sistem Masuk
        </Link>
      </div>
    </header>

    <main class="w-full max-w-4xl mx-auto px-6 flex flex-col items-center text-center my-auto z-10">
      
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900 border border-slate-800 text-[10px] uppercase tracking-[0.15em] text-indigo-300 mb-6 transition-all duration-1000 transform"
           :class="isLoaded ? 'opacity-100 scale-100' : 'opacity-0 scale-95 delay-200'">
        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
        Presisi Posisi Barang Untuk Efisiensi
      </div>

      <h3 class="text-3xl md:text-5xl font-light tracking-tight text-white leading-tight max-w-2xl transition-all duration-1000 transform delay-300"
          :class="isLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'">
        <span class="font-normal text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400">
          Manajemen Inventaris Barang
        </span>
      </h3>

      <p class="text-sm text-slate-400 font-light tracking-wide max-w-md mt-6 leading-relaxed transition-all duration-1000 transform delay-500"
         :class="isLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'">
        Integrasi pemantauan kondisi barang, pelacakan lokasi barang, dan rekapitulasi stok secara real-time dalam satu sistem inventaris terpadu.
      </p>

      <div class="mt-10 transition-all duration-1000 transform delay-700"
           :class="isLoaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
        <Link href="/login" 
              class="group inline-flex items-center gap-2 bg-cyan-600 hover:bg-cyan-500 text-white text-xs font-medium tracking-widest uppercase px-6 py-3.5 rounded-lg shadow-lg shadow-indigo-600/10 transition-all duration-300 hover:-translate-y-0.5">
          Start Sistem 
          <ArrowRight class="w-3.5 h-3.5 text-indigo-200 group-hover:translate-x-1 transition-transform" />
        </Link>
      </div>

    </main>

    <footer class="w-full max-w-7xl mx-auto px-6 h-16 flex items-center justify-between border-t border-slate-900 text-[10px] tracking-wider text-slate-500 z-10 transition-all duration-1000 transform"
            :class="isLoaded ? 'opacity-100' : 'opacity-0'">
      <div>&copy; 2026 Zeky Apps. Enterprise Solution.</div>
      <div class="font-light">Designed By <span class="text-slate-400 font-normal">Zakaria</span></div>
    </footer>

  </div>
</template>