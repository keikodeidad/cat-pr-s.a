<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Mensajes compartidos de validación en español. */
    private array $messages = [
        'email.required' => 'El correo electrónico es obligatorio.',
        'email.email' => 'El correo electrónico no tiene un formato válido.',
        'password.required' => 'La contraseña es obligatoria.',
        'current_password.required' => 'Debe ingresar su contraseña actual.',
        'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
        'password.confirmed' => 'La confirmación de la contraseña no coincide.',
    ];

    /**
     * Muestra el formulario de ingreso.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('asistencias.index');
        }

        return view('auth.login');
    }

    /**
     * Autentica al administrador.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], $this->messages);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales proporcionadas no son válidas.',
            ]);
        }

        if (! Auth::user()->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Esta cuenta no tiene permisos de administrador.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('asistencias.index'))
            ->with('success', 'Bienvenido, '.Auth::user()->name.'.');
    }

    /**
     * Cierra la sesión del administrador.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Sesión cerrada correctamente.');
    }

    /**
     * Muestra el formulario para cambiar la contraseña.
     */
    public function showChangePasswordForm(): View
    {
        return view('auth.change-password');
    }

    /**
     * Actualiza la contraseña del administrador autenticado.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages);

        if (! Hash::check($validated['current_password'], Auth::user()->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'La contraseña actual no es correcta.',
            ]);
        }

        // El cast "hashed" del modelo se encarga de cifrar la nueva contraseña.
        Auth::user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('asistencias.index')
            ->with('success', 'Contraseña actualizada correctamente.');
    }
}
