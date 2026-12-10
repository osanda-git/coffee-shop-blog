<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function home()
    {
        $posts = Post::published()->latest('published_at')->take(5)->get();

        return view('home', [
            'featured' => $posts->first(),
            'latest'   => $posts->slice(1)->values(),
        ]);
    }

    public function index(Request $request)
    {
        $category = $request->string('category')->toString();

        $posts = Post::published()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        $categories = Post::published()->distinct()->orderBy('category')->pluck('category');

        return view('blog.index', compact('posts', 'categories', 'category'));
    }

    public function show(Post $post)
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        $related = Post::published()
            ->whereKeyNot($post->id)
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }
}
