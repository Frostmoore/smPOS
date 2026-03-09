<template>
  <AppLayout :title="`Scontrino ${sale.sale_number}`">
    <div class="max-w-2xl mx-auto space-y-4">
      <div class="flex items-center gap-3">
        <Link :href="route('sales.index')" class="btn btn-ghost btn-sm">← Indietro</Link>
        <h1 class="text-2xl font-bold">{{ sale.sale_number }}</h1>
        <span class="badge" :class="statusBadge(sale.status)">{{ statusLabel(sale.status) }}</span>
      </div>

      <!-- Info generali -->
      <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <h2 class="card-title text-base">Informazioni</h2>
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div><span class="text-base-content/50">Data:</span> {{ formatDate(sale.created_at) }}</div>
            <div><span class="text-base-content/50">Operatore:</span> {{ sale.operator?.name }}</div>
            <div><span class="text-base-content/50">Cliente:</span> {{ sale.customer?.name ?? 'Anonimo' }}</div>
            <div><span class="text-base-content/50">SDI:</span>
              <span class="badge badge-sm ml-1" :class="sdiBadge(sale.sdi_status)">{{ sale.sdi_status }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Articoli -->
      <div class="card bg-base-100 shadow-sm">
        <div class="card-body p-0">
          <h2 class="text-base font-bold px-4 pt-4">Articoli</h2>
          <div class="overflow-x-auto">
            <table class="table table-sm">
              <thead>
                <tr><th>Prodotto</th><th>Qtà</th><th>P.Unitario</th><th>IVA</th><th>Sconto</th><th>Totale</th></tr>
              </thead>
              <tbody>
                <tr v-for="item in sale.items" :key="item.id">
                  <td class="font-medium">{{ item.product_name }}</td>
                  <td class="font-mono text-sm">{{ item.quantity }}</td>
                  <td class="font-mono text-sm">€{{ Number(item.unit_price).toFixed(2) }}</td>
                  <td class="text-sm"><span class="badge badge-ghost badge-sm">{{ item.vat_rate }}%</span></td>
                  <td class="text-sm">{{ item.discount_percent > 0 ? `${item.discount_percent}%` : '—' }}</td>
                  <td class="font-bold font-mono text-sm">€{{ Number(item.line_total).toFixed(2) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Riepilogo IVA -->
      <div v-if="sale.vat_breakdown" class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <h2 class="card-title text-base">Riepilogo IVA</h2>
          <div class="overflow-x-auto">
            <table class="table table-sm">
              <thead><tr><th>Aliquota</th><th>Imponibile</th><th>IVA</th><th>Totale</th></tr></thead>
              <tbody>
                <tr v-for="(data, rate) in sale.vat_breakdown" :key="rate">
                  <td class="badge badge-ghost badge-sm">{{ rate }}%</td>
                  <td class="font-mono text-sm">€{{ Number(data.taxable).toFixed(2) }}</td>
                  <td class="font-mono text-sm">€{{ Number(data.vat).toFixed(2) }}</td>
                  <td class="font-mono font-bold text-sm">€{{ (Number(data.taxable) + Number(data.vat)).toFixed(2) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Totali + Pagamento -->
      <div class="card bg-base-100 shadow-sm">
        <div class="card-body">
          <div class="space-y-1">
            <div class="flex justify-between text-sm text-base-content/60"><span>Subtotale</span><span>€{{ Number(sale.subtotal).toFixed(2) }}</span></div>
            <div v-if="sale.discount_percent > 0" class="flex justify-between text-sm text-warning"><span>Sconto {{ sale.discount_percent }}%</span><span>-€{{ Number(sale.discount_amount).toFixed(2) }}</span></div>
            <div class="flex justify-between text-sm text-base-content/60"><span>IVA totale</span><span>€{{ Number(sale.total_vat).toFixed(2) }}</span></div>
            <div class="flex justify-between text-lg font-black border-t border-base-200 pt-2"><span>TOTALE</span><span>€{{ Number(sale.total).toFixed(2) }}</span></div>
          </div>

          <div v-for="payment in sale.payments" :key="payment.id" class="mt-3 flex justify-between text-sm">
            <span class="badge" :class="payment.method === 'cash' ? 'badge-success' : 'badge-info'">
              {{ payment.method === 'cash' ? 'Contanti' : 'Carta' }}
            </span>
            <span class="font-mono">€{{ Number(payment.amount).toFixed(2) }}</span>
            <span v-if="payment.change_given > 0" class="text-base-content/60">Resto: €{{ Number(payment.change_given).toFixed(2) }}</span>
          </div>
        </div>
      </div>

      <!-- Azioni -->
      <div class="flex gap-2 flex-wrap" v-if="sale.status === 'completed'">
        <button class="btn btn-outline btn-sm" @click="sendFiscal">
          {{ sale.fiscal_receipt ? 'Rinvia SDI' : 'Invia a SDI' }}
        </button>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import axios from 'axios'

const props = defineProps({ sale: Object })

function formatDate(d) { return d ? new Date(d).toLocaleDateString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '' }
function statusLabel(s) { return { draft: 'Bozza', completed: 'Completato', refunded: 'Rimborsato', cancelled: 'Annullato' }[s] ?? s }
function statusBadge(s) { return { draft: 'badge-warning', completed: 'badge-success', refunded: 'badge-info', cancelled: 'badge-ghost' }[s] ?? '' }
function sdiBadge(s) { return { accepted: 'badge-success', sent: 'badge-info', rejected: 'badge-error', error: 'badge-error', pending: 'badge-ghost' }[s] ?? 'badge-ghost' }

async function sendFiscal() {
  try {
    await axios.post(`/api/v1/sales/${props.sale.id}/fiscal/send`)
    alert('Inviato all\'SDI!')
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore invio SDI')
  }
}
</script>
