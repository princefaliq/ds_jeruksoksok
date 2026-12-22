<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $roles = Role::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('roles/Index', [
            'roles' => $roles,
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
        // Group permission berdasarkan prefix nama (misal "user.view" → group "user")
        $permissions = Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                // Ambil prefix sebelum titik
                $parts = explode('.', $permission->name);
                return count($parts) > 1 ? $parts[0] : 'other';
            })
            ->map(function ($group, $groupName) {
                return [
                    'group' => ucfirst($groupName),
                    'permissions' => $group->map(fn ($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                    ])->values(),
                ];
            })
            ->values();

        return Inertia::render('roles/Create', [
            'permissionGroups' => $permissions,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'guard_name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name'],
        ]);

        // Sync permissions (Spatie)
        if (!empty($validated['permissions'])) {
            $permissionNames = Permission::whereIn('id', $validated['permissions'])
                ->pluck('name')
                ->toArray();
            $role->syncPermissions($permissionNames);
        }

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        // Load permission yang sudah dimiliki role ini
        $role->load('permissions');

        // Group permission berdasarkan prefix
        $permissions = Permission::query()
            ->orderBy('name')
            ->get()
            ->groupBy(function ($permission) {
                $parts = explode('.', $permission->name);
                return count($parts) > 1 ? $parts[0] : 'other';
            })
            ->map(function ($group, $groupName) {
                return [
                    'group' => ucfirst($groupName),
                    'permissions' => $group->map(fn ($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                    ])->values(),
                ];
            })
            ->values();

        return Inertia::render('roles/Edit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'guard_name' => $role->guard_name,
                'permissions' => $role->permissions->pluck('id')->toArray(),
            ],
            'permissionGroups' => $permissions,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
         $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($role->id),
            ],
            'guard_name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name'],
        ]);

        // Sync permissions
        $permissionNames = !empty($validated['permissions'])
            ? Permission::whereIn('id', $validated['permissions'])->pluck('name')->toArray()
            : [];
        $role->syncPermissions($permissionNames);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        // Optional: proteksi role tertentu agar tidak bisa dihapus
        if (in_array($role->name, ['Super Admin', 'super-admin'])) {
            return back()->with('error', 'Role "Super Admin" tidak bisa dihapus.');
        }

        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}
