<template>
  <AppLayout title="Gestione Cassa">
    <div class="space-y-5">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Gestione Cassa</h1>
          <p class="text-base-content/50 text-sm mt-0.5">Turni e movimenti di cassa</p>
        </div>
        <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
          <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore?.id">{{ s.name }}</option>
        </select>
      </div>

      <!-- Sessione attiva -->
      <div v-if="activeSession" class="relative overflow-hidden bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-5 shadow-lg shadow-emerald-500/20">
        <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-6 right-24 w-20 h-20 rounded-full bg-white/10"></div>
        <div class="relative">
          <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
            <div>
              <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-white animate-pulse"></div>
                <span class="text-white font-bold text-sm uppercase tracking-wide">Turno aperto</span>
              </div>
              <p class="text-white/70 text-sm">{{ activeSession.register?.name }} · {{ activeSession.operator?.name }}</p>
              <p class="text-white/55 text-xs mt-0.5">{{ formatDate(activeSession.opened_at) }}</p>
            </div>
            <div class="text-right">
              <div class="text-4xl font-black text-white">€{{ formatMoney(expectedCash) }}</div>
              <div class="text-white/60 text-xs">Cassa attesa</div>
              <div class="text-white/70 text-sm mt-1">Fondo: €{{ formatMoney(activeSession.opening_balance) }}</div>
            </div>
          </div>

          <div class="flex flex-wrap gap-2">
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0 text-white font-semibold" @click="showMovement('cash_in')">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Entrata contanti
            </button>
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0 text-white font-semibold" @click="showMovement('cash_out')">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
              </svg>
              Prelievo
            </button>
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0 text-white font-semibold" @click="showMovement('supplier_payment')">
              Paga fornitore
            </button>
            <button class="btn btn-sm bg-white/10 hover:bg-red-500 border-0 text-white font-semibold ml-auto" @click="showClose">
              Chiudi turno
            </button>
          </div>
        </div>
      </div>

      <!-- Nessuna sessione — apri turno -->
      <div v-else class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-4">
        <h2 class="text-lg font-black text-base-content">Apri turno cassa</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Cassa</span></label>
            <select v-model="openForm.register_id" class="select select-bordered">
              <option value="">Seleziona cassa...</option>
              <option v-for="r in registers" :key="r.id" :value="r.id">{{ r.name }}</option>
            </select>
          </div>
          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Fondo iniziale (€)</span></label>
            <div class="relative">
              <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold text-sm">€</span>
              <input v-model.number="openForm.opening_balance" type="number" step="0.01" min="0" class="input input-bordered w-full pl-8" placeholder="0.00" />
            </div>
          </div>
        </div>
        <button class="btn btn-primary font-bold shadow-md shadow-primary/20" @click="submitOpen" :disabled="!openForm.register_id">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
          </svg>
          Apri turno
        </button>
      </div>

      <!-- Movimenti sessione corrente -->
      <div v-if="activeSession?.movements?.length" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
          <h2 class="font-black text-base-content">Movimenti del turno</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="table table-sm">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Tipo</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Importo</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Note</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Ora</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="mov in activeSession.movements" :key="mov.id" class="border-b border-base-200/50">
                <td>
                  <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold" :class="movBadgeClass(mov.type)">
                    {{ movLabel(mov.type) }}
                  </span>
                </td>
                <td class="font-mono font-bold text-sm" :class="isOutflow(mov.type) ? 'text-error' : 'text-success'">
                  {{ isOutflow(mov.type) ? '−' : '+' }}€{{ formatMoney(mov.amount) }}
                </td>
                <td class="text-sm text-base-content/50">{{ mov.note ?? '—' }}</td>
                <td class="text-xs text-base-content/40 font-mono">{{ formatTime(mov.moved_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Storico sessioni -->
      <div v-if="sessions.length" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-base-200">
          <h2 class="font-black text-base-content">Ultimi turni</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="table table-sm">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Data</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Operatore</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Apertura</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Chiusura</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Diff.</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Stato</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="s in sessions" :key="s.id" class="border-b border-base-200/50">
                <td class="text-sm text-base-content/70">{{ formatDate(s.opened_at) }}</td>
                <td class="text-sm font-medium">{{ s.operator?.name }}</td>
                <td class="font-mono text-sm">€{{ formatMoney(s.opening_balance) }}</td>
                <td class="font-mono text-sm">{{ s.closing_balance != null ? `€${formatMoney(s.closing_balance)}` : '—' }}</td>
                <td class="font-mono font-bold text-sm" :class="(s.difference ?? 0) < 0 ? 'text-error' : 'text-base-content/60'">
                  {{ s.difference != null ? `${(s.difference >= 0 ? '+' : '')}€${formatMoney(s.difference)}` : '—' }}
                </td>
                <td>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="s.status === 'open' ? 'bg-success/15 text-success' : 'bg-base-200 text-base-content/40'">
                    <span class="w-1.5 h-1.5 rounded-full" :class="s.status === 'open' ? 'bg-success' : 'bg-base-content/20'"></span>
                    {{ s.status === 'open' ? 'Aperto' : 'Chiuso' }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- Modal movimento -->
    <dialog ref="movModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box rounded-2xl">
        <h3 class="font-black text-lg mb-5">{{ movLabel(movForm.type) }}</h3>
        <div class="space-y-4">
          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Importo (€)</span></label>
            <div class="relative">
              <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold">€</span>
              <input v-model.number="movForm.amount" type="number" step="0.01" min="0.01" class="input input-bordered w-full pl-8 text-2xl text-center font-black" />
            </div>
          </div>
          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Note</span></label>
            <input v-model="movForm.note" type="text" class="input input-bordered" placeholder="Descrizione..." />
          </div>
        </div>
        <div class="modal-action gap-2">
          <button class="btn btn-ghost" @click="movModal.close()">Annulla</button>
          <button class="btn btn-primary font-bold" @click="submitMovement">Registra</button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal chiusura turno -->
    <dialog ref="closeModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box rounded-2xl">
        <h3 class="font-black text-lg mb-5">Chiudi turno</h3>
        <div class="p-3 bg-base-200 rounded-xl text-center mb-4">
          <div class="text-xs text-base-content/50 font-medium">Cassa attesa dal sistema</div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(expectedCash) }}</div>
        </div>
        <div class="form-control">
          <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Conteggio fisico cassa (€)</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold">€</span>
            <input v-model.number="closeForm.closing_balance" type="number" step="0.01" min="0" class="input input-bordered w-full pl-8 text-2xl text-center font-black" />
          </div>
        </div>
        <div v-if="closeForm.closing_balance !== null" class="mt-4 p-3 rounded-xl text-center" :class="diff >= 0 ? 'bg-success/10' : 'bg-error/10'">
          <div class="text-xs font-medium mb-0.5" :class="diff >= 0 ? 'text-success' : 'text-error'">DIFFERENZA</div>
          <div class="text-2xl font-black" :class="diff >= 0 ? 'text-success' : 'text-error'">{{ diff >= 0 ? '+' : '' }}€{{ formatMoney(diff) }}</div>
        </div>
        <div class="modal-action gap-2">
          <button class="btn btn-ghost" @click="closeModal.close()">Annulla</button>
          <button class="btn btn-error font-bold" @click="submitClose">Chiudi turno</button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import axios from 'axios'

const props = defineProps({
  stores: Array,
  currentStore: Object,
  activeSession: Object,
  sessions: Array,
  registers: Array,
})

const movModal   = ref(null)
const closeModal = ref(null)
const openForm   = ref({ register_id: '', opening_balance: 0 })
const movForm    = ref({ type: 'cash_in', amount: null, note: '' })
const closeForm  = ref({ closing_balance: null })

const expectedCash = computed(() => {
  if (!props.activeSession?.movements) return props.activeSession?.opening_balance ?? 0
  const inTypes  = ['opening', 'sale_in', 'cash_in']
  const outTypes = ['closing', 'sale_refund', 'cash_out', 'supplier_payment']
  const ins  = props.activeSession.movements.filter(m => inTypes.includes(m.type)).reduce((s, m) => s + parseFloat(m.amount), 0)
  const outs = props.activeSession.movements.filter(m => outTypes.includes(m.type)).reduce((s, m) => s + parseFloat(m.amount), 0)
  return Math.round((ins - outs) * 100) / 100
})

const diff = computed(() => closeForm.value.closing_balance !== null
  ? Math.round((closeForm.value.closing_balance - expectedCash.value) * 100) / 100
  : 0)

function changeStore(e) {
  router.get(route('cash.index'), { store_id: e.target.value })
}

async function submitOpen() {
  try {
    await axios.post(route('cash.open'), {
      store_id:        props.currentStore.id,
      register_id:     openForm.value.register_id,
      opening_balance: openForm.value.opening_balance,
    })
    router.reload()
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore')
  }
}

function showMovement(type) {
  movForm.value = { type, amount: null, note: '' }
  movModal.value.showModal()
}

async function submitMovement() {
  try {
    await axios.post(route('cash.movement'), {
      session_id: props.activeSession.id,
      type:       movForm.value.type,
      amount:     movForm.value.amount,
      note:       movForm.value.note,
    })
    movModal.value.close()
    router.reload()
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore')
  }
}

function showClose() {
  closeForm.value.closing_balance = null
  closeModal.value.showModal()
}

async function submitClose() {
  try {
    await axios.post(route('cash.close'), {
      session_id:      props.activeSession.id,
      closing_balance: closeForm.value.closing_balance,
    })
    closeModal.value.close()
    router.reload()
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore')
  }
}

function movLabel(type) {
  const labels = { opening: 'Apertura', closing: 'Chiusura', sale_in: 'Vendita', sale_refund: 'Rimborso', cash_in: 'Entrata', cash_out: 'Prelievo', supplier_payment: 'Fornitore' }
  return labels[type] ?? type
}

function movBadgeClass(type) {
  if (['opening', 'sale_in', 'cash_in'].includes(type)) return 'bg-success/15 text-success'
  if (['cash_out', 'supplier_payment', 'sale_refund'].includes(type)) return 'bg-error/15 text-error'
  return 'bg-base-200 text-base-content/50'
}

function isOutflow(type) {
  return ['cash_out', 'supplier_payment', 'sale_refund', 'closing'].includes(type)
}

function formatMoney(val) { return Number(val ?? 0).toFixed(2) }
function formatDate(d)    { return d ? new Date(d).toLocaleDateString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—' }
function formatTime(d)    { return d ? new Date(d).toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' }) : '—' }
</script>
