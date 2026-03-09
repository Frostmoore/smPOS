<template>
  <AppLayout title="Dashboard">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold">Dashboard</h1>
          <p class="text-base-content/60 text-sm">{{ today }}</p>
        </div>

        <!-- Store selector -->
        <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
          <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">
            {{ s.name }}
          </option>
        </select>
      </div>

      <!-- Session status -->
      <div v-if="activeSession" class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Turno aperto — {{ activeSession.operator?.name }} su {{ activeSession.register?.name }}</span>
        <Link :href="route('pos')" class="btn btn-sm btn-white">Vai alla cassa</Link>
      </div>
      <div v-else class="alert alert-warning">
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span>Nessun turno aperto</span>
        <Link :href="route('cash.index')" class="btn btn-sm">Apri turno</Link>
      </div>

      <!-- Stat cards -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Vendite oggi</div>
          <div class="stat-value text-2xl text-primary">{{ todaySales.count ?? 0 }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Incasso oggi</div>
          <div class="stat-value text-2xl text-success">€{{ formatMoney(todaySales.revenue) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Contanti</div>
          <div class="stat-value text-2xl">€{{ formatMoney(todaySales.cash) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Carta</div>
          <div class="stat-value text-2xl">€{{ formatMoney(todaySales.card) }}</div>
        </div>
      </div>

      <!-- Quick actions -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <Link :href="route('pos')" class="btn btn-primary btn-lg h-auto py-4 flex-col gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          <span class="text-sm font-medium">Cassa POS</span>
        </Link>
        <Link :href="route('cash.index')" class="btn btn-secondary btn-lg h-auto py-4 flex-col gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <span class="text-sm font-medium">Gestione Cassa</span>
        </Link>
        <Link :href="route('sales.index')" class="btn btn-accent btn-lg h-auto py-4 flex-col gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          <span class="text-sm font-medium">Scontrini</span>
        </Link>
        <Link :href="route('reports.index')" class="btn btn-neutral btn-lg h-auto py-4 flex-col gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
          <span class="text-sm font-medium">Report</span>
        </Link>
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
