<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $workspaceId = $this->workspaceId($request);
        $search = trim((string) $request->query('search', ''));

        $contacts = Contact::query()
            ->where('workspace_id', $workspaceId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('contacts.index', [
            'contacts' => $contacts,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('contacts.form', [
            'contact' => new Contact,
            'submitLabel' => 'Create contact',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $user = $request->session()->get('central_user', []);

        Contact::query()->create([
            ...$data,
            'workspace_id' => $this->workspaceId($request),
            'created_by' => $user['name'] ?? $user['email'] ?? 'Unknown',
        ]);

        return redirect()
            ->route('contacts.index')
            ->with('status', 'Contact created successfully.');
    }

    public function edit(Contact $contact): View
    {
        $this->authorizeContact($contact);

        return view('contacts.form', [
            'contact' => $contact,
            'submitLabel' => 'Save changes',
        ]);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $this->authorizeContact($contact);

        $contact->update($this->validated($request));

        return redirect()
            ->route('contacts.edit', $contact)
            ->with('status', 'Contact updated successfully.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $this->authorizeContact($contact);

        $contact->delete();

        return redirect()
            ->route('contacts.index')
            ->with('status', 'Contact deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'job_title' => ['nullable', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function workspaceId(Request $request): string
    {
        $workspace = $request->session()->get('central_workspace');

        return is_array($workspace) && ! empty($workspace['id'])
            ? (string) $workspace['id']
            : 'default';
    }

    private function authorizeContact(Contact $contact): void
    {
        $workspaceId = request()->session()->get('central_workspace')['id'] ?? 'default';

        abort_unless($contact->workspace_id === (string) $workspaceId, 404);
    }
}
