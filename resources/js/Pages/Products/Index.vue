<template>
  <AppLayout title="Prodotti">
    <div class="space-y-5">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Prodotti</h1>
          <p class="text-base-content/50 text-sm mt-0.5">{{ products.total ?? 0 }} prodotti nel catalogo</p>
        </div>
        <div class="flex items-center gap-2">
          <select v-if="stores.length > 1" class="select select-bordered select-sm" @change="changeStore">
            <option v-for="s in stores" :key="s.id" :value="s.id" :selected="s.id == currentStore?.id">{{ s.name }}</option>
          </select>
          <Link :href="route('products.create', { store_id: currentStore?.id })" class="btn btn-primary btn-sm font-bold shadow-md shadow-primary/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Aggiungi
          </Link>
        </div>
      </div>

      <!-- Filtri -->
      <div class="flex flex-wrap gap-2">
        <div class="relative flex-1 min-w-48">
          <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-base-content/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input
            :value="filters.search"
            @input="search($event.target.value)"
            type="text"
            placeholder="Cerca per nome, SKU, barcode..."
            class="input input-bordered input-sm w-full pl-9"
          />
        </div>
        <select class="select select-bordered select-sm" @change="filterByCategory" :value="filters.category_id">
          <option value="">Tutte le categorie</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>

      <!-- Tabella -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="table">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Prodotto</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">SKU</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Categoria</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">P.Acquisto</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">P.Vendita</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">IVA</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Stock</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Stato</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in products.data" :key="product.id" class="border-b border-base-200/50 hover:bg-base-200/30 transition-colors">
                <td>
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-base-200 flex items-center justify-center overflow-hidden shrink-0">
                      <img v-if="product.image" :src="`/storage/${product.image}`" class="w-full h-full object-cover" />
                      <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-base-content/20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                      </svg>
                    </div>
                    <div>
                      <div class="font-semibold text-sm text-base-content">{{ product.name }}</div>
                      <div v-if="product.barcode" class="text-xs text-base-content/40 font-mono">{{ product.barcode }}</div>
                    </div>
                  </div>
                </td>
                <td class="text-xs font-mono text-base-content/60">{{ product.sku ?? '—' }}</td>
                <td>
                  <span v-if="product.category" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium" :style="`background-color: ${product.category.color}18; color: ${product.category.color}`">
                    <span class="w-1.5 h-1.5 rounded-full" :style="`background-color: ${product.category.color}`"></span>
                    {{ product.category.name }}
                  </span>
                  <span v-else class="text-base-content/25 text-xs">—</span>
                </td>
                <td class="font-mono text-sm text-base-content/60">€{{ Number(product.purchase_price).toFixed(2) }}</td>
                <td class="font-mono font-bold text-sm text-base-content">€{{ Number(product.sale_price).toFixed(2) }}</td>
                <td>
                  <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-base-200 text-base-content/60">{{ product.vat_rate }}%</span>
                </td>
                <td class="text-sm font-medium">
                  <span v-if="product.track_stock" :class="product.stock_quantity <= 0 ? 'text-error' : 'text-success'">
                    {{ product.stock_quantity }}
                  </span>
                  <span v-else class="text-base-content/25">—</span>
                </td>
                <td>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="product.active ? 'bg-success/15 text-success' : 'bg-base-200 text-base-content/40'">
                    <span class="w-1.5 h-1.5 rounded-full" :class="product.active ? 'bg-success' : 'bg-base-content/20'"></span>
                    {{ product.active ? 'Attivo' : 'Inattivo' }}
                  </span>
                </td>
                <td>
                  <div class="flex gap-1">
                    <Link :href="route('products.edit', product.id)" class="btn btn-ghost btn-xs font-medium">Modifica</Link>
                    <button class="btn btn-ghost btn-xs text-error font-medium" @click="deleteProduct(product)">Elimina</button>
                  </div>
                </td>
              </tr>
              <tr v-if="!products.data?.length">
                <td colspan="9" class="text-center text-base-content/30 py-16">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                  </svg>
                  Nessun prodotto trovato
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Paginazione -->
      <div v-if="products.last_page > 1" class="flex justify-center gap-1">
        <button
          v-for="page in products.last_page"
          :key="page"
          class="btn btn-sm font-medium"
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
