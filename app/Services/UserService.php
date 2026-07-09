<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * User Service
 *
 * Encapsulates all user-related business logic, keeping controllers thin.
 * Supports pagination, search, sorting, filtering, and soft delete operations.
 */
class UserService
{
    /**
     * Get a paginated list of users with optional search, sort, and filter.
     *
     * Query parameters:
     *  - search:   Search by name or email (partial match)
     *  - sort_by:  Column to sort by (default: created_at)
     *  - sort_order: asc or desc (default: desc)
     *  - per_page: Items per page (default: 15, max: 100)
     *
     * @param  array<string, mixed>  $filters
     */
    public function getAllUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::query();

        // Search by name or email
        if (! empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Filter by name (exact or partial)
        if (! empty($filters['name'])) {
            $query->where('name', 'LIKE', "%{$filters['name']}%");
        }

        // Filter by email (exact or partial)
        if (! empty($filters['email'])) {
            $query->where('email', 'LIKE', "%{$filters['email']}%");
        }

        // Sorting
        $sortBy = in_array($filters['sort_by'] ?? '', ['id', 'name', 'email', 'created_at', 'updated_at'])
            ? $filters['sort_by']
            : 'created_at';
        $sortOrder = in_array($filters['sort_order'] ?? '', ['asc', 'desc'])
            ? $filters['sort_order']
            : 'desc';

        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = min((int) ($filters['per_page'] ?? 15), 100);

        return $query->paginate($perPage);
    }

    /**
     * Find a user by ID.
     *
     *
     * @throws ModelNotFoundException
     */
    public function getUserById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Create a new user.
     *
     * Password hashing is handled automatically by the User model's
     * 'password' => 'hashed' cast.
     *
     * @param  array<string, mixed>  $data
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
    }

    /**
     * Update an existing user.
     *
     * Only updates fields that are present in the data array.
     * Password is re-hashed automatically if provided.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateUser(User $user, array $data): User
    {
        $fillable = [];

        if (isset($data['name'])) {
            $fillable['name'] = $data['name'];
        }

        if (isset($data['email'])) {
            $fillable['email'] = $data['email'];
        }

        if (! empty($data['password'])) {
            $fillable['password'] = $data['password'];
        }

        $user->update($fillable);

        return $user->fresh();
    }

    /**
     * Soft delete a user.
     */
    public function deleteUser(User $user): ?bool
    {
        return $user->delete();
    }

    /**
     * Get all soft-deleted (trashed) users.
     */
    public function getTrashedUsers(): Collection
    {
        return User::onlyTrashed()->latest('deleted_at')->get();
    }

    /**
     * Restore a soft-deleted user.
     *
     *
     * @throws ModelNotFoundException
     */
    public function restoreUser(int $id): User
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return $user;
    }
}
