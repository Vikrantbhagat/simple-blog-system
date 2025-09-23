<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewPostNotification;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
// use App\Mail\NewPostNotification;



class PostController extends Controller
{
public function index()
{
    // Get all posts of the logged-in user
    $posts = Post::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->paginate(5);

    // Get all unique categories and tags from posts
    $categories = Post::select('category')->distinct()->pluck('category');
    $tags = Post::select('tags')->distinct()->pluck('tags');

    return view('dashboard', compact('posts', 'categories', 'tags'));
}


    public function create()
    {
        // Predefined categories (hardcoded list)
        $categories = ['Technology', 'Lifestyle', 'Education', 'Health', 'Business'];
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'body'     => 'required',
            'category' => 'required|string',
            'status'   => 'required|in:draft,published',
        ]);

        $post = Post::create([
            'title'    => $request->title,
            'slug'     => Str::slug($request->title),
            'body'     => $request->body,
            'category' => $request->category,
            'status'   => $request->status,
            'user_id'  => auth()->id(),
            'views'    => 0,
        ]);
    // Send notification to admin (or all users)
    try {
        $adminEmail = "admin@example.com"; // change to real admin email
        Mail::to($adminEmail)->send(new NewPostNotification($post));
        Log::info("New post notification sent", ['post_id' => $post->id]);
    } catch (\Exception $e) {
        Log::error("Failed to send new post notification", ['error' => $e->getMessage()]);
    }

    return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

   // ✅ PostController.php

public function show(Post $post)
{
    // -----------------------------
    // Increment post views (only once per session)
    // -----------------------------
    $postKey = 'post_' . $post->id . '_viewed';
    if (!session()->has($postKey)) {
        $post->increment('views'); // Adds +1 view
        session()->put($postKey, true);
    }

    // -----------------------------
    // Load comments with user relationship
    // -----------------------------
    $post->load('comments.user');

    // -----------------------------
    // Comments Pagination & Sorting
    // -----------------------------
    $sort = request('sort', 'newest'); // default sort is newest

    $comments = $post->comments()
                     ->when($sort === 'oldest', fn($q) => $q->oldest())
                     ->when($sort === 'newest', fn($q) => $q->latest())
                     ->paginate(5) // 5 comments per page
                     ->withQueryString(); // keep sort query in pagination links

    // -----------------------------
    // Pass variables to the view
    // -----------------------------
    return view('posts.show', compact('post', 'comments', 'sort'));
}


    public function edit(Post $post)
    {
        if ($post->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return redirect()->route('dashboard')
                ->with('error', '❌ You are not authorized to edit this post.');
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'body'     => 'required',
            'category' => 'required|string',
            'status'   => 'required|in:draft,published',
        ]);

        $post->update([
            'title'    => $request->title,
            'slug'     => Str::slug($request->title),
            'body'     => $request->body,
            'category' => $request->category,
            'status'   => $request->status,
        ]);

return redirect()->route('users.profile', $post->user->id)
                 ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return redirect()->route('dashboard')
                ->with('error', '❌ You are not authorized to delete this post.');
        }

        $post->delete();
return redirect()->route('users.profile', $post->user->id)
                 ->with('success', 'Post deleted successfully!');
    }

    // ===================== API Methods =====================

    public function apiIndex()
    {
        $posts = Post::with('user', 'comments')->latest()->get();
        return response()->json([
            'success' => true,
            'data'    => $posts
        ], 200);
    }

    // GET /api/posts/{slug}
    public function apiShow(Post $post)
    {
        return response()->json([
            'success' => true,
            'data'    => $post->load('user', 'comments.user')
        ], 200);
    }

    // POST /api/posts
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'slug'    => 'required|string|unique:posts',
            'content' => 'required|string',
        ]);

        $post = Post::create([
            'user_id' => Auth::id(),
            'title'   => $validated['title'],
            'slug'    => $validated['slug'],
            'content' => $validated['content'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully!',
            'data'    => $post
        ], 201);
    }

    // PUT /api/posts/{post}
    public function apiUpdate(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title'   => 'sometimes|string|max:255',
            'slug'    => 'sometimes|string|unique:posts,slug,' . $post->id,
            'content' => 'sometimes|string',
        ]);

        $post->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully!',
            'data'    => $post
        ], 200);
    }

    // DELETE /api/posts/{post}
    public function apiDestroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully!'
        ], 200);
    }


public function search(Request $request)
{
    $query = $request->input('query');

    $posts = Post::where('title', 'LIKE', "%{$query}%")
        ->orWhere('body', 'LIKE', "%{$query}%")
        ->orWhere('tags', 'LIKE', "%{$query}%")
        ->orderBy('created_at', 'desc')
        ->paginate(6); // same as your index pagination

    return view('posts.index', compact('posts'));
}

public function archive($year, $month = null)
{
    $query = \App\Models\Post::whereYear('created_at', $year);

    if ($month) {
        $query->whereMonth('created_at', $month);
    }

    $posts = $query->orderBy('created_at', 'desc')->paginate(6);

    return view('posts.archive', compact('posts', 'year', 'month'));
}



}
