<template>
  <AppLayout title="Negozi">
    <div class="space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Negozi</h1>
        <Link :href="route('stores.create')" class="btn btn-primary btn-sm">+ Nuovo negozio</Link>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="store in stores.data" :key="store.id" class="card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
          <div class="card-body">
            <div class="flex items-start justify-between">
              <div>
                <h2 class="card-title text-base">{{ store.name }}</h2>
                <p v-if="store.city" class="text-sm text-base-content/60">{{ store.city }}</p>
                <p v-if="store.owner" class="text-xs text-base-content/40 mt-1">Owner: {{ store.owner.name }}</p>
              </div>
              <span class="badge" :class="store.active ? 'badge-success' : 'badge-ghost'">{{ store.active ? 'Attivo' : 'Inattivo' }}</span>
            </div>
            <div class="text-xs text-base-content/40 space-y-0.5 mt-2">
              <div v-if="store.vat_number">P.IVA: {{ store.vat_number }}</div>
              <div v-if="store.phone">Tel: {{ store.phone }}</div>
              <div v-if="store.email">Email: {{ store.email }}</div>
            </div>
            <div class="card-actions justify-end mt-2">
              <Link :href="route('stores.edit', store.id)" class="btn btn-ghost btn-xs">Modifica</Link>
            </div>
          </div>
        </div>
        <div v-if="!stores.data?.length" class="col-span-full text-center py-16 text-base-content/40">
          Nessun negozio trovato
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({ stores: Object })
</script>
