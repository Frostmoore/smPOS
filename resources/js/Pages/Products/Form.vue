<template>
  <AppLayout :title="product ? 'Modifica prodotto' : 'Nuovo prodotto'">
    <div class="max-w-2xl mx-auto space-y-5">

      <!-- Header -->
      <div class="flex items-center gap-3">
        <Link :href="route('products.index', { store_id: storeId })" class="btn btn-ghost btn-sm btn-circle">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </Link>
        <div>
          <h1 class="text-2xl font-black text-base-content">{{ product ? 'Modifica prodotto' : 'Nuovo prodotto' }}</h1>
          <p class="text-base-content/50 text-sm mt-0.5">{{ product ? product.name : 'Inserisci i dati del nuovo prodotto' }}</p>
        </div>
      </div>

      <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-4">

        <!-- Info base -->
        <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-4">
          <h2 class="text-sm font-bold text-base-content/60 uppercase tracking-wider">Informazioni base</h2>

          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Nome prodotto *</span></label>
            <input v-model="form.name" type="text" class="input input-bordered" :class="{ 'input-error': form.errors.name }" required />
            <label v-if="form.errors.name" class="label pt-1"><span class="label-text-alt text-error">{{ form.errors.name }}</span></label>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">SKU</span></label>
              <input v-model="form.sku" type="text" class="input input-bordered" placeholder="SKU-001" />
            </div>
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Barcode</span></label>
              <input v-model="form.barcode" type="text" class="input input-bordered" placeholder="EAN-13" />
            </div>
          </div>

          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Categoria</span></label>
            <select v-model="form.category_id" class="select select-bordered">
              <option value="">Nessuna categoria</option>
              <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
            </select>
          </div>

          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Descrizione</span></label>
            <textarea v-model="form.description" class="textarea textarea-bordered" rows="3" placeholder="Descrizione del prodotto..."></textarea>
          </div>
        </div>

        <!-- Prezzi e IVA -->
        <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-4">
          <h2 class="text-sm font-bold text-base-content/60 uppercase tracking-wider">Prezzi e IVA</h2>

          <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Prezzo acquisto *</span></label>
              <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold text-sm">€</span>
                <input v-model.number="form.purchase_price" type="number" step="0.0001" min="0" class="input input-bordered w-full pl-8" required />
              </div>
            </div>
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Prezzo vendita *</span></label>
              <div class="relative">
                <span class="absolute inset-y-0 left-3.5 flex items-center text-base-content/40 font-bold text-sm">€</span>
                <input v-model.number="form.sale_price" type="number" step="0.0001" min="0" class="input input-bordered w-full pl-8" required />
              </div>
            </div>
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Aliquota IVA *</span></label>
              <select v-model="form.vat_rate" class="select select-bordered" required>
                <option value="0">0% (esente)</option>
                <option value="4">4% (prima necessità)</option>
                <option value="5">5%</option>
                <option value="10">10% (alimentari)</option>
                <option value="22">22% (ordinaria)</option>
              </select>
            </div>
          </div>

          <div class="p-3 bg-primary/5 border border-primary/20 rounded-xl flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-sm text-base-content/70">Prezzo al pubblico IVA inclusa: <strong class="text-base-content font-black">€{{ priceWithVat }}</strong></span>
          </div>
        </div>

        <!-- Inventario -->
        <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-4">
          <h2 class="text-sm font-bold text-base-content/60 uppercase tracking-wider">Inventario</h2>

          <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Unità di misura</span></label>
              <select v-model="form.unit" class="select select-bordered">
                <option value="pz">pz (pezzo)</option>
                <option value="kg">kg</option>
                <option value="g">g</option>
                <option value="l">l (litro)</option>
                <option value="bt">bt (bottiglia)</option>
                <option value="m">m (metro)</option>
                <option value="h">h (ora)</option>
              </select>
            </div>
            <div v-if="form.track_stock" class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Quantità in stock</span></label>
              <input v-model.number="form.stock_quantity" type="number" class="input input-bordered" />
            </div>
          </div>

          <label class="flex items-center gap-3 cursor-pointer">
            <input v-model="form.track_stock" type="checkbox" class="checkbox checkbox-primary checkbox-sm" />
            <span class="text-sm font-medium text-base-content/70">Gestisci scorte di magazzino</span>
          </label>
        </div>

        <!-- Immagine + Stato -->
        <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 space-y-4">
          <h2 class="text-sm font-bold text-base-content/60 uppercase tracking-wider">Immagine e stato</h2>

          <div class="form-control">
            <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Immagine prodotto</span></label>
            <div v-if="product?.image" class="mb-3">
              <img :src="`/storage/${product.image}`" class="h-24 w-24 object-cover rounded-xl border border-base-300" />
            </div>
            <input @change="handleImage" type="file" accept="image/*" class="file-input file-input-bordered" />
          </div>

          <div v-if="product" class="flex items-center gap-3">
            <input v-model="form.active" type="checkbox" class="toggle toggle-primary toggle-sm" />
            <span class="text-sm font-medium text-base-content/70">Prodotto attivo (visibile in cassa)</span>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
          <Link :href="route('products.index', { store_id: storeId })" class="btn btn-ghost font-medium">Annulla</Link>
          <button type="submit" class="btn btn-primary font-bold shadow-md shadow-primary/20 flex-1 sm:flex-none" :disabled="form.processing">
            <span v-if="form.processing" class="loading loading-spinner loading-sm"></span>
            {{ product ? 'Aggiorna prodotto' : 'Crea prodotto' }}
          </button>
        </div>

      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  stores: Array,
  storeId: [Number, String],
  categories: Array,
  product: Object,
})

const form = useForm({
  store_id:       props.storeId,
  name:           props.product?.name ?? '',
  sku:            props.product?.sku ?? '',
  barcode:        props.product?.barcode ?? '',
  description:    props.product?.description ?? '',
  category_id:    props.product?.category_id ?? '',
  purchase_price: props.product?.purchase_price ?? 0,
  sale_price:     props.product?.sale_price ?? 0,
  vat_rate:       props.product?.vat_rate ?? 22,
  unit:           props.product?.unit ?? 'pz',
  track_stock:    props.product?.track_stock ?? false,
  stock_quantity: props.product?.stock_quantity ?? 0,
  active:         props.product?.active ?? true,
  image:          null,
})

const priceWithVat = computed(() => {
  const net = parseFloat(form.sale_price) || 0
  const vat = parseFloat(form.vat_rate) || 0
  return (net * (1 + vat / 100)).toFixed(2)
})

function handleImage(e) {
  form.image = e.target.files[0]
}

function submit() {
  if (props.product) {
    form.post(route('products.update', props.product.id), { _method: 'PUT' })
  } else {
    form.post(route('products.store'))
  }
}
</script>
