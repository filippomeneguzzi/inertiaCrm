<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import { FolderKanban, Plus, Eye, Pencil, Trash2 } from 'lucide-vue-next'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import type { Project, Paginated } from '@/types'
import * as projectRoutes from '@/routes/projects'
import ProjectController from '@/actions/App/Http/Controllers/ProjectController'

defineProps<{
    projects: Paginated<Project>
}>()

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Progetti', href: projectRoutes.index() },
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

function deleteProject(project: Project) {
    if (!confirm(`Eliminare "${project.name}"?`)) return
    router.delete(ProjectController.destroy(project.id).url)
}
</script>

<template>
    <Head title="Progetti" />

    <div class="flex flex-col gap-6 p-4">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <FolderKanban class="h-6 w-6 text-muted-foreground" />
                <h1 class="text-2xl font-semibold">Progetti</h1>
            </div>
            <Button as-child>
                <Link :href="projectRoutes.create().url">
                    <Plus class="h-4 w-4" />
                    Nuovo progetto
                </Link>
            </Button>
        </div>

        <div class="rounded-xl border border-sidebar-border overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Nome</th>
                        <th class="px-4 py-3 text-left font-medium">Stato</th>
                        <th class="px-4 py-3 text-left font-medium">Inizio</th>
                        <th class="px-4 py-3 text-left font-medium">Fine</th>
                        <th class="px-4 py-3 text-right font-medium">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border">
                    <tr v-if="projects.data.length === 0">
                        <td colspan="5" class="px-4 py-8 text-center text-muted-foreground">
                            Nessun progetto trovato.
                        </td>
                    </tr>
                    <tr
                        v-for="project in projects.data"
                        :key="project.id"
                        class="hover:bg-muted/30 transition-colors"
                    >
                        <td class="px-4 py-3 font-medium">
                            <Link :href="projectRoutes.show(project.id).url" class="hover:underline">
                                {{ project.name }}
                            </Link>
                        </td>
                        <td class="px-4 py-3">
                            <Badge :variant="statusVariant[project.status]">
                                {{ statusLabel[project.status] }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">{{ project.start_date ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ project.end_date ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="projectRoutes.show(project.id).url">
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="projectRoutes.edit(project.id).url">
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="text-destructive hover:text-destructive"
                                    @click="deleteProject(project)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="projects.last_page > 1" class="flex items-center justify-between text-sm text-muted-foreground">
            <span>{{ projects.from }}–{{ projects.to }} di {{ projects.total }} progetti</span>
            <div class="flex gap-1">
                <Button
                    v-for="link in projects.links"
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
