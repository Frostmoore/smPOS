<template>
  <AppLayout title="Dashboard">
    <div class="space-y-6">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-black text-base-content">Dashboard</h1>
          <p class="text-base-content/50 text-sm mt-0.5">{{ today }}</p>
        </div>
        <select v-if="stores.length > 1" class="select select-bordered select-sm bg-base-100" @change="changeStore">
          <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
        </select>
      </div>

      <!-- Session status banner -->
      <div v-if="activeSession" class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 p-4 shadow-lg shadow-emerald-500/20">
        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-4 right-20 w-16 h-16 rounded-full bg-white/10"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <div class="text-white font-bold text-sm">Turno aperto</div>
              <div class="text-white/70 text-xs">{{ activeSession.operator?.name }} · {{ activeSession.register?.name }}</div>
            </div>
          </div>
          <Link :href="route('pos')" class="btn btn-sm bg-white/20 hover:bg-white/30 border-0 text-white font-semibold">
            Vai alla cassa →
          </Link>
        </div>
      </div>
      <div v-else class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 p-4 shadow-lg shadow-amber-500/20">
        <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/10"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
              </svg>
            </div>
            <div>
              <div class="text-white font-bold text-sm">Nessun turno aperto</div>
              <div class="text-white/70 text-xs">Apri un turno per iniziare a vendere</div>
            </div>
          </div>
          <Link :href="route('cash.index')" class="btn btn-sm bg-white/20 hover:bg-white/30 border-0 text-white font-semibold">
            Apri turno →
          </Link>
        </div>
      </div>

      <!-- Stat cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Vendite oggi</span>
            <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">{{ todaySales.count ?? 0 }}</div>
          <div class="text-xs text-base-content/40 mt-1">scontrini emessi</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Incasso</span>
            <div class="w-8 h-8 rounded-xl bg-emerald-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(todaySales.revenue) }}</div>
          <div class="text-xs text-base-content/40 mt-1">totale oggi</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Contanti</span>
            <div class="w-8 h-8 rounded-xl bg-amber-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(todaySales.cash) }}</div>
          <div class="text-xs text-base-content/40 mt-1">pagamenti cash</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Carta</span>
            <div class="w-8 h-8 rounded-xl bg-sky-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(todaySales.card) }}</div>
          <div class="text-xs text-base-content/40 mt-1">pagamenti carta</div>
        </div>
      </div>

      <!-- Quick actions -->
      <div>
        <h2 class="text-sm font-semibold text-base-content/40 uppercase tracking-wider mb-3">Accesso rapido</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
          <Link :href="route('pos')" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 p-5 shadow-lg shadow-indigo-500/20 hover:shadow-indigo-500/40 transition-shadow">
            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10 group-hover:scale-110 transition-transform"></div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <div class="text-white font-bold text-sm">Cassa POS</div>
          </Link>

          <Link :href="route('cash.index')" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 p-5 shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40 transition-shadow">
            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10 group-hover:scale-110 transition-transform"></div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <div class="text-white font-bold text-sm">Gestione Cassa</div>
          </Link>

          <Link :href="route('sales.index')" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-sky-500 to-cyan-600 p-5 shadow-lg shadow-sky-500/20 hover:shadow-sky-500/40 transition-shadow">
            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10 group-hover:scale-110 transition-transform"></div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <div class="text-white font-bold text-sm">Scontrini</div>
          </Link>

          <Link :href="route('reports.index')" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 p-5 shadow-lg shadow-pink-500/20 hover:shadow-pink-500/40 transition-shadow">
            <div class="absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-white/10 group-hover:scale-110 transition-transform"></div>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <div class="text-white font-bold text-sm">Report</div>
          </Link>
        </div>
      </div>

    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  stores: Array,
  currentStore: [Number, String],
  todaySales: Object,
  activeSession: Object,
})

const today = computed(() => new Date().toLocaleDateString('it-IT', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }))

function formatMoney(val) {
  return Number(val ?? 0).toFixed(2)
}

function changeStore(e) {
  router.get(route('dashboard'), { store_id: e.target.value })
}
</script>
