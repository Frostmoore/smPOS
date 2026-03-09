<template>
  <AppLayout title="Scontrini">
    <div class="space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Scontrini</h1>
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

      <div class="overflow-x-auto bg-base-100 rounded-box shadow">
        <table class="table table-zebra">
          <thead>
            <tr>
              <th>N° Scontrino</th>
              <th>Data</th>
              <th>Operatore</th>
              <th>Cliente</th>
              <th>Totale</th>
              <th>Pagamento</th>
              <th>SDI</th>
              <th>Stato</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="sale in sales.data" :key="sale.id">
              <td class="font-mono text-sm">{{ sale.sale_number }}</td>
              <td class="text-sm">{{ formatDate(sale.created_at) }}</td>
              <td class="text-sm">{{ sale.operator?.name }}</td>
              <td class="text-sm">{{ sale.customer?.name ?? '—' }}</td>
              <td class="font-bold font-mono">€{{ Number(sale.total).toFixed(2) }}</td>
              <td>
                <span class="badge badge-sm" :class="paymentBadge(sale.payment_method)">
                  {{ paymentLabel(sale.payment_method) }}
                </span>
              </td>
              <td>
                <span class="badge badge-sm" :class="sdiBadge(sale.sdi_status)">{{ sale.sdi_status }}</span>
              </td>
              <td>
                <span class="badge badge-sm" :class="statusBadge(sale.status)">{{ statusLabel(sale.status) }}</span>
              </td>
              <td>
                <Link :href="route('sales.show', sale.id)" class="btn btn-ghost btn-xs">Dettagli</Link>
              </td>
            </tr>
            <tr v-if="!sales.data?.length">
              <td colspan="9" class="text-center text-base-content/40 py-8">Nessuna vendita trovata</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Paginazione -->
      <div v-if="sales.last_page > 1" class="flex justify-center gap-1 flex-wrap">
        <button
          v-for="page in sales.last_page"
          :key="page"
          class="btn btn-sm"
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
function goToPage(page)   { router.get(route('sales.index'), { ...props.filters, store_id: props.currentStore, page }) }

function formatDate(d) { return d ? new Date(d).toLocaleDateString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '' }

function statusLabel(s) { return { draft: 'Bozza', completed: 'Completato', refunded: 'Rimborsato', cancelled: 'Annullato' }[s] ?? s }
function statusBadge(s) { return { draft: 'badge-warning', completed: 'badge-success', refunded: 'badge-info', cancelled: 'badge-ghost' }[s] ?? '' }
function paymentLabel(m) { return { cash: 'Contanti', card: 'Carta', mixed: 'Misto' }[m] ?? m }
function paymentBadge(m) { return { cash: 'badge-success', card: 'badge-info', mixed: 'badge-warning' }[m] ?? '' }
function sdiBadge(s) { return { accepted: 'badge-success', sent: 'badge-info', rejected: 'badge-error', error: 'badge-error', pending: 'badge-ghost' }[s] ?? 'badge-ghost' }
</script>
