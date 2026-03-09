<template>
  <AppLayout :title="store ? 'Modifica negozio' : 'Nuovo negozio'">
    <div class="max-w-2xl mx-auto">
      <div class="flex items-center gap-3 mb-6">
        <Link :href="route('stores.index')" class="btn btn-ghost btn-sm">← Indietro</Link>
        <h1 class="text-2xl font-bold">{{ store ? 'Modifica negozio' : 'Nuovo negozio' }}</h1>
      </div>

      <form @submit.prevent="submit">
        <div class="card bg-base-100 shadow-sm">
          <div class="card-body space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="form-control sm:col-span-2">
                <label class="label"><span class="label-text font-medium">Nome negozio *</span></label>
                <input v-model="form.name" type="text" class="input input-bordered" required />
              </div>
              <div class="form-control sm:col-span-2">
                <label class="label"><span class="label-text">Indirizzo</span></label>
                <input v-model="form.address" type="text" class="input input-bordered" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Città</span></label>
                <input v-model="form.city" type="text" class="input input-bordered" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">CAP</span></label>
                <input v-model="form.zip_code" type="text" class="input input-bordered" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Telefono</span></label>
                <input v-model="form.phone" type="tel" class="input input-bordered" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Email</span></label>
                <input v-model="form.email" type="email" class="input input-bordered" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Partita IVA</span></label>
                <input v-model="form.vat_number" type="text" class="input input-bordered" maxlength="20" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Codice fiscale</span></label>
                <input v-model="form.fiscal_code" type="text" class="input input-bordered" maxlength="20" />
              </div>
              <div class="form-control">
                <label class="label"><span class="label-text">Codice SDI</span></label>
                <input v-model="form.sdi_recipient_code" type="text" class="input input-bordered" maxlength="10" placeholder="0000000" />
              </div>
              <div v-if="store" class="form-control">
                <label class="label cursor-pointer justify-start gap-2">
                  <input v-model="form.active" type="checkbox" class="toggle toggle-primary toggle-sm" />
                  <span class="label-text">Negozio attivo</span>
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="flex gap-3 mt-6">
          <Link :href="route('stores.index')" class="btn btn-ghost">Annulla</Link>
          <button type="submit" class="btn btn-primary" :class="{ loading: form.processing }">
            {{ store ? 'Aggiorna' : 'Crea negozio' }}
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
  name:               props.store?.name ?? '',
  address:            props.store?.address ?? '',
  city:               props.store?.city ?? '',
  zip_code:           props.store?.zip_code ?? '',
  phone:              props.store?.phone ?? '',
  email:              props.store?.email ?? '',
  vat_number:         props.store?.vat_number ?? '',
  fiscal_code:        props.store?.fiscal_code ?? '',
  sdi_recipient_code: props.store?.sdi_recipient_code ?? '',
  active:             props.store?.active ?? true,
})

function submit() {
  if (props.store) {
    form.put(route('stores.update', props.store.id))
  } else {
    form.post(route('stores.store'))
  }
}
</script>
