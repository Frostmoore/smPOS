<template>
  <div class="min-h-screen bg-base-200 flex items-center justify-center p-4">
    <div class="card w-full max-w-sm bg-base-100 shadow-xl">
      <div class="card-body">
        <!-- Logo -->
        <div class="text-center mb-6">
          <div class="text-4xl font-black text-primary">smPOS</div>
          <div class="text-sm text-base-content/50 mt-1">Sistema di cassa</div>
        </div>

        <form @submit.prevent="submit">
          <div class="form-control">
            <label class="label"><span class="label-text">Email</span></label>
            <input
              v-model="form.email"
              type="email"
              autocomplete="email"
              class="input input-bordered"
              :class="{ 'input-error': form.errors.email }"
              placeholder="you@example.com"
            />
            <label v-if="form.errors.email" class="label">
              <span class="label-text-alt text-error">{{ form.errors.email }}</span>
            </label>
          </div>

          <div class="form-control mt-4">
            <label class="label"><span class="label-text">Password</span></label>
            <input
              v-model="form.password"
              type="password"
              autocomplete="current-password"
              class="input input-bordered"
              :class="{ 'input-error': form.errors.password }"
              placeholder="••••••••"
            />
            <label v-if="form.errors.password" class="label">
              <span class="label-text-alt text-error">{{ form.errors.password }}</span>
            </label>
          </div>

          <div class="form-control mt-3">
            <label class="label cursor-pointer justify-start gap-3">
              <input v-model="form.remember" type="checkbox" class="checkbox checkbox-primary checkbox-sm" />
              <span class="label-text">Ricordami</span>
            </label>
          </div>

          <div class="form-control mt-6">
            <button type="submit" class="btn btn-primary" :class="{ loading: form.processing }">
              Accedi
            </button>
          </div>
        </form>

        <div class="mt-4 text-center text-xs text-base-content/40">
          Demo: admin@smpos.local / password
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

function submit() {
  form.post(route('login.post'), {
    onFinish: () => form.reset('password'),
  })
}
</script>
