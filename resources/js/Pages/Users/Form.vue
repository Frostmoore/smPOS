<template>
  <AppLayout :title="user ? 'Modifica utente' : 'Nuovo utente'">
    <div class="max-w-xl mx-auto space-y-6">

      <!-- Header -->
      <div class="flex items-center gap-4">
        <Link :href="route('users.index')" class="btn btn-ghost btn-sm btn-circle shrink-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </Link>
        <div class="flex items-center gap-4 flex-1">
          <!-- Avatar -->
          <div class="w-14 h-14 rounded-2xl sidebar-gradient flex items-center justify-center text-white text-2xl font-black shadow-lg shrink-0 select-none">
            {{ (form.name || '?').charAt(0).toUpperCase() }}
          </div>
          <div>
            <h1 class="text-2xl font-black text-base-content leading-tight">
              {{ user ? form.name || 'Modifica utente' : 'Nuovo utente' }}
            </h1>
            <p class="text-base-content/50 text-sm mt-0.5">
              {{ user ? user.email : 'Compila il form per aggiungere un utente' }}
            </p>
          </div>
        </div>
      </div>

      <form @submit.prevent="submit" class="space-y-4">

        <!-- Ruolo — in cima perché è la scelta più importante -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5">
          <p class="text-xs font-bold text-base-content/40 uppercase tracking-wider mb-4">Ruolo</p>
          <div class="grid grid-cols-3 gap-3">
            <label
              v-for="r in roles"
              :key="r.value"
              class="relative cursor-pointer"
            >
              <input type="radio" v-model="form.role" :value="r.value" class="sr-only" />
              <div
                class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 transition-all"
                :class="form.role === r.value
                  ? `${r.activeBorder} ${r.activeBg}`
                  : 'border-base-200 hover:border-base-300 bg-base-100'"
              >
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" :class="form.role === r.value ? r.iconBg : 'bg-base-200'">
                  <component :is="r.icon" class="h-5 w-5" :class="form.role === r.value ? r.iconColor : 'text-base-content/30'" />
                </div>
                <div class="text-center">
                  <div class="text-sm font-bold" :class="form.role === r.value ? r.textColor : 'text-base-content/60'">{{ r.label }}</div>
                  <div class="text-xs text-base-content/40 leading-tight mt-0.5">{{ r.desc }}</div>
                </div>
                <div v-if="form.role === r.value" class="absolute top-2 right-2 w-4 h-4 rounded-full flex items-center justify-center" :class="r.iconBg">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5" :class="r.iconColor" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
              </div>
            </label>
          </div>
          <p v-if="form.errors.role" class="text-xs text-error mt-2">{{ form.errors.role }}</p>
        </div>

        <!-- Dati anagrafici -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 space-y-4">
          <p class="text-xs font-bold text-base-content/40 uppercase tracking-wider">Dati personali</p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="form-control sm:col-span-2">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Nome completo *</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </div>
                <input
                  v-model="form.name"
                  type="text"
                  class="input input-bordered w-full pl-9"
                  :class="{ 'input-error': form.errors.name }"
                  placeholder="Mario Rossi"
                  required
                />
              </div>
              <p v-if="form.errors.name" class="text-xs text-error mt-1">{{ form.errors.name }}</p>
            </div>

            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Email *</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                  </svg>
                </div>
                <input
                  v-model="form.email"
                  type="email"
                  class="input input-bordered w-full pl-9"
                  :class="{ 'input-error': form.errors.email }"
                  placeholder="mario@esempio.it"
                  required
                />
              </div>
              <p v-if="form.errors.email" class="text-xs text-error mt-1">{{ form.errors.email }}</p>
            </div>

            <div class="form-control">
              <label class="label pb-1"><span class="label-text font-semibold text-sm text-base-content/70">Telefono</span></label>
              <div class="relative">
                <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                  </svg>
                </div>
                <input
                  v-model="form.phone"
                  type="tel"
                  class="input input-bordered w-full pl-9"
                  placeholder="+39 333 000 0000"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Sicurezza -->
        <div class="bg-base-100 rounded-2xl border border-base-200 shadow-sm p-5 space-y-4">
          <p class="text-xs font-bold text-base-content/40 uppercase tracking-wider">Sicurezza</p>

          <div class="form-control">
            <label class="label pb-1">
              <span class="label-text font-semibold text-sm text-base-content/70">
                Password{{ user ? ' — lascia vuoto per non cambiare' : ' *' }}
              </span>
            </label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </div>
              <input
                v-model="form.password"
                :type="showPwd ? 'text' : 'password'"
                class="input input-bordered w-full pl-9 pr-10"
                :class="{ 'input-error': form.errors.password }"
                :required="!user"
                placeholder="••••••••"
              />
              <button type="button" class="absolute inset-y-0 right-3 flex items-center text-base-content/30 hover:text-base-content/60" @click="showPwd = !showPwd">
                <svg v-if="!showPwd" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
              </button>
            </div>
            <p v-if="form.errors.password" class="text-xs text-error mt-1">{{ form.errors.password }}</p>
          </div>

          <!-- Stato attivo -->
          <div class="flex items-center justify-between p-3 bg-base-200/60 rounded-xl">
            <div>
              <div class="text-sm font-semibold text-base-content">Utente attivo</div>
              <div class="text-xs text-base-content/50">Se disattivato, l'utente non potrà fare il login</div>
            </div>
            <input v-model="form.active" type="checkbox" class="toggle toggle-primary" />
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3">
          <Link :href="route('users.index')" class="btn btn-ghost font-medium">Annulla</Link>
          <button
            type="submit"
            class="btn btn-primary font-bold shadow-lg shadow-primary/25 flex-1 sm:flex-none sm:px-8"
            :disabled="form.processing || !form.role"
          >
            <span v-if="form.processing" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ user ? 'Salva modifiche' : 'Crea utente' }}
          </button>
        </div>

      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, h } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({ user: Object })
const showPwd = ref(false)

const form = useForm({
  name:     props.user?.name ?? '',
  email:    props.user?.email ?? '',
  password: '',
  phone:    props.user?.phone ?? '',
  role:     props.user?.roles?.[0]?.name ?? '',
  active:   props.user?.active ?? true,
})

function icon(d) {
  return { render: () => h('svg', { xmlns: 'http://www.w3.org/2000/svg', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d })]) }
}

const roles = [
  {
    value: 'admin',
    label: 'Admin',
    desc: 'Accesso totale',
    activeBorder: 'border-rose-400',
    activeBg: 'bg-rose-50 dark:bg-rose-950/30',
    iconBg: 'bg-rose-100 dark:bg-rose-900/50',
    iconColor: 'text-rose-500',
    textColor: 'text-rose-600 dark:text-rose-400',
    icon: icon('M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'),
  },
  {
    value: 'shop_owner',
    label: 'Shop Owner',
    desc: 'Gestisce il negozio',
    activeBorder: 'border-amber-400',
    activeBg: 'bg-amber-50 dark:bg-amber-950/30',
    iconBg: 'bg-amber-100 dark:bg-amber-900/50',
    iconColor: 'text-amber-500',
    textColor: 'text-amber-600 dark:text-amber-400',
    icon: icon('M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'),
  },
  {
    value: 'operator',
    label: 'Operatore',
    desc: 'Solo cassa POS',
    activeBorder: 'border-sky-400',
    activeBg: 'bg-sky-50 dark:bg-sky-950/30',
    iconBg: 'bg-sky-100 dark:bg-sky-900/50',
    iconColor: 'text-sky-500',
    textColor: 'text-sky-600 dark:text-sky-400',
    icon: icon('M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'),
  },
]

function submit() {
  if (props.user) {
    form.put(route('users.update', props.user.id))
  } else {
    form.post(route('users.store'))
  }
}
</script>
