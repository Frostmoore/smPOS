<template>
  <AppLayout :title="user ? 'Modifica utente' : 'Nuovo utente'">
    <div class="max-w-lg mx-auto">
      <div class="flex items-center gap-3 mb-6">
        <Link :href="route('users.index')" class="btn btn-ghost btn-sm">← Indietro</Link>
        <h1 class="text-2xl font-bold">{{ user ? 'Modifica utente' : 'Nuovo utente' }}</h1>
      </div>

      <form @submit.prevent="submit">
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body space-y-4">
            <div class="form-control">
              <label class="label"><span class="label-text font-medium">Nome *</span></label>
              <input v-model="form.name" type="text" class="input input-bordered" :class="{ 'input-error': form.errors.name }" required />
              <label v-if="form.errors.name" class="label"><span class="label-text-alt text-error">{{ form.errors.name }}</span></label>
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text font-medium">Email *</span></label>
              <input v-model="form.email" type="email" class="input input-bordered" :class="{ 'input-error': form.errors.email }" required />
              <label v-if="form.errors.email" class="label"><span class="label-text-alt text-error">{{ form.errors.email }}</span></label>
            </div>
            <div class="form-control">
              <label class="label">
                <span class="label-text font-medium">Password {{ user ? '(lascia vuoto per non cambiare)' : '*' }}</span>
              </label>
              <input v-model="form.password" type="password" class="input input-bordered" :class="{ 'input-error': form.errors.password }" :required="!user" />
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text">Telefono</span></label>
              <input v-model="form.phone" type="tel" class="input input-bordered" />
            </div>
            <div class="form-control">
              <label class="label"><span class="label-text font-medium">Ruolo *</span></label>
              <select v-model="form.role" class="select select-bordered" required>
                <option value="">Seleziona ruolo</option>
                <option value="admin">Admin</option>
                <option value="shop_owner">Shop Owner</option>
                <option value="operator">Operator</option>
              </select>
            </div>
            <div class="form-control">
              <label class="label cursor-pointer justify-start gap-2">
                <input v-model="form.active" type="checkbox" class="toggle toggle-primary toggle-sm" />
                <span class="label-text">Utente attivo</span>
              </label>
            </div>
          </div>
        </div>

        <div class="flex gap-3 mt-6">
          <Link :href="route('users.index')" class="btn btn-ghost">Annulla</Link>
          <button type="submit" class="btn btn-primary" :class="{ loading: form.processing }">
            {{ user ? 'Aggiorna' : 'Crea utente' }}
          </button>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({ user: Object })

const form = useForm({
  name:     props.user?.name ?? '',
  email:    props.user?.email ?? '',
  password: '',
  phone:    props.user?.phone ?? '',
  role:     props.user?.roles?.[0]?.name ?? '',
  active:   props.user?.active ?? true,
})

function submit() {
  if (props.user) {
    form.put(route('users.update', props.user.id))
  } else {
    form.post(route('users.store'))
  }
}
</script>
