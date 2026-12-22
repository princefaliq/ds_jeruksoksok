<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::query()
            ->with('parent:id,name')
            ->withCount('articles')
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('categories/Index', [
            'categories' => $categories,
            'filters' => ['search' => request('search')],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Untuk dropdown parent — semua kategori bisa jadi parent
        $parents = Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]);

        return Inertia::render('categories/Create', [
            'parents' => $parents,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest  $request)
    {
        $validated = $request->validated();

        Category::create([
            'name'      => $validated['name'],
            'slug'      => $this->generateUniqueSlug($validated['name']),  // ⬅️ auto
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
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
    public function edit(Category $category)
    {
        // Kategori yang TIDAK boleh jadi parent:
        // 1. Diri sendiri
        // 2. Semua descendant-nya (untuk cegah circular)
        $excludedIds = $this->getDescendantIds($category);
        $excludedIds[] = $category->id;

        $parents = Category::query()
            ->whereNotIn('id', $excludedIds)
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name]);

        return Inertia::render('categories/Edit', [
            'category' => [
                'id'        => $category->id,
                'name'      => $category->name,
                'slug'      => $category->slug,
                'parent_id' => $category->parent_id,
            ],
            'parents' => $parents,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();

        // Cegah circular: parent_id tidak boleh diri sendiri atau descendant
        if (isset($validated['parent_id'])) {
            $excludedIds = $this->getDescendantIds($category);
            $excludedIds[] = $category->id;

            if (in_array((int) $validated['parent_id'], $excludedIds, true)) {
                return back()->withErrors([
                    'parent_id' => 'Tidak bisa memilih diri sendiri atau turunannya sebagai parent.',
                ]);
            }
        }

        $category->update([
            'name'      => $validated['name'],
            'slug'      => $validated['slug'] ?? Str::slug($validated['name']),
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Cek apakah masih punya child — cegah orphan
        if ($category->children()->exists()) {
            return back()->with('error', 'Kategori ini masih punya sub-kategori. Hapus sub-kategori dulu.');
        }

        $category->delete(); // soft delete

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
    public function quickStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = trim($validated['name']);

        // Cek duplikat case-insensitive
        $existing = Category::whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->first();

        if ($existing) {
            return response()->json([
                'id'       => $existing->id,
                'name'     => $existing->name,
                'slug'     => $existing->slug,
                'existing' => true,
                'message'  => 'Kategori sudah ada.',
            ]);
        }

        $category = Category::create([
            'name' => $name,
            'slug' => $this->generateUniqueSlug($name),
        ]);

        return response()->json([
            'id'       => $category->id,
            'name'     => $category->name,
            'slug'     => $category->slug,
            'existing' => false,
            'message'  => 'Kategori berhasil dibuat.',
        ], 201);
    }
    protected function getDescendantIds(Category $category): array
    {
        $ids = [];

        foreach ($category->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->getDescendantIds($child));
        }

        return $ids;
    }
    /**
 * Generate slug unik dari nama.
 * Kalau slug sudah ada, tambahkan suffix -2, -3, dst.
 * Kalau $ignoreId diberikan (mode update), slug milik ID itu diabaikan.
 */
protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
{
    $baseSlug = Str::slug($name);
    $slug = $baseSlug;
    $counter = 1;

    while (
        Category::withTrashed()   // ⬅️ cek juga yang soft-deleted, biar tidak bentrok saat restore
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
