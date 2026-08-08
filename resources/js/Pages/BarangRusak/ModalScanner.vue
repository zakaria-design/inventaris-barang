<!-- <script setup>
import { Html5Qrcode } from 'html5-qrcode';
import { onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    isOpen: Boolean
});

const emit = defineEmits(['close', 'scan-success']);

const html5QrcodeScanner = ref(null);
const scannerId = "reader";

// Fungsi untuk menyalakan kamera
const startScanner = () => {
    setTimeout(() => {
        html5QrcodeScanner.value = new Html5Qrcode(scannerId);
        html5QrcodeScanner.value.start(
            { facingMode: "environment" }, // Mengutamakan kamera belakang HP
            {
                fps: 10,                  // Frame per second
                qrbox: { width: 250, height: 250 } // Kotak pemandu scan
            },
            (decodedText) => {
                // Jika sukses scan
                emit('scan-success', decodedText);
                closeModal();
            },
            (errorMessage) => {
                // Abaikan error verbose dari camera stream demi performa
            }
        ).catch((err) => {
            console.error("Gagal memulai kamera: ", err);
        });
    }, 300); // Delay sedikit agar elemen HTML siap setelah modal terbuka
};

// Fungsi untuk mematikan kamera
const stopScanner = () => {
    if (html5QrcodeScanner.value && html5QrcodeScanner.value.isScanning) {
        html5QrcodeScanner.value.stop().then(() => {
            html5QrcodeScanner.value = null;
        }).catch((err) => {
            console.error("Gagal menghentikan kamera: ", err);
        });
    }
};

const closeModal = () => {
    stopScanner();
    emit('close');
};

// Pantau status modal terbuka/tutup
watch(() => props.isOpen, (isOpen) => {
    if (isOpen) {
        startScanner();
    } else {
        stopScanner();
    }
});

// Pastikan kamera mati jika user pindah halaman tiba-tiba
onBeforeUnmount(() => {
    stopScanner();
});
</script> -->
<script setup>
import { Html5Qrcode } from 'html5-qrcode';
import { onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    isOpen: Boolean
});

const emit = defineEmits(['close', 'scan-success']);

const html5QrcodeScanner = ref(null);
const scannerId = "reader";

// Fungsi untuk menyalakan kamera
const startScanner = () => {
    setTimeout(() => {
        // Pastikan tidak ada instance scanner ganda yang berjalan di ID yang sama
        if (html5QrcodeScanner.value) {
            html5QrcodeScanner.value = null;
        }

        html5QrcodeScanner.value = new Html5Qrcode(scannerId);
        html5QrcodeScanner.value.start(
            { facingMode: "environment" },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            },
            async (decodedText) => {
                // KUNCI PERBAIKAN: Gunakan async/await saat barcode terdeteksi
                emit('scan-success', decodedText);
                await closeModal(); 
            },
            (errorMessage) => {
                // Abaikan error verbose demi performa log terminal
            }
        ).catch((err) => {
            console.error("Gagal memulai kamera: ", err);
        });
    }, 300);
};

// Fungsi untuk mematikan kamera (Diubah menjadi Promise / Async)
const stopScanner = () => {
    return new Promise((resolve) => {
        if (html5QrcodeScanner.value && html5QrcodeScanner.value.isScanning) {
            html5QrcodeScanner.value.stop()
                .then(() => {
                    html5QrcodeScanner.value = null;
                    resolve(true);
                })
                .catch((err) => {
                    console.error("Gagal menghentikan kamera: ", err);
                    resolve(false);
                });
        } else {
            resolve(true);
        }
    });
};

// Fungsi tutup modal (Diubah menjadi Async)
const closeModal = async () => {
    // 1. Tunggu sampai pemutusan stream hardware kamera selesai 100%
    await stopScanner(); 
    
    // 2. Baru kirim sinyal ke komponen utama untuk menyembunyikan modal
    emit('close'); 
};

// Pantau status modal terbuka/tutup
watch(() => props.isOpen, async (isOpen) => {
    if (isOpen) {
        startScanner();
    } else {
        await stopScanner();
    }
});

// Pastikan kamera mati jika user pindah halaman secara mendadak
onBeforeUnmount(async () => {
    await stopScanner();
});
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
                            <div class="w-8 h-8 rounded-lg bg-cyan-500/10 text-cyan-600 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                            </div>
                            <div>
                                <h5 class="font-bold text-sm text-slate-800 tracking-tight">Scan Barcode Aset</h5>
                                <p class="text-[11px] text-slate-400 font-medium">Arahkan kamera ke QR Code / Barcode barang</p>
                            </div>
                        </div>
                        <button @click="closeModal" type="button" class="w-7 h-7 rounded-full bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg transition-colors focus:outline-none">
                            &times;
                        </button>
                    </div>
                    
                    <div class="p-6 flex flex-col items-center justify-center bg-slate-50/50">
                        <div :id="scannerId" class="w-full rounded-xl overflow-hidden bg-slate-900 shadow-inner border border-slate-200" style="min-height: 250px;"></div>
                        <p class="text-xs text-slate-500 mt-4 text-center font-medium">
                            Posisikan barcode/QR Code aset tepat berada di dalam kotak tengah kamera.
                        </p>
                    </div>

                    <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex justify-end">
                        <button @click="closeModal" type="button" class="px-4 py-2 border border-slate-200 text-slate-600 bg-white rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors focus:outline-none">
                            Tutup Kamera
                        </button>
                    </div>
                </div>
            </transition>
        </div>
    </transition>
</template>