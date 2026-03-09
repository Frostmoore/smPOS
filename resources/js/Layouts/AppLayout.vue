<template>
  <div class="min-h-screen bg-base-200">
    <div class="drawer lg:drawer-open">
      <input id="main-drawer" type="checkbox" class="drawer-toggle" v-model="drawerOpen" />

      <!-- ── Contenuto principale ── -->
      <div class="drawer-content flex flex-col min-h-screen">

        <!-- Top bar mobile -->
        <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between px-4 py-3 bg-base-100/80 backdrop-blur-md border-b border-base-300 shadow-sm">
          <label for="main-drawer" class="btn btn-ghost btn-sm btn-square" aria-label="Menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </label>
          <span class="font-black text-lg bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent select-none">smPOS</span>
          <div class="flex items-center gap-1">
            <button class="btn btn-ghost btn-sm btn-square" @click="toggleTheme">
              <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
              <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
              </svg>
            </button>
          </div>
        </header>

        <!-- Toast notifications -->
        <div class="fixed top-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none">
          <Transition name="flash">
            <div v-if="flash.success" class="alert alert-success shadow-xl pointer-events-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span class="text-sm">{{ flash.success }}</span>
            </div>
          </Transition>
          <Transition name="flash">
            <div v-if="flash.error" class="alert alert-error shadow-xl pointer-events-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span class="text-sm">{{ flash.error }}</span>
            </div>
          </Transition>
        </div>

        <!-- Contenuto pagina -->
        <main class="flex-1 p-4 lg:p-6">
          <slot />
        </main>
      </div>

      <!-- ── Sidebar ── -->
      <div class="drawer-side z-40">
        <label for="main-drawer" class="drawer-overlay"></label>

        <aside class="sidebar-gradient w-64 min-h-full flex flex-col">

          <!-- Brand -->
          <div class="px-5 py-6 flex items-center gap-3 select-none">
            <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center shrink-0 shadow-lg">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <div class="font-black text-white text-xl leading-none tracking-tight">smPOS</div>
              <div class="text-white/40 text-xs mt-0.5 tracking-wide">Sistema di cassa</div>
            </div>
          </div>

          <!-- Divider -->
          <div class="mx-4 border-t border-white/10 mb-3"></div>

          <!-- Nav items -->
          <nav class="flex-1 px-3 space-y-0.5">
            <template v-for="item in navItems" :key="item.label">
              <Link
                v-if="item.show"
                :href="route(item.route)"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium group transition-all"
                :class="isActive(item.segment)
                  ? 'bg-white/20 text-white shadow-md shadow-black/10'
                  : 'text-white/55 hover:bg-white/10 hover:text-white'"
                @click="drawerOpen = false"
              >
                <div
                  class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all"
                  :class="isActive(item.segment) ? item.iconBg + ' shadow-sm' : 'bg-white/5 group-hover:bg-white/10'"
                >
                  <component :is="item.icon" class="h-4 w-4" />
                </div>
                <span class="flex-1">{{ item.label }}</span>
                <div v-if="isActive(item.segment)" class="w-1 h-4 rounded-full bg-white/80"></div>
              </Link>
            </template>
          </nav>

          <!-- Footer sidebar -->
          <div class="px-3 pb-5 pt-3 space-y-1 mt-3">
            <div class="border-t border-white/10 mb-3"></div>

            <!-- Theme toggle -->
            <button
              @click="toggleTheme"
              class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/55 hover:bg-white/10 hover:text-white transition-all text-sm font-medium"
            >
              <div class="w-7 h-7 rounded-lg bg-white/5 flex items-center justify-center shrink-0">
                <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
              </div>
              <span class="flex-1 text-left">{{ isDark ? 'Tema chiaro' : 'Tema scuro' }}</span>
              <div class="w-9 h-5 rounded-full relative transition-colors duration-200" :class="isDark ? 'bg-primary/70' : 'bg-white/25'">
                <div class="absolute top-0.5 w-4 h-4 rounded-full bg-white shadow transition-all duration-200" :class="isDark ? 'left-[18px]' : 'left-0.5'"></div>
              </div>
            </button>

            <!-- User card -->
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/10 mt-1">
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-white/30 to-white/10 text-white text-sm font-bold flex items-center justify-center shrink-0 shadow">
                {{ userInitial }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate leading-tight">{{ $page.props.auth.user?.name }}</div>
                <div class="text-white/45 text-xs capitalize mt-0.5">{{ userRole }}</div>
              </div>
              <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="w-7 h-7 rounded-lg flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all"
                title="Logout"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
              </Link>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, h } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { useTheme } from '@/composables/useTheme'

defineProps({ title: String })

const page        = usePage()
const drawerOpen  = ref(false)
const { theme, toggle: toggleTheme } = useTheme()
const isDark      = computed(() => theme.value === 'dark')
const flash       = computed(() => page.props.flash ?? {})
const userInitial = computed(() => (page.props.auth.user?.name ?? '?').charAt(0).toUpperCase())
const userRole    = computed(() => page.props.auth.user?.roles?.[0] ?? '')
const roles       = computed(() => page.props.auth.user?.roles ?? [])
const isAdmin     = computed(() => roles.value.includes('admin'))
const isOwner     = computed(() => roles.value.includes('shop_owner') || isAdmin.value)

function isActive(seg) {
  const p = window.location.pathname
  if (seg === 'dashboard') return p === '/'
  return p.startsWith('/' + seg)
}

// ── Icone come mini-componenti render ────────────────────────────────────
function icon(d) {
  return { render: () => h('svg', { xmlns: 'http://www.w3.org/2000/svg', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor', class: 'h-4 w-4' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d })]) }
}

const navItems = computed(() => [
  { route: 'dashboard',     segment: 'dashboard', label: 'Dashboard',       iconBg: 'bg-indigo-400/40',  icon: icon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'), show: true },
  { route: 'pos',           segment: 'pos',        label: 'Cassa POS',       iconBg: 'bg-emerald-400/40', icon: icon('M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'), show: true },
  { route: 'cash.index',   segment: 'cash',       label: 'Gestione Cassa',  iconBg: 'bg-amber-400/40',   icon: icon('M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'), show: true },
  { route: 'sales.index',  segment: 'sales',      label: 'Scontrini',       iconBg: 'bg-sky-400/40',     icon: icon('M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'), show: true },
  { route: 'products.index', segment: 'products', label: 'Prodotti',        iconBg: 'bg-violet-400/40',  icon: icon('M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'), show: isOwner.value },
  { route: 'reports.index', segment: 'reports',   label: 'Report',          iconBg: 'bg-pink-400/40',    icon: icon('M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'), show: true },
  { route: 'stores.index', segment: 'stores',     label: 'Negozi',          iconBg: 'bg-orange-400/40',  icon: icon('M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'), show: isOwner.value },
  { route: 'users.index',  segment: 'users',      label: 'Utenti',          iconBg: 'bg-rose-400/40',    icon: icon('M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'), show: isAdmin.value },
])
</script>

<style scoped>
.flash-enter-active, .flash-leave-active { transition: all 0.35s cubic-bezier(0.4,0,0.2,1); }
.flash-enter-from { opacity: 0; transform: translateX(2rem); }
.flash-leave-to   { opacity: 0; transform: translateX(2rem); }
</style>
