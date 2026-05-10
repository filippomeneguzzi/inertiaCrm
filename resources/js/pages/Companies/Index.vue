<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import { Building2, Eye, Pencil, Plus, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import type { Company, Paginated } from '@/types'
import * as companyRoutes from '@/routes/companies'
import CompanyController from '@/actions/App/Http/Controllers/CompanyController'

defineProps<{
    companies: Paginated<Company>
}>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Aziende', href: companyRoutes.index() },
        ],
    },
})

function deleteCompany(company: Company) {
    if (!confirm(`Eliminare "${company.name}"?`)) return

    useForm({}).delete(CompanyController.destroy(company).url)
}
</script>

<template>

    <Head title="Aziende" />

    <div class="flex flex-col gap-6 p-4">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <Building2 class="h-6 w-6 text-muted-foreground" />
                <h1 class="text-2xl font-semibold">Aziende</h1>
            </div>
            <Button as-child>
                <Link :href="companyRoutes.create()">
                    <Plus class="h-4 w-4" />
                    Nuova azienda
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
                        <th class="px-4 py-3 text-left font-medium">Sito web</th>
                        <th class="px-4 py-3 text-right font-medium">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr v-if="companies.data.length === 0">
                        <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">
                            Nessuna azienda trovata.
                        </td>
                    </tr>
                    <tr v-for="company in companies.data" :key="company.id" class="hover:bg-muted/30 transition-colors">
                        <td class="px-4 py-3 font-medium">
                            <Link :href="companyRoutes.show(company)" class="hover:underline">
                                {{ company.name }}
                            </Link>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">{{ company.email ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ company.phone ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ company.website ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="companyRoutes.show(company)">
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="companyRoutes.edit(company)">
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" class="text-destructive hover:text-destructive"
                                    @click="deleteCompany(company)">
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="companies.last_page > 1" class="flex items-center justify-between text-sm text-muted-foreground">
            <span>{{ companies.from }}–{{ companies.to }} di {{ companies.total }} aziende</span>
            <div class="flex gap-1">
                <Button v-for="link in companies.links" :key="link.label" :variant="link.active ? 'default' : 'ghost'"
                    size="sm" :disabled="!link.url" as-child>

                    <Link v-if="link.url" :href="link.url" v-html="link.label" />
                    <span v-else v-html="link.label" />
                </Button>
            </div>
        </div>

    </div>
</template>
