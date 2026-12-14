<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('user')->latest()->get();

        return view('blog.index', compact('blogs'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();

        return view('blog.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:'.User::class.',id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        Blog::create($data);

        return redirect()->route('blogs.index')->with('success', 'Blog published');
    }
}
