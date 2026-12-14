<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => __('messages.name_or_username_is_required'),
            'password.required' => __('messages.password_is_required'),
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('web')->attempt([
            'name' => $validated['login'],
            'password' => $validated['password'],
            'role' => 'admin',
        ], $remember)) {

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', __('messages.welcome_back_administrator'));
        }

        $customer = Customer::where('username', $validated['login'])
            ->where('status', 'Active')
            ->first();

        if ($customer) {
            try {
                $decryptedPassword = Crypt::decryptString(
                    $customer->password
                );

                if (hash_equals(
                    $decryptedPassword,
                    $validated['password']
                )) {
                    Auth::guard('customer')->login(
                        $customer,
                        $remember
                    );

                    $request->session()->regenerate();

                    return redirect()->route('customer.dashboard')
                        ->with('success', __('messages.welcome_back'));
                }
            } catch (DecryptException $e) {
                // Password bukan format Crypt atau gagal didekripsi.
                // Login ditolak.
            }
        }

        return back()
            ->withErrors([
                'login' => __('messages.invalid_credentials_or_your_account_is_not_active'),
            ])
            ->onlyInput('login');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            Auth::guard('customer')->logout();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', __('messages.you_have_been_logged_out_successfully'));
    }
}
