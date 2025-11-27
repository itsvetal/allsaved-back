<?php

namespace App\Modules\Post\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Modules\Post\Http\Requests\API\V1\PostRequest;
use App\Modules\Post\Http\Resources\API\V1\PostResource;
use App\Modules\Post\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        $query = Post::with('user:id,name');

        $query->when($request->filled('search'), function ($q) use($request) {
            $q->where('title', 'like', "%{$request->search}%")
                ->orWhere('content', 'like', "%{$request->search}%");
        });

        $posts = $query->paginate(10);
        foreach ($posts as $post) {
            $post->thumbnail = asset('storage/thumbnails/' . $post->thumbnail);
        }

        return response()->json($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            $validated['thumbnail'] = $thumbnailPath;
        }

        $post = auth()->user()->posts()->create($validated);
        return response()->json([
            'post' => PostResource::make($post),
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Post $post): \Illuminate\Http\JsonResponse
    {
        return response()->json(['post' => PostResource::make($post)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post): \Illuminate\Http\JsonResponse
    {
        if ($post->user_id !== auth()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            $validated['thumbnail'] = $thumbnailPath;
        }

        $post->update($validated);
        return response()->json(['post' => PostResource::make($post)]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): \Illuminate\Http\JsonResponse
    {
        if ($post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnal);
        }

        $post->delete();

        return response()->json(['message' => 'Post is deleted']);
    }
}
