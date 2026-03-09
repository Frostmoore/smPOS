<template>
  <AppLayout title="Report Mensile">
    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Report mensile</h1>
        <div class="flex gap-2 flex-wrap">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
          </select>
          <select :value="month" @change="changeMonth" class="select select-bordered select-sm">
            <option v-for="m in 12" :key="m" :value="m">{{ monthName(m) }}</option>
          </select>
          <select :value="year" @change="changeYear" class="select select-bordered select-sm">
            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
          </select>
          <Link :href="route('reports.daily')" class="btn btn-ghost btn-sm">← Report giornaliero</Link>
        </div>
      </div>

      <!-- Totali mese -->
      <div class="grid grid-cols-3 gap-4">
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Vendite totali</div>
          <div class="stat-value text-primary">{{ totalSales }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Incasso totale</div>
          <div class="stat-value text-success text-2xl">€{{ formatMoney(totalRevenue) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">IVA totale</div>
          <div class="stat-value text-2xl">€{{ formatMoney(totalVat) }}</div>
        </div>
      </div>

      <!-- Tabella giorni -->
      <div class="card bg-base-100 shadow-sm overflow-x-auto">
        <table class="table table-sm">
          <thead><tr><th>Data</th><th>Vendite</th><th>Incasso</th></tr></thead>
          <tbody>
            <tr v-for="day in daily" :key="day.date">
              <td class="text-sm">{{ formatDay(day.date) }}</td>
              <td>{{ day.count }}</td>
              <td class="font-mono font-bold">€{{ Number(day.revenue).toFixed(2) }}</td>
            </tr>
            <tr v-if="!daily.length">
              <td colspan="3" class="text-center text-base-content/40 py-8">Nessun dato</td>
            </tr>
          </tbody>
        </table>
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
  year: [Number, String],
  month: [Number, String],
  daily: Array,
})

const currentYear  = new Date().getFullYear()
const years        = Array.from({ length: 5 }, (_, i) => currentYear - i)
const totalRevenue = computed(() => props.daily?.reduce((s, d) => s + Number(d.revenue), 0) ?? 0)
const totalVat     = computed(() => props.daily?.reduce((s, d) => s + Number(d.vat ?? 0), 0) ?? 0)
const totalSales   = computed(() => props.daily?.reduce((s, d) => s + Number(d.count), 0) ?? 0)

function changeStore(e) { router.get(route('reports.monthly'), { store_id: e.target.value, year: props.year, month: props.month }) }
function changeMonth(e) { router.get(route('reports.monthly'), { store_id: props.currentStore, year: props.year, month: e.target.value }) }
function changeYear(e)  { router.get(route('reports.monthly'), { store_id: props.currentStore, year: e.target.value, month: props.month }) }

function formatMoney(v) { return Number(v ?? 0).toFixed(2) }
function formatDay(d)   { return d ? new Date(d + 'T12:00:00').toLocaleDateString('it-IT', { weekday: 'short', day: '2-digit', month: 'short' }) : '' }
function monthName(m)   {
  return new Date(2000, m - 1, 1).toLocaleDateString('it-IT', { month: 'long' })
}
</script>
