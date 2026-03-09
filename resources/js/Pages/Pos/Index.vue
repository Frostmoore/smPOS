<template>
  <AppLayout title="Cassa POS">
    <!-- Se non c'è sessione aperta, mostra apertura turno -->
    <div v-if="!activeSession" class="max-w-md mx-auto mt-10">
      <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
          <h2 class="card-title text-xl">Apri turno cassa</h2>
          <p class="text-base-content/60 text-sm">Prima di iniziare, apri un turno di cassa.</p>

          <div class="form-control mt-4">
            <label class="label"><span class="label-text">Cassa</span></label>
            <select v-model="openForm.register_id" class="select select-bordered">
              <option value="">Seleziona cassa</option>
              <option v-for="r in registers" :key="r.id" :value="r.id">{{ r.name }} — {{ r.location }}</option>
            </select>
          </div>

          <div class="form-control mt-3">
            <label class="label"><span class="label-text">Fondo cassa iniziale (€)</span></label>
            <input v-model.number="openForm.opening_balance" type="number" step="0.01" min="0" class="input input-bordered" placeholder="0.00" />
          </div>

          <div class="card-actions mt-4">
            <button class="btn btn-primary w-full" @click="openSession" :disabled="!openForm.register_id">Apri turno</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Interfaccia POS principale -->
    <div v-else class="flex flex-col lg:flex-row gap-0 lg:gap-4 h-[calc(100vh-5rem)]">

      <!-- LEFT: Catalogo prodotti -->
      <div class="flex-1 flex flex-col min-h-0 bg-base-100 rounded-box shadow overflow-hidden">
        <!-- Barra di ricerca + filtro categorie -->
        <div class="p-3 border-b border-base-200 space-y-2">
          <div class="relative">
            <input
              v-model="search"
              type="text"
              placeholder="Cerca prodotto o scansiona barcode..."
              class="input input-bordered w-full pl-10"
              @input="filterProducts"
            />
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 absolute left-3 top-3.5 text-base-content/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <!-- Categorie -->
          <div class="flex gap-1 overflow-x-auto pb-1 scrollbar-hide">
            <button
              class="btn btn-sm flex-shrink-0"
              :class="selectedCategory === null ? 'btn-primary' : 'btn-ghost'"
              @click="selectedCategory = null"
            >Tutti</button>
            <button
              v-for="cat in categories"
              :key="cat.id"
              class="btn btn-sm flex-shrink-0"
              :class="selectedCategory === cat.id ? 'btn-primary' : 'btn-ghost'"
              :style="selectedCategory === cat.id ? `background-color: ${cat.color}; border-color: ${cat.color}` : ''"
              @click="selectedCategory = cat.id"
            >{{ cat.name }}</button>
          </div>
        </div>

        <!-- Griglia prodotti -->
        <div class="flex-1 overflow-y-auto p-3">
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-2">
            <button
              v-for="product in filteredProducts"
              :key="product.id"
              class="card bg-base-200 hover:bg-primary hover:text-primary-content cursor-pointer transition-colors text-left p-3 rounded-xl"
              @click="addToCart(product)"
            >
              <div class="aspect-square bg-base-300 rounded-lg mb-2 flex items-center justify-center overflow-hidden">
                <img v-if="product.image" :src="`/storage/${product.image}`" class="w-full h-full object-cover rounded-lg" />
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <div class="font-medium text-sm leading-tight truncate">{{ product.name }}</div>
              <div class="text-xs opacity-60 mt-0.5">IVA {{ product.vat_rate }}%</div>
              <div class="font-bold text-sm mt-1">€{{ formatMoney(product.sale_price) }}</div>
              <div v-if="product.category" class="mt-1">
                <span class="badge badge-xs" :style="`background-color: ${product.category.color}20; color: ${product.category.color}`">
                  {{ product.category.name }}
                </span>
              </div>
            </button>
          </div>
          <div v-if="filteredProducts.length === 0" class="text-center py-16 text-base-content/40">
            Nessun prodotto trovato
          </div>
        </div>
      </div>

      <!-- RIGHT: Carrello -->
      <div class="w-full lg:w-96 flex flex-col bg-base-100 rounded-box shadow overflow-hidden">
        <!-- Intestazione carrello -->
        <div class="p-3 border-b border-base-200 flex items-center justify-between">
          <div>
            <div class="font-bold">Conto corrente</div>
            <div class="text-xs text-base-content/50">{{ activeSession.operator?.name }} · {{ activeSession.register?.name }}</div>
          </div>
          <button v-if="currentSale" class="btn btn-ghost btn-xs text-error" @click="cancelSale">Annulla</button>
        </div>

        <!-- Righe carrello -->
        <div class="flex-1 overflow-y-auto divide-y divide-base-200">
          <div v-if="!cart.length" class="flex flex-col items-center justify-center h-full text-base-content/30 gap-2 p-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <p class="text-sm">Carrello vuoto</p>
          </div>

          <div v-for="(item, idx) in cart" :key="idx" class="p-3 flex gap-2">
            <div class="flex-1 min-w-0">
              <div class="font-medium text-sm leading-tight">{{ item.product_name }}</div>
              <div class="text-xs text-base-content/50 mt-0.5">€{{ formatMoney(item.unit_price) }} · IVA {{ item.vat_rate }}%</div>
              <div v-if="item.discount_percent > 0" class="badge badge-warning badge-xs mt-1">Sconto {{ item.discount_percent }}%</div>
            </div>
            <div class="flex flex-col items-end gap-1">
              <div class="font-bold text-sm">€{{ formatMoney(item.line_total) }}</div>
              <div class="join">
                <button class="btn btn-ghost btn-xs join-item" @click="decreaseQty(idx)">−</button>
                <span class="btn btn-ghost btn-xs join-item no-animation cursor-default">{{ item.quantity }}</span>
                <button class="btn btn-ghost btn-xs join-item" @click="increaseQty(idx)">+</button>
              </div>
              <button class="btn btn-ghost btn-xs text-error" @click="removeItem(idx)">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Sconto globale -->
        <div v-if="cart.length" class="px-3 py-2 border-t border-base-200">
          <div class="flex items-center gap-2">
            <span class="text-sm text-base-content/60 flex-shrink-0">Sconto:</span>
            <div class="join flex-1">
              <input v-model.number="globalDiscount" type="number" min="0" max="100" step="1" class="input input-bordered input-sm join-item w-full" placeholder="0" />
              <span class="btn btn-sm join-item no-animation">%</span>
            </div>
          </div>
        </div>

        <!-- Totali -->
        <div class="p-3 border-t border-base-200 bg-base-200 space-y-1">
          <div class="flex justify-between text-sm text-base-content/60">
            <span>Subtotale</span><span>€{{ formatMoney(subtotal) }}</span>
          </div>
          <div v-if="globalDiscount > 0" class="flex justify-between text-sm text-warning">
            <span>Sconto {{ globalDiscount }}%</span><span>-€{{ formatMoney(discountAmount) }}</span>
          </div>
          <div class="flex justify-between text-sm text-base-content/60">
            <span>IVA</span><span>€{{ formatMoney(totalVat) }}</span>
          </div>
          <div class="flex justify-between text-lg font-black">
            <span>TOTALE</span><span>€{{ formatMoney(total) }}</span>
          </div>
        </div>

        <!-- Pulsanti pagamento -->
        <div class="p-3 space-y-2">
          <div class="grid grid-cols-2 gap-2">
            <button
              class="btn btn-success"
              :disabled="!cart.length"
              @click="showPayment('cash')"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              Contanti
            </button>
            <button
              class="btn btn-info"
              :disabled="!cart.length"
              @click="showPayment('card')"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
              </svg>
              Carta (NFC)
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal pagamento contanti -->
    <dialog ref="cashModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box">
        <h3 class="font-bold text-lg mb-4">Pagamento contanti</h3>
        <div class="text-center mb-4">
          <div class="text-4xl font-black text-success">€{{ formatMoney(total) }}</div>
          <div class="text-sm text-base-content/50 mt-1">Totale da incassare</div>
        </div>
        <div class="form-control">
          <label class="label"><span class="label-text">Importo consegnato dal cliente (€)</span></label>
          <input v-model.number="cashTendered" type="number" step="0.01" :min="total" class="input input-bordered text-xl text-center" />
        </div>
        <div v-if="cashTendered >= total" class="alert alert-info mt-4">
          <span class="font-bold text-lg">Resto: €{{ formatMoney(cashTendered - total) }}</span>
        </div>
        <div class="modal-action">
          <button class="btn btn-ghost" @click="cashModal.close()">Annulla</button>
          <button
            class="btn btn-success"
            :disabled="!cashTendered || cashTendered < total || paying"
            @click="completeSale('cash')"
          >
            <span v-if="paying" class="loading loading-spinner loading-sm"></span>
            Conferma incasso
          </button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal pagamento carta / NFC -->
    <dialog ref="cardModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box">
        <h3 class="font-bold text-lg mb-4">Pagamento con carta (NFC)</h3>
        <div class="text-center my-6">
          <div class="text-4xl font-black text-info mb-4">€{{ formatMoney(total) }}</div>
          <div v-if="!nfcReading" class="flex flex-col items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-info opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
            </svg>
            <p class="text-base-content/60 text-sm">Avvicina la carta o il dispositivo al lettore NFC</p>
            <button class="btn btn-info" @click="startNfc">Avvia lettura NFC</button>
          </div>
          <div v-else class="flex flex-col items-center gap-3">
            <span class="loading loading-dots loading-lg text-info"></span>
            <p class="text-base-content/60 text-sm">In attesa del pagamento...</p>
          </div>
        </div>
        <div class="modal-action">
          <button class="btn btn-ghost" @click="cardModal.close(); nfcReading = false">Annulla</button>
          <button class="btn btn-info" :disabled="paying" @click="completeSale('card')">
            <span v-if="paying" class="loading loading-spinner loading-sm"></span>
            Conferma manuale
          </button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal scontrino completato -->
    <dialog ref="receiptModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box text-center">
        <div class="text-6xl mb-4">✅</div>
        <h3 class="font-bold text-xl mb-2">Vendita completata!</h3>
        <div class="text-base-content/60 mb-4">
          Scontrino n° {{ completedSale?.sale_number }}
        </div>
        <div v-if="lastChange > 0" class="alert alert-success mb-4">
          <span class="font-bold text-2xl">Resto: €{{ formatMoney(lastChange) }}</span>
        </div>
        <div class="flex gap-2 justify-center flex-wrap">
          <button class="btn btn-ghost" @click="sendFiscal(completedSale?.id)">Invia SDI</button>
          <button class="btn btn-primary" @click="newSale">Nuova vendita</button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>newSale()</button></form>
    </dialog>

  </AppLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import axios from 'axios'

const props = defineProps({
  stores: Array,
  currentStore: Object,
  products: Array,
  categories: Array,
  registers: Array,
  activeSession: Object,
})

// ── Stato ─────────────────────────────────────────────────────────────────
const search          = ref('')
const selectedCategory = ref(null)
const cart            = ref([])
const globalDiscount  = ref(0)
const currentSale     = ref(null)
const cashTendered    = ref(0)
const paying          = ref(false)
const nfcReading      = ref(false)
const completedSale   = ref(null)
const lastChange      = ref(0)

const openForm = ref({ register_id: '', opening_balance: 0 })

// Refs per modal
const cashModal    = ref(null)
const cardModal    = ref(null)
const receiptModal = ref(null)

// ── Prodotti filtrati ─────────────────────────────────────────────────────
const filteredProducts = computed(() => {
  let list = props.products ?? []
  if (selectedCategory.value !== null) {
    list = list.filter(p => p.category?.id === selectedCategory.value)
  }
  if (search.value) {
    const q = search.value.toLowerCase()
    list = list.filter(p =>
      p.name.toLowerCase().includes(q) ||
      (p.sku ?? '').toLowerCase().includes(q) ||
      (p.barcode ?? '').toLowerCase().includes(q)
    )
  }
  return list
})

// ── Calcoli ───────────────────────────────────────────────────────────────
const subtotal     = computed(() => cart.value.reduce((s, i) => s + i.line_subtotal, 0))
const discountAmount = computed(() => Math.round(subtotal.value * globalDiscount.value / 100 * 100) / 100)
const totalVat     = computed(() => cart.value.reduce((s, i) => s + i.line_vat, 0))
const total        = computed(() => {
  const base = subtotal.value - discountAmount.value
  const vat  = cart.value.reduce((s, i) => {
    const itemBase = i.line_taxable * (1 - globalDiscount.value / 100)
    return s + Math.round(itemBase * i.vat_rate / 100 * 100) / 100
  }, 0)
  return Math.round((base + vat) * 100) / 100
})

function calcLines(unitPrice, qty, vatRate, discountPercent = 0) {
  const lineSubtotal = Math.round(unitPrice * qty * 100) / 100
  const lineDiscount = Math.round(lineSubtotal * discountPercent / 100 * 100) / 100
  const lineTaxable  = Math.round((lineSubtotal - lineDiscount) * 100) / 100
  const lineVat      = Math.round(lineTaxable * vatRate / 100 * 100) / 100
  return { lineSubtotal, lineDiscount, lineTaxable, lineVat, line_total: lineTaxable + lineVat }
}

// ── Apertura turno ────────────────────────────────────────────────────────
async function openSession() {
  try {
    await axios.post(`/api/v1/stores/${props.currentStore.id}/cash-sessions`, {
      register_id:     openForm.value.register_id,
      opening_balance: openForm.value.opening_balance,
    })
    router.reload()
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore apertura turno')
  }
}

// ── Carrello ─────────────────────────────────────────────────────────────
function addToCart(product) {
  const existing = cart.value.find(i => i.product_id === product.id)
  if (existing) {
    existing.quantity++
    const lines = calcLines(existing.unit_price, existing.quantity, existing.vat_rate, existing.discount_percent)
    Object.assign(existing, lines)
  } else {
    const lines = calcLines(product.sale_price, 1, product.vat_rate, 0)
    cart.value.push({
      product_id:       product.id,
      product_name:     product.name,
      product_sku:      product.sku,
      quantity:         1,
      unit_price:       parseFloat(product.sale_price),
      vat_rate:         parseFloat(product.vat_rate),
      discount_percent: 0,
      line_subtotal:    lines.lineSubtotal,
      line_discount:    lines.lineDiscount,
      line_taxable:     lines.lineTaxable,
      line_vat:         lines.lineVat,
      line_total:       lines.line_total,
    })
  }
}

function increaseQty(idx) {
  const item = cart.value[idx]
  item.quantity++
  const lines = calcLines(item.unit_price, item.quantity, item.vat_rate, item.discount_percent)
  Object.assign(item, lines)
}

function decreaseQty(idx) {
  const item = cart.value[idx]
  if (item.quantity <= 1) { removeItem(idx); return }
  item.quantity--
  const lines = calcLines(item.unit_price, item.quantity, item.vat_rate, item.discount_percent)
  Object.assign(item, lines)
}

function removeItem(idx) {
  cart.value.splice(idx, 1)
}

function filterProducts() {
  // Il filtro è reattivo via computed
}

// ── Pagamento ─────────────────────────────────────────────────────────────
function showPayment(method) {
  if (method === 'cash') {
    cashTendered.value = total.value
    cashModal.value.showModal()
  } else {
    cardModal.value.showModal()
  }
}

async function startNfc() {
  nfcReading.value = true
  // Web NFC API (solo Chrome Android)
  if ('NDEFReader' in window) {
    try {
      const ndef = new window.NDEFReader()
      await ndef.scan()
      // In un caso reale si leggerebbe il tag, qui simuliamo solo
      setTimeout(() => {
        nfcReading.value = false
      }, 3000)
    } catch {
      nfcReading.value = false
    }
  } else {
    // Fallback: simula conferma dopo 2s
    setTimeout(() => { nfcReading.value = false }, 2000)
  }
}

async function completeSale(method) {
  if (paying.value) return
  paying.value = true

  try {
    // 1. Crea la vendita
    const storeId = props.currentStore.id
    const saleRes = await axios.post(`/api/v1/stores/${storeId}/sales`, {
      session_id: props.activeSession.id,
    })
    const sale = saleRes.data

    // 2. Aggiungi articoli
    for (const item of cart.value) {
      await axios.post(`/api/v1/sales/${sale.id}/items`, {
        product_id:       item.product_id,
        product_name:     item.product_name,
        quantity:         item.quantity,
        unit_price:       item.unit_price,
        vat_rate:         item.vat_rate,
        discount_percent: item.discount_percent,
      })
    }

    // 3. Applica sconto globale se presente
    if (globalDiscount.value > 0) {
      await axios.put(`/api/v1/sales/${sale.id}/discount`, { discount_percent: globalDiscount.value })
    }

    // 4. Paga
    const payData = {
      method,
      ...(method === 'cash' ? { amount_tendered: cashTendered.value } : {}),
    }
    const paidSale = await axios.post(`/api/v1/sales/${sale.id}/pay`, payData)

    completedSale.value = paidSale.data
    lastChange.value = method === 'cash' ? Math.max(0, cashTendered.value - total.value) : 0

    cashModal.value?.close()
    cardModal.value?.close()
    receiptModal.value?.showModal()
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore durante il pagamento')
  } finally {
    paying.value = false
  }
}

async function cancelSale() {
  if (currentSale.value) {
    await axios.post(`/api/v1/sales/${currentSale.value.id}/cancel`)
    currentSale.value = null
  }
  cart.value      = []
  globalDiscount.value = 0
}

function newSale() {
  cart.value         = []
  globalDiscount.value = 0
  currentSale.value  = null
  completedSale.value = null
  lastChange.value   = 0
  receiptModal.value?.close()
}

async function sendFiscal(saleId) {
  try {
    await axios.post(`/api/v1/sales/${saleId}/fiscal/send`)
    alert('Scontrino inviato all\'SDI.')
  } catch (e) {
    alert(e.response?.data?.message ?? 'Errore invio SDI')
  }
}

function formatMoney(val) {
  return Number(val ?? 0).toFixed(2)
}
</script>
