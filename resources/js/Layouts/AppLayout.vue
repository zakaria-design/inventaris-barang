<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <button 
              @click="toggleSidebar"
              class="inline-flex items-center px-3 py-2 border-none text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
            <div class="hidden sm:flex sm:items-center sm:ml-6">
              <h1 class="text-xl font-semibold text-gray-800">Inventory Dashboard</h1>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <div class="flex">
      <aside 
        class="bg-white transition-all duration-300 fixed left-0 top-16 h-full z-40 overflow-y-auto"
        :class="sidebarCollapsed ? 'w-20' : 'w-64'">
        <div class="h-full flex flex-col">
          <nav class="mt-5 px-2 space-y-1">
            <button
              v-for="item in navigation"
              :key="item.name"
              @click="navigate(item.href)"
              :class="[
                currentRoute === item.href
                         ? 'bg-gray-100 text-gray-900'
                         : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900',
                          'group w-full flex items-center px-2 py-2 text-sm font-medium rounded-md border-none'
                      ]">
              <component :is="item.icon" class="mr-3 h-5 w-5" :class="[currentRoute === item.href ? 'text-gray-500' : 'text-gray-400 group-hover:text-gray-500']" />
              <span v-if="!sidebarCollapsed">{{ item.name }}</span>
            </button>
          </nav>
        </div>
      </aside>

      <main 
        class="flex-1 transition-all duration-300 min-h-screen"
        :class="sidebarCollapsed ? 'ml-20' : 'ml-64'">
        <div class="py-6">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <LoadingSpinner v-if="loading" />
            <slot v-else />
          </div>
        </div>
      </main>
    </div>

    <footer class="bg-white mt-auto">
      <div class="py-4 px-4 text-center text-sm text-gray-500">
        © 2026 Inventory Dashboard. All rights reserved.
      </div>
    </footer>
    
  </div>
</template>

<script setup>
        import {
  CubeIcon,
  DocumentTextIcon,
  HomeIcon,
  TruckIcon,
  XCircleIcon,
} from '@heroicons/vue/24/outline'
import { router, usePage } from '@inertiajs/vue3'
import { computed, onMounted, onUnmounted, ref } from 'vue'
import LoadingSpinner from '../Components/LoadingSpinner.vue'

        const page = usePage()
        const sidebarCollapsed = ref(false)
        const loading = ref(false)

        const currentRoute = computed(() => page.url)

        const navigation = [
          { name: 'Dashboard', href: '/dashboard', icon: HomeIcon },
          { name: 'Lokasi Barang', href: '/lokasi-barang', icon: CubeIcon },
          { name: 'Distribusi', href: '/distribusi', icon: TruckIcon },
          { name: 'Barang Rusak', href: '/barang-rusak', icon: XCircleIcon },
          { name: 'Laporan', href: '/laporan', icon: DocumentTextIcon },
        ]

        const toggleSidebar = () => {
          sidebarCollapsed.value = !sidebarCollapsed.value
          localStorage.setItem('sidebarCollapsed', sidebarCollapsed.value)
        }

        const navigate = (href) => {
          if (currentRoute.value !== href) {
            loading.value = true
            router.visit(href, {
              onFinish: () => {
                setTimeout(() => {
                  loading.value = false
                }, 300)
              }
            })
          }
        }

        const handleResize = () => {
          if (window.innerWidth < 768) {
            sidebarCollapsed.value = true
          }
        }

        onMounted(() => {
          const saved = localStorage.getItem('sidebarCollapsed')
          if (saved !== null) {
            sidebarCollapsed.value = saved === 'true'
          }
          handleResize()
          window.addEventListener('resize', handleResize)
        })

        onUnmounted(() => {
          window.removeEventListener('resize', handleResize)
        })
</script>