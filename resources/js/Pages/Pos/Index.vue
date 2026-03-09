<template>
  <AppLayout title="Cassa POS">

    <!-- Apertura turno -->
    <div v-if="!activeSession" class="max-w-md mx-auto mt-6">
      <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-2xl sidebar-gradient flex items-center justify-center mx-auto mb-4 shadow-xl">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
          </svg>
        </div>
        <h2 class="text-2xl font-black text-base-content">Apri turno cassa</h2>
        <p class="text-base-content/50 text-sm mt-1">Seleziona la cassa e imposta il fondo iniziale</p>
      </div>

      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-6 space-y-4">
        <div class="form-control">
          <label class="label pb-1"><span class="label-text font-semibold text-base-content/70 text-sm">Cassa</span></label>
          <select v-model="openForm.register_id" class="select select-bordered">
            <option value="">Seleziona cassa...</option>
            <option v-for="r in registers" :key="r.id" :value="r.id">{{ r.name }} — {{ r.location }}</option>
          </select>
        </div>

        <div class="form-control">
          <label class="label pb-1"><span class="label-text font-semibold text-base-content/70 text-sm">Fondo cassa iniziale</span></label>
          <div class="relative">
            <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold">€</span>
            <input v-model.number="openForm.opening_balance" type="number" step="0.01" min="0" class="input input-bordered w-full pl-8" placeholder="0.00" />
          </div>
        </div>

        <button
          class="btn btn-primary w-full mt-2 font-bold shadow-lg shadow-primary/25"
          @click="openSession"
          :disabled="!openForm.register_id"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
          </svg>
          Apri turno
        </button>
      </div>
    </div>

    <!-- Interfaccia POS principale -->
    <div v-else class="flex flex-col lg:flex-row gap-4 h-[calc(100vh-5rem)]">

      <!-- LEFT: Catalogo prodotti -->
      <div class="flex-1 flex flex-col min-h-0 bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">

        <!-- Barra ricerca + categorie -->
        <div class="p-3 border-b border-base-200 space-y-2 shrink-0">
          <div class="relative">
            <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <input
              v-model="search"
              type="text"
              placeholder="Cerca prodotto o barcode..."
              class="input input-bordered w-full pl-9"
              @input="filterProducts"
            />
          </div>
          <div class="flex gap-1 overflow-x-auto pb-1 scrollbar-hide">
            <button
              class="btn btn-sm flex-shrink-0 font-medium"
              :class="selectedCategory === null ? 'btn-primary' : 'btn-ghost text-base-content/60 hover:text-base-content'"
              @click="selectedCategory = null"
            >Tutti</button>
            <button
              v-for="cat in categories"
              :key="cat.id"
              class="btn btn-sm flex-shrink-0 font-medium border-0"
              :style="selectedCategory === cat.id
                ? `background-color: ${cat.color}; color: white`
                : `color: ${cat.color}; background-color: ${cat.color}18`"
              @click="selectedCategory = cat.id"
            >{{ cat.name }}</button>
          </div>
        </div>

        <!-- Griglia prodotti -->
        <div class="flex-1 overflow-y-auto p-3">
          <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-2">
            <button
              v-for="product in filteredProducts"
              :key="product.id"
              class="product-card text-left p-3 rounded-xl bg-base-200 hover:bg-primary hover:text-primary-content group"
              @click="addToCart(product)"
            >
              <div class="aspect-square bg-base-300 group-hover:bg-primary-focus/30 rounded-xl mb-2 flex items-center justify-center overflow-hidden transition-colors">
                <img v-if="product.image" :src="`/storage/${product.image}`" class="w-full h-full object-cover rounded-xl" />
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
              </div>
              <div class="font-semibold text-xs leading-tight truncate">{{ product.name }}</div>
              <div class="flex items-center justify-between mt-1">
                <span class="font-black text-sm">€{{ formatMoney(product.sale_price) }}</span>
                <span class="text-xs opacity-50">{{ product.vat_rate }}%</span>
              </div>
            </button>
          </div>
          <div v-if="filteredProducts.length === 0" class="flex flex-col items-center justify-center py-16 text-base-content/30 gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-sm font-medium">Nessun prodotto trovato</p>
          </div>
        </div>
      </div>

      <!-- RIGHT: Carrello -->
      <div class="w-full lg:w-96 flex flex-col bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden shrink-0">

        <!-- Header carrello -->
        <div class="p-3 border-b border-base-200 flex items-center justify-between shrink-0">
          <div>
            <div class="font-black text-base-content text-sm">Conto corrente</div>
            <div class="text-xs text-base-content/40 mt-0.5">{{ activeSession.operator?.name }} · {{ activeSession.register?.name }}</div>
          </div>
          <button v-if="cart.length" class="btn btn-ghost btn-xs text-error font-medium" @click="cancelSale">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Svuota
          </button>
        </div>

        <!-- Righe carrello -->
        <div class="flex-1 overflow-y-auto divide-y divide-base-200">
          <div v-if="!cart.length" class="flex flex-col items-center justify-center h-full text-base-content/20 gap-3 p-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="text-sm font-medium text-base-content/30">Carrello vuoto</p>
          </div>

          <div v-for="(item, idx) in cart" :key="idx" class="px-3 py-2.5 flex gap-2.5 hover:bg-base-50">
            <div class="flex-1 min-w-0">
              <div class="font-semibold text-sm text-base-content leading-tight truncate">{{ item.product_name }}</div>
              <div class="text-xs text-base-content/40 mt-0.5">€{{ formatMoney(item.unit_price) }} · IVA {{ item.vat_rate }}%</div>
            </div>
            <div class="flex flex-col items-end gap-1 shrink-0">
              <div class="font-black text-sm text-base-content">€{{ formatMoney(item.line_total) }}</div>
              <div class="flex items-center gap-0.5">
                <button class="w-6 h-6 rounded-lg bg-base-200 hover:bg-base-300 flex items-center justify-center text-base-content font-bold text-sm transition-colors" @click="decreaseQty(idx)">−</button>
                <span class="w-7 text-center text-sm font-bold text-base-content">{{ item.quantity }}</span>
                <button class="w-6 h-6 rounded-lg bg-base-200 hover:bg-base-300 flex items-center justify-center text-base-content font-bold text-sm transition-colors" @click="increaseQty(idx)">+</button>
                <button class="w-6 h-6 rounded-lg bg-error/10 hover:bg-error/20 flex items-center justify-center text-error ml-1 transition-colors" @click="removeItem(idx)">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Sconto globale -->
        <div v-if="cart.length" class="px-3 py-2 border-t border-base-200 shrink-0">
          <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-base-content/30 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span class="text-xs font-semibold text-base-content/50 flex-shrink-0">Sconto %</span>
            <input v-model.number="globalDiscount" type="number" min="0" max="100" step="1" class="input input-bordered input-sm flex-1 text-center font-bold" placeholder="0" />
          </div>
        </div>

        <!-- Totali -->
        <div class="p-3 border-t border-base-200 bg-base-200/50 space-y-1.5 shrink-0">
          <div class="flex justify-between text-xs text-base-content/50 font-medium">
            <span>Subtotale</span><span>€{{ formatMoney(subtotal) }}</span>
          </div>
          <div v-if="globalDiscount > 0" class="flex justify-between text-xs text-amber-600 font-medium">
            <span>Sconto {{ globalDiscount }}%</span><span>-€{{ formatMoney(discountAmount) }}</span>
          </div>
          <div class="flex justify-between text-xs text-base-content/50 font-medium">
            <span>IVA</span><span>€{{ formatMoney(totalVat) }}</span>
          </div>
          <div class="flex justify-between text-xl font-black text-base-content pt-1 border-t border-base-300">
            <span>TOTALE</span><span>€{{ formatMoney(total) }}</span>
          </div>
        </div>

        <!-- Pulsanti pagamento -->
        <div class="p-3 grid grid-cols-2 gap-2 shrink-0">
          <button
            class="btn btn-success font-bold shadow-md shadow-success/20"
            :disabled="!cart.length"
            @click="showPayment('cash')"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Contanti
          </button>
          <button
            class="btn btn-info font-bold shadow-md shadow-info/20"
            :disabled="!cart.length"
            @click="showPayment('card')"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            NFC
          </button>
        </div>
      </div>
    </div>

    <!-- Modal pagamento contanti -->
    <dialog ref="cashModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box rounded-2xl">
        <h3 class="font-black text-lg mb-5">Pagamento contanti</h3>
        <div class="text-center mb-5 p-4 bg-success/10 rounded-xl">
          <div class="text-4xl font-black text-success">€{{ formatMoney(total) }}</div>
          <div class="text-sm text-base-content/50 mt-1">Totale da incassare</div>
        </div>
        <div class="form-control">
          <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Importo consegnato dal cliente (€)</span></label>
          <input v-model.number="cashTendered" type="number" step="0.01" :min="total" class="input input-bordered text-2xl text-center font-black" />
        </div>
        <div v-if="cashTendered >= total" class="mt-4 p-3 bg-base-200 rounded-xl text-center">
          <div class="text-xs text-base-content/50 font-medium">RESTO</div>
          <div class="text-3xl font-black text-base-content">€{{ formatMoney(cashTendered - total) }}</div>
        </div>
        <div class="modal-action gap-2">
          <button class="btn btn-ghost" @click="cashModal.close()">Annulla</button>
          <button
            class="btn btn-success font-bold"
            :disabled="!cashTendered || cashTendered < total || paying"
            @click="completeSale('cash')"
          >
            <span v-if="paying" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Conferma incasso
          </button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal pagamento carta / NFC -->
    <dialog ref="cardModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box rounded-2xl">
        <h3 class="font-black text-lg mb-5">Pagamento con carta (NFC)</h3>
        <div class="text-center my-6">
          <div class="text-4xl font-black text-info mb-6">€{{ formatMoney(total) }}</div>
          <div v-if="!nfcReading" class="flex flex-col items-center gap-4">
            <div class="w-24 h-24 rounded-full bg-info/10 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-info" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
              </svg>
            </div>
            <p class="text-sm text-base-content/50">Avvicina la carta al lettore NFC</p>
            <button class="btn btn-info font-bold" @click="startNfc">Avvia lettura NFC</button>
          </div>
          <div v-else class="flex flex-col items-center gap-4">
            <span class="loading loading-dots loading-lg text-info"></span>
            <p class="text-sm text-base-content/50">In attesa del pagamento...</p>
          </div>
        </div>
        <div class="modal-action gap-2">
          <button class="btn btn-ghost" @click="cardModal.close(); nfcReading = false">Annulla</button>
          <button class="btn btn-info font-bold" :disabled="paying" @click="completeSale('card')">
            <span v-if="paying" class="loading loading-spinner loading-sm"></span>
            Conferma manuale
          </button>
        </div>
      </div>
      <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <!-- Modal scontrino completato -->
    <dialog ref="receiptModal" class="modal modal-bottom sm:modal-middle">
      <div class="modal-box rounded-2xl text-center">
        <div class="w-20 h-20 rounded-full bg-success/15 flex items-center justify-center mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <h3 class="font-black text-xl mb-1">Vendita completata!</h3>
        <p class="text-base-content/50 text-sm mb-5">Scontrino n° {{ completedSale?.sale_number }}</p>
        <div v-if="lastChange > 0" class="p-4 bg-base-200 rounded-xl mb-5">
          <div class="text-xs text-base-content/50 font-medium mb-1">RESTO DA DARE</div>
          <div class="text-3xl font-black text-success">€{{ formatMoney(lastChange) }}</div>
        </div>
        <div class="flex gap-2 justify-center flex-wrap">
          <button class="btn btn-ghost font-medium" @click="sendFiscal(completedSale?.id)">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
            Invia SDI
          </button>
          <button class="btn btn-primary font-bold" @click="newSale">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuova vendita
          </button>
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
  products: Array,
  categories: Array,
  registers: Array,
  activeSession: Object,
})

const search           = ref('')
const selectedCategory = ref(null)
const cart             = ref([])
const globalDiscount   = ref(0)
const currentSale      = ref(null)
const cashTendered     = ref(0)
const paying           = ref(false)
const nfcReading       = ref(false)
const completedSale    = ref(null)
const lastChange       = ref(0)
const openForm         = ref({ register_id: '', opening_balance: 0 })

const cashModal    = ref(null)
const cardModal    = ref(null)
const receiptModal = ref(null)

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

const subtotal       = computed(() => cart.value.reduce((s, i) => s + i.line_subtotal, 0))
const discountAmount = computed(() => Math.round(subtotal.value * globalDiscount.value / 100 * 100) / 100)
const totalVat       = computed(() => cart.value.reduce((s, i) => s + i.line_vat, 0))
const total          = computed(() => {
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
  Object.assign(item, calcLines(item.unit_price, item.quantity, item.vat_rate, item.discount_percent))
}

function decreaseQty(idx) {
  const item = cart.value[idx]
  if (item.quantity <= 1) { removeItem(idx); return }
  item.quantity--
  Object.assign(item, calcLines(item.unit_price, item.quantity, item.vat_rate, item.discount_percent))
}

function removeItem(idx) { cart.value.splice(idx, 1) }
function filterProducts() {}

function showPayment(method) {
  if (method === 'cash') { cashTendered.value = total.value; cashModal.value.showModal() }
  else { cardModal.value.showModal() }
}

async function startNfc() {
  nfcReading.value = true
  if ('NDEFReader' in window) {
    try {
      const ndef = new window.NDEFReader()
      await ndef.scan()
      setTimeout(() => { nfcReading.value = false }, 3000)
    } catch { nfcReading.value = false }
  } else {
    setTimeout(() => { nfcReading.value = false }, 2000)
  }
}

async function completeSale(method) {
  if (paying.value) return
  paying.value = true
  try {
    const storeId = props.currentStore.id
    const saleRes = await axios.post(`/api/v1/stores/${storeId}/sales`, { session_id: props.activeSession.id })
    const sale = saleRes.data
    for (const item of cart.value) {
      await axios.post(`/api/v1/sales/${sale.id}/items`, {
        product_id: item.product_id, product_name: item.product_name,
        quantity: item.quantity, unit_price: item.unit_price,
        vat_rate: item.vat_rate, discount_percent: item.discount_percent,
      })
    }
    if (globalDiscount.value > 0) {
      await axios.put(`/api/v1/sales/${sale.id}/discount`, { discount_percent: globalDiscount.value })
    }
    const paidSale = await axios.post(`/api/v1/sales/${sale.id}/pay`, {
      method, ...(method === 'cash' ? { amount_cash: cashTendered.value } : { amount_card: total.value }),
    })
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
  cart.value = []
  globalDiscount.value = 0
}

function newSale() {
  cart.value = []; globalDiscount.value = 0
  currentSale.value = null; completedSale.value = null; lastChange.value = 0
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

function formatMoney(val) { return Number(val ?? 0).toFixed(2) }
</script>
