<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function index()
    {
        // Hitung jumlah dokumen per kategori informasi
      

        return view('public.pages.home');
    }
}
