<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contacts/Index', [
            'contacts' => auth()->user()->contacts()->orderBy('first_name')->paginate(10),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Contacts/Create', [
            'companies' => auth()->user()->companies()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'email'      => ['nullable', 'email', 'max:255'],
            'phone'      => ['nullable', 'string', 'max:50'],
            'job_title'  => ['nullable', 'string', 'max:255'],
            'notes'      => ['nullable', 'string'],
        ]);

        auth()->user()->contacts()->create($validated);

        return redirect()->route('contacts.index')
            ->with('flash', ['type' => 'success', 'message' => 'Contatto creato con successo.']);
    }

    public function show(Contact $contact): Response
    {
        $this->authorize('view', $contact);

        return Inertia::render('Contacts/Show', [
            'contact' => $contact,
        ]);
    }

    public function edit(Contact $contact): Response
    {
        $this->authorize('view', $contact);

        return Inertia::render('Contacts/Edit', [
            'contact'   => $contact,
            'companies' => auth()->user()->companies()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $this->authorize('update', $contact);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'email'      => ['nullable', 'email', 'max:255'],
            'phone'      => ['nullable', 'string', 'max:50'],
            'job_title'  => ['nullable', 'string', 'max:255'],
            'notes'      => ['nullable', 'string'],
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.show', $contact)
            ->with('flash', ['type' => 'success', 'message' => 'Contatto aggiornato con successo.']);
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorize('delete', $contact);

        $contact->delete();

        return redirect()->route('contacts.index')
            ->with('flash', ['type' => 'success', 'message' => 'Contatto eliminato con successo.']);
    }
}
