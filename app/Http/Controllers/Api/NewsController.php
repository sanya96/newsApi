<?php
declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Http\Resources\NewsResource;
use App\Models\News;
use App\Services\Contracts\NewsServiceInterface;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewsController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private readonly NewsServiceInterface $newsService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return NewsResource::collection(
            $this->newsService->listPublic($request->all())
        );
    }

    public function show(News $news): NewsResource
    {
        if (!$news->is_published) {
            abort(404);
        }

        return new NewsResource(
            $news->load('blocks', 'author')
        );
    }

    public function userIndex(Request $request): AnonymousResourceCollection
    {
        return NewsResource::collection(
            $this->newsService->listUser($request->user(), $request->all())
        );
    }

    public function store(StoreNewsRequest $request): NewsResource
    {
        return new NewsResource(
            $this->newsService->create(
                $request->user(),
                $request->validated()
            )
        );
    }

    public function userShow(News $news): NewsResource
    {
        $this->authorize('view', $news);

        return new NewsResource(
            $news->load('blocks', 'author')
        );
    }

    public function update(UpdateNewsRequest $request, News $news): NewsResource
    {
        $this->authorize('update', $news);

        return new NewsResource(
            $this->newsService->update($news, $request->validated())
        );
    }

    public function destroy(News $news): JsonResponse
    {
        $this->authorize('delete', $news);

        $this->newsService->delete($news);

        return response()->json([
            'message' => 'News deleted'
        ]);
    }
}
