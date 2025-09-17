<?php

// app/Http/Controllers/DashboardController.php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(6);
        $user = Auth::user(); // could be null for guests

        return view('dashboard', compact('posts', 'user'));
    }
}
