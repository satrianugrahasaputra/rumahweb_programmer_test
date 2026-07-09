<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * User Controller
 *
 * Full CRUD operations for user management.
 * All endpoints require JWT authentication.
 * Uses Service Layer for business logic and Form Requests for validation.
 */
class UserController extends Controller
{
    use ApiResponse;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Display a paginated listing of users.
     *
     * Supports query parameters:
     *  - search:     Search by name or email
     *  - name:       Filter by name
     *  - email:      Filter by email
     *  - sort_by:    Sort column (id, name, email, created_at, updated_at)
     *  - sort_order: Sort direction (asc, desc)
     *  - per_page:   Items per page (max 100)
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'name', 'email', 'sort_by', 'sort_order', 'per_page']);

        $users = $this->userService->getAllUsers($filters);

        return response()->json([
            'success' => true,
            'message' => 'Users retrieved successfully.',
            'data' => UserResource::collection($users),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ],
            'links' => [
                'first' => $users->url(1),
                'last' => $users->url($users->lastPage()),
                'prev' => $users->previousPageUrl(),
                'next' => $users->nextPageUrl(),
            ],
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());

        return $this->successResponse(
            new UserResource($user),
            'User created successfully.',
            201
        );
    }

    /**
     * Display the specified user.
     *
     * Uses Laravel Route Model Binding.
     */
    public function show(User $user): JsonResponse
    {
        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully.'
        );
    }

    /**
     * Update the specified user.
     *
     * Uses Laravel Route Model Binding.
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $updatedUser = $this->userService->updateUser($user, $request->validated());

        return $this->successResponse(
            new UserResource($updatedUser),
            'User updated successfully.'
        );
    }

    /**
     * Soft delete the specified user.
     *
     * Uses Laravel Route Model Binding.
     */
    public function destroy(User $user): JsonResponse
    {
        $this->userService->deleteUser($user);

        return $this->successResponse(null, 'User deleted successfully.');
    }

    /**
     * Display a listing of soft-deleted (trashed) users.
     */
    public function trashed(): JsonResponse
    {
        $users = $this->userService->getTrashedUsers();

        return $this->successResponse(
            UserResource::collection($users),
            'Trashed users retrieved successfully.'
        );
    }

    /**
     * Restore a soft-deleted user.
     */
    public function restore(int $id): JsonResponse
    {
        $user = $this->userService->restoreUser($id);

        return $this->successResponse(
            new UserResource($user),
            'User restored successfully.'
        );
    }
}
