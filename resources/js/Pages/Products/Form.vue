<template>
  <AppLayout :title="product ? 'Modifica prodotto' : 'Nuovo prodotto'">
    <div class="max-w-2xl mx-auto">
      <div class="flex items-center gap-3 mb-6">
        <Link :href="route('products.index', { store_id: storeId })" class="btn btn-ghost btn-sm">← Indietro</Link>
        <h1 class="text-2xl font-bold">{{ product ? 'Modifica prodotto' : 'Nuovo prodotto' }}</h1>
      </div>

      <form @submit.prevent="submit" enctype="multipart/form-data">
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body space-y-4">
            <!-- Nome + SKU -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="form-control sm:col-span-2">
                <label class="label"><span class="label-text font-medium">Nome prodotto *</span></label>
                <input v-model="form.name" type="text" class="input input-bordered" :class="{ 'input-error': form.errors.name }" required />
                <label v-if="form.errors.name" class="label"><span class="label-text-alt text-error">{{ form.errors.name }}</span></label>
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">SKU</span></label>
                <input v-model="form.sku" type="text" class="input input-bordered" placeholder="SKU-001" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Barcode</span></label>
                <input v-model="form.barcode" type="text" class="input input-bordered" placeholder="EAN-13" />
              </div>
            </div>

            <!-- Categoria -->
            <div class="form-control">
              <label class="label"><span class="label-text">Categoria</span></label>
              <select v-model="form.category_id" class="select select-bordered">
                <option value="">Nessuna categoria</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
              </select>
            </div>

            <!-- Prezzi -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
              <div class="form-control">
                <label class="label"><span class="label-text font-medium">Prezzo acquisto *</span></label>
                <div class="input-group">
                  <span class="btn no-animation">€</span>
                  <input v-model.number="form.purchase_price" type="number" step="0.0001" min="0" class="input input-bordered flex-1" required />
                </div>
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text font-medium">Prezzo vendita *</span></label>
                <div class="input-group">
                  <span class="btn no-animation">€</span>
                  <input v-model.number="form.sale_price" type="number" step="0.0001" min="0" class="input input-bordered flex-1" required />
                </div>
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text font-medium">Aliquota IVA *</span></label>
                <select v-model="form.vat_rate" class="select select-bordered" required>
                  <option value="0">0% (esente)</option>
                  <option value="4">4% (beni di prima necessità)</option>
                  <option value="5">5%</option>
                  <option value="10">10% (alimentari, farmaci)</option>
                  <option value="22">22% (ordinaria)</option>
                </select>
              </div>
            </div>

            <!-- Prezzo IVA inclusa (calcolato) -->
            <div class="alert alert-info py-2">
              <span class="text-sm">Prezzo al pubblico IVA inclusa: <strong>€{{ priceWithVat }}</strong></span>
            </div>

            <!-- Unità + Stock -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
              <div class="form-control">
                <label class="label"><span class="label-text">Unità di misura</span></label>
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
              <div class="form-control">
                <label class="label cursor-pointer justify-start gap-2">
                  <input v-model="form.track_stock" type="checkbox" class="checkbox checkbox-sm" />
                  <span class="label-text">Gestisci scorte</span>
                </label>
              </div>
              <div v-if="form.track_stock" class="form-control">
                <label class="label"><span class="label-text">Quantità in stock</span></label>
                <input v-model.number="form.stock_quantity" type="number" class="input input-bordered" />
              </div>
            </div>

            <!-- Descrizione -->
            <div class="form-control">
              <label class="label"><span class="label-text">Descrizione</span></label>
              <textarea v-model="form.description" class="textarea textarea-bordered" rows="3"></textarea>
            </div>

            <!-- Immagine -->
            <div class="form-control">
              <label class="label"><span class="label-text">Immagine prodotto</span></label>
              <div v-if="product?.image" class="mb-2">
                <img :src="`/storage/${product.image}`" class="h-24 w-24 object-cover rounded-lg" />
              </div>
              <input @change="handleImage" type="file" accept="image/*" class="file-input file-input-bordered" />
            </div>

            <!-- Attivo -->
            <div v-if="product" class="form-control">
              <label class="label cursor-pointer justify-start gap-2">
                <input v-model="form.active" type="checkbox" class="toggle toggle-primary toggle-sm" />
                <span class="label-text">Prodotto attivo</span>
              </label>
            </div>
          </div>
        </div>

        <div class="flex gap-3 mt-6">
          <Link :href="route('products.index', { store_id: storeId })" class="btn btn-ghost">Annulla</Link>
          <button type="submit" class="btn btn-primary" :class="{ loading: form.processing }">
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
