<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\News;
use App\Models\User;
use App\Services\Contracts\NewsServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class NewsService implements NewsServiceInterface
{
    /**
     * @throws Throwable
     */
    public function create(User $user, array $data): News
    {
        return DB::transaction(function () use ($user, $data) {
            $blocks = $data['blocks'] ?? [];
            unset($data['blocks']);

            if (!empty($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $data['image']->store('news', 'public');
            }

            $news = $user->news()->create($data);

            if ($blocks) {
                $this->saveBlocks($news, $blocks);
            }

            return $news->load(['blocks', 'author']);
        });
    }

    /**
     * @throws Throwable
     */
    public function update(News $news, array $data): News
    {
        return DB::transaction(function () use ($news, $data) {

            $blocks = $data['blocks'] ?? null;
            unset($data['blocks']);

            if (!empty($data['image']) && $data['image'] instanceof UploadedFile) {
                if ($news->image) {
                    Storage::disk('public')->delete($news->image);
                }

                $data['image'] = $data['image']->store('news', 'public');
            } else {
                unset($data['image']);
            }

            $news->update($data);

            if ($blocks !== null) {
                $this->saveBlocks($news, $blocks);
            }

            return $news->load(['blocks', 'author']);
        });
    }

    /**
     * @throws Throwable
     */
    public function delete(News $news): void
    {
        DB::transaction(function () use ($news) {
            if ($news->image) Storage::disk('public')->delete($news->image);

            foreach ($news->blocks as $block) {
                if ($block->image) Storage::disk('public')->delete($block->image);
            }

            $news->delete();
        });
    }

    public function listPublic(array $filters): LengthAwarePaginator
    {
        $query = News::with(['blocks', 'author'])->where('is_published', true);
        $this->applyFilters($query, $filters);

        return $query->latest()->paginate(10);
    }

    public function listUser(User $user, array $filters): LengthAwarePaginator
    {
        $query = $user->news()->getQuery()->with(['blocks', 'author']);
        $this->applyFilters($query, $filters);

        return $query->latest()->paginate(10);
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['search'])) {
            $query->where(fn($q) => $q->where('title', 'like', "%{$filters['search']}%")
                ->orWhere('short_description', 'like', "%{$filters['search']}%")
            );
        }
    }

    private function saveBlocks(News $news, array $blocks): void
    {
        foreach ($blocks as $blockData) {
            if (!empty($blockData['id'])) {
                $block = $news->blocks()
                    ->where('id', (int)$blockData['id'])
                    ->first();

                if ($block) {
                    if (($blockData['type'] ?? null) === 'text') {
                        unset($blockData['image']);
                    }

                    $block->update($blockData);
                }

                continue;
            }

            $news->blocks()->create($blockData);
        }
    }
}
