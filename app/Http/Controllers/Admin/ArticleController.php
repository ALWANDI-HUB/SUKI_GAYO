<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:articles,slug',
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'nullable|string',
            'category'         => 'nullable|string|max:100',
            'status'           => 'required|in:draft,published,archived',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at'     => 'nullable|date',
            'featured_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }

        // Auto set published_at when publishing
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $article = Article::create($data);

        // Gallery images
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('articles/gallery', 'public');
                ArticleImage::create([
                    'article_id' => $article->id,
                    'path'       => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.articles.index')
            ->with('success', "Artikel \"{$article->title}\" berhasil ditambahkan.");
    }

    public function show(Article $article)
    {
        $article->load('images');
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $article->load('images');
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:articles,slug,' . $article->id,
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'nullable|string',
            'category'         => 'nullable|string|max:100',
            'status'           => 'required|in:draft,published,archived',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at'     => 'nullable|date',
            'featured_image'   => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'gallery'          => 'nullable|array',
            'gallery.*'        => 'image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('featured_image')) {
            // Delete old featured image
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }

        if ($data['status'] === 'published' && empty($data['published_at']) && empty($article->published_at)) {
            $data['published_at'] = now();
        }

        $article->update($data);

        if ($request->hasFile('gallery')) {
            $maxOrder = $article->images()->max('sort_order') ?? -1;
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('articles/gallery', 'public');
                ArticleImage::create([
                    'article_id' => $article->id,
                    'path'       => $path,
                    'sort_order' => $maxOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.articles.edit', $article)
            ->with('success', "Artikel \"{$article->title}\" berhasil diperbarui.");
    }

    public function destroy(Article $article)
    {
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }
        foreach ($article->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function deleteImage(Article $article, ArticleImage $image)
    {
        if ($image->article_id !== $article->id) {
            abort(403);
        }
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
