<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['category', 'user'])
            ->withCount('comments')
            ->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create', [
            'article' => new Article(),
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(ArticleRequest $request)
    {
        $data = $request->validated();

        $article = Article::create([
            'user_id' => auth()->id(),
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'content' => $data['content'],
             'cover_image' => $request->hasFile('cover_image')
                ? $request->file('cover_image')->store('covers', 'public') : null,
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published' ? now() : null,

        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        Gate::authorize('update', $article);
        return view('articles.edit', [
            'article' => $article,
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function update(ArticleRequest $request, Article $article)
    {
        Gate::authorize('update', $article);
        $data = $request->validated();

        $coverPath = $article->cover_image;

        // 1. Hapus gambar kalau checkbox dicentang
        if ($request->boolean('remove_cover') && $coverPath) {
            Storage::disk('public')->delete($coverPath);
            $coverPath = null;
        }

        // 2. Ganti gambar kalau ada file baru
        if ($request->hasFile('cover_image')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('covers', 'public');
        }

        $article->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $article->title === $data['title']
                ? $article->slug
                : $this->uniqueSlug($data['title'], $article->id),
            'content' => $data['content'],
            'cover_image' => $coverPath,
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published'
                ? ($article->published_at ?? now())
                : null,
        ]);

        $article->tags()->sync($data['tags'] ?? []);

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);
        if ($article->cover_image) {
            Storage::disk('public')->delete($article->cover_image);
        }

        $article->delete();

        return redirect()->route('articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}