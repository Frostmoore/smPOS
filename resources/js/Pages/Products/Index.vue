<template>
  <AppLayout title="Prodotti">
    <div class="space-y-4">
      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Prodotti</h1>
        <div class="flex gap-2">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore?.id">{{ s.name }}</option>
          </select>
          <Link :href="route('products.create', { store_id: currentStore?.id })" class="btn btn-primary btn-sm">
            + Aggiungi prodotto
          </Link>
        </div>
      </div>

      <!-- Filtri -->
      <div class="flex flex-wrap gap-2">
        <input
          :value="filters.search"
          @input="search($event.target.value)"
          type="text"
          placeholder="Cerca..."
          class="input input-bordered input-sm w-full sm:w-64"
        />
        <select class="select select-bordered select-sm" @change="filterByCategory" :value="filters.category_id">
          <option value="">Tutte le categorie</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>

      <!-- Tabella -->
      <div class="overflow-x-auto bg-base-100 rounded-box shadow">
        <table class="table table-zebra">
          <thead>
            <tr>
              <th>Prodotto</th>
              <th>SKU</th>
              <th>Categoria</th>
              <th>P.Acquisto</th>
              <th>P.Vendita</th>
              <th>IVA</th>
              <th>Stock</th>
              <th>Stato</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products.data" :key="product.id">
              <td>
                <div class="flex items-center gap-3">
                  <div class="avatar">
                    <div class="mask mask-squircle w-10 h-10 bg-base-200">
                      <img v-if="product.image" :src="`/storage/${product.image}`" />
                      <div v-else class="flex items-center justify-center h-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                      </div>
                    </div>
                  </div>
                  <div>
                    <div class="font-medium">{{ product.name }}</div>
                    <div v-if="product.barcode" class="text-xs opacity-50">{{ product.barcode }}</div>
                  </div>
                </div>
              </td>
              <td class="text-sm font-mono">{{ product.sku ?? '—' }}</td>
              <td>
                <span v-if="product.category" class="badge badge-sm" :style="`background-color: ${product.category.color}20; color: ${product.category.color}`">
                  {{ product.category.name }}
                </span>
                <span v-else class="text-base-content/30 text-xs">—</span>
              </td>
              <td class="font-mono text-sm">€{{ Number(product.purchase_price).toFixed(2) }}</td>
              <td class="font-mono font-bold text-sm">€{{ Number(product.sale_price).toFixed(2) }}</td>
              <td><span class="badge badge-ghost badge-sm">{{ product.vat_rate }}%</span></td>
              <td class="text-sm">
                <span v-if="product.track_stock" :class="product.stock_quantity <= 0 ? 'text-error' : 'text-success'">
                  {{ product.stock_quantity }}
                </span>
                <span v-else class="text-base-content/30">—</span>
              </td>
              <td>
                <span class="badge" :class="product.active ? 'badge-success' : 'badge-ghost'">
                  {{ product.active ? 'Attivo' : 'Disattivo' }}
                </span>
              </td>
              <td>
                <div class="flex gap-1">
                  <Link :href="route('products.edit', product.id)" class="btn btn-ghost btn-xs">Modifica</Link>
                  <button class="btn btn-ghost btn-xs text-error" @click="deleteProduct(product)">Elimina</button>
                </div>
              </td>
            </tr>
            <tr v-if="!products.data?.length">
              <td colspan="9" class="text-center text-base-content/40 py-8">Nessun prodotto trovato</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Paginazione -->
      <div v-if="products.last_page > 1" class="flex justify-center gap-1">
        <button
          v-for="page in products.last_page"
          :key="page"
          class="btn btn-sm"
          :class="page === products.current_page ? 'btn-primary' : 'btn-ghost'"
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
  currentStore: Object,
  products: Object,
  categories: Array,
  filters: Object,
})

function search(value) {
  router.get(route('products.index'), { ...props.filters, search: value, store_id: props.currentStore?.id }, { preserveState: true, replace: true })
}

function filterByCategory(e) {
  router.get(route('products.index'), { ...props.filters, category_id: e.target.value, store_id: props.currentStore?.id }, { preserveState: true })
}

function changeStore(e) {
  router.get(route('products.index'), { store_id: e.target.value })
}

function goToPage(page) {
  router.get(route('products.index'), { ...props.filters, store_id: props.currentStore?.id, page })
}

function deleteProduct(product) {
  if (!confirm(`Eliminare "${product.name}"?`)) return
  router.delete(route('products.destroy', product.id))
}
</script>
