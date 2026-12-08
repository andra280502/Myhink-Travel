<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function publicIndex(): View
    {
        $posts = BlogPost::with('author')->latest('id')->get();
        return view('blog.index', compact('posts'));
    }

    public function index(): View
    {
        $posts = BlogPost::with('author')->latest('id')->get();
        return view('admin.blog', compact('posts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
        ]);

        BlogPost::create([
            'user_id' => Auth::id(),
            'title' => $data['title'],
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Artikel Travel Blog berhasil dipublikasikan.');
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $blogPost->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
