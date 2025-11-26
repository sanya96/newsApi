<?php
declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\News;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NewsServiceInterface
{
    public function create(User $user, array $data): News;

    public function update(News $news, array $data): News;

    public function delete(News $news): void;

    public function listPublic(array $filters): LengthAwarePaginator;

    public function listUser(User $user, array $filters): LengthAwarePaginator;
}
