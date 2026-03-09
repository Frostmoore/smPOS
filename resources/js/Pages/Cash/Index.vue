<template>
  <AppLayout title="Gestione Cassa">
    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Gestione Cassa</h1>
        <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
          <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore?.id">{{ s.name }}</option>
        </select>
      </div>

      <!-- Sessione attiva -->
      <div v-if="activeSession" class="card bg-success text-success-content shadow">
        <div class="card-body">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <h2 class="card-title">Turno aperto</h2>
              <p class="text-sm opacity-75">{{ activeSession.register?.name }} · {{ activeSession.operator?.name }}</p>
              <p class="text-sm opacity-75">Aperto: {{ formatDate(activeSession.opened_at) }}</p>
            </div>
            <div class="text-right">
              <div class="text-3xl font-black">€{{ formatMoney(activeSession.opening_balance) }}</div>
              <div class="text-sm opacity-75">Fondo iniziale</div>
              <div class="text-2xl font-bold mt-1">€{{ formatMoney(expectedCash) }}</div>
              <div class="text-sm opacity-75">Cassa attesa</div>
            </div>
          </div>

          <!-- Azioni rapide -->
          <div class="flex flex-wrap gap-2 mt-4">
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0" @click="showMovement('cash_in')">
              + Entrata contanti
            </button>
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0" @click="showMovement('cash_out')">
              − Prelievo
            </button>
            <button class="btn btn-sm bg-white/20 hover:bg-white/30 border-0" @click="showMovement('supplier_payment')">
              Paga fornitore
            </button>
            <button class="btn btn-sm btn-error ml-auto" @click="showClose">Chiudi turno</button>
          </div>
        </div>
      </div>

      <!-- Nessuna sessione -->
      <div v-else class="card bg-base-100 shadow">
        <div class="card-body">
          <h2 class="card-title">Apri turno cassa</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
            <div class="form-control">
              <label class="label"><span class="label-text">Cassa</span></label>
              <select v-model="openForm.register_id" class="select select-bordered">
                <option value="">Seleziona cassa</option>
                <option v-for="r in registers" :key="r.id" :value="r.id">{{ r.name }}</option>
              </select>
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Fondo iniziale (€)</span></label>
              <input v-model.number="openForm.opening_balance" type="number" step="0.01" min="0" class="input input-bordered" />
            </div>
          </div>
          <div class="card-actions mt-4">
            <form method="POST" :action="route('cash.open')" @submit.prevent="submitOpen">
              <input type="hidden" name="_token" :value="csrfToken" />
              <button type="submit" class="btn btn-primary">Apri turno</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Movimenti sessione corrente -->
      <div v-if="activeSession?.movements?.length" class="card bg-base-100 shadow">
        <div class="card-body p-0">
          <h2 class="text-lg font-bold px-4 pt-4">Movimenti del turno</h2>
          <div class="overflow-x-auto">
            <table class="table table-sm">
              <thead>
                <tr><th>Tipo</th><th>Importo</th><th>Note</th><th>Ora</th></tr>
              </thead>
              <tbody>
                <tr v-for="mov in activeSession.movements" :key="mov.id">
                  <td>
                    <span class="badge badge-sm" :class="movBadgeClass(mov.type)">{{ movLabel(mov.type) }}</span>
                  </td>
                  <td class="font-mono font-bold" :class="isOutflow(mov.type) ? 'text-error' : 'text-success'">
                    {{ isOutflow(mov.type) ? '−' : '+' }}€{{ formatMoney(mov.amount) }}
                  </td>
                  <td class="text-sm text-base-content/60">{{ mov.note ?? '—' }}</td>
                  <td class="text-xs">{{ formatTime(mov.moved_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Storico sessioni -->
      <div v-if="sessions.length" class="card bg-base-100 shadow">
        <div class="card-body p-0">
          <h2 class="text-lg font-bold px-4 pt-4">Ultimi turni</h2>
          <div class="overflow-x-auto">
            <table class="table table-sm">
              <thead>
                <tr><th>Data</th><th>Operatore</th><th>Apertura</th><th>Chiusura</th><th>Differenza</th><th>Stato</th></tr>
              </thead>
              <tbody>
                <tr v-for="s in sessions" :key="s.id">
                  <td class="text-sm">{{ formatDate(s.opened_at) }}</td>
                  <td class="text-sm">{{ s.operator?.name }}</td>
                  <td class="font-mono text-sm">€{{ formatMoney(s.opening_balance) }}</td>
                  <td class="font-mono text-sm">{{ s.closing_balance != null ? `€${formatMoney(s.closing_balance)}` : '—' }}</td>
                  <td class="font-mono text-sm" :class="(s.difference ?? 0) < 0 ? 'text-error' : ''">
                    {{ s.difference != null ? `€${formatMoney(s.difference)}` : '—' }}
                  </td>
                  <td><span class="badge badge-sm" :class="s.status === 'open' ? 'badge-success' : 'badge-ghost'">{{ s.status === 'open' ? 'Aperto' : 'Chiuso' }}</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal movimento -->
    <dialog ref="movModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box">
        <h3 class="font-bold text-lg mb-4">{{ movLabel(movForm.type) }}</h3>
        <div class="form-control">
          <label class="label"><span class="label-text">Importo (€)</span></label>
          <input v-model.number="movForm.amount" type="number" step="0.01" min="0.01" class="input input-bordered text-xl text-center" />
        </div>
        <div class="form-control mt-3">
          <label class="label"><span class="label-text">Note</span></label>
          <input v-model="movForm.note" type="text" class="input input-bordered" placeholder="Descrizione..." />
        </div>
        <div class="modal-action">
          <button class="btn btn-ghost" @click="movModal.close()">Annulla</button>
          <button class="btn btn-primary" @click="submitMovement">Registra</button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal chiusura turno -->
    <dialog ref="closeModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box">
        <h3 class="font-bold text-lg mb-4">Chiudi turno</h3>
        <div class="alert alert-info mb-4 text-sm">
          Cassa attesa: <strong>€{{ formatMoney(expectedCash) }}</strong>
        </div>
        <div class="form-control">
          <label class="label"><span class="label-text">Conteggio fisico cassa (€)</span></label>
          <input v-model.number="closeForm.closing_balance" type="number" step="0.01" min="0" class="input input-bordered text-xl text-center" />
        </div>
        <div v-if="closeForm.closing_balance !== null" class="alert mt-3" :class="diff >= 0 ? 'alert-success' : 'alert-error'">
          <span>Differenza: {{ diff >= 0 ? '+' : '' }}€{{ formatMoney(diff) }}</span>
        </div>
        <div class="modal-action">
          <button class="btn btn-ghost" @click="closeModal.close()">Annulla</button>
          <button class="btn btn-error" @click="submitClose">Chiudi turno</button>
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

const csrfToken  = document.querySelector('meta[name="csrf-token"]')?.content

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
  const labels = {
    opening: 'Apertura', closing: 'Chiusura', sale_in: 'Vendita',
    sale_refund: 'Rimborso', cash_in: 'Entrata', cash_out: 'Prelievo', supplier_payment: 'Fornitore',
  }
  return labels[type] ?? type
}

function movBadgeClass(type) {
  if (['opening', 'sale_in', 'cash_in'].includes(type)) return 'badge-success'
  if (['cash_out', 'supplier_payment', 'sale_refund'].includes(type)) return 'badge-error'
  return 'badge-ghost'
}

function isOutflow(type) {
  return ['cash_out', 'supplier_payment', 'sale_refund', 'closing'].includes(type)
}

function formatMoney(val) { return Number(val ?? 0).toFixed(2) }
function formatDate(d)    { return d ? new Date(d).toLocaleDateString('it-IT', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '—' }
function formatTime(d)    { return d ? new Date(d).toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' }) : '—' }
</script>
