<template>
  <AppLayout title="Report Giornaliero">
    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Report giornaliero</h1>
        <div class="flex gap-2 flex-wrap">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
          </select>
          <input type="date" :value="date" @change="changeDate" class="input input-bordered input-sm" />
          <Link :href="route('reports.monthly')" class="btn btn-ghost btn-sm">Report mensile →</Link>
        </div>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Vendite</div>
          <div class="stat-value text-primary">{{ data.count ?? 0 }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Incasso totale</div>
          <div class="stat-value text-success text-2xl">€{{ formatMoney(data.revenue) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">IVA totale</div>
          <div class="stat-value text-2xl">€{{ formatMoney(data.total_vat) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Imponibile</div>
          <div class="stat-value text-2xl">€{{ formatMoney(data.revenue - data.total_vat) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Contanti</div>
          <div class="stat-value text-2xl">€{{ formatMoney(data.cash) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Carta</div>
          <div class="stat-value text-2xl">€{{ formatMoney(data.card) }}</div>
        </div>
        <div class="stat bg-base-100 rounded-box shadow-sm">
          <div class="stat-title text-xs">Rimborsi</div>
          <div class="stat-value text-warning text-2xl">{{ data.refunds ?? 0 }}</div>
        </div>
      </div>

      <div v-if="!data.count" class="text-center py-16 text-base-content/30">
        Nessuna vendita per {{ formatDateDisplay(date) }}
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
function formatDateDisplay(d) { return d ? new Date(d + 'T12:00:00').toLocaleDateString('it-IT', { day: '2-digit', month: 'long', year: 'numeric' }) : '' }
</script>
