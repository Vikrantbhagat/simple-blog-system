<?php

// app/Http/Controllers/DashboardController.php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
public function index(Request $request)
{
    $query = Post::query();

    // Search
    if ($request->has('query') && $request->query('query') != '') {
        $query->where('title', 'like', '%'.$request->query('query').'%')
              ->orWhere('body', 'like', '%'.$request->query('query').'%');
    }

    // Filter by Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter by Category
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Filter by Tag
    if ($request->filled('tag')) {
        $query->where(function($q) use ($request) {
            $q->where('tags', 'like', '%'.$request->tag.'%');
        });
    }

    // Show published posts to everyone and drafts only to the author
    $query->where(function ($q) {
        $q->where('status', 'published')
          ->orWhere(function ($qq) {
              $qq->where('status', 'draft')
                 ->where('user_id', Auth::id());
          });
    });

    $posts = $query->latest()->paginate(9);

    // Get unique categories and tags for filters
    $categories = Post::select('category')->distinct()->pluck('category');
    $tags = Post::select('tags')->get()->flatMap(fn($t) => explode(',', $t->tags))->unique();

    return view('dashboard', compact('posts', 'categories', 'tags'));
}


}
