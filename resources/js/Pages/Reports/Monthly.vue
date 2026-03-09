<template>
  <AppLayout title="Report Mensile">
    <div class="space-y-6">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Report mensile</h1>
          <p class="text-base-content/50 text-sm mt-0.5">{{ monthDisplay }}</p>
        </div>
        <div class="flex gap-2 flex-wrap">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
          </select>
          <input type="month" :value="month" @change="changeMonth" class="input input-bordered input-sm" />
          <Link :href="route('reports.daily')" class="btn btn-ghost btn-sm font-medium">← Report giornaliero</Link>
        </div>
      </div>

      <!-- Riepilogo mensile -->
      <div v-if="data.total_sales" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-3">Vendite totali</div>
          <div class="text-3xl font-black text-base-content">{{ data.total_sales ?? 0 }}</div>
          <div class="text-xs text-base-content/40 mt-1">scontrini</div>
        </div>
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-3">Incasso totale</div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.total_revenue) }}</div>
          <div class="text-xs text-base-content/40 mt-1">totale mese</div>
        </div>
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-3">IVA totale</div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.total_vat) }}</div>
        </div>
        <div class="bg-base-100 rounded-2xl p-4 shadow-sm border border-base-200">
          <div class="text-xs font-semibold text-base-content/40 uppercase tracking-wider mb-3">Media giornaliera</div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(data.avg_daily) }}</div>
        </div>
      </div>

      <!-- Dettaglio per giorno -->
      <div v-if="data.daily?.length" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
          <h2 class="font-black text-base-content">Dettaglio per giorno</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="table table-sm">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Giorno</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Vendite</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Incasso</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Contanti</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Carta</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">IVA</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="day in data.daily" :key="day.date" class="border-b border-base-200/50 hover:bg-base-200/30 transition-colors">
                <td>
                  <Link :href="route('reports.daily', { store_id: currentStore, date: day.date })" class="text-sm font-semibold text-primary hover:underline">
                    {{ formatDayDisplay(day.date) }}
                  </Link>
                </td>
                <td class="text-sm font-medium">{{ day.count }}</td>
                <td class="font-mono font-bold text-sm">€{{ formatMoney(day.revenue) }}</td>
                <td class="font-mono text-sm text-base-content/60">€{{ formatMoney(day.cash) }}</td>
                <td class="font-mono text-sm text-base-content/60">€{{ formatMoney(day.card) }}</td>
                <td class="font-mono text-sm text-base-content/60">€{{ formatMoney(day.total_vat) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Empty state -->
      <div v-if="!data.total_sales" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 flex flex-col items-center justify-center py-20 text-base-content/30">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        <p class="text-base font-medium">Nessuna vendita per {{ monthDisplay }}</p>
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
  month: String,
  data: Object,
})

const monthDisplay = computed(() => {
  if (!props.month) return ''
  const [y, m] = props.month.split('-')
  return new Date(parseInt(y), parseInt(m) - 1, 1).toLocaleDateString('it-IT', { month: 'long', year: 'numeric' })
})

function changeStore(e) { router.get(route('reports.monthly'), { store_id: e.target.value, month: props.month }) }
function changeMonth(e) { router.get(route('reports.monthly'), { store_id: props.currentStore, month: e.target.value }) }
function formatMoney(v) { return Number(v ?? 0).toFixed(2) }
function formatDayDisplay(d) { return d ? new Date(d + 'T12:00:00').toLocaleDateString('it-IT', { weekday: 'short', day: '2-digit', month: 'short' }) : '' }
</script>
