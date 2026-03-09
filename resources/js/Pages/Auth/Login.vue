<template>
  <div class="min-h-screen flex" :data-theme="theme">

    <!-- Lato sinistro — branding (nascosto su mobile) -->
    <div class="hidden lg:flex lg:w-1/2 sidebar-gradient flex-col justify-between p-12 relative overflow-hidden">
      <!-- Cerchi decorativi -->
      <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/5"></div>
      <div class="absolute -bottom-32 -left-16 w-80 h-80 rounded-full bg-white/5"></div>
      <div class="absolute top-1/2 right-8 w-48 h-48 rounded-full bg-white/5"></div>

      <!-- Logo -->
      <div class="relative z-10 flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center shadow-xl">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
          </svg>
        </div>
        <span class="text-white font-black text-2xl tracking-tight">smPOS</span>
      </div>

      <!-- Claim centrale -->
      <div class="relative z-10 space-y-6">
        <h1 class="text-4xl font-black text-white leading-tight">
          Il tuo sistema<br>di cassa<br>
          <span class="text-white/60">professionale.</span>
        </h1>
        <p class="text-white/55 text-base leading-relaxed max-w-xs">
          Gestisci vendite, cassa, prodotti e scontrini fiscali da un'unica piattaforma moderna e mobile-first.
        </p>

        <!-- Feature pills -->
        <div class="flex flex-wrap gap-2 pt-2">
          <span v-for="feat in features" :key="feat" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/15 text-white/80 text-xs font-medium">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            {{ feat }}
          </span>
        </div>
      </div>

      <!-- Footer -->
      <div class="relative z-10 text-white/30 text-xs">
        &copy; {{ new Date().getFullYear() }} smPOS · v1.0
      </div>
    </div>

    <!-- Lato destro — form -->
    <div class="flex-1 flex flex-col justify-center items-center p-6 bg-base-100 min-h-screen lg:min-h-0">

      <!-- Theme toggle mobile -->
      <div class="absolute top-4 right-4 lg:hidden">
        <button @click="toggleTheme" class="btn btn-ghost btn-sm btn-circle">
          <svg v-if="isDark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
          </svg>
        </button>
      </div>

      <div class="w-full max-w-sm">
        <!-- Logo mobile -->
        <div class="lg:hidden flex items-center gap-3 mb-8 justify-center">
          <div class="w-10 h-10 rounded-xl sidebar-gradient flex items-center justify-center shadow-lg">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
          </div>
          <span class="font-black text-2xl text-base-content">smPOS</span>
        </div>

        <div class="mb-8">
          <h2 class="text-2xl font-black text-base-content">Bentornato 👋</h2>
          <p class="text-base-content/50 text-sm mt-1">Accedi al tuo account per continuare</p>
        </div>

        <form @submit.prevent="submit" class="space-y-4">
          <!-- Email -->
          <div class="form-control">
            <label class="label pb-1"><span class="label-text text-sm font-semibold text-base-content/70">Email</span></label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                </svg>
              </div>
              <input
                v-model="form.email"
                type="email"
                autocomplete="email"
                placeholder="nome@esempio.it"
                class="input input-bordered w-full pl-9 focus:input-primary"
                :class="{ 'input-error': form.errors.email }"
              />
            </div>
            <label v-if="form.errors.email" class="label pt-1">
              <span class="label-text-alt text-error flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ form.errors.email }}
              </span>
            </label>
          </div>

          <!-- Password -->
          <div class="form-control">
            <label class="label pb-1"><span class="label-text text-sm font-semibold text-base-content/70">Password</span></label>
            <div class="relative">
              <div class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-base-content/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
              </div>
              <input
                v-model="form.password"
                :type="showPwd ? 'text' : 'password'"
                autocomplete="current-password"
                placeholder="••••••••"
                class="input input-bordered w-full pl-9 pr-10 focus:input-primary"
                :class="{ 'input-error': form.errors.password }"
              />
              <button type="button" class="absolute inset-y-0 right-3 flex items-center text-base-content/30 hover:text-base-content/60" @click="showPwd = !showPwd">
                <svg v-if="!showPwd" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
              </button>
            </div>
          </div>

          <!-- Remember -->
          <label class="flex items-center gap-2.5 cursor-pointer">
            <input v-model="form.remember" type="checkbox" class="checkbox checkbox-primary checkbox-sm" />
            <span class="text-sm text-base-content/60">Ricordami per 30 giorni</span>
          </label>

          <!-- Submit -->
          <button
            type="submit"
            class="btn btn-primary w-full mt-2 text-base font-bold shadow-lg shadow-primary/25"
            :disabled="form.processing"
          >
            <span v-if="form.processing" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            {{ form.processing ? 'Accesso in corso...' : 'Accedi' }}
          </button>
        </form>

        <!-- Demo hint -->
        <div class="mt-8 p-3 rounded-xl bg-base-200 border border-base-300">
          <p class="text-xs font-semibold text-base-content/40 mb-2 uppercase tracking-wider">Accesso demo</p>
          <div class="space-y-1">
            <button v-for="demo in demoUsers" :key="demo.email" @click="fillDemo(demo)" class="w-full flex items-center justify-between p-2 rounded-lg hover:bg-base-300 transition-colors group">
              <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" :class="demo.color">{{ demo.initial }}</div>
                <span class="text-xs font-medium text-base-content/70">{{ demo.email }}</span>
              </div>
              <span class="badge badge-xs" :class="demo.badge">{{ demo.role }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { useTheme } from '@/composables/useTheme'

const { theme, toggle: toggleTheme } = useTheme()
const isDark  = computed(() => theme.value === 'dark')
const showPwd = ref(false)

const features = ['Gestione prodotti', 'Pagamenti NFC', 'Scontrini fiscali SDI', 'Multi-negozio', 'Report avanzati']

const demoUsers = [
  { email: 'admin@smpos.local',    role: 'admin',      initial: 'A', color: 'bg-rose-100 text-rose-600',    badge: 'badge-error'   },
  { email: 'owner@smpos.local',    role: 'shop_owner', initial: 'O', color: 'bg-amber-100 text-amber-600',  badge: 'badge-warning' },
  { email: 'operator@smpos.local', role: 'operator',   initial: 'O', color: 'bg-sky-100 text-sky-600',      badge: 'badge-info'    },
]

const form = useForm({ email: '', password: 'password', remember: false })

function fillDemo(demo) {
  form.email    = demo.email
  form.password = 'password'
}

function submit() {
  form.post(route('login.post'), { onFinish: () => form.reset('password') })
}
</script>
