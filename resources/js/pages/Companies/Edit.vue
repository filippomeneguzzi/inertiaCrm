<script setup lang="ts">
import CompanyController from '@/actions/App/Http/Controllers/CompanyController'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import InputError from '@/components/InputError.vue'
import * as companyRoutes from '@/routes/companies'
import { Company } from '@/types'

const props = defineProps<{ company: Company }>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Aziende', href: companyRoutes.index() },
            { title: 'Modifica azienda' },
        ],
    },
})

const form = useForm({
    name: props.company.name,
    email: props.company.email ?? '',
    phone: props.company.phone ?? '',
    website: props.company.website ?? '',
    address: props.company.address ?? '',
    notes: props.company.notes ?? ''
})

function submit() {
    form.put(CompanyController.update(props.company).url)
}
</script>

<template>
    <Head :title="`Modifica ${props.company.name}`" />

    <div class="max-w-2xl p-4">
        <h1 class="text-2xl font-semibold mb-6">Modifica {{ props.company.name }}</h1>

        <form @submit.prevent="submit" class="flex flex-col gap-5">

            <div class="grid gap-1.5">
                <Label for="name">Nome <span class="text-destructive">*</span></Label>
                <Input id="name" v-model="form.name" placeholder="Acme Srl" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-1.5">
                <Label for="email">Email</Label>
                <Input id="email" type="email" v-model="form.email" placeholder="info@acme.it" />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-1.5">
                <Label for="phone">Telefono</Label>
                <Input id="phone" v-model="form.phone" placeholder="02 1234567" />
                <InputError :message="form.errors.phone" />
            </div>

            <div class="grid gap-1.5">
                <Label for="website">Sito web</Label>
                <Input id="website" v-model="form.website" placeholder="https://acme.it" />
                <InputError :message="form.errors.website" />
            </div>

            <div class="grid gap-1.5">
                <Label for="address">Indirizzo</Label>
                <Input id="address" v-model="form.address" placeholder="Via Roma 1, Milano" />
                <InputError :message="form.errors.address" />
            </div>

            <div class="grid gap-1.5">
                <Label for="notes">Note</Label>
                <textarea
                    id="notes"
                    v-model="form.notes"
                    rows="4"
                    placeholder="Note libere..."
                    class="border-input placeholder:text-muted-foreground focus-visible:ring-ring flex min-h-[80px] w-full rounded-md border bg-background px-3 py-2 text-sm shadow-sm focus-visible:ring-1 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                />
                <InputError :message="form.errors.notes" />
            </div>

            <div class="flex gap-3">
                <Button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Salvataggio...' : 'Salva modifiche' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="companyRoutes.show(props.company).url">Annulla</Link>
                </Button>
            </div>

        </form>
    </div>
</template>