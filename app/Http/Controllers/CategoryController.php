<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;   // 👈 Correct namespace
use App\Models\Category;
use App\Models\Post;


class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = ['Technology', 'Lifestyle', 'Business', 'Education', 'Health', 'Travel'];

        $selectedCategory = $request->category;

        $query = Post::query();

        if ($selectedCategory && in_array($selectedCategory, $categories)) {
            $query->where('category', $selectedCategory);
        }

        $posts = $query->latest()->paginate(6);

        return view('categories.index', compact('categories', 'posts', 'selectedCategory'));
    }


    public function show($id)
    {
        $category = Category::with('posts.user')->findOrFail($id);
        return view('categories.show', compact('category'));
    }
}
