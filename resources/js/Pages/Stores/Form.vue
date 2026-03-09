<template>
  <AppLayout :title="store ? 'Modifica negozio' : 'Nuovo negozio'">
    <div class="max-w-2xl mx-auto space-y-6">

      <!-- Header -->
      <div class="flex items-center gap-4">
        <Link :href="route('stores.index')" class="btn btn-ghost btn-sm btn-circle shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </Link>
        <div class="flex items-center gap-4 flex-1">
          <div class="w-14 h-14 rounded-2xl sidebar-gradient flex items-center justify-center shrink-0 shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
          </div>
          <div>
            <h1 class="text-2xl font-black text-base-content leading-tight">
              {{ store ? (form.name || 'Modifica negozio') : 'Nuovo negozio' }}
            </h1>
            <p class="text-base-content/50 text-sm mt-0.5">
              {{ store ? (form.city ? `${form.city} · ` : '') + (form.vat_number || 'nessuna P.IVA') : 'Inserisci i dati del punto vendita' }}
            </p>
          </div>
        </div>
      </div>

      <form @submit.prevent="submit" class="space-y-4">

        <!-- Identità -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
          <div class="px-5 py-3 border-b border-base-200 bg-base-200/40 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-indigo-500/15 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider">Identità</span>
          </div>
          <div class="p-5 space-y-4">
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Nome negozio *</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                  </svg>
                </div>
                <input
                  v-model="form.name"
                  type="text"
                  class="input input-bordered w-full pl-9"
                  :class="{ 'input-error': form.errors.name }"
                  placeholder="Es. Bar Centrale"
                  required
                />
              </div>
              <p v-if="form.errors.name" class="text-xs text-error mt-1">{{ form.errors.name }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="form-control">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Partita IVA</span></label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                  </div>
                  <input v-model="form.vat_number" type="text" class="input input-bordered w-full pl-9 font-mono" placeholder="IT12345678901" />
                </div>
              </div>
              <div class="form-control">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Codice fiscale</span></label>
                <input v-model="form.fiscal_code" type="text" class="input input-bordered font-mono" placeholder="RSSMRA80A01H501U" />
              </div>
            </div>
          </div>
        </div>

        <!-- Contatti -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
          <div class="px-5 py-3 border-b border-base-200 bg-base-200/40 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/15 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
            </div>
            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider">Contatti</span>
          </div>
          <div class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="form-control">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Telefono</span></label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                  </div>
                  <input v-model="form.phone" type="tel" class="input input-bordered w-full pl-9" placeholder="+39 02 0000 0000" />
                </div>
              </div>
              <div class="form-control">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Email</span></label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                  </div>
                  <input v-model="form.email" type="email" class="input input-bordered w-full pl-9" placeholder="info@negozio.it" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Indirizzo -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
          <div class="px-5 py-3 border-b border-base-200 bg-base-200/40 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-amber-500/15 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider">Indirizzo</span>
          </div>
          <div class="p-5 space-y-4">
            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Via / Piazza</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                </div>
                <input v-model="form.address" type="text" class="input input-bordered w-full pl-9" placeholder="Via Roma, 1" />
              </div>
            </div>

            <div class="grid grid-cols-6 gap-3">
              <div class="form-control col-span-3">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Città</span></label>
                <input v-model="form.city" type="text" class="input input-bordered" placeholder="Milano" />
              </div>
              <div class="form-control col-span-2">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">CAP</span></label>
                <input v-model="form.zip" type="text" class="input input-bordered font-mono" placeholder="20100" maxlength="5" />
              </div>
              <div class="form-control col-span-1">
                <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Prov.</span></label>
                <input v-model="form.province" type="text" class="input input-bordered font-mono uppercase" placeholder="MI" maxlength="2" />
              </div>
            </div>
          </div>
        </div>

        <!-- Stato (solo modifica) -->
        <div v-if="store" class="bg-base-100 rounded-2xl border border-base-200 shadow-sm overflow-hidden">
          <div class="px-5 py-3 border-b border-base-200 bg-base-200/40 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-rose-500/15 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <span class="text-xs font-bold text-base-content/50 uppercase tracking-wider">Stato</span>
          </div>
          <div class="p-5">
            <div class="flex items-center justify-between">
              <div>
                <div class="font-semibold text-sm text-base-content">Negozio attivo</div>
                <div class="text-xs text-base-content/50 mt-0.5">Se disattivato, gli operatori non potranno accedere al POS</div>
              </div>
              <input v-model="form.active" type="checkbox" class="toggle toggle-primary" />
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3 pt-1">
          <Link :href="route('stores.index')" class="btn btn-ghost font-medium">Annulla</Link>
          <button
            type="submit"
            class="btn btn-primary font-bold shadow-lg shadow-primary/25 flex-1 sm:flex-none sm:px-8"
            :disabled="form.processing"
          >
            <span v-if="form.processing" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ store ? 'Salva modifiche' : 'Crea negozio' }}
          </button>
        </div>

      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({ store: Object })

const form = useForm({
  name:        props.store?.name ?? '',
  vat_number:  props.store?.vat_number ?? '',
  fiscal_code: props.store?.fiscal_code ?? '',
  phone:       props.store?.phone ?? '',
  email:       props.store?.email ?? '',
  address:     props.store?.address ?? '',
  city:        props.store?.city ?? '',
  zip:         props.store?.zip ?? '',
  province:    props.store?.province ?? '',
  country:     props.store?.country ?? 'IT',
  active:      props.store?.active ?? true,
})

function submit() {
  if (props.store) {
    form.put(route('stores.update', props.store.id))
  } else {
    form.post(route('stores.store'))
  }
}
</script>
