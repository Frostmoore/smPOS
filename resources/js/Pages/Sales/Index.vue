<template>
  <AppLayout title="Scontrini">
    <div class="space-y-5">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Scontrini</h1>
          <p class="text-base-content/50 text-sm mt-0.5">Storico vendite e fiscale</p>
        </div>
        <div class="flex gap-2 flex-wrap">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore">{{ s.name }}</option>
          </select>
          <input type="date" :value="filters.date" @change="filter('date', $event.target.value)" class="input input-bordered input-sm" />
          <select :value="filters.status" @change="filter('status', $event.target.value)" class="select select-bordered select-sm">
            <option value="">Tutti gli stati</option>
            <option value="completed">Completati</option>
            <option value="draft">Bozze</option>
            <option value="refunded">Rimborsati</option>
            <option value="cancelled">Annullati</option>
          </select>
        </div>
      </div>

      <!-- Tabella -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="table">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">N° Scontrino</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Data</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Operatore</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Cliente</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Totale</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Pagamento</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">SDI</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Stato</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="sale in sales.data" :key="sale.id" class="border-b border-base-200/50 hover:bg-base-200/30 transition-colors">
                <td class="font-mono text-sm font-semibold text-base-content">{{ sale.sale_number }}</td>
                <td class="text-sm text-base-content/60">{{ formatDate(sale.created_at) }}</td>
                <td class="text-sm font-medium">{{ sale.operator?.name }}</td>
                <td class="text-sm text-base-content/60">{{ sale.customer?.name ?? '—' }}</td>
                <td class="font-mono font-black text-sm text-base-content">€{{ Number(sale.total).toFixed(2) }}</td>
                <td>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" :class="paymentClass(sale.payment_method)">
                    {{ paymentLabel(sale.payment_method) }}
                  </span>
                </td>
                <td>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" :class="sdiClass(sale.sdi_status)">
                    {{ sale.sdi_status ?? 'pending' }}
                  </span>
                </td>
                <td>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="statusClass(sale.status)">
                    <span class="w-1.5 h-1.5 rounded-full" :class="statusDot(sale.status)"></span>
                    {{ statusLabel(sale.status) }}
                  </span>
                </td>
                <td>
                  <Link :href="route('sales.show', sale.id)" class="btn btn-ghost btn-xs font-medium">Dettagli</Link>
                </td>
              </tr>
              <tr v-if="!sales.data?.length">
                <td colspan="9" class="text-center text-base-content/30 py-16">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                  </svg>
                  Nessuna vendita trovata
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Paginazione -->
      <div v-if="sales.last_page > 1" class="flex justify-center gap-1 flex-wrap">
        <button
          v-for="page in sales.last_page"
          :key="page"
          class="btn btn-sm font-medium"
          :class="page === sales.current_page ? 'btn-primary' : 'btn-ghost'"
          @click="goToPage(page)"
        >{{ page }}</button>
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
  sales: Object,
  filters: Object,
})

function changeStore(e) { router.get(route('sales.index'), { store_id: e.target.value }) }
function filter(key, val) { router.get(route('sales.index'), { ...props.filters, store_id: props.currentStore, [key]: val }, { preserveState: true }) }
function goToPage(page) { router.get(route('sales.index'), { ...props.filters, store_id: props.currentStore, page }) }

function formatDate(d) { return d ? new Date(d).toLocaleDateString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '' }

function statusLabel(s) { return { draft: 'Bozza', completed: 'Completato', refunded: 'Rimborsato', cancelled: 'Annullato' }[s] ?? s }
function statusClass(s) { return { draft: 'bg-warning/15 text-warning', completed: 'bg-success/15 text-success', refunded: 'bg-info/15 text-info', cancelled: 'bg-base-200 text-base-content/40' }[s] ?? 'bg-base-200 text-base-content/40' }
function statusDot(s) { return { draft: 'bg-warning', completed: 'bg-success', refunded: 'bg-info', cancelled: 'bg-base-content/20' }[s] ?? 'bg-base-content/20' }
function paymentLabel(m) { return { cash: 'Contanti', card: 'Carta', mixed: 'Misto' }[m] ?? (m ?? '—') }
function paymentClass(m) { return { cash: 'bg-success/15 text-success', card: 'bg-info/15 text-info', mixed: 'bg-warning/15 text-warning' }[m] ?? 'bg-base-200 text-base-content/40' }
function sdiClass(s) { return { accepted: 'bg-success/15 text-success', sent: 'bg-info/15 text-info', rejected: 'bg-error/15 text-error', error: 'bg-error/15 text-error', pending: 'bg-base-200 text-base-content/40' }[s] ?? 'bg-base-200 text-base-content/40' }
</script>
