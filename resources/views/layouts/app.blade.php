<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Contact Manager')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: ui-sans-serif, system-ui, sans-serif; background: #f8fafc; color: #0f172a; }
        a { color: inherit; }
        .shell { max-width: 1080px; margin: 0 auto; padding: 32px 20px 48px; }
        .topbar { display: flex; justify-content: space-between; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
        .brand h1 { margin: 0; font-size: 28px; }
        .brand p { margin: 4px 0 0; color: #64748b; font-size: 14px; }
        .meta { text-align: right; font-size: 13px; color: #475569; }
        .nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 24px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; text-decoration: none; border-radius: 12px; padding: 10px 16px; font-weight: 600; font-size: 14px; border: 1px solid transparent; cursor: pointer; }
        .btn-primary { background: #0f766e; color: white; }
        .btn-secondary { background: white; color: #334155; border-color: #cbd5e1; }
        .btn-danger { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05); }
        .flash { margin-bottom: 16px; padding: 12px 16px; border-radius: 12px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        th { font-size: 12px; text-transform: uppercase; letter-spacing: .06em; color: #64748b; }
        .empty { color: #64748b; padding: 24px 0; text-align: center; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155; }
        input, textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 12px; padding: 12px 14px; font: inherit; background: white; }
        textarea { min-height: 120px; resize: vertical; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .field { margin-bottom: 16px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
        .search { display: flex; gap: 10px; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #ccfbf1; color: #0f766e; }
    </style>
</head>
<body>
    @php
        use App\Support\WorkspaceSession;
        $user = session('central_user', []);
        $workspace = session('central_workspace');
        $centralUrl = rtrim(config('central.url'), '/');
        $canEditWorkspace = WorkspaceSession::canEdit();
        $workspaceRole = WorkspaceSession::roleLabel();
    @endphp
    <div class="shell">
        <div class="topbar">
            <div class="brand">
                <h1>📇 Contact Manager</h1>
                <p>Laravel extension with central Passport SSO</p>
            </div>
            <div class="meta">
                @if (! empty($user))
                    <div><strong>{{ $user['name'] ?? $user['email'] ?? 'User' }}</strong></div>
                @endif
                @if (is_array($workspace))
                    <div>Workspace: {{ $workspace['name'] ?? $workspace['slug'] ?? 'Unknown' }}</div>
                    <div>Access: {{ $workspaceRole }}</div>
                @else
                    <div>No workspace context</div>
                @endif
            </div>
        </div>

        <div class="nav">
            <a class="btn btn-secondary" href="{{ route('contacts.index') }}">Contacts</a>
            @if ($canEditWorkspace)
                <a class="btn btn-primary" href="{{ route('contacts.create') }}">New contact</a>
            @endif
            <a class="btn btn-secondary" href="{{ $centralUrl }}/workspaces">Back to central</a>
            <form method="POST" action="{{ route('auth.logout') }}" style="display:inline;">
                @csrf
                <button class="btn btn-secondary" type="submit">Logout</button>
            </form>
        </div>

        <div class="card">
            @if (session('status'))
                <div class="flash">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
