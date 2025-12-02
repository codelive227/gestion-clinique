<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $sortField = $request->input('sort_field', 'name');
        $sortDirection = $request->input('sort_direction', 'asc');

        $users = $query->orderBy($sortField, $sortDirection)
                       ->paginate(10)
                       ->appends($request->query());

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    // Génération automatique d'un email professionnel si vide
    private function generateProfessionalEmail($name)
    {
        $domain = config('app.professional_email_domain', 'medicarepro.com');
        $base = strtolower(str_replace(' ', '.', $name));

        $email = $base . '@' . $domain;
        $count = 1;

        while (User::where('email', $email)->exists()) {
            $email = $base . $count . '@' . $domain;
            $count++;
        }

        return $email;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => ['required','confirmed'], // obligatoire, pas de min
            'role' => 'required|in:admin,medecin,secretaire',
        ]);

        // Email pro si non fourni
        $email = $request->email ?? $this->generateProfessionalEmail($request->name);

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Mail::to($user->email)->send(new WelcomeEmail($user));

        return redirect()->route('users.index')
                         ->with('success', "Utilisateur créé avec succès. Email : {$user->email}");
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable','confirmed'], // mot de passe optionnel
            'role' => 'required|in:admin,medecin,secretaire',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email ?? $this->generateProfessionalEmail($request->name),
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'Utilisateur mis à jour avec succès');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé avec succès');
    }
}
