<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\StatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::orderByDesc('last_activity')
            ->with('roles:id,name')
            ->when(
                $request->get('name'),
                fn ($query, $value) => $query->where('name', 'like', "%{$value}%")
            )
            ->when(
                $request->get('status'),
                fn ($query, $value) => $query->where('status', $value)
            )
            ->when(
                $request->get('role'),
                fn ($query, $value) => $query->whereHas('roles', function ($query) use ($value) {
                    $query->where('name', $value);
                })
            )
            ->paginate();

        $roles = Role::all(['id', 'name']);

        return Inertia::render('dashboard/user/user-index', [
            'users' => $users,
            'roles' => $roles,
            'status' => StatusEnum::cases(),
            'resetPasswordUrlIndex' => Inertia::optional(function () use ($request) {
                return URL::temporarySignedRoute(
                    'reset-password.index',
                    now()->addMinutes(30),
                    ['username' => $request->get('username')]
                );
            }),
        ]);
    }

    public function show(User $user): Response
    {
        return Inertia::render('dashboard/user/user-show', [
            'user' => $user,
            'assigned_loans' => $user->assignedLoans()
                ->with(['entidades:id,name,identification_number,phone', 'payments'])
                ->latest()
                ->paginate(10, ['*'], 'assigned_loans_page'),

            'payments' => $user->payments()
                ->with(['entidades'])
                ->orderByDesc('paid_at')
                ->paginate(10, ['*'], 'payments_page'),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        $user->syncRoles($request->get('role'));

        return back();
    }
}
