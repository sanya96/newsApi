<?php
declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\User;

interface UserServiceInterface
{
    public function updateProfile(User $user, array $data): User;
}
