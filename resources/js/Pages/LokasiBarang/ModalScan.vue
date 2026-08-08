<script setup>
import { Html5QrcodeScanner } from "html5-qrcode";
import { onBeforeUnmount, watch } from "vue";

const props = defineProps({
    show: Boolean
});

const emit = defineEmits(['close', 'scan-success']);

let html5QrcodeScanner = null;

// Fungsi inisialisasi scanner
const startScanner = () => {
    // Dipastikan element #reader sudah dirender oleh Vue
    setTimeout(() => {
        const element = document.getElementById("reader");
        if (!element) return;

        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                rememberLastUsedCamera: true,
                supportedScanTypes: [0] // 0 melambangkan fungsi kamera langsung
            },
            /* verbose= */ false
        );

        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }, 100);
};

// Fungsi menghentikan kamera untuk menghemat baterai & privasi
const stopScanner = () => {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().then(() => {
            html5QrcodeScanner = null;
        }).catch(err => {
            console.error("Gagal mematikan scanner:", err);
        });
    }
};

const onScanSuccess = (decodedText, decodedResult) => {
    // Kirim hasil scan ke komponen utama
    emit('scan-success', decodedText);
    closeModal();
};

const onScanFailure = (error) => {
    // Diamkan saja agar tidak spamming log saat kamera mencari barcode
};

const closeModal = () => {
    stopScanner();
    emit('close');
};

// Pantau perubahan properti show untuk menyalakan/mematikan kamera
watch(() => props.show, (isOpen) => {
    if (isOpen) {
        startScanner();
    } else {
        stopScanner();
    }
});

// Bersihkan memory/kamera jika user pindah halaman secara mendadak
onBeforeUnmount(() => {
    stopScanner();
});
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden transform transition-all">
            
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-base font-bold text-blue-600 flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-500">qr_code_scanner</span>
                    Scan Barcode Aset
                </h3>
                <button type="button" @click="closeModal" class="text-slate-400 hover:text-slate-600 p-1 rounded-full hover:bg-slate-100">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="p-6 flex flex-col items-center justify-center">
                <div id="reader" class="w-full rounded-lg overflow-hidden bg-slate-50 border border-dashed border-slate-300" style="min-height: 250px;"></div>
                <p class="text-xs text-slate-400 mt-4 text-center">Posisikan barcode/QR Code aset di dalam kotak kamera.</p>
            </div>

        </div>
    </div>
</template>

<style>
/* Kostumisasi CSS bawaan html5-qrcode agar rapi sesuai Tailwind */
#reader button {
    background-color: #2563eb !important;
    color: white !important;
    padding: 6px 12px !important;
    border-radius: 8px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    border: none !important;
    cursor: pointer !important;
    margin-top: 10px !important;
    transition: background 0.2s;
}
#reader button:hover {
    background-color: #1d4ed8 !important;
}
#reader img {
    display: none !important; /* Sembunyikan ikon gambar bawaan library */
}
</style>