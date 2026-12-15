<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface extends RepositoryInterface
{
    // Add User-specific method signatures here.

    /**
     * Paginated list of users (with role) filtered by name/email, role and status.
     */
    public function search(?string $term = null, ?int $roleId = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Set a user's status to Active or Inactive.
     */
    public function setStatus(int $id, string $status);

    /**
     * Replace a user's password (hashed by the User model cast).
     */
    public function resetPassword(int $id, string $password);

    /**
     * Account totals for the summary cards: ['total' => int, 'active' => int, 'inactive' => int].
     */
    public function countByStatus(): array;
}
