<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateOwnProfileRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = Gate::allows('manage-users')
            ? User::query()->orderBy('name')->paginate(20)
            : User::query()->whereKey($request->user()->getKey())->paginate(20);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::query()->create($request->safe()->only(['name', 'email', 'password']));
        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', $user->name.' was added successfully.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->ensureCanManage($request, $user);

        return view('admin.users.edit', [
            'user' => $user,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', $user->name.' was updated successfully.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', $user->name.' was deleted successfully.');
    }

    public function account(Request $request): View
    {
        return view('admin.users.account', [
            'user' => $request->user(),
        ]);
    }

    public function updateAccount(UpdateOwnProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Your account details were updated successfully.');
    }

    private function ensureCanManage(Request $request, User $user): void
    {
        abort_unless(
            $request->user()->can('manage-users') || $request->user()->is($user),
            403,
        );
    }
}
