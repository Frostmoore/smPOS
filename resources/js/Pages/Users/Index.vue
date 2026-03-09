<template>
  <AppLayout title="Utenti">
    <div class="space-y-5">

      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-black text-base-content">Utenti</h1>
          <p class="text-base-content/50 text-sm mt-0.5">Gestione accessi e ruoli</p>
        </div>
        <Link :href="route('users.create')" class="btn btn-primary btn-sm font-bold shadow-md shadow-primary/20">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Nuovo utente
        </Link>
      </div>

      <!-- Filtri -->
      <div class="flex gap-2 flex-wrap">
        <div class="relative flex-1 min-w-48">
          <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-base-content/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input :value="filters.search" @input="search($event.target.value)" type="text" placeholder="Cerca per nome o email..." class="input input-bordered input-sm w-full pl-9" />
        </div>
        <select :value="filters.role" @change="filterRole($event.target.value)" class="select select-bordered select-sm">
          <option value="">Tutti i ruoli</option>
          <option value="admin">Admin</option>
          <option value="shop_owner">Shop Owner</option>
          <option value="operator">Operator</option>
        </select>
      </div>

      <!-- Tabella -->
      <div class="bg-base-100 rounded-2xl shadow-sm border border-base-200 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="table">
            <thead>
              <tr class="border-b border-base-200">
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Utente</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Email</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Ruolo</th>
                <th class="text-xs font-semibold text-base-content/40 uppercase tracking-wider">Stato</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="user in users.data" :key="user.id" class="border-b border-base-200/50 hover:bg-base-200/30 transition-colors">
                <td>
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full sidebar-gradient flex items-center justify-center text-white font-bold text-sm shrink-0 shadow-sm">
                      {{ user.name.charAt(0).toUpperCase() }}
                    </div>
                    <div>
                      <div class="font-semibold text-sm text-base-content">{{ user.name }}</div>
                      <div v-if="user.phone" class="text-xs text-base-content/40">{{ user.phone }}</div>
                    </div>
                  </div>
                </td>
                <td class="text-sm text-base-content/60">{{ user.email }}</td>
                <td>
                  <span v-for="role in user.roles" :key="role.id" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold mr-1" :class="roleClass(role.name)">
                    {{ role.name }}
                  </span>
                </td>
                <td>
                  <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold" :class="user.active ? 'bg-success/15 text-success' : 'bg-base-200 text-base-content/40'">
                    <span class="w-1.5 h-1.5 rounded-full" :class="user.active ? 'bg-success' : 'bg-base-content/20'"></span>
                    {{ user.active ? 'Attivo' : 'Inattivo' }}
                  </span>
                </td>
                <td>
                  <div class="flex gap-1">
                    <Link :href="route('users.edit', user.id)" class="btn btn-ghost btn-xs font-medium">Modifica</Link>
                    <button class="btn btn-ghost btn-xs text-error font-medium" @click="deleteUser(user)">Elimina</button>
                  </div>
                </td>
              </tr>
              <tr v-if="!users.data?.length">
                <td colspan="5" class="text-center text-base-content/30 py-16">Nessun utente trovato</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({ users: Object, filters: Object })

function search(v)     { router.get(route('users.index'), { ...props.filters, search: v }, { preserveState: true, replace: true }) }
function filterRole(v) { router.get(route('users.index'), { ...props.filters, role: v },   { preserveState: true }) }
function deleteUser(u) { if (confirm(`Eliminare ${u.name}?`)) router.delete(route('users.destroy', u.id)) }
function roleClass(r)  { return { admin: 'bg-rose-500/15 text-rose-600', shop_owner: 'bg-amber-500/15 text-amber-600', operator: 'bg-sky-500/15 text-sky-600' }[r] ?? 'bg-base-200 text-base-content/60' }
</script>
