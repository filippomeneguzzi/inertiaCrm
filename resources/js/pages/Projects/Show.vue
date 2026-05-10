<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { Pencil, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import type { Project } from '@/types'
import * as projectRoutes from '@/routes/projects'
import ProjectController from '@/actions/App/Http/Controllers/ProjectController'

const props = defineProps<{ project: Project }>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Progetti', href: projectRoutes.index() },
            { title: 'Dettaglio progetto' },
        ],
    },
})

const statusVariant: Record<string, 'default' | 'secondary' | 'outline' | 'destructive'> = {
    draft:     'secondary',
    active:    'default',
    completed: 'outline',
    cancelled: 'destructive',
}

const statusLabel: Record<string, string> = {
    draft:     'Bozza',
    active:    'Attivo',
    completed: 'Completato',
    cancelled: 'Annullato',
}

function deleteProject() {
    if (!confirm(`Eliminare "${props.project.name}"?`)) return
    router.delete(ProjectController.destroy(props.project.id).url)
}
</script>

<template>
    <Head :title="props.project.name" />

    <div class="flex flex-col gap-6 p-4 max-w-2xl">

        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-semibold">{{ props.project.name }}</h1>
                <Badge class="mt-2" :variant="statusVariant[props.project.status]">
                    {{ statusLabel[props.project.status] }}
                </Badge>
            </div>
            <div class="flex gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="projectRoutes.edit(props.project.id).url">
                        <Pencil class="h-4 w-4 mr-1" /> Modifica
                    </Link>
                </Button>
                <Button variant="destructive" size="sm" @click="deleteProject">
                    <Trash2 class="h-4 w-4 mr-1" /> Elimina
                </Button>
            </div>
        </div>

        <div class="rounded-xl border border-sidebar-border divide-y divide-sidebar-border">

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Descrizione</span>
                <span class="col-span-2 whitespace-pre-wrap">{{ props.project.description ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Importo</span>
                <span class="col-span-2">
                    {{ props.project.price != null ? `€ ${props.project.price}` : '—' }}
                </span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Data inizio</span>
                <span class="col-span-2">{{ props.project.start_date ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Data fine</span>
                <span class="col-span-2">{{ props.project.end_date ?? '—' }}</span>
            </div>

            <div class="grid grid-cols-3 px-4 py-3 text-sm">
                <span class="text-muted-foreground font-medium">Note</span>
                <span class="col-span-2 whitespace-pre-wrap">{{ props.project.notes ?? '—' }}</span>
            </div>

        </div>

    </div>
</template>
