<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\CentralAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class CentralAuthController extends Controller
{
    public function __construct(
        protected CentralAuthService $centralAuth,
    ) {}

    public function callback(Request $request): RedirectResponse
    {
        $code = $request->string('code');

        if ($code->isEmpty()) {
            abort(400, 'Missing authorization code.');
        }

        try {
            $token = $this->centralAuth->exchangeCode($code->value());
            $user = $this->centralAuth->userInfo($token['access_token']);
            $workspace = $this->centralAuth->verifyLaunchState($request->string('state')->value())
                ?? ($user['workspace'] ?? null);

            $request->session()->put('central_user', $user);
            $request->session()->put('central_workspace', is_array($workspace) ? $workspace : null);
            $request->session()->put('central_tokens', $token);
        } catch (Throwable $exception) {
            abort(500, 'SSO failed: '.$exception->getMessage());
        }

        return redirect()->route('contacts.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('contacts.index');
    }
}
