@extends('layouts.app')

@section('title', $contact->exists ? 'Edit contact' : 'New contact')

@section('content')
    <h2 style="margin-top:0;">{{ $contact->exists ? 'Edit contact' : 'New contact' }}</h2>

    <form method="POST" action="{{ $contact->exists ? route('contacts.update', $contact) : route('contacts.store') }}">
        @csrf
        @if ($contact->exists)
            @method('PUT')
        @endif

        <div class="grid">
            <div class="field">
                <label for="first_name">First name</label>
                <input id="first_name" name="first_name" value="{{ old('first_name', $contact->first_name) }}" required>
                @error('first_name')<div style="color:#b91c1c;font-size:13px;">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="last_name">Last name</label>
                <input id="last_name" name="last_name" value="{{ old('last_name', $contact->last_name) }}">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $contact->email) }}">
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" value="{{ old('phone', $contact->phone) }}">
            </div>
            <div class="field">
                <label for="company">Company</label>
                <input id="company" name="company" value="{{ old('company', $contact->company) }}">
            </div>
            <div class="field">
                <label for="job_title">Job title</label>
                <input id="job_title" name="job_title" value="{{ old('job_title', $contact->job_title) }}">
            </div>
        </div>

        <div class="field">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes">{{ old('notes', $contact->notes) }}</textarea>
        </div>

        @if ($contact->exists)
            <p style="color:#64748b;font-size:13px;">
                Created by {{ $contact->created_by ?? 'Unknown' }}
                on {{ $contact->created_at?->format('M j, Y g:ia') }}
            </p>
        @endif

        <div class="actions">
            <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
            <a class="btn btn-secondary" href="{{ route('contacts.index') }}">Cancel</a>
        </div>
    </form>

    @if ($contact->exists)
        <form class="actions" method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Delete</button>
        </form>
    @endif
@endsection
