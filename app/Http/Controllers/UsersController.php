<?php

namespace App\Http\Controllers;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UsersController extends Controller
{
    use PasswordValidationRules, ProfileValidationRules;

    public function index(): Response
    {
        $adminCount = User::query()->where('role', 2)->count();
        $currentUserId = auth()->user()->id;

        $users = User::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => (int) $user->role,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'is_current_user' => $user->id === $currentUserId,
                'can_delete' => $user->id !== $currentUserId
                    && ((int) $user->role !== 2 || $adminCount > 1),
            ])
            ->all();

        return Inertia::render('users/index', [
            'users' => $users,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('users/create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'role' => ['required', 'integer', 'in:1,2'],
            'email_verified' => ['boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => (int) $validated['role'],
            'email_verified_at' => ($validated['email_verified'] ?? false) ? now() : null,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario creado correctamente.',
        ]);

        return to_route('users.index');
    }

    public function show(User $user): Response
    {
        return Inertia::render('users/show', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => (int) $user->role,
                'email_verified_at' => $user->email_verified_at?->toIso8601String(),
                'created_at' => $user->created_at?->toIso8601String(),
            ],
        ]);
    }

    public function edit(User $user): Response
    {
        return Inertia::render('users/edit', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => (int) $user->role,
                'email_verified' => $user->email_verified_at !== null,
            ],
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'integer', 'in:1,2'],
            'email_verified' => ['required', 'boolean'],
        ]);

        if ((int) $user->role === 2 && (int) $validated['role'] !== 2) {
            if (User::where('role', 2)->count() === 1) {
                Inertia::flash('toast', [
                    'type' => 'error',
                    'message' => 'No puedes quitar el rol del único administrador.',
                ]);

                return to_route('users.index');
            }
        }

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => (int) $validated['role'],
            'email_verified_at' => $validated['email_verified']
                ? ($user->email_verified_at ?? now())
                : null,
        ];

        if (filled($validated['password'] ?? null)) {
            $attributes['password'] = $validated['password'];
        }

        $user->update($attributes);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario actualizado correctamente.',
        ]);

        return to_route('users.index');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ((int) $user->role === 2 && User::where('role', 2)->count() === 1) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No puedes eliminar al único administrador.',
            ]);

            return to_route('users.index');
        }

        if ($user->id === auth()->user()->id) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No puedes eliminar tu propia cuenta.',
            ]);

            return to_route('users.index');
        }

        $user->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario eliminado correctamente.',
        ]);

        return to_route('users.index');
    }
}
