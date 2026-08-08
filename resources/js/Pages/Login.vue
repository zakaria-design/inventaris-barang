<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submitLogin = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'), // Reset input password jika gagal
  });
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
    <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-md border border-gray-200">
      <div class="text-center mb-6">
        <h2 class="text-3xl font-extrabold text-cyan-600 tracking-tight">SMP INFORMATIKA</h2>
        <p class="text-sm text-gray-500 mt-2">Silakan masuk ke akun Anda</p>
      </div>

      <form @submit.prevent="submitLogin" class="space-y-5">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
          <input v-model="form.email" type="email" required
                 class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition"
                 :class="form.errors.email ? 'border-red-500' : 'border-gray-300'" />
          <p v-if="form.errors.email" class="text-xs text-red-500 mt-1">{{ form.errors.email }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <input v-model="form.password" type="password" required
                 class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition"
                 :class="form.errors.password ? 'border-red-500' : 'border-gray-300'" />
          <p v-if="form.errors.password" class="text-xs text-red-500 mt-1">{{ form.errors.password }}</p>
        </div>

        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input v-model="form.remember" id="remember" type="checkbox" class="h-4 w-4 text-cyan-600 focus:ring-cyan-500 border-gray-300 rounded" />
            <label for="remember" class="ml-2 block text-sm text-gray-600">Ingat Saya</label>
          </div>
        </div>

        <button type="submit" :disabled="form.processing"
                class="w-full bg-cyan-600 hover:bg-cyan-700 text-white font-medium py-2.5 rounded-lg transition-all shadow-md shadow-indigo-600/20 disabled:opacity-50">
          {{ form.processing ? 'Sedang Memproses...' : 'Masuk' }}
        </button>
      </form>
    </div>
  </div>
</template>