<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = Permission::query()
            ->when(request('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('permissions/Index', [
            'permissions' => $permissions,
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
        return Inertia::render('permissions/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermissionRequest  $request)
    {
        $validated = $request->validated();

        // Bulk create — sudah terjamin tidak duplikat oleh withValidator()
        foreach ($validated['permissions'] as $name) {
            Permission::create([
                'name'       => $name,
                'guard_name' => $validated['guard_name'],
            ]);
        }

        $count = count($validated['permissions']);
        $message = $count === 1
            ? 'Permission created successfully.'
            : "{$count} permissions created successfully.";

        return redirect()
            ->route('permissions.index')
            ->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
         return Inertia::render('permissions/Edit', [
            'permission' => [
                'id' => $permission->id,
                'name' => $permission->name,
                'guard_name' => $permission->guard_name,
            ],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermissionRequest  $request, Permission $permission)
    {
        // Update eksplisit, hindari mass assignment
        $permission->update([
            'name'       => $request->validated('name'),
            'guard_name' => $request->validated('guard_name'),
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
}
