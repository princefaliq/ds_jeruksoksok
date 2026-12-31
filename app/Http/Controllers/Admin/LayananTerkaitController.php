<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananTerkait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class LayananTerkaitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->input('search'),
            'status' => $request->input('status'), // 'active' | 'inactive' | null
        ];

        $items = LayananTerkait::query()
            ->when($filters['search'], function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('judul', 'like', "%{$s}%")
                    ->orWhere('deskripsi', 'like', "%{$s}%");
                });
            })
            ->when($filters['status'] === 'active', fn ($q) => $q->where('is_active', true))
            ->when($filters['status'] === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('layanan-terkait/Index', [
            'items'   => $items,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('layanan-terkait/Create', [
            'nextUrutan' => (int) (LayananTerkait::max('urutan') ?? 0) + 1,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
         if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }
        LayananTerkait::create($data);

        return redirect()->route('layanan-terkait.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LayananTerkait $layananTerkait)
    {
        return Inertia::render('layanan-terkait/Edit', [
            'item' => $layananTerkait,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LayananTerkait $layananTerkait)
    {
        $data = $this->validated($request, $layananTerkait->id);
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($layananTerkait->gambar && Storage::disk('public')->exists($layananTerkait->gambar)) {
                Storage::disk('public')->delete($layananTerkait->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        } else {
            unset($data['gambar']);
        }
        $layananTerkait->update($data);

        return redirect()->route('layanan-terkait.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LayananTerkait $layananTerkait)
    {
        if ($layananTerkait->gambar && Storage::disk('public')->exists($layananTerkait->gambar)) {
            Storage::disk('public')->delete($layananTerkait->gambar);
        }
        $layananTerkait->delete();
        return redirect()->route('layanan-terkait.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
    // Toggle aktif/nonaktif (mirip toggle-featured artikel)
    public function toggleActive(LayananTerkait $layananTerkait)
    {
        $layananTerkait->update(['is_active' => !$layananTerkait->is_active]);

        return back()->with('success', 'Status layanan diperbarui.');
    }

    // Reorder urutan (drag & drop)
    public function reorder(Request $request)
    {
        $data = $request->validate([
            'id'        => 'required|integer|exists:layanan_terkaits,id',
            'direction' => 'required|in:up,down',
        ]);

        $current = LayananTerkait::findOrFail($data['id']);

        // Cari tetangga terdekat berdasarkan urutan (dan id sebagai tie-breaker)
        if ($data['direction'] === 'up') {
            $neighbor = LayananTerkait::where(function ($q) use ($current) {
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
            $neighbor = LayananTerkait::where(function ($q) use ($current) {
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

        // Swap urutan. Kalau urutan sama (duplikat), tukar id-based dengan
        // memastikan keduanya dapat nilai berbeda.
        $a = $current->urutan;
        $b = $neighbor->urutan;

        if ($a === $b) {
            // Kalau sama, paksa neighbor turun/naik satu langkah
            $neighbor->urutan = $data['direction'] === 'up' ? $a + 1 : $a - 1;
            $neighbor->save();
        } else {
            $current->urutan = $b;
            $neighbor->urutan = $a;
            $current->save();
            $neighbor->save();
        }

        return back()->with('success', 'Urutan layanan diperbarui.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'judul'     => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:300',
            'ikon'      => 'nullable|string|max:100',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'url'       => 'nullable|string|max:255',
            'urutan'    => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }
}
