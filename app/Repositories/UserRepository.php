<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function search(?string $term = null, ?int $roleId = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $term = trim((string) $term);

        return $this->model->newQuery()
            ->with('role')
            ->when($term !== '', function ($query) use ($term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when($roleId, fn ($query) => $query->where('role_id', $roleId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage);
    }

    public function setStatus(int $id, string $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function resetPassword(int $id, string $password)
    {
        return $this->update($id, ['password' => $password]);
    }

    public function countByStatus(): array
    {
        $counts = $this->model->newQuery()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => (int) $counts->sum(),
            'active' => (int) ($counts[User::STATUS_ACTIVE] ?? 0),
            'inactive' => (int) ($counts[User::STATUS_INACTIVE] ?? 0),
        ];
    }
}
