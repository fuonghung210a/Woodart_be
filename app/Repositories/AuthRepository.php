<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Create a new user
     */
    public function createUser(array $data): User
    {
        return $this->model->create($data);
    }

    /**
     * Update user's email verification timestamp
     */
    public function markEmailAsVerified(int $userId): bool
    {
        return $this->model->where('id', $userId)
            ->update(['email_verified_at' => now()]);
    }
}
