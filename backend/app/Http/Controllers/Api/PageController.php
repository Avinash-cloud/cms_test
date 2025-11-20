<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Http\Resources\PageResource;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use Carbon\Carbon;

class PageController extends Controller
{
    // GET /api/pages
    public function index()
    {
        return PageResource::collection(Page::latest()->paginate(20));
    }

    // POST /api/pages
    public function store(StorePageRequest $request)
    {
        $data = $request->validated();

        // Fix published_at format (ISO → MySQL)
        if (!empty($data['is_published'])) {
            $data['published_at'] = !empty($data['published_at'])
                ? Carbon::parse($data['published_at'])->format('Y-m-d H:i:s')
                : now();
        } else {
            $data['published_at'] = null;
        }

        $page = Page::create($data);
        return new PageResource($page);
    }

    // GET /api/pages/{page}
    public function show(Page $page)
    {
        return new PageResource($page);
    }

    // PUT/PATCH /api/pages/{page}
    public function update(UpdatePageRequest $request, Page $page)
    {
        $data = $request->validated();

        // Fix published_at format (ISO → MySQL)
        if (!empty($data['is_published'])) {
            $data['published_at'] = !empty($data['published_at'])
                ? Carbon::parse($data['published_at'])->format('Y-m-d H:i:s')
                : now();
        } else {
            $data['published_at'] = null;
        }

        $page->update($data);
        return new PageResource($page);
    }

    // DELETE /api/pages/{page}
    public function destroy(Page $page)
    {
        $page->delete();
        return response()->json(['message' => 'Page deleted successfully']);
    }
}
