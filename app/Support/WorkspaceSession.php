<?php

namespace App\Support;

use Illuminate\Http\Request;

class WorkspaceSession
{
    /**
     * @return array<string, mixed>|null
     */
    public static function get(?Request $request = null): ?array
    {
        $workspace = ($request ?? request())->session()->get('central_workspace');

        return is_array($workspace) ? $workspace : null;
    }

    public static function canEdit(?Request $request = null): bool
    {
        $workspace = self::get($request);

        if (! $workspace) {
            return false;
        }

        if (($workspace['is_owner'] ?? false) === true) {
            return true;
        }

        $role = (string) ($workspace['role'] ?? '');
        $permission = (string) ($workspace['permission'] ?? '');

        return $role === 'owner' || $role === 'edit' || $permission === 'edit';
    }

    public static function isOwner(?Request $request = null): bool
    {
        $workspace = self::get($request);

        if (! $workspace) {
            return false;
        }

        return ($workspace['is_owner'] ?? false) === true || ($workspace['role'] ?? '') === 'owner';
    }

    public static function roleLabel(?Request $request = null): string
    {
        $workspace = self::get($request);

        if (! $workspace) {
            return 'Unknown';
        }

        return match ((string) ($workspace['role'] ?? '')) {
            'owner' => 'Owner',
            'edit' => 'Can edit',
            'view' => 'View only',
            default => self::canEdit($request) ? 'Can edit' : 'View only',
        };
    }

    public static function id(?Request $request = null): string
    {
        $workspace = self::get($request);

        return is_array($workspace) && ! empty($workspace['id'])
            ? (string) $workspace['id']
            : 'default';
    }
}
