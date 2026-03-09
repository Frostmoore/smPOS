<template>
  <AppLayout title="Utenti">
    <div class="space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Utenti</h1>
        <Link :href="route('users.create')" class="btn btn-primary btn-sm">+ Nuovo utente</Link>
      </div>

      <div class="flex gap-2 flex-wrap">
        <input :value="filters.search" @input="search($event.target.value)" type="text" placeholder="Cerca..." class="input input-bordered input-sm w-full sm:w-64" />
        <select :value="filters.role" @change="filterRole($event.target.value)" class="select select-bordered select-sm">
          <option value="">Tutti i ruoli</option>
          <option value="admin">Admin</option>
          <option value="shop_owner">Shop Owner</option>
          <option value="operator">Operator</option>
        </select>
      </div>

      <div class="overflow-x-auto bg-base-100 rounded-box shadow">
        <table class="table table-zebra">
          <thead>
            <tr><th>Utente</th><th>Email</th><th>Ruolo</th><th>Stato</th><th></th></tr>
          </thead>
          <tbody>
            <tr v-for="user in users.data" :key="user.id">
              <td>
                <div class="flex items-center gap-3">
                  <div class="avatar placeholder">
                    <div class="bg-primary text-primary-content rounded-full w-9">
                      <span>{{ user.name.charAt(0) }}</span>
                    </div>
                  </div>
                  <div>
                    <div class="font-medium">{{ user.name }}</div>
                    <div v-if="user.phone" class="text-xs text-base-content/50">{{ user.phone }}</div>
                  </div>
                </div>
              </td>
              <td class="text-sm">{{ user.email }}</td>
              <td>
                <span v-for="role in user.roles" :key="role.id" class="badge badge-sm mr-1" :class="roleBadge(role.name)">{{ role.name }}</span>
              </td>
              <td><span class="badge badge-sm" :class="user.active ? 'badge-success' : 'badge-ghost'">{{ user.active ? 'Attivo' : 'Disattivo' }}</span></td>
              <td>
                <div class="flex gap-1">
                  <Link :href="route('users.edit', user.id)" class="btn btn-ghost btn-xs">Modifica</Link>
                  <button class="btn btn-ghost btn-xs text-error" @click="deleteUser(user)">Elimina</button>
                </div>
              </td>
            </tr>
            <tr v-if="!users.data?.length">
              <td colspan="5" class="text-center text-base-content/40 py-8">Nessun utente trovato</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({ users: Object, filters: Object })

function search(v)      { router.get(route('users.index'), { ...props.filters, search: v }, { preserveState: true, replace: true }) }
function filterRole(v)  { router.get(route('users.index'), { ...props.filters, role: v },   { preserveState: true }) }
function deleteUser(u)  { if (confirm(`Eliminare ${u.name}?`)) router.delete(route('users.destroy', u.id)) }
function roleBadge(r)   { return { admin: 'badge-error', shop_owner: 'badge-warning', operator: 'badge-info' }[r] ?? 'badge-ghost' }
</script>
