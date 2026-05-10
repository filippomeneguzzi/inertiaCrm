<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        $projects = auth()->user()->projects()->orderBy('name')->paginate(10);
        return Inertia::render('Projects/Index', [
            'projects' => $projects
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Projects/Create', [
            'companies' => auth()->user()->companies()->orderBy('name')->get(['id', 'name']),
            'statuses'  => collect(ProjectStatus::cases())->map(fn($s) => ['value' => $s->value, 'label' => $s->label()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['string', 'required', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = auth()->user();

        if(!$user){
            abort(403, 'Unauthorized');
        }

        $user->projects()->create($validated);

        return redirect()->route('projects.index')
            ->with('flash', ['type' => 'success', 'message' => 'Progetto creato con successo.']);

    }

    public function show(string $id): Response
    {
        $project = Project::findOrFail($id);

        $this->authorize('view', $project);

        return Inertia::render('Projects/Show', [
            'project' => $project,
        ]);
        
    }

    public function edit(string $id): Response
    {
        $project = Project::findOrFail($id);

        $this->authorize('view', $project);

        return Inertia::render('Projects/Edit', [
            'project'   => $project,
            'companies' => auth()->user()->companies()->orderBy('name')->get(['id', 'name']),
            'statuses'  => collect(ProjectStatus::cases())->map(fn($s) => ['value' => $s->value, 'label' => $s->label()]),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => ['string', 'required', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('flash', ['type' => 'success', 'message' => 'Progetto aggiornato con successo.']);

    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('flash', ['type' => 'success', 'message' => 'Progetto eliminato con successo.']);
    }
}
