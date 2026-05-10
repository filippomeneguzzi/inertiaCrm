<script setup lang="ts">
import CompanyController from '@/actions/App/Http/Controllers/CompanyController'
import { Head, Link, router } from '@inertiajs/vue3'
import { Pencil, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import * as companyRoutes from '@/routes/companies'
import type { Company } from '@/types'

const props = defineProps<{ company: Company }>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Aziende', href: companyRoutes.index() },
            { title: 'Dettaglio azienda' },
        ],
    },
})

function deleteCompany() {
    if (!confirm(`Eliminare "${props.company.name}"?`)) return
    router.delete(CompanyController.destroy(props.company).url)
}

</script>

<template>

    <Head :title="props.company.name" />

    <div class="flex flex-col gap-6 p-4 max-w-2xl">

        <!-- Header -->
        <div class="flex items-start justify-between">
            <h1 class="text-2xl font-semibold">{{ props.company.name }}</h1>
            <div class="flex gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="companyRoutes.edit(props.company).url">
                        <Pencil class="h-4 w-4 mr-1" /> Modifica
                    </Link>
                </Button>
                <Button variant="destructive" size="sm" @click="deleteCompany">
                    <Trash2 class="h-4 w-4 mr-1" /> Elimina
                </Button>
            </div>
        </div>

        <!-- Dettagli -->
        <div class="rounded-xl border border-sidebar-border divide-y divide-sidebar-border">

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Email</span>
                <span class="col-span-2">{{ props.company.email ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Telefono</span>
                <span class="col-span-2">{{ props.company.phone ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Sito web</span>
                <span class="col-span-2">
                    <a v-if="props.company.website" :href="props.company.website" target="_blank"
                        class="text-primary hover:underline">{{ props.company.website }}</a>
                    <span v-else>—</span>
                </span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Indirizzo</span>
                <span class="col-span-2">{{ props.company.address ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Note</span>
                <span class="col-span-2 whitespace-pre-wrap">{{ props.company.notes ?? '—' }}</span>
            </div>

        </div>

    </div>
</template>