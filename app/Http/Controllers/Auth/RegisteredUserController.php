<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'second_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:'.User::class,
            'password' => 'required|string|max:255',
            'identidad' => 'required|string|max:255',
            'turno' => 'string|max:255',
            'departamento' => 'string|max:255',
            'Rol' => 'string|max:255',
            'sello' => 'string|max:255',
            'especialidad' => 'string|max:255',
            'maquina' => 'string|max:255'
        ]);

        $user = User::create([
            'name' => $request->name,
            'second_name' => $request->second_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'identidad'=>$request->identidad,
            'turno'=>$request->turno,
            'departamento'=>$request->departamento,
            'Rol'=>$request->Rol,
            'sello'=>$request->sello,
            'especialidad'=>$request->especialidad,
            'maquina'=>$request->maquina
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::LOGIN);
    }
}
