<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::query()
            ->select(['id', 'name', 'title', 'slug', 'content_type', 'pdfs', 'created_at'])
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('pages/Index', [
            'pages' => $pages,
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
         return Inertia::render('pages/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePageRequest  $request): RedirectResponse
    {
        $data = $request->validated();

        // ✅ Kirim 2 argumen
        $data['pdfs'] = $this->processPdfs(
            $request->input('pdfs', []),
            $request->file('pdfs', [])
        );

        Page::create($data);

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page berhasil ditambahkan.');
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
    public function edit(Page $page)
    {
        return Inertia::render('pages/Edit', [
            'page' => $page,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $data = $request->validated();

        // Samakan dengan store(): proses array pdfs
        $data['pdfs'] = $this->processPdfs(
            $request->input('pdfs', []),
            $request->file('pdfs', [])
        );

        // Hapus file lama yang tidak lagi ada di pdfs baru
        $oldFiles = collect($page->pdfs ?? [])->pluck('file')->filter()->toArray();
        $newFiles = collect($data['pdfs'])->pluck('file')->filter()->toArray();
        $toDelete = array_diff($oldFiles, $newFiles);

        foreach ($toDelete as $file) {
            if (Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        $page->update($data);

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        if ($page->pdf_path && Storage::disk('public')->exists($page->pdf_path)) {
            Storage::disk('public')->delete($page->pdf_path);
        }

        $page->delete();

        return back()->with('success', 'Page berhasil dihapus.');
    }
    

    /**
     * Proses array PDF dari request:
     * - File baru → upload ke storage/app/public/pages/pdf
     * - File lama (existing_file) → pertahankan
     * Hasil: array siap simpan ke kolom JSON `pdfs`.
     */
   private function processPdfs(array $inputPdfs, array $uploadedFiles = []): array
    {
        $result = [];

        foreach ($inputPdfs as $index => $item) {
            $keterangan = $item['keterangan'] ?? '';

            // ✅ Ambil file dari $uploadedFiles (parameter kedua), BUKAN dari $item['file']
            $uploaded = $uploadedFiles[$index]['file'] ?? null;

            // 1. File baru di-upload
            if ($uploaded instanceof \Illuminate\Http\UploadedFile) {
                $path = $uploaded->store('pages/pdf', 'public');

                $result[] = [
                    'keterangan' => $keterangan,
                    'file'       => $path,
                    'size'       => $uploaded->getSize(),
                ];
                continue;
            }

            // 2. File lama dipertahankan (untuk edit)
            if (!empty($item['existing_file'])) {
                $result[] = [
                    'keterangan' => $keterangan,
                    'file'       => $item['existing_file'],
                    'size'       => $item['size'] ?? null,
                ];
            }
        }

        return $result;
    }
}
