<template>
  <AppLayout :title="`Scontrino ${sale.sale_number}`">
    <div class="max-w-2xl mx-auto space-y-5">

      <!-- Header -->
      <div class="flex items-center gap-3">
        <Link :href="route('sales.index')" class="btn btn-ghost btn-sm btn-circle">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </Link>
        <div class="flex-1">
          <div class="flex items-center gap-2">
            <h1 class="text-2xl font-black text-base-content font-mono">{{ sale.sale_number }}</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="statusClass(sale.status)">
              <span class="w-1.5 h-1.5 rounded-full" :class="statusDot(sale.status)"></span>
              {{ statusLabel(sale.status) }}
            </span>
          </div>
          <p class="text-base-content/50 text-sm mt-0.5">{{ formatDate(sale.created_at) }}</p>
        </div>
      </div>

      <!-- Info generali -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5">
        <h2 class="text-sm font-bold text-base-content/40 uppercase tracking-wider mb-4">Informazioni</h2>
        <div class="grid grid-cols-2 gap-3 text-sm">
          <div>
            <div class="text-xs text-base-content/40 mb-0.5">Operatore</div>
            <div class="font-semibold text-base-content">{{ sale.operator?.name ?? '—' }}</div>
          </div>
          <div>
            <div class="text-xs text-base-content/40 mb-0.5">Cliente</div>
            <div class="font-semibold text-base-content">{{ sale.customer?.name ?? 'Anonimo' }}</div>
          </div>
          <div>
            <div class="text-xs text-base-content/40 mb-0.5">Stato SDI</div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" :class="sdiClass(sale.sdi_status)">
              {{ sale.sdi_status ?? 'pending' }}
            </span>
          </div>
          <div v-if="sale.discount_percent > 0">
            <div class="text-xs text-base-content/40 mb-0.5">Sconto</div>
            <div class="font-semibold text-amber-600">{{ sale.discount_percent }}%</div>
          </div>
        </div>
      </div>

      <!-- Articoli -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
          <h2 class="font-black text-base-content">Articoli</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="table table-sm">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Prodotto</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Qtà</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">P.Unit.</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">IVA</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Sconto</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Totale</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in sale.items" :key="item.id" class="border-b border-base-200/50">
                <td class="font-semibold text-sm">{{ item.product_name }}</td>
                <td class="font-mono text-sm text-base-content/70">{{ item.quantity }}</td>
                <td class="font-mono text-sm text-base-content/70">€{{ Number(item.unit_price).toFixed(2) }}</td>
                <td><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-base-200 text-base-content/60">{{ item.vat_rate }}%</span></td>
                <td class="text-sm text-base-content/60">{{ item.discount_percent > 0 ? `${item.discount_percent}%` : '—' }}</td>
                <td class="font-mono font-bold text-sm">€{{ Number(item.line_total).toFixed(2) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Riepilogo IVA -->
      <div v-if="sale.vat_breakdown" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
          <h2 class="font-black text-base-content">Riepilogo IVA</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="table table-sm">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Aliquota</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Imponibile</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">IVA</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Totale</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(data, rate) in sale.vat_breakdown" :key="rate" class="border-b border-base-200/50">
                <td><span class="px-2 py-0.5 rounded-full text-xs font-bold bg-base-200 text-base-content/60">{{ rate }}%</span></td>
                <td class="font-mono text-sm">€{{ Number(data.taxable).toFixed(2) }}</td>
                <td class="font-mono text-sm">€{{ Number(data.vat).toFixed(2) }}</td>
                <td class="font-mono font-bold text-sm">€{{ (Number(data.taxable) + Number(data.vat)).toFixed(2) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Totali + Pagamento -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-2">
        <h2 class="text-sm font-bold text-base-content/40 uppercase tracking-wider mb-4">Totale</h2>
        <div class="flex justify-between text-sm text-base-content/50 font-medium">
          <span>Subtotale</span><span>€{{ Number(sale.subtotal).toFixed(2) }}</span>
        </div>
        <div v-if="sale.discount_percent > 0" class="flex justify-between text-sm text-amber-600 font-medium">
          <span>Sconto {{ sale.discount_percent }}%</span><span>-€{{ Number(sale.discount_amount).toFixed(2) }}</span>
        </div>
        <div class="flex justify-between text-sm text-base-content/50 font-medium">
          <span>IVA totale</span><span>€{{ Number(sale.total_vat).toFixed(2) }}</span>
        </div>
        <div class="flex justify-between text-xl font-black text-base-content border-t border-base-200 pt-3 mt-1">
          <span>TOTALE</span><span>€{{ Number(sale.total).toFixed(2) }}</span>
        </div>

        <div v-for="payment in sale.payments" :key="payment.id" class="flex items-center justify-between text-sm mt-3 pt-3 border-t border-base-200">
          <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold" :class="payment.method === 'cash' ? 'bg-success/15 text-success' : 'bg-info/15 text-info'">
            {{ payment.method === 'cash' ? 'Contanti' : 'Carta' }}
          </span>
          <span class="font-mono font-bold">€{{ Number(payment.amount).toFixed(2) }}</span>
          <span v-if="payment.change_given > 0" class="text-base-content/50 text-xs">Resto: €{{ Number(payment.change_given).toFixed(2) }}</span>
        </div>
      </div>

      <!-- Azioni -->
      <div v-if="sale.status === 'completed'" class="flex gap-2 flex-wrap">
        <button class="btn btn-outline btn-sm font-medium" @click="sendFiscal">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
          </svg>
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
function statusClass(s) { return { draft: 'bg-warning/15 text-warning', completed: 'bg-success/15 text-success', refunded: 'bg-info/15 text-info', cancelled: 'bg-base-200 text-base-content/40' }[s] ?? 'bg-base-200 text-base-content/40' }
function statusDot(s) { return { draft: 'bg-warning', completed: 'bg-success', refunded: 'bg-info', cancelled: 'bg-base-content/20' }[s] ?? 'bg-base-content/20' }
function sdiClass(s) { return { accepted: 'bg-success/15 text-success', sent: 'bg-info/15 text-info', rejected: 'bg-error/15 text-error', error: 'bg-error/15 text-error', pending: 'bg-base-200 text-base-content/40' }[s] ?? 'bg-base-200 text-base-content/40' }

async function sendFiscal() {
  try {
    await axios.post(`/api/v1/sales/${props.sale.id}/fiscal/send`)
    alert('Inviato all\'SDI!')
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore invio SDI')
  }
}
</script>
