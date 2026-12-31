<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\LayananTerkait;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index()
    {
        // Hitung jumlah dokumen per kategori informasi
        $heroSlides = HeroSlide::active()
            ->get(['id', 'image_path', 'image_alt', 'order']);
        $profil = ProfilDesa::current();
        $layanan = LayananTerkait::aktif()->get();
         // 5 item untuk grid homepage
        $galeriHome = Galeri::homepage()->limit(5)->get();
        // Semua media untuk modal
        $galeriAll  = Galeri::aktif()->get();

        $beritaTerbaru = Article::query()
        ->with(['category', 'user'])
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->limit(3)
        ->get();

        return view('public.pages.home', compact('heroSlides', 'profil', 'layanan', 'galeriHome', 'galeriAll', 'beritaTerbaru'));
    }
}
