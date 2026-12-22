<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\InformationRequest;
use App\Models\PpidPelaksana;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Cek apakah user adalah PPID Pusat atau Pelaksana
        $isPusat = auth()->user()->user_type === 'ppid_pusat';



        // ==== User Terbaru (5 terakhir) ====
        $recentUsers = User::latest()
            ->take(5)
            ->get()
            ->map(fn ($user) => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => $user->created_at->toISOString(),
            ]);

        // ==== Status PPID Pelaksana (hanya untuk yang punya permission) ====
       
       

        return Inertia::render('Dashboard', [
            'recentUsers' => $recentUsers,
        ]);
    }
}
