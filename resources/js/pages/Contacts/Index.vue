<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { Users, Plus, Eye, Pencil, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import type { Contact, Paginated } from '@/types'
import * as contactRoutes from '@/routes/contacts'
import ContactController from '@/actions/App/Http/Controllers/ContactController'

defineProps<{
    contacts: Paginated<Contact>
}>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Contatti', href: contactRoutes.index() },
        ],
    },
})

function deleteContact(contact: Contact) {
    if (!confirm(`Eliminare "${contact.first_name} ${contact.last_name}"?`)) return
    router.delete(ContactController.destroy(contact).url)
}
</script>

<template>
    <Head title="Contatti" />

    <div class="flex flex-col gap-6 p-4">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <Users class="h-6 w-6 text-muted-foreground" />
                <h1 class="text-2xl font-semibold">Contatti</h1>
            </div>
            <Button as-child>
                <Link :href="contactRoutes.create().url">
                    <Plus class="h-4 w-4" />
                    Nuovo contatto
                </Link>
            </Button>
        </div>

        <div class="rounded-xl border border-sidebar-border overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Nome</th>
                        <th class="px-4 py-3 text-left font-medium">Email</th>
                        <th class="px-4 py-3 text-left font-medium">Telefono</th>
                        <th class="px-4 py-3 text-left font-medium">Ruolo</th>
                        <th class="px-4 py-3 text-right font-medium">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr v-if="contacts.data.length === 0">
                        <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">
                            Nessun contatto trovato.
                        </td>
                    </tr>
                    <tr
                        v-for="contact in contacts.data"
                        :key="contact.id"
                        class="hover:bg-muted/30 transition-colors"
                    >
                        <td class="px-4 py-3 font-medium">
                            <Link :href="contactRoutes.show(contact).url" class="hover:underline">
                                {{ contact.first_name }} {{ contact.last_name }}
                            </Link>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">{{ contact.email ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ contact.phone ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ contact.job_title ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="contactRoutes.show(contact).url">
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="contactRoutes.edit(contact).url">
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="text-destructive hover:text-destructive"
                                    @click="deleteContact(contact)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="contacts.last_page > 1" class="flex items-center justify-between text-sm text-muted-foreground">
            <span>{{ contacts.from }}–{{ contacts.to }} di {{ contacts.total }} contatti</span>
            <div class="flex gap-1">
                <Button
                    v-for="link in contacts.links"
                    :key="link.label"
                    :variant="link.active ? 'default' : 'ghost'"
                    size="sm"
                    :disabled="!link.url"
                    as-child
                >
                    <Link v-if="link.url" :href="link.url" v-html="link.label" />
                    <span v-else v-html="link.label" />
                </Button>
            </div>
        </div>

    </div>
</template>
