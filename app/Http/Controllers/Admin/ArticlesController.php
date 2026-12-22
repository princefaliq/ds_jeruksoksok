<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ArticlesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     // ============================================================
    // Konfigurasi ukuran gambar
    // ============================================================
    // File utama (thumbnail website) — tajam, 16:9
    protected const MAIN_WIDTH   = 1200;
    protected const MAIN_HEIGHT  = 675;
    protected const MAIN_QUALITY = 90;

    // File OG (share sosmed) — kecil, < 300KB, 1.91:1
    protected const OG_WIDTH   = 1200;
    protected const OG_HEIGHT  = 630;
    protected const OG_QUALITY = 80;
    public function index()
    {
        $articles = Article::query()
            ->with([
                'user:id,name',
                'category:id,name',
                'tags:id,name,slug',
            ])
            ->when(request('search'), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when(request('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->when(request('category_id'), function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        // Untuk dropdown filter kategori
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]);

        return Inertia::render('articles/Index', [
            'articles'   => $articles,
            'categories' => $categories,
            'filters'    => [
                'search'      => request('search'),
                'status'      => request('status'),
                'category_id' => request('category_id'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]);

        $tags = Tag::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->name]);

        return Inertia::render('articles/Create', [
            'categories' => $categories,
            'tags'       => $tags,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest  $request)
    {
        $validated = $request->validated();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->processThumbnail($request->file('thumbnail'));
        }

        $publishedAt = $validated['published_at'] ?? null;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $article = Article::create([
            'user_id'      => Auth::id(),
            'category_id'  => $validated['category_id'] ?? null,
            'title'        => $validated['title'],
            'slug'         => $this->generateUniqueSlug($validated['title']),
            'content'      => $validated['content'],
            'thumbnail'    => $thumbnailPath,
            'figcaption'   => $validated['figcaption'] ?? null,   // ⬅️ TAMBAH
            'status'       => $validated['status'],
            'published_at' => $publishedAt,
            'is_featured'  => $validated['is_featured'] ?? false,
        ]);

        if (!empty($validated['tags'])) {
            $article->tags()->sync($validated['tags']);
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]);

        $tags = Tag::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($t) => ['id' => $t->id, 'name' => $t->name]);

        return Inertia::render('articles/Edit', [
            'article' => [
                'id'            => $article->id,
                'title'         => $article->title,
                'slug'          => $article->slug,
                'category_id'   => $article->category_id,
                'tags'          => $article->tags->pluck('id')->toArray(),
                'content'       => $article->content,
                'thumbnail_url' => $article->thumbnail_url,
                'og_image_url'  => $article->og_image_url,
                'figcaption'    => $article->figcaption,             // ⬅️ TAMBAH
                'status'        => $article->status,
                'published_at'  => $article->published_at?->format('Y-m-d\TH:i'),
                'is_featured'   => $article->is_featured,
            ],
            'categories' => $categories,
            'tags'       => $tags,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $validated = $request->validated();

        // Handle thumbnail
        $thumbnailPath = $article->thumbnail;

        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnailFiles($article->thumbnail);
            $thumbnailPath = $this->processThumbnail($request->file('thumbnail'));
        }

        // Handle published_at
        $publishedAt = $validated['published_at'] ?? null;
        if ($validated['status'] === 'published' && !$publishedAt && !$article->published_at) {
            $publishedAt = now();
        } elseif ($validated['status'] === 'draft') {
            $publishedAt = null;
        } elseif (!$publishedAt && $article->published_at) {
            $publishedAt = $article->published_at;
        }

        $article->update([
            'category_id'  => $validated['category_id'] ?? null,
            'title'        => $validated['title'],
            'slug'         => $article->title !== $validated['title']
                ? $this->generateUniqueSlug($validated['title'], $article->id)
                : $article->slug,
            'content'      => $validated['content'],
            'thumbnail'    => $thumbnailPath,
            'figcaption'   => $validated['figcaption'] ?? null,   // ⬅️ TAMBAH
            'status'       => $validated['status'],
            'published_at' => $publishedAt,
            'is_featured'  => $validated['is_featured'] ?? false,
        ]);

        $article->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $this->deleteThumbnailFiles($article->thumbnail);

        $article->tags()->detach();
        $article->delete(); // soft delete

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article deleted successfully.');
    }
    public function toggleFeatured(Article $article)
    {
        $article->update(['is_featured' => !$article->is_featured]);

        return back()->with('success', 'Featured status updated.');
    }
    public function toggleStatus(Article $article)
{
    $newStatus = $article->status === 'published' ? 'draft' : 'published';

    $data = ['status' => $newStatus];

    // Kalau publish dan belum pernah publish, set published_at
    if ($newStatus === 'published' && !$article->published_at) {
        $data['published_at'] = now();
    }

    // Kalau balik ke draft, hapus published_at (opsional)
    if ($newStatus === 'draft') {
        $data['published_at'] = null;
    }

    $article->update($data);

    return back()->with('success', 'Status berhasil diubah menjadi ' . $newStatus . '.');
}
     // ============================================================
    // HELPER: Process Thumbnail
    // ============================================================
    /**
     * Generate 2 file:
     * - abc123.jpg     : 1200×675, q=90 → thumbnail website
     * - og_abc123.jpg  : 1200×630, q=80 → OG untuk sosmed
     */
    protected function processThumbnail($file): string
    {
        $filename = Str::random(20) . '.jpg';
        $dir = 'articles/' . date('Y/m');
        $storagePath = storage_path('app/public/' . $dir);

        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        $manager = new ImageManager(new Driver());

        // ---------- 1. Thumbnail Website (1200×675) ----------
        $main = $manager->read($file->getRealPath());
        $main->cover(self::MAIN_WIDTH, self::MAIN_HEIGHT);
        $main->toJpeg(self::MAIN_QUALITY)->save($storagePath . '/' . $filename);

        // ---------- 2. OG Image (1200×630) ----------
        $og = $manager->read($file->getRealPath());
        $og->cover(self::OG_WIDTH, self::OG_HEIGHT);
        $og->toJpeg(self::OG_QUALITY)->save($storagePath . '/og_' . $filename);

        return $dir . '/' . $filename;
    }

    // ============================================================
    // HELPER: Delete Thumbnail Files
    // ============================================================
    protected function deleteThumbnailFiles(?string $thumbnailPath): void
    {
        if (!$thumbnailPath) return;

        $dir  = dirname($thumbnailPath);
        $file = basename($thumbnailPath);

        Storage::disk('public')->delete([
            $dir . '/' . $file,        // thumbnail website
            $dir . '/og_' . $file,     // OG image
        ]);
    }

    // ============================================================
    // HELPER: Generate Unique Slug
    // ============================================================
    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $counter++;
            $slug = "{$baseSlug}-{$counter}";
        }

        return $slug;
    }
     
}
