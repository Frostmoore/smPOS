<template>
  <AppLayout title="Report Giornaliero">
    <div class="space-y-6">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Report giornaliero</h1>
          <p class="text-base-content/50 text-sm mt-0.5">{{ formatDateDisplay(date) }}</p>
        </div>
        <div class="flex gap-2 flex-wrap">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
          </select>
          <input type="date" :value="date" @change="changeDate" class="input input-bordered input-sm" />
          <Link :href="route('reports.monthly')" class="btn btn-ghost btn-sm font-medium">Report mensile →</Link>
        </div>
      </div>

      <!-- Stats -->
      <div v-if="data.count" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Vendite</span>
            <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">{{ data.count ?? 0 }}</div>
          <div class="text-xs text-base-content/40 mt-1">scontrini</div>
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
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.revenue) }}</div>
          <div class="text-xs text-base-content/40 mt-1">totale</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">IVA</span>
            <div class="w-8 h-8 rounded-xl bg-violet-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.total_vat) }}</div>
          <div class="text-xs text-base-content/40 mt-1">totale IVA</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Imponibile</span>
            <div class="w-8 h-8 rounded-xl bg-sky-500/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
            </div>
          </div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.revenue - data.total_vat) }}</div>
          <div class="text-xs text-base-content/40 mt-1">imponibile</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-2">Contanti</div>
          <div class="text-2xl font-black text-base-content">€{{ formatMoney(data.cash) }}</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-2">Carta</div>
          <div class="text-2xl font-black text-base-content">€{{ formatMoney(data.card) }}</div>
        </div>

        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-2">Rimborsi</div>
          <div class="text-2xl font-black" :class="(data.refunds ?? 0) > 0 ? 'text-warning' : 'text-base-content'">{{ data.refunds ?? 0 }}</div>
        </div>
      </div>

      <!-- Empty state -->
      <div v-if="!data.count" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 flex flex-col items-center justify-center py-20 text-base-content/30">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <p class="text-base font-medium">Nessuna vendita per {{ formatDateDisplay(date) }}</p>
      </div>

    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  stores: Array,
  currentStore: [Number, String],
  date: String,
  data: Object,
})

function changeStore(e) { router.get(route('reports.daily'), { store_id: e.target.value, date: props.date }) }
function changeDate(e)  { router.get(route('reports.daily'), { store_id: props.currentStore, date: e.target.value }) }
function formatMoney(v) { return Number(v ?? 0).toFixed(2) }
function formatDateDisplay(d) { return d ? new Date(d + 'T12:00:00').toLocaleDateString('it-IT', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }) : '' }
</script>
