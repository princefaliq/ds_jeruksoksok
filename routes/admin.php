<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\LayananTerkaitController;
use App\Http\Controllers\Admin\ProfilDesaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MenuItemsController;
use App\Http\Controllers\Admin\CKEditorUploadController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\TagsController;
use App\Http\Controllers\Admin\ArticlesController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Helper: Resource route dengan permission middleware otomatis
|--------------------------------------------------------------------------
| Konvensi permission:
|   {prefix}.view    → index
|   {prefix}.create  → create + store
|   {prefix}.edit    → edit + update
|   {prefix}.delete  → destroy
|
| Prefix diambil otomatis dari nama resource (singular).
| Contoh: users → user, permissions → permission, roles → role
*/
if (!function_exists('resourceWithPermissions')) {
    function resourceWithPermissions(
        string $name,
        string $controller,
        ?string $permissionPrefix = null,
        array $except = ['show']
    ): void {
        // Map eksplisit untuk irregular plural
        $irregular = [
            'categories'  => 'category',
            'articles'    => 'article',
            'menu-items'  => 'menu-item',
            'pages'       => 'page',
            'users'       => 'user',
            'roles'       => 'role',
            'permissions' => 'permission',
            'tags'        => 'tag',
            'layanan-terkait' => 'layanan-terkait',
        ];

        $prefix = $permissionPrefix
            ?? $irregular[$name]
            ?? rtrim($name, 's');

        // Nama parameter route (singular)
        $param = str_replace('-', '_', \Str::singular($name));

        $routes = [
            'index'   => ['get',    '',                    'index',   "{$prefix}.view"],
            'create'  => ['get',    'create',              'create',  "{$prefix}.create"],
            'store'   => ['post',   '',                    'store',   "{$prefix}.create"],
            'show'    => ['get',    '{' . $param . '}',    'show',    "{$prefix}.view"],
            'edit'    => ['get',    '{' . $param . '}/edit','edit',   "{$prefix}.edit"],
            'update'  => ['put',    '{' . $param . '}',    'update',  "{$prefix}.edit"],
            'destroy' => ['delete', '{' . $param . '}',    'destroy', "{$prefix}.delete"],
        ];

        // Daftarkan satu-satu sesuai prefix route name
        foreach ($routes as $action => [$method, $uri, $actionName, $permission]) {
            if (in_array($action, $except)) {
                continue;
            }

            Route::$method(
                $name . ($uri ? '/' . $uri : ''),
                [$controller, $actionName]
            )
                ->name("{$name}.{$action}")
                ->middleware("permission:{$permission}");
        }
    }
}

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::post('/upload/ckeditor', [CKEditorUploadController::class, 'upload'])
    ->name('admin.upload.ckeditor');
    Route::get('/users/search-opd', [UserController::class, 'searchOpd'])->name('users.search-opd');

    Route::prefix('menu-items')->name('menu-items.')->group(function () {
        Route::get('reorder', [MenuItemsController::class, 'reorder'])->name('reorder');
        Route::post('reorder', [MenuItemsController::class, 'saveReorder'])->name('reorder.save');
    });
    // routes/web.php — di dalam grup admin
    Route::patch('/articles/{article}/toggle-featured', [ArticlesController::class, 'toggleFeatured'])
        ->name('articles.toggle-featured')
        ->middleware('permission:article.edit');
    // ⬇️ QUICK-ADD (TAMBAHAN, untuk hybrid form)
    Route::post('/categories/quick', [CategoriesController::class, 'quickStore'])
        ->name('categories.quick-store')
        ->middleware('permission:category.create');

    Route::post('/tags/quick', [TagsController::class, 'quickStore'])
        ->name('tags.quick-store')
        ->middleware('permission:tag.create');

    Route::patch('/articles/{article}/toggle-status', [ArticlesController::class, 'toggleStatus'])
        ->name('articles.toggle-status')
        ->middleware('permission:article.edit');

    // ===== Profil Desa (singleton) =====
    Route::get('/profil', [ProfilDesaController::class, 'edit'])
        ->name('profil.edit')
        ->middleware('permission:profil.edit');

    Route::put('/profil', [ProfilDesaController::class, 'update'])
        ->name('profil.update')
        ->middleware('permission:profil.edit');

    // ===== Layanan Terkait =====
    Route::prefix('layanan-terkait')->name('layanan-terkait.')->group(function () {
        Route::patch('{layananTerkait}/toggle-active', [LayananTerkaitController::class, 'toggleActive'])
            ->name('toggle-active')
            ->middleware('permission:layanan-terkait.edit');

        Route::patch('reorder', [LayananTerkaitController::class, 'reorder'])
            ->name('reorder')
            ->middleware('permission:layanan-terkait.edit');
    });
    Route::prefix('galeri')->name('galeri.')->group(function () {
    Route::patch('{galeri}/toggle-active', [GaleriController::class, 'toggleActive'])
        ->name('toggle-active')
        ->middleware('permission:galeri.edit');

    Route::patch('{galeri}/toggle-featured', [GaleriController::class, 'toggleFeatured'])
        ->name('toggle-featured')
        ->middleware('permission:galeri.edit');

    Route::patch('reorder', [GaleriController::class, 'reorder'])
        ->name('reorder')
        ->middleware('permission:galeri.edit');
});
    


    resourceWithPermissions('users', UserController::class);
    // Permissions
    resourceWithPermissions('permissions', PermissionController::class);

    // Roles (siapkan untuk next step)
    resourceWithPermissions('roles', RoleController::class);

    resourceWithPermissions('pages', PageController::class);
    resourceWithPermissions('menu-items', MenuItemsController::class);
    resourceWithPermissions('categories', CategoriesController::class);
    resourceWithPermissions('tags', TagsController::class);
    resourceWithPermissions('articles', ArticlesController::class);
    resourceWithPermissions('settings', SettingController::class);
    resourceWithPermissions('activity-logs', ActivityLogController::class, 'activity-log', ['create', 'show', 'edit', 'destroy']);
    resourceWithPermissions('hero-slides', HeroSlideController::class);
    resourceWithPermissions('layanan-terkait', LayananTerkaitController::class);
    resourceWithPermissions('galeri', GaleriController::class);
   
    // Tambahkan route admin lain di sini

    Route::patch('/settings/{setting}/value', [SettingController::class, 'updateValue'])
        ->name('settings.update-value')
        ->middleware('permission:setting.edit-value');

    Route::get('/settings/{setting}/edit', [SettingController::class, 'edit'])
        ->name('settings.edit')
        ->middleware('permission:setting.edit|setting.edit-value');
});

