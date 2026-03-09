<template>
  <AppLayout title="Negozi">
    <div class="space-y-5">

      <!-- Header -->
      <div class="flex items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Negozi</h1>
          <p class="text-base-content/50 text-sm mt-0.5">Gestione punti vendita</p>
        </div>
        <Link :href="route('stores.create')" class="btn btn-primary btn-sm font-bold shadow-md shadow-primary/20">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Nuovo negozio
        </Link>
      </div>

      <!-- Grid negozi -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div v-for="store in stores.data" :key="store.id" class="bg-base-100 rounded-2xl shadow-sm border border-base-200 p-5 hover:shadow-md transition-shadow group">
          <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 rounded-xl sidebar-gradient flex items-center justify-center shrink-0 shadow-md">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
            </div>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="store.active ? 'bg-success/15 text-success' : 'bg-base-200 text-base-content/40'">
              <span class="w-1.5 h-1.5 rounded-full" :class="store.active ? 'bg-success' : 'bg-base-content/20'"></span>
              {{ store.active ? 'Attivo' : 'Inattivo' }}
            </span>
          </div>

          <h2 class="font-black text-base-content text-lg leading-tight">{{ store.name }}</h2>
          <p v-if="store.city" class="text-base-content/50 text-sm mt-0.5">{{ store.city }}</p>
          <p v-if="store.owner" class="text-xs text-base-content/40 mt-2">Owner: {{ store.owner.name }}</p>

          <div class="mt-3 space-y-0.5 text-xs text-base-content/40">
            <div v-if="store.vat_number" class="flex items-center gap-1.5">
              <span class="font-medium">P.IVA</span>
              <span class="font-mono">{{ store.vat_number }}</span>
            </div>
            <div v-if="store.phone" class="flex items-center gap-1.5">
              <span class="font-medium">Tel</span>
              <span>{{ store.phone }}</span>
            </div>
          </div>

          <div class="flex justify-end mt-4 pt-4 border-t border-base-200">
            <Link :href="route('stores.edit', store.id)" class="btn btn-ghost btn-xs font-medium">Modifica</Link>
          </div>
        </div>

        <div v-if="!stores.data?.length" class="col-span-full text-center py-16 text-base-content/30">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
          </svg>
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
