<?php

namespace App\Http\Controllers;

use App\Interfaces\RoleRepositoryInterface;
use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function __construct(
        private UserRepositoryInterface $repo,
        private RoleRepositoryInterface $roles,
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'role' => 'nullable|integer',
            'status' => ['nullable', Rule::in(User::STATUSES)],
        ]);

        $items = $this->repo
            ->search($filters['q'] ?? null, isset($filters['role']) ? (int) $filters['role'] : null, $filters['status'] ?? null)
            ->withQueryString();

        $roles = $this->roles->all()->sortBy('name')->values();
        $stats = $this->repo->countByStatus();
        $statuses = User::STATUSES;

        return view('accounts.index', compact('items', 'roles', 'stats', 'statuses', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('create', [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'nullable|integer|exists:roles,id',
            'status' => ['required', Rule::in(User::STATUSES)],
        ]);

        $this->repo->create($data);

        return back()->with('status', "Account for {$data['name']} created.");
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validateWithBag('edit', [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'role_id' => 'nullable|integer|exists:roles,id',
            'status' => ['required', Rule::in(User::STATUSES)],
        ]);

        if ($this->isSelf($id) && $data['status'] !== User::STATUS_ACTIVE) {
            return back()->withErrors(['status' => 'You cannot deactivate your own account.'], 'edit')->withInput();
        }

        $user = $this->repo->update($id, $data);

        return back()->with('status', "Account for {$user->name} updated.");
    }

    public function destroy(int $id)
    {
        if ($this->isSelf($id)) {
            return back()->with('status', 'You cannot delete your own account.');
        }

        $name = $this->repo->find($id)->name;
        $this->repo->delete($id);

        return back()->with('status', "Account for {$name} deleted.");
    }

    public function toggleStatus(int $id)
    {
        if ($this->isSelf($id)) {
            return back()->with('status', 'You cannot deactivate your own account.');
        }

        $user = $this->repo->find($id);
        $next = $user->isActive() ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
        $this->repo->setStatus($id, $next);

        return back()->with('status', "{$user->name} is now {$next}.");
    }

    public function resetPassword(Request $request, int $id)
    {
        $data = $request->validateWithBag('reset', [
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $this->repo->resetPassword($id, $data['password']);

        return back()->with('status', "Password for {$user->name} has been reset.");
    }

    private function isSelf(int $id): bool
    {
        return (int) auth()->id() === $id;
    }
}
