<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PostController extends Controller
{
    use AuthorizesRequests;
    

        public function index(Request $request)
        {
            $query = Post::with(['category', 'user']);

            // Author can see only own posts
            if (auth()->user()->role === 'author') {
                $query->where('user_id', auth()->id());
            }

            // Search
            if ($request->filled('search')) {
                $query->where('title', 'like', '%' . $request->search . '%');
            }

            // Category Filter
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Status Filter
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Author Filter - Admin only
            if (auth()->user()->role === 'admin' && $request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $posts = $query->latest()->paginate(10)->withQueryString();

            $categories = Category::all();
            $authors = User::whereIn('role', ['admin', 'author'])->get();

            $totalPosts = Post::when(
                auth()->user()->role === 'author',
                fn($q) => $q->where('user_id', auth()->id())
            )->count();

            return view('dashboard.posts.index', compact(
                'posts',
                'categories',
                'authors',
                'totalPosts'
            ));
        }
           

    public function create()
    {

        $this->authorize('create', Post::class);
        $categories = Category::all();
        $tags = Tag::all();

        return view('dashboard.posts.create', compact('categories', 'tags'));
    }


    /**
     * Store a newly created resource in storage.
     */
     public function store(StorePostRequest $request)
    {
        $this->authorize('create', Post::class);
        // Get validated data
        $validated = $request->validated();

        // Generate unique slug
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Upload post image
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // Create post
        $post = Post::create([
            'user_id'      => auth()->id(),
            'category_id'  => $validated['category_id'] ?? null,
            'title'        => $validated['title'],
            'slug'         => $slug,
            'content'      => $validated['content'],
            'image'        => $imagePath,
            'status'       => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        // Attach selected tags
        $post->tags()->sync($validated['tags'] ?? []);

        // Redirect with success message
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Only published posts can be viewed
        abort_unless(
            $post->status === 'published' &&
            $post->published_at !== null &&
            $post->published_at <= now(),
            404
        );

        // Load related data
       $post->load(['category', 'user', 'tags', 'comments.user']);

       return view('pages.show', compact('post'));
    }
    /**
     * Show the form for editing the specified resource.
     */
     public function edit(Post $post)
    {
        $this->authorize('update', $post);
        // Get all categories
        $categories = Category::all();

        // Get all tags
        $tags = Tag::all();

        // Load post's existing tags
        $post->load('tags');

        return view('dashboard.posts.edit', compact(
            'post',
            'categories',
            'tags'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $validated = $request->validated();

        // Generate unique slug
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;

        while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists())
        {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Keep existing image
        $imagePath = $post->image;

        // Upload new image if selected
        if ($request->hasFile('image')) {

            // Delete old image
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }

            $imagePath = $request->file('image')->store('posts', 'public');
        }

        // Update post
        $post->update([
            'category_id'  => $validated['category_id'] ?? null,
            'title'        => $validated['title'],
            'slug'         => $slug,
            'content'      => $validated['content'],
            'image'        => $imagePath,
            'status'       => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($post->published_at ?? now())
                : null,
        ]);

        // Update selected tags
        $post->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {

         $this->authorize('delete', $post);
        // Delete post image from storage
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        // Delete post record
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }


}
