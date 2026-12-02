<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRoleRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $users = User::query()
            ->withCount('favorites')
            ->when($filters['q'] ?? null, function ($query, string $search) {
                $query->where(function ($matches) use ($search) {
                    $matches->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'filters'));
    }

    public function update(UserRoleRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        $newRole = $request->validated('role');

        DB::transaction(function () use ($user, $newRole) {
            $target = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($target->isAdmin() && $newRole !== 'admin') {
                $admins = User::query()->where('role', 'admin')->lockForUpdate()->get(['id']);

                if ($admins->count() <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'Admin terakhir tidak dapat diubah menjadi pengguna biasa.',
                    ]);
                }
            }

            $target->update(['role' => $newRole]);
        });

        return redirect()->route('admin.users.index')->with('status', 'Peran pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        DB::transaction(function () use ($user) {
            $target = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($target->isAdmin()) {
                $admins = User::query()->where('role', 'admin')->lockForUpdate()->get(['id']);

                if ($admins->count() <= 1) {
                    throw ValidationException::withMessages([
                        'user' => 'Admin terakhir tidak dapat dihapus.',
                    ]);
                }
            }

            $target->delete();
        });

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }
}
