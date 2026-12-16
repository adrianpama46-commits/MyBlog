<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $blogs = Blog::with('user', 'category')
            ->when($request->q, fn ($query, $q) => $query->where('title', 'like', "%$q%"))
            ->when($request->user_id, fn ($query, $id) => $query->where('user_id', $id))
            ->when($request->category_id, fn ($query, $id) => $query->where('category_id', $id))
            ->when($request->tag, fn ($query, $id) => $query->whereHas('tags', fn ($q) => $q->where('tags.id', $id)))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blog.index', compact('blogs', 'users', 'categories'));
    }

    public function create()
    {
        return $this->form(new Blog);
    }

    public function edit(Blog $blog)
    {
        return $this->form($blog);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Blog, 'Blog published');
    }

    public function update(Request $request, Blog $blog)
    {
        return $this->save($request, $blog, 'Blog updated');
    }

    public function show(Blog $blog)
    {
        $comments = $blog->comments()->with('user')->latest()->get();
        $users = User::orderBy('name')->get();

        return view('blog.show', compact('blog', 'comments', 'users'));
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to Trash');
    }

    private function form(Blog $blog)
    {
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blog.form', compact('blog', 'users', 'categories', 'tags'));
    }

    private function save(Request $request, Blog $blog, $message)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('user', 'id')->whereNull('deleted_at')],
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'body' => 'required|string|max:20000',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ]);

        $sanitizer = new HtmlSanitizer((new HtmlSanitizerConfig())->allowSafeElements()->withMaxInputLength(-1));
        $data['body'] = $sanitizer->sanitize($data['body']);

        $blog->fill($data)->save();
        $blog->tags()->sync($request->input('tags', []));

        return redirect()->route('blogs.show', $blog)->with('success', $message);
    }
}
