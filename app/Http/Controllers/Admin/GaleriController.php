<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->input('search'),
            'tipe'   => $request->input('tipe'), // image | video
            'status' => $request->input('status'), // active | inactive
        ];

        $items = Galeri::query()
            ->when($filters['search'], function ($q, $s) {
                $q->where('judul', 'like', "%{$s}%");
            })
            ->when($filters['tipe'], fn ($q, $t) => $q->where('tipe', $t))
            ->when($filters['status'] === 'active', fn ($q) => $q->where('is_active', true))
            ->when($filters['status'] === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderByDesc('is_featured')
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(100)
            ->withQueryString();

        return Inertia::render('galeri/Index', [
            'items'   => $items,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('galeri/Create', [
            'nextUrutan' => (int) (Galeri::max('urutan') ?? 0) + 1,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('galeri', 'public');
        }

        // Kalau set featured, unset featured lain
        if (!empty($data['is_featured'])) {
            Galeri::where('is_featured', true)->update(['is_featured' => false]);
        }

        Galeri::create($data);

        return redirect()->route('galeri.index')
            ->with('success', 'Media galeri berhasil ditambahkan.');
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
    public function edit(Galeri $galeri)
    {
        return Inertia::render('galeri/Edit', [
            'item' => $galeri,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galeri $galeri)
    {
        $data = $this->validated($request, $galeri->id);

        if ($request->boolean('remove_file') && $galeri->file) {
            if (Storage::disk('public')->exists($galeri->file)) {
                Storage::disk('public')->delete($galeri->file);
            }
            $data['file'] = null;
        }

        if ($request->hasFile('file')) {
            if ($galeri->file && Storage::disk('public')->exists($galeri->file)) {
                Storage::disk('public')->delete($galeri->file);
            }
            $data['file'] = $request->file('file')->store('galeri', 'public');
        } else {
            unset($data['file']);
        }

        if (!empty($data['is_featured'])) {
            Galeri::where('id', '!=', $galeri->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $galeri->update($data);

        return redirect()->route('galeri.index')
            ->with('success', 'Media galeri berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Galeri $galeri)
    {
        if ($galeri->file && Storage::disk('public')->exists($galeri->file)) {
            Storage::disk('public')->delete($galeri->file);
        }
        $galeri->delete();

        return redirect()->route('galeri.index')
            ->with('success', 'Media galeri berhasil dihapus.');
    }
    public function toggleActive(Galeri $galeri)
    {
        $galeri->update(['is_active' => !$galeri->is_active]);
        return back()->with('success', 'Status media diperbarui.');
    }

    public function toggleFeatured(Galeri $galeri)
    {
        if (!$galeri->is_featured) {
            Galeri::where('is_featured', true)->update(['is_featured' => false]);
        }
        $galeri->update(['is_featured' => !$galeri->is_featured]);
        return back()->with('success', 'Media utama diperbarui.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'id'        => 'required|integer|exists:galeris,id',
            'direction' => 'required|in:up,down',
        ]);

        $current = Galeri::findOrFail($data['id']);

        if ($data['direction'] === 'up') {
            $neighbor = Galeri::where(function ($q) use ($current) {
                    $q->where('urutan', '<', $current->urutan)
                      ->orWhere(function ($q2) use ($current) {
                          $q2->where('urutan', $current->urutan)
                             ->where('id', '<', $current->id);
                      });
                })
                ->orderBy('urutan', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        } else {
            $neighbor = Galeri::where(function ($q) use ($current) {
                    $q->where('urutan', '>', $current->urutan)
                      ->orWhere(function ($q2) use ($current) {
                          $q2->where('urutan', $current->urutan)
                             ->where('id', '>', $current->id);
                      });
                })
                ->orderBy('urutan', 'asc')
                ->orderBy('id', 'asc')
                ->first();
        }

        if (!$neighbor) {
            return back()->with('success', 'Sudah di urutan paling atas/bawah.');
        }

        $a = $current->urutan;
        $b = $neighbor->urutan;
        $current->urutan = $b;
        $neighbor->urutan = $a;
        $current->save();
        $neighbor->save();

        return back()->with('success', 'Urutan media diperbarui.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'judul'        => 'required|string|max:150',
            'tipe'         => 'required|in:image,video',
            'file'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'youtube_id'   => 'nullable|string|max:50',
            'url_embed'    => 'nullable|string|max:255',
            'is_featured'  => 'boolean',
            'urutan'       => 'required|integer|min:0',
            'is_active'    => 'boolean',
            'remove_file'  => 'boolean',
        ]);
    }
}
