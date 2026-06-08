@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
        <h2 style="margin:0;">Contacts</h2>
        <span class="badge">{{ $contacts->count() }} total</span>
    </div>

    <form class="search" method="GET" action="{{ route('contacts.index') }}">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search by name, email, or company">
        <button class="btn btn-secondary" type="submit">Search</button>
        @if ($search !== '')
            <a class="btn btn-secondary" href="{{ route('contacts.index') }}">Clear</a>
        @endif
    </form>

    @if ($contacts->isEmpty())
        <div class="empty">
            <p>No contacts yet.</p>
            @if ($canEdit)
                <a class="btn btn-primary" href="{{ route('contacts.create') }}">Create the first contact</a>
            @endif
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Company</th>
                    <th>Updated</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td>
                            @if ($canEdit)
                                <a href="{{ route('contacts.edit', $contact) }}">
                                    {{ $contact->fullName() }}
                                </a>
                            @else
                                {{ $contact->fullName() }}
                            @endif
                            @if ($contact->job_title)
                                <br><small>{{ $contact->job_title }}</small>
                            @endif
                        </td>
                        <td>{{ $contact->email ?: '—' }}</td>
                        <td>{{ $contact->phone ?: '—' }}</td>
                        <td>{{ $contact->company ?: '—' }}</td>
                        <td>{{ $contact->updated_at?->format('M j, Y g:ia') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
