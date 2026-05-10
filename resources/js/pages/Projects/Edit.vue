<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import InputError from '@/components/InputError.vue'
import type { Company, Project } from '@/types'
import * as projectRoutes from '@/routes/projects'
import ProjectController from '@/actions/App/Http/Controllers/ProjectController'

type StatusOption = { value: string; label: string }

const props = defineProps<{
    project: Project
    companies: Pick<Company, 'id' | 'name'>[]
    statuses: StatusOption[]
}>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Progetti', href: projectRoutes.index() },
            { title: 'Modifica progetto' },
        ],
    },
})

const form = useForm({
    name:        props.project.name,
    company_id:  props.project.company_id,
    status:      props.project.status,
    description: props.project.description ?? '',
    price:       props.project.price,
    start_date:  props.project.start_date ?? '',
    end_date:    props.project.end_date ?? '',
    notes:       props.project.notes ?? '',
})

function submit() {
    form.put(ProjectController.update(props.project.id).url)
}
</script>

<template>
    <Head :title="`Modifica ${props.project.name}`" />

    <div class="max-w-2xl p-4">
        <h1 class="text-2xl font-semibold mb-6">Modifica {{ props.project.name }}</h1>

        <form @submit.prevent="submit" class="flex flex-col gap-5">

            <div class="grid gap-1.5">
                <Label for="name">Nome <span class="text-destructive">*</span></Label>
                <Input id="name" v-model="form.name" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-1.5">
                <Label for="company_id">Azienda</Label>
                <Select
                    :model-value="form.company_id?.toString() ?? ''"
                    @update:model-value="val => form.company_id = val ? Number(val) : null"
                >
                    <SelectTrigger><SelectValue placeholder="Nessuna azienda" /></SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="c in companies" :key="c.id" :value="c.id.toString()">
                            {{ c.name }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.company_id" />
            </div>

            <div class="grid gap-1.5">
                <Label for="status">Stato <span class="text-destructive">*</span></Label>
                <Select :model-value="form.status" @update:model-value="val => form.status = val">
                    <SelectTrigger><SelectValue /></SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="s in statuses" :key="s.value" :value="s.value">
                            {{ s.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <InputError :message="form.errors.status" />
            </div>

            <div class="grid gap-1.5">
                <Label for="description">Descrizione</Label>
                <textarea id="description" v-model="form.description" rows="3"
                    class="border-input placeholder:text-muted-foreground focus-visible:ring-ring flex min-h-[80px] w-full rounded-md border bg-background px-3 py-2 text-sm shadow-sm focus-visible:ring-1 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
                <InputError :message="form.errors.description" />
            </div>

            <div class="grid gap-1.5">
                <Label for="price">Importo (€)</Label>
                <Input id="price" type="number" min="0" step="0.01" v-model="form.price" />
                <InputError :message="form.errors.price" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-1.5">
                    <Label for="start_date">Data inizio</Label>
                    <Input id="start_date" type="date" v-model="form.start_date" />
                    <InputError :message="form.errors.start_date" />
                </div>
                <div class="grid gap-1.5">
                    <Label for="end_date">Data fine</Label>
                    <Input id="end_date" type="date" v-model="form.end_date" />
                    <InputError :message="form.errors.end_date" />
                </div>
            </div>

            <div class="grid gap-1.5">
                <Label for="notes">Note</Label>
                <textarea id="notes" v-model="form.notes" rows="3"
                    class="border-input placeholder:text-muted-foreground focus-visible:ring-ring flex min-h-[80px] w-full rounded-md border bg-background px-3 py-2 text-sm shadow-sm focus-visible:ring-1 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50" />
                <InputError :message="form.errors.notes" />
            </div>

            <div class="flex gap-3">
                <Button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Salvataggio...' : 'Salva modifiche' }}
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="projectRoutes.show(props.project.id).url">Annulla</Link>
                </Button>
            </div>

        </form>
    </div>
</template>
