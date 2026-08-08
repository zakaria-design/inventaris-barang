

<script setup>
    import { Link, router, usePage } from '@inertiajs/vue3'; // Ambil router untuk logout
import {
  BarChart3,
  ChevronLeft, ChevronRight,
  LayoutDashboard,
  Menu,
  Package,
  Power,
  Truck,
  UserCheck,
  X,
  XCircleIcon
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

    const isCollapsed = ref(false);
    const isMobileOpen = ref(false);

    const toggleSidebar = () => { isCollapsed.value = !isCollapsed.value; };
    const toggleMobileSidebar = () => { isMobileOpen.value = !isMobileOpen.value; };

    // 1. Ambil data user yang sedang login dari Shared Data Inertia
    const page = usePage();
    const user = computed(() => page.props.auth.user);

    // 2. Filter Menu berdasarkan Role
    const allMenus = [
      { name: 'Dashboard', route: '/dashboard', icon: LayoutDashboard, role: ['admin', 'staff'] }, // Khusus Admin
      { name: 'Distribusi', route: '/distribusi', icon: Truck, role: ['admin', 'staff'] },
      { name: 'Lokasi Barang', route: '/lokasi-barang', icon: Package, role: ['admin', 'staff'] },
      { name: 'Barang Rusak', route: '/barang-rusak', icon: XCircleIcon, role: ['admin', 'staff'] },
      { name: 'Laporan', route: '/laporan', icon: BarChart3, role: ['admin'] },
    ];

      
  // State untuk mengatur buka/tutup modal kecil user
  const isUserDropdownOpen = ref(false);

  const toggleUserDropdown = () => {
    isUserDropdownOpen.value = !isUserDropdownOpen.value;
  };

    const filteredMenus = computed(() => {
      return allMenus.filter(menu => menu.role.includes(user.value?.role));
    });

    const isActive = (url) => page.url === url;

    // 3. Fungsi LogOut lewat Inertia Request
    const handleLogout = () => {
      router.post('/logout');
    };
</script>

<template>
  <div class="flex h-screen overflow-hidden bg-gray-100 font-sans">
    <!-- tombol side bar mobile -->
    <div v-if="isMobileOpen" class="fixed inset-0 z-50 flex lg:hidden bg-gray-900/50 backdrop-blur-sm" @click="toggleMobileSidebar">
      <div class="w-64 bg-slate-900 p-5 text-white flex flex-col h-full" @click.stop>
        <div class="flex items-center justify-between mb-6">
          <span class="text-xl font-bold tracking-wider text-indigo-400">Inventaris Barang</span>
          <button @click="toggleMobileSidebar" class="p-1 rounded-md hover:bg-slate-800">
            <X class="w-6 h-6" />
          </button>
        </div>
        <nav class="flex-1 space-y-2">
          <Link v-for="menu in filteredMenus" :key="menu.name" :href="menu.route" 
                @click="toggleMobileSidebar"
                class="flex items-center gap-4 px-4 py-3 rounded-lg transition-all"
                :class="isActive(menu.route) ? 'bg-cyan-600 text-white' : 'text-slate-300 hover:bg-cyan-10 0 hover:text-white'">
            <component :is="menu.icon" class="w-5 h-5" />
            <span>{{ menu.name }}</span>
          </Link>
        </nav>
      </div>
    </div>
    <!-- akhir -->

    <aside class="hidden lg:flex flex-col bg-slate-900 text-white transition-all duration-300 ease-in-out border-r border-slate-800"
           :class="isCollapsed ? 'w-20' : 'w-64'">
      <!-- judul side bar -->
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800 relative group">
        
        <div class="flex items-center flex-1 min-w-0">
          <div v-if="!isCollapsed" class="flex items-center gap-3 truncate animate-fade-in">
            <img :src="'/logo.jfif'" 
                 alt="Logo" 
                 class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-700" />
            <span class="text-lg font-bold tracking-wider text-cyan-400 truncate">
              Inventary
            </span>
          </div>

          <div v-else class="flex items-center justify-start animate-fade-in">
            <span class="text-xl font-bold tracking-wider text-cyan-400">
              In
            </span>
          </div>
        </div>

        <button @click="toggleSidebar" 
                class="hidden lg:block p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition-all shrink-0 ml-2 shadow-sm"
                :title="isCollapsed ? 'Buka Sidebar' : 'Sembunyikan Sidebar'">
          <ChevronRight v-if="isCollapsed" class="w-4 h-4" />
          <ChevronLeft v-else class="w-4 h-4" />
        </button>

      </div>
      <!-- akhir judul side bar -->

      <!-- tombol side bar desktop -->
      <nav class="flex-1 p-3 space-y-1.5 overflow-y-auto">
        <Link v-for="menu in filteredMenus" :key="menu.name" :href="menu.route"
              class="flex items-center gap-4 px-3 py-3 rounded-lg transition-all group relative"
              :class="isActive(menu.route) ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-600/30' : 'text-slate-400 hover:bg-slate-700 hover:text-white'">
          <component :is="menu.icon" class="w-5 h-5 shrink-0" />
          <span v-if="!isCollapsed" class="transition-opacity duration-200">{{ menu.name }}</span>
          
          <div v-if="isCollapsed" class="absolute left-full rounded-md px-2 py-1 ml-6 bg-slate-950 text-white text-xs invisible opacity-0 -translate-x-3 transition-all group-hover:visible group-hover:opacity-100 group-hover:translate-x-0 z-50 whitespace-nowrap">
            {{ menu.name }}
          </div>
        </Link>
      </nav>
    </aside>

    <div class="flex flex-col flex-1 overflow-hidden">
      
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10">
        <div class="flex items-center gap-4">
          <button @click="toggleMobileSidebar" class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100">
            <Menu class="w-6 h-6" />
          </button>
        </div>
        
        <!-- menu user -->
       <div class="flex items-center gap-6 relative">
          
          <div @click="toggleUserDropdown" 
               class="flex items-center gap-3.5 cursor-pointer select-none group relative py-1.5 px-2 rounded-xl hover:bg-gray-50 transition-all duration-300">
            
            <div class="text-right hidden sm:block">
              <p class="text-sm font-medium text-gray-800 group-hover:text-indigo-600 transition-colors duration-300">
                {{ user?.name }}
              </p>
              <p class="text-[11px] font-medium tracking-wide text-gray-400 uppercase mt-0.5">
                {{ user?.role }}
              </p>
            </div>
            
            <div class="relative">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 text-white flex items-center justify-center font-bold text-sm tracking-wider uppercase shadow-md shadow-indigo-600/20 group-hover:scale-105 group-hover:rotate-2 transition-all duration-300">
                {{ user?.name ? user.name[0] : 'U' }}
              </div>
              <span class="absolute bottom-[-2px] right-[-2px] block h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white animate-pulse"></span>
            </div>

            <div v-if="isUserDropdownOpen" 
                 class="absolute right-0 top-full mt-3 w-60 bg-white/95 backdrop-blur-md rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-100/80 py-2 z-50 transform origin-top-right transition-all duration-300 divide-y divide-gray-50">
              
              <div class="px-4 py-3 sm:hidden">
                <p class="text-sm font-semibold text-gray-800">{{ user?.name }}</p>
                <p class="text-xs font-medium text-emerald-600 capitalize mt-0.5">● {{ user?.role }} Aktif</p>
              </div>

              <div class="px-4 py-3 hidden sm:block bg-gray-50/50 rounded-t-2xl mb-1">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Akun Terhubung</p>
                <p class="text-sm font-semibold text-gray-700 truncate mt-0.5">{{ user?.name }}</p>
              </div>

              <div class="p-1.5 space-y-1">
                
                <button @click="navigate('/profile')" 
                        class="w-full flex items-center justify-between px-3 py-2.5 text-sm text-gray-700 hover:bg-emerald-50/50 rounded-xl transition-all duration-200 group/item text-left">
                  <div class="flex items-center gap-3">
                    <div class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 group-hover/item:bg-emerald-100 group-hover/item:text-emerald-700 transition-colors flex items-center justify-center">
                      <UserCheck class="w-4 h-4" />
                    </div>
                    <span class="font-medium group-hover/item:text-emerald-700 transition-colors">Profil Saya</span>
                  </div>
                  <ChevronRight class="w-3.5 h-3.5 text-emerald-300 opacity-0 -translate-x-2 group-hover/item:opacity-100 group-hover/item:translate-x-0 transition-all" />
                </button>

                <button @click="handleLogout" 
                        class="w-full flex items-center justify-between px-3 py-2.5 text-sm text-gray-700 hover:bg-red-50/50 rounded-xl transition-all duration-200 group/item text-left">
                  <div class="flex items-center gap-3">
                    <div class="p-1.5 rounded-lg bg-red-50 text-red-500 group-hover/item:bg-red-100 group-hover/item:text-red-600 transition-colors flex items-center justify-center">
                      <Power class="w-4 h-4" />
                    </div>
                    <span class="font-medium text-gray-600 group-hover/item:text-red-600 transition-colors">Keluar Aplikasi</span>
                  </div>
                </button>

              </div>

            </div>
          </div>
          
          <div v-if="isUserDropdownOpen" @click="isUserDropdownOpen = false" class="fixed inset-0 z-40 transparent"></div>
        </div>
        <!-- akhir menu user-->

      </header>

      <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
        <slot />
      </main>

      <footer class="h-12 bg-white border-t border-gray-200 flex items-center justify-between px-6 text-xs text-gray-500">
        <div>&copy; 2026 Inventaris Barang. All rights reserved.</div>
        <div>Designed With ❤️ By Zakaria</div>
      </footer>

    </div>
  </div>
</template>