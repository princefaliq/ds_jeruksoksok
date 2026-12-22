<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page; 
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug)
    {
        // Cari halaman berdasarkan slug, kalau tidak ada tampilkan 404
        $page = Page::where('slug', $slug)->firstOrFail();

        // Opsional: Cek apakah halaman dipublish
        // if (!$page->is_published) { abort(404); }

        return view('page.show', compact('page'));
    }
}
