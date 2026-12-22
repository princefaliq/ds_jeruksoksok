<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItems;
use App\Models\Page;
use App\Http\Requests\StoreMenuItemsRequest;
use App\Http\Requests\UpdateMenuItemsRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MenuItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');

        $items = MenuItems::with(['page:id,title,slug', 'parent:id,name'])
            ->when($search, function ($query, $search) {
                // 1) Cari ID yang match
                $matchedIds = MenuItems::query()
                    ->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                        ->orWhere('link', 'like', "%{$search}%")
                        ->orWhereHas('page', function ($p) use ($search) {
                            $p->where('title', 'like', "%{$search}%")
                                ->orWhere('slug', 'like', "%{$search}%");
                        });
                    })
                    ->pluck('id');

                // 2) Ambil parent_id dari hasil match (kalau ada)
                $parentIds = MenuItems::query()
                    ->whereIn('id', $matchedIds)
                    ->whereNotNull('parent_id')
                    ->pluck('parent_id')
                    ->unique();

                // 3) Filter: item yang match ATAU yang jadi parent dari item match
                $query->where(function ($q) use ($matchedIds, $parentIds) {
                    $q->whereIn('id', $matchedIds);
                    if ($parentIds->isNotEmpty()) {
                        $q->orWhereIn('id', $parentIds);
                    }
                });
            })
            ->orderBy('order')
            ->get();

        $sorted = $this->sortHierarchically($items);

        return Inertia::render('menuItems/Index', [
            'menuItems' => [
                'data'  => $sorted,
                'total' => $sorted->count(),
            ],
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Sort collection secara hierarki:
     * parent dulu, lalu children-nya (recursive).
     */
    private function sortHierarchically($items, $parentId = null, $depth = 0)
    {
        $result = collect();

        // Ambil anak-anak dari parentId, urutkan by order
        $children = $items
            ->where('parent_id', $parentId)
            ->sortBy('order');

        foreach ($children as $item) {
            // Set depth untuk indentation di frontend
            $item->depth = $depth;
            $result->push($item);

            // Recursive untuk children-nya
            $result = $result->merge(
                $this->sortHierarchically($items, $item->id, $depth + 1)
            );
        }

        return $result;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('menuItems/Create', [
            'pages'  => Page::select('id', 'title', 'slug')->orderBy('title')->get(),
            'parents'=> MenuItems::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuItemsRequest  $request)
    {
        $data = $request->validated();
        $data['order'] = 0; // default, akan diatur lewat drag-drop

        MenuItems::create($data);

        return redirect()
            ->route('menu-items.index')
            ->with('success', 'Menu item berhasil ditambahkan.');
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
    public function edit(MenuItems $menuItem)
    {
        return Inertia::render('menuItems/Edit', [
            'menuItem' => $menuItem,
            'pages'    => Page::select('id', 'title', 'slug')->orderBy('title')->get(),
            'parents'  => MenuItems::select('id', 'name')
                ->where('id', '!=', $menuItem->id)
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuItemsRequest  $request, MenuItems $menuItem)
    {
        $menuItem->update($request->validated());

        return redirect()
            ->route('menu-items.index')
            ->with('success', 'Menu item berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItems $menuItem)
    {
        $menuItem->delete();

        return redirect()
            ->route('menu-items.index')
            ->with('success', 'Menu item berhasil dihapus.');
    }

    /**
 * Tampilkan halaman reorder.
 */
    public function reorder()
    {
        // Ambil semua menu items, urutkan by order
        $items = MenuItems::query()
            ->with('page:id,title,slug')
            ->orderBy('order')
            ->get();

        // Bangun struktur nested
        $tree = $this->buildTree($items);

        return Inertia::render('menuItems/Reorder', [
            'tree' => $tree,
        ]);
    }

    /**
     * Simpan urutan baru.
     * Body: { items: [{ id, parent_id, order }, ...] }
     */
    public function saveReorder(Request $request)
    {
        $validated = $request->validate([
            'items'             => ['required', 'array'],
            'items.*.id'        => ['required', 'integer', 'exists:menu_items,id'],
            'items.*.parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'items.*.order'     => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['items'] as $item) {
                // Cegah self-parent
                $parentId = $item['parent_id'];
                if ($parentId === $item['id']) {
                    $parentId = null;
                }

                MenuItems::where('id', $item['id'])->update([
                    'parent_id' => $parentId,
                    'order'     => $item['order'],
                ]);
            }
        });

        return back()->with('success', 'Urutan menu berhasil disimpan.');
    }

    /**
     * Rekursif: bangun struktur tree dari flat collection.
     */
    private function buildTree($items, $parentId = null): array
    {
        $branch = [];

        foreach ($items as $item) {
            if ($item->parent_id === $parentId) {
                $children = $this->buildTree($items, $item->id);

                $branch[] = [
                    'id'         => $item->id,
                    'name'       => $item->name,
                    'type'       => $item->type,
                    'link'       => $item->link,
                    'parent_id'  => $item->parent_id,
                    'order'      => $item->order,
                    'page'       => $item->page,
                    'children'   => $children,
                ];
            }
        }

        return $branch;
    }
}
