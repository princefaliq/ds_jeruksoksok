<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TagsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::query()
            ->withCount('articles')
            ->when(request('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('tags/Index', [
            'tags' => $tags,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return Inertia::render('tags/Create');
}

public function store(StoreTagRequest $request)
{
    $validated = $request->validated();

    Tag::create([
        'name' => $validated['name'],
        'slug' => $this->generateUniqueSlug($validated['name']),
    ]);

    return redirect()
        ->route('tags.index')
        ->with('success', 'Tag created successfully.');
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
    public function edit(Tag $tag)
    {
        return Inertia::render('tags/Edit', [
            'tag' => [
                'id'   => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $validated = $request->validated();

        $tag->update([
            'name' => $validated['name'],
            // Slug hanya di-regenerate kalau nama berubah
            'slug' => $tag->name !== $validated['name']
                ? $this->generateUniqueSlug($validated['name'], $tag->id)
                : $tag->slug,
        ]);

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        $tag->delete(); // soft delete

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag deleted successfully.');
    }
    public function quickStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($validated['name']);

        $existing = Tag::whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->first();

        if ($existing) {
            return response()->json([
                'id'       => $existing->id,
                'name'     => $existing->name,
                'slug'     => $existing->slug,
                'existing' => true,
                'message'  => 'Tag sudah ada.',
            ]);
        }

        $tag = Tag::create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
        ]);

        return response()->json([
            'id'       => $tag->id,
            'name'     => $tag->name,
            'slug'     => $tag->slug,
            'existing' => false,
            'message'  => 'Tag berhasil dibuat.',
        ], 201);
    }
    /**
     * Generate slug unik dari nama.
     * Kalau slug sudah ada, tambahkan suffix -2, -3, dst.
     */
    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Tag::withTrashed()   // cek juga yang soft-deleted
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
