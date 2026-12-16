<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function index(): View
    {
        $deletedUsers = User::onlyTrashed()
            ->latest('deleted_at')
            ->get();
        $deletedBlogs = Blog::onlyTrashed()
            ->with(['user' => fn ($query) => $query->withTrashed()])
            ->latest('deleted_at')
            ->get();
        return view('trash.index', compact('deletedUsers', 'deletedBlogs'));
    }
    public function restoreUser(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('trash.index')
            ->with('success', "User \"{$user->name}\" has been restored.");
    }
    public function forceDeleteUser(int $id): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $name = $user->name;
        $user->forceDelete();
        return redirect()->route('trash.index')
            ->with('success', "User \"{$name}\" has been permanently deleted.");
    }
    public function restoreBlog(int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();
        return redirect()->route('trash.index')
            ->with('success', "Blog \"{$blog->title}\" has been restored.");
    }
    public function forceDeleteBlog(int $id): RedirectResponse
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $title = $blog->title;
        $blog->forceDelete();
        return redirect()->route('trash.index')
            ->with('success', "Blog \"{$title}\" has been permanently deleted.");
    }
}