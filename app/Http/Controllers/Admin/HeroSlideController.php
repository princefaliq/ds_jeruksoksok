<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroSlideRequest;
use App\Http\Requests\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class HeroSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $slides = HeroSlide::query()
            ->select(['id', 'image_path', 'image_alt', 'order', 'is_active', 'created_at'])
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('image_alt', 'like', "%{$search}%");
                });
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('hero-slides/Index', [
            'slides'  => $slides,
            'filters' => [
                'search' => request('search'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('hero-slides/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('hero-slides', 'public');
        }

        unset($data['image']);

        HeroSlide::create($data);

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Slide berhasil ditambahkan.');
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
    public function edit(HeroSlide $heroSlide)
    {
        return Inertia::render('hero-slides/Edit', [
            'slide' => $heroSlide,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Hapus file lama
            if ($heroSlide->image_path && Storage::disk('public')->exists($heroSlide->image_path)) {
                Storage::disk('public')->delete($heroSlide->image_path);
            }

            $data['image_path'] = $request->file('image')->store('hero-slides', 'public');
        }

        unset($data['image']);

        $heroSlide->update($data);

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Slide berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        // Hapus file lama
        if ($heroSlide->image_path && Storage::disk('public')->exists($heroSlide->image_path)) {
            Storage::disk('public')->delete($heroSlide->image_path);
        }

        $heroSlide->delete();

        return redirect()
            ->route('hero-slides.index')
            ->with('success', 'Slide berhasil dihapus.');
    }
    
}
