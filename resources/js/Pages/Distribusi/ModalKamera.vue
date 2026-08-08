<script setup>
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { onUnmounted, ref, watch } from 'vue';

const props = defineProps({
  show: Boolean,
  item: Object
});

const emit = defineEmits(['close']);

const videoRef = ref(null);
const canvasRef = ref(null);
const previewFotoSrc = ref('');
const isCaptured = ref(false);

let currentStream = null;
let currentFacingMode = 'environment'; // Default kamera belakang

const form = useForm({
  foto_base64: ''
});

// Watcher untuk mengontrol stream kamera berdasarkan visibilitas modal
watch(() => props.show, (isOpen) => {
  if (isOpen) {
    isCaptured.value = false;
    previewFotoSrc.value = '';
    form.foto_base64 = '';
    setTimeout(() => startCamera(currentFacingMode), 200);
  } else {
    stopCamera();
  }
});

// 1. Inisialisasi / Nyalakan Kamera Mediadatadevices
const startCamera = async (facingMode) => {
  if (currentStream) {
    currentStream.getTracks().forEach(track => track.stop());
  }

  const constraints = {
    video: {
      facingMode: facingMode,
      width: { ideal: 1280 },
      height: { ideal: 720 }
    },
    audio: false
  };

  try {
    currentStream = await navigator.mediaDevices.getUserMedia(constraints);
    if (videoRef.value) {
      videoRef.value.srcObject = currentStream;
    }
  } catch (error) {
    console.error("Gagal mengakses kamera: ", error);
    alert("Gagal mengakses kamera. Pastikan izin kamera diberikan dan menggunakan protokol HTTPS.");
  }
};

// 2. Matikan Stream Kamera
const stopCamera = () => {
  if (currentStream) {
    currentStream.getTracks().forEach(track => track.stop());
    currentStream = null;
  }
};

// 3. Ganti Perangkat Kamera (Depan / Belakang)
const switchKamera = () => {
  currentFacingMode = (currentFacingMode === 'environment') ? 'user' : 'environment';
  startCamera(currentFacingMode);
};

// 4. Jepret Frame Gambar dari Kamera ke Base64
const jepretFoto = () => {
  const video = videoRef.value;
  const canvas = canvasRef.value;
  
  if (video && canvas) {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    const context = canvas.getContext('2d');
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    const dataUrl = canvas.toDataURL('image/jpeg');
    previewFotoSrc.value = dataUrl;
    form.foto_base64 = dataUrl;
    isCaptured.value = true;
    
    stopCamera(); // Hentikan stream kamera saat foto sudah dikunci
  }
};

// 5. Ambil Ulang Gambar
const ulangFoto = () => {
  isCaptured.value = false;
  previewFotoSrc.value = '';
  form.foto_base64 = '';
  startCamera(currentFacingMode);
};

// 6. Request Submit Form via Inertia
const submitFoto = () => {
  form.post(`/distribusi-barang/${props.item.id}/upload-foto`, {
    onSuccess: () => {
      emit('close');
      
      Swal.fire({
        title: 'Foto Disimpan',
        text: `Foto untuk barang ${props.item?.nama_barang} berhasil diunggah.`,
        icon: 'success',
        showConfirmButton: true,
        confirmButtonText: 'Selesai',
        background: '#ffffff',
        customClass: {
          popup: 'rounded-2xl border border-slate-200/80 shadow-2xl p-5 max-w-xs',
          title: 'text-sm font-bold text-slate-800 tracking-tight pt-2',
          htmlContainer: 'text-[11.5px] text-slate-500 font-medium leading-relaxed mt-1.5 mb-2',
          confirmButton: 'bg-purple-600 text-white px-4 py-1.5 rounded-lg text-[11px] font-semibold tracking-wide hover:bg-purple-700 transition-colors border-0 outline-none focus:ring-0'
        },
        buttonsStyling: false
      });
    }
  });

};

onUnmounted(() => stopCamera());
</script>

<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
    <div class="w-full max-w-md bg-white border border-outline-variant rounded-xl shadow-2xl overflow-hidden">
      
      <div class="px-5 py-3 text-white bg-purple-600 flex justify-between items-center">
        <h5 class="font-semibold text-base">Ambil Foto Barang</h5>
        <button type="button" @click="emit('close')" class="text-white/80 hover:text-white transition-colors bg-transparent border-0 outline-none">
          <span class="material-symbols-outlined text-xl">close</span>
        </button>
      </div>
      
      <form @submit.prevent="submitFoto">
        <div class="p-6 space-y-4 text-center">
          <p class="text-xs text-slate-500 font-medium">
            Mengambil foto untuk: <span class="font-bold text-slate-800">{{ item?.nama_barang }}</span>
          </p>
          
          <div class="w-full h-64 bg-slate-900 rounded-lg border border-outline-variant flex items-center justify-center overflow-hidden relative">
            <video v-show="!isCaptured" ref="videoRef" autoplay playsinline class="w-full h-full object-cover"></video>
            <canvas ref="canvasRef" class="hidden"></canvas>
            <img v-show="isCaptured" :src="previewFotoSrc" class="w-full h-full object-cover" />
          </div>
          
          <div class="flex justify-center gap-2">
            <button v-if="!isCaptured" type="button" @click="jepretFoto" class="bg-purple-600 text-white px-4 py-2 rounded-lg font-medium text-xs hover:bg-purple-700 transition-colors">
              Ambil Foto
            </button>
            <button v-else type="button" @click="ulangFoto" class="bg-slate-200 text-slate-700 px-4 py-2 rounded-lg font-medium text-xs hover:bg-slate-300 transition-colors">
              Ambil Ulang
            </button>
            <button type="button" @click="switchKamera" class="bg-purple-100 text-purple-700 px-4 py-2 rounded-lg font-medium text-xs hover:bg-purple-200 transition-colors">
              Ganti Kamera (Depan/Belakang)
            </button>
          </div>
        </div>
        
        <div class="px-5 py-3 border-t border-outline-variant flex justify-end gap-2 bg-slate-50">
          <button type="button" @click="emit('close')" class="bg-[#0058be] text-white px-4 py-2 rounded-md font-medium text-xs shadow-sm hover:opacity-90 transition-opacity">
            Batal
          </button>
          <button type="submit" :disabled="!isCaptured || form.processing" class="bg-purple-600 text-white px-4 py-2 rounded-md font-medium text-xs shadow-sm hover:opacity-90 disabled:opacity-40 transition-all">
            Simpan Foto
          </button>
        </div>
      </form>

    </div>
  </div>
</template>