<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Opd; // Pastikan Model OPD di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->with('roles')
            // Jika bukan PPID Pusat, jangan tampilkan Super Admin & user dari OPD lain
            ->when(auth()->user()->user_type !== 'ppid_pusat', function ($query) {
                $query->where('user_type', '!=', 'ppid_pusat')
                      ->where('opd_code', auth()->user()->opd_code);
            })
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('users/Index', [
            'users' => $users,
            'filters' => ['search' => request('search')],
        ]);
    }

    public function create()
    {
        $roles = Role::all(['id', 'name']);
        
        $opds = [];
        // Hanya load data OPD jika yang login adalah PPID Pusat
        if (auth()->user()->user_type === 'ppid_pusat') {
            $opds = Opd::where('is_active', 1)
                ->orderBy('skpd')
                ->get()
                ->map(fn($opd) => [
                    'code' => $opd->code,
                    'name' => $opd->skpd,
                ]);
        }

        return Inertia::render('users/Create', [
            'roles' => $roles,
            'opds' => $opds,
            'user_type' => auth()->user()->user_type,
        ]);
    }

        public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,name',
            'user_type' => 'required|in:ppid_pusat,ppid_pelaksana',
            'opd_code' => 'nullable|string',
        ]);

        if ($validated['user_type'] === 'ppid_pusat') {
            // JANGAN paksa role, biarkan apa yang dipilih dari form
            $validated['opd_code'] = null;
            $validated['opd_name'] = null;
        } else {
            // Jika PPID Pelaksana, ambil nama OPD dari database eksternal
            $opd = Opd::where('code', $validated['opd_code'])->first();
            if (!$opd) {
                return back()->withErrors(['opd_code' => 'Instansi/OPD tidak ditemukan.']);
            }
            $validated['opd_name'] = $opd->skpd;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'user_type' => $validated['user_type'],
            'opd_code' => $validated['opd_code'],
            'opd_name' => $validated['opd_name'] ?? null, // gunakan null coalescing jika tidak diset
        ]);

        // Simpan role persis seperti yang dipilih di form
        $user->syncRoles($validated['roles']);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        $roles = Role::select('id', 'name')->get();
        
        $opds = [];
        if (auth()->user()->user_type === 'ppid_pusat') {
            $opds = Opd::where('is_active', 1)
                ->orderBy('skpd')
                ->get()
                ->map(fn($opd) => [
                    'code' => $opd->code,
                    'name' => $opd->skpd,
                ]);
        }

        return inertia('users/Edit', [
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name'), 
                'user_type' => $user->user_type,
                'opd_code' => $user->opd_code,
                'opd_name' => $user->opd_name,
            ],
            'roles' => $roles,
            'opds' => $opds,
            'user_type' => auth()->user()->user_type,
        ]);
    }

        public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'user_type' => 'required|in:ppid_pusat,ppid_pelaksana',
            'opd_code' => 'nullable|string',
        ]);

        if ($validated['user_type'] === 'ppid_pusat') {
            // JANGAN paksa role, biarkan apa yang dipilih dari form
            $validated['opd_code'] = null;
            $validated['opd_name'] = null;
        } else {
            // Ambil nama OPD dari database eksternal berdasarkan code yang dipilih
            $opd = Opd::where('code', $validated['opd_code'])->first();
            if (!$opd) {
                return back()->withErrors(['opd_code' => 'Instansi/OPD tidak ditemukan.']);
            }
            $validated['opd_name'] = $opd->skpd;
        }

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'user_type' => $validated['user_type'],
            'opd_code' => $validated['opd_code'],
            'opd_name' => $validated['opd_name'],
        ]);

        if (!empty($validated['password'])) {
            $user->update(['password' => bcrypt($validated['password'])]);
        }

        // Simpan role persis seperti yang dipilih di form
        $user->syncRoles($validated['roles']);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->hasRole('super admin')) {
            return back()->with('error', 'Super admin cannot be deleted.');
        }

        try {
            DB::beginTransaction();
            $user->syncRoles([]);
            $user->delete();
            DB::commit();

            return redirect()->route('users.index')->with('success', 'User deleted successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Delete user failed: '.$e->getMessage());
            return back()->with('error', 'Failed to delete user.');
        }
    }
    // Tambahkan method ini di dalam UserController
    public function searchOpd(Request $request)
    {
        $query = $request->input('q', '');
        
        // Inisialisasi query ke Model OPD
        $opdQuery = Opd::query();

        // Jika ada input dari user, filter berdasarkan nama atau kode
        if (!empty($query)) {
            $opdQuery->where(function($q) use ($query) {
                $q->where('skpd', 'like', '%' . $query . '%')
                ->orWhere('code', 'like', '%' . $query . '%');
            });
        }

        // Batasi 30 data per pencarian agar tidak berat
        $opds = $opdQuery->where('is_active', 1) // Pastikan kolom is_active ada di tabel data_skpd
                        ->orderBy('skpd', 'asc')
                        ->limit(30)
                        ->get()
                        ->map(function ($opd) {
                            return [
                                'code' => $opd->code,
                                'name' => $opd->skpd,
                            ];
                        });

        return response()->json($opds);
    }
}