<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { Pencil, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import type { Contact } from '@/types'
import * as contactRoutes from '@/routes/contacts'
import ContactController from '@/actions/App/Http/Controllers/ContactController'

const props = defineProps<{ contact: Contact }>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Contatti', href: contactRoutes.index() },
            { title: 'Dettaglio contatto' },
        ],
    },
})

function deleteContact() {
    if (!confirm(`Eliminare "${props.contact.first_name} ${props.contact.last_name}"?`)) return
    router.delete(ContactController.destroy(props.contact).url)
}
</script>

<template>
    <Head :title="`${props.contact.first_name} ${props.contact.last_name}`" />

    <div class="flex flex-col gap-6 p-4 max-w-2xl">

        <div class="flex items-start justify-between">
            <h1 class="text-2xl font-semibold">
                {{ props.contact.first_name }} {{ props.contact.last_name }}
            </h1>
            <div class="flex gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="contactRoutes.edit(props.contact).url">
                        <Pencil class="h-4 w-4 mr-1" /> Modifica
                    </Link>
                </Button>
                <Button variant="destructive" size="sm" @click="deleteContact">
                    <Trash2 class="h-4 w-4 mr-1" /> Elimina
                </Button>
            </div>
        </div>

        <div class="rounded-xl border border-sidebar-border divide-y divide-sidebar-border">

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Ruolo</span>
                <span class="col-span-2">{{ props.contact.job_title ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Email</span>
                <span class="col-span-2">{{ props.contact.email ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Telefono</span>
                <span class="col-span-2">{{ props.contact.phone ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Note</span>
                <span class="col-span-2 whitespace-pre-wrap">{{ props.contact.notes ?? '—' }}</span>
            </div>

        </div>

    </div>
</template>
