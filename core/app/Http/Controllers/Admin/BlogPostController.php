<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Blog Posts';

        $categories = BlogCategory::orderBy('name')->get();

        $posts = BlogPost::with('category')
            ->when($request->category, function ($query) use ($request) {
                return $query->where('blog_category_id', $request->category);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('backend.frontend.blog_posts.index', compact('pageTitle', 'posts', 'categories'));
    }

    public function create()
    {
        $pageTitle = 'Create Blog Post';

        $categories = BlogCategory::orderBy('name')->get();

        return view('backend.frontend.blog_posts.create', compact('pageTitle', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $image = null;

        if ($request->hasFile('image')) {
            $image = uploadImage($request->image, filePath('blog'));
        }

        BlogPost::create([
            'blog_category_id' => $request->blog_category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->slug) ?: Str::random(10),
            'image' => $image,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        $notify[] = ['success', __('Blog Post Created Successfully')];

        return redirect()->route('admin.blog.post.index')->withNotify($notify);
    }

    public function edit(BlogPost $blogPost)
    {
        $pageTitle = 'Edit Blog Post';

        $categories = BlogCategory::orderBy('name')->get();

        return view('backend.frontend.blog_posts.edit', compact('pageTitle', 'blogPost', 'categories'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $image = $blogPost->image;

        if ($request->hasFile('image')) {
            $image = uploadImage($request->image, filePath('blog'), null, $blogPost->image);
        }

        $blogPost->update([
            'blog_category_id' => $request->blog_category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->slug) ?: Str::random(10),
            'image' => $image,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        $notify[] = ['success', __('Blog Post Updated Successfully')];

        return redirect()->route('admin.blog.post.index')->withNotify($notify);
    }

    public function delete(BlogPost $blogPost)
    {
        if ($blogPost->image) {
            @unlink(filePath('blog') . '/' . $blogPost->image);
        }

        $blogPost->delete();

        $notify[] = ['success', __('Blog Post Deleted Successfully')];

        return redirect()->route('admin.blog.post.index')->withNotify($notify);
    }
}
