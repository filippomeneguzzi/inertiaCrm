<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import InputError from '@/components/InputError.vue'
import type { Company } from '@/types'
import * as contactRoutes from '@/routes/contacts'
import ContactController from '@/actions/App/Http/Controllers/ContactController'

// Le aziende dell'utente arrivano dal controller per popolare il select
defineProps<{
    companies: Pick<Company, 'id' | 'name'>[]
}>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Contatti', href: contactRoutes.index() },
            { title: 'Nuovo contatto' },
        ],
    },
})

const form = useForm({
    first_name: '',
    last_name:  '',
    company_id: null as number | null,
    email:      '',
    phone:      '',
    job_title:  '',
    notes:      '',
})

function submit() {
    form.post(ContactController.store().url)
}
</script>

<template>
    <Head title="Nuovo contatto" />

    <div class="max-w-2xl p-4">
        <h1 class="text-2xl font-semibold mb-6">Nuovo contatto</h1>

        <form @submit.prevent="submit" class="flex flex-col gap-5">

            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-1.5">
                    <Label for="first_name">Nome <span class="text-destructive">*</span></Label>
                    <Input id="first_name" v-model="form.first_name" placeholder="Mario" />
                    <InputError :message="form.errors.first_name" />
                </div>
                <div class="grid gap-1.5">
                    <Label for="last_name">Cognome <span class="text-destructive">*</span></Label>
                    <Input id="last_name" v-model="form.last_name" placeholder="Rossi" />
                    <InputError :message="form.errors.last_name" />
                </div>
            </div>

            <div class="grid gap-1.5">
                <Label for="company_id">Azienda</Label>
                <!--
                    Select di shadcn-vue: il valore è una stringa, ma noi
                    vogliamo un number|null — lo convertiamo con @update:modelValue
                -->
                <Select
                    :model-value="form.company_id?.toString() ?? ''"
                    @update:model-value="val => form.company_id = val ? Number(val) : null"
                >
                    <SelectTrigger>
                        <SelectValue placeholder="Nessuna azienda" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="company in companies"
                            :key="company.id"
                            :value="company.id.toString()"
                        >
                            {{ company.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.company_id" />
            </div>

            <div class="grid gap-1.5">
                <Label for="job_title">Ruolo</Label>
                <Input id="job_title" v-model="form.job_title" placeholder="CEO, Developer..." />
                <InputError :message="form.errors.job_title" />
            </div>

            <div class="grid gap-1.5">
                <Label for="email">Email</Label>
                <Input id="email" type="email" v-model="form.email" placeholder="mario@esempio.it" />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-1.5">
                <Label for="phone">Telefono</Label>
                <Input id="phone" v-model="form.phone" placeholder="340 1234567" />
                <InputError :message="form.errors.phone" />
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
                    {{ form.processing ? 'Salvataggio...' : 'Crea contatto' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="contactRoutes.index().url">Annulla</Link>
                </Button>
            </div>

        </form>
    </div>
</template>
