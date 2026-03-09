<template>
  <div class="min-h-screen bg-base-200">
    <!-- Mobile drawer -->
    <div class="drawer lg:drawer-open">
      <input id="main-drawer" type="checkbox" class="drawer-toggle" />

      <!-- Page content -->
      <div class="drawer-content flex flex-col">
        <!-- Top navbar -->
        <div class="navbar bg-base-100 shadow-sm lg:hidden sticky top-0 z-30">
          <div class="flex-none">
            <label for="main-drawer" class="btn btn-square btn-ghost">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-5 h-5 stroke-current">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </label>
          </div>
          <div class="flex-1">
            <span class="font-bold text-lg text-primary">smPOS</span>
          </div>
          <div class="flex-none gap-2">
            <div class="dropdown dropdown-end">
              <label tabindex="0" class="btn btn-ghost btn-circle avatar placeholder">
                <div class="bg-primary text-primary-content rounded-full w-8">
                  <span class="text-sm">{{ userInitial }}</span>
                </div>
              </label>
              <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow bg-base-100 rounded-box w-52">
                <li class="menu-title"><span>{{ $page.props.auth.user?.name }}</span></li>
                <li><Link :href="route('logout')" method="post" as="button">Logout</Link></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Flash messages -->
        <div v-if="$page.props.flash.success || $page.props.flash.error" class="px-4 pt-4">
          <div v-if="$page.props.flash.success" class="alert alert-success">
            <span>{{ $page.props.flash.success }}</span>
          </div>
          <div v-if="$page.props.flash.error" class="alert alert-error">
            <span>{{ $page.props.flash.error }}</span>
          </div>
        </div>

        <!-- Main content -->
        <main class="flex-1 p-4">
          <slot />
        </main>
      </div>

      <!-- Sidebar -->
      <div class="drawer-side z-40">
        <label for="main-drawer" class="drawer-overlay"></label>
        <aside class="w-64 min-h-full bg-base-100 shadow-lg flex flex-col">
          <!-- Logo -->
          <div class="p-4 border-b border-base-200">
            <span class="font-bold text-xl text-primary">smPOS</span>
            <div class="text-xs text-base-content/50 mt-1">Sistema di cassa</div>
          </div>

          <!-- Navigation -->
          <ul class="menu menu-md p-2 flex-1">
            <li>
              <Link :href="route('dashboard')" :class="{ 'active': isActive('dashboard') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
              </Link>
            </li>
            <li>
              <Link :href="route('pos')" :class="{ 'active': isActive('pos') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Cassa POS
              </Link>
            </li>
            <li>
              <Link :href="route('cash.index')" :class="{ 'active': isActive('cash') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Gestione Cassa
              </Link>
            </li>
            <li>
              <Link :href="route('sales.index')" :class="{ 'active': isActive('sales') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Scontrini
              </Link>
            </li>
            <li v-if="canViewProducts">
              <Link :href="route('products.index')" :class="{ 'active': isActive('products') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Prodotti
              </Link>
            </li>
            <li>
              <Link :href="route('reports.index')" :class="{ 'active': isActive('reports') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Report
              </Link>
            </li>
            <li v-if="canManageStores">
              <Link :href="route('stores.index')" :class="{ 'active': isActive('stores') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Negozi
              </Link>
            </li>
            <li v-if="isAdmin">
              <Link :href="route('users.index')" :class="{ 'active': isActive('users') }">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Utenti
              </Link>
            </li>
          </ul>

          <!-- User info at bottom -->
          <div class="p-4 border-t border-base-200">
            <div class="flex items-center gap-3">
              <div class="avatar placeholder">
                <div class="bg-primary text-primary-content rounded-full w-8">
                  <span class="text-sm">{{ userInitial }}</span>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-medium truncate text-sm">{{ $page.props.auth.user?.name }}</div>
                <div class="text-xs text-base-content/50 capitalize">{{ userRole }}</div>
              </div>
              <Link :href="route('logout')" method="post" as="button" class="btn btn-ghost btn-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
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
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

const userInitial = computed(() => {
  const name = page.props.auth.user?.name ?? '?'
  return name.charAt(0).toUpperCase()
})

const userRole = computed(() => {
  const roles = page.props.auth.user?.roles ?? []
  return roles[0] ?? ''
})

const isAdmin = computed(() => page.props.auth.user?.roles?.includes('admin'))
const canManageStores = computed(() => ['admin', 'shop_owner'].some(r => page.props.auth.user?.roles?.includes(r)))
const canViewProducts = computed(() => ['admin', 'shop_owner'].some(r => page.props.auth.user?.roles?.includes(r)))

function isActive(segment) {
  return window.location.pathname.startsWith('/' + segment)
}
</script>
