<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;

class SettingController extends Controller
{
     /**
     * Daftar group yang tersedia (untuk tab/filter).
     */
    protected function groups(): array
    {
        return [
            'general'    => 'General',
            'contact'    => 'Kontak',
            'social'     => 'Sosial Media',
            'work_hours' => 'Jam Kerja',
            'seo'        => 'SEO',
        ];
    }

    protected function types(): array
    {
        return [
            'text', 'textarea', 'email', 'url', 'number',
            'time', 'image', 'boolean', 'json','video', 'audio'
        ];
    }
     /**
     * Display listing — dikelompokkan per group.
     */
    public function index(Request $request)
    {
        $group = $request->query('group');

        $query = Setting::query()
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('label');

        if ($group) {
            $query->where('group', $group);
        }

        $settings = $query->get()->map(fn (Setting $s) => [
            'id'          => $s->id,
            'group'       => $s->group,
            'key'         => $s->key,
            'value'       => $s->value,
            'type'        => $s->type,
            'label'       => $s->label,
            'description' => $s->description,
            'default'     => $s->default,
            'is_public'   => $s->is_public,
            'sort_order'  => $s->sort_order,
            'updated_at'  => $s->updated_at?->toIso8601String(),
        ]);

        return Inertia::render('webSettings/Index', [
            'settings' => $settings,
            'filters'  => [
                'group' => $group,
            ],
            'groups'   => $this->groups(),
            'canCreate' => $request->user()?->hasPermissionTo('setting.create') ?? false,  // ⬅️
        ]);
    }
     /**
     * Show form create.
     */
    public function create(Request $request)
    {
         abort_unless(
            $request->user()?->hasPermissionTo('setting.create'),
            403,
            'Anda tidak berhak membuat setting baru.'
        );
        return Inertia::render('webSettings/Form', [
            'setting' => null,
            'groups'  => $this->groups(),
            'types'   => $this->types(),
            'canEditAll' => true,   // ⬅️ WAJIB true
        ]);
    }

    /**
     * Store new setting.
     */
    public function store(Request $request)
    {
        $validated = $this->validateSetting($request);

        Setting::create($validated);

        return redirect()
            ->route('settings.index')
            ->with('success', 'Setting berhasil ditambahkan.');
    }

    /**
     * Show form edit.
     */
    public function edit(Request $request, Setting $setting)
    {
        return Inertia::render('webSettings/Form', [
            'setting' => [
                'id'          => $setting->id,
                'group'       => $setting->group,
                'key'         => $setting->key,
                'value'       => $setting->value,
                'type'        => $setting->type,
                'label'       => $setting->label,
                'description' => $setting->description,
                'default'     => $setting->default,
                'is_public'   => $setting->is_public,
                'sort_order'  => $setting->sort_order,
            ],
            'groups' => $this->groups(),
            'types'  => $this->types(),
            'canEditAll' => $request->user()?->can('setting.edit') ?? false,   // ⬅️ TAMBAH
        ]);
    }

    /**
     * Update existing setting.
     */
    public function update(Request $request, Setting $setting)
    {
        abort_unless(
            $request->user()?->hasPermissionTo('setting.edit'),
            403,
            'Anda tidak berhak mengedit semua field setting.'
        );
        $validated = $this->validateSetting($request, $setting->id);

        $setting->update($validated);

        return redirect()
            ->route('settings.index', ['group' => $setting->group])
            ->with('success', 'Setting berhasil diperbarui.');
    }

    // app/Http/Controllers/Admin/SettingController.php

    public function updateValue(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'value' => match ($setting->type) {
                'email'   => ['nullable', 'email'],
                'url'     => ['nullable', 'url'],
                'number'  => ['nullable', 'numeric'],
                'boolean' => ['nullable', 'boolean'],
                'image'   => ['nullable'],
                'video'   => ['nullable', 'file', 'mimes:mp4,webm', 'max:20480'],
                'audio'   => ['nullable', 'file', 'mimes:mp3,wav,ogg', 'max:5120'],
                'json'    => ['nullable', 'string'],
                default   => ['nullable', 'string'],
            },
        ]);

        // Handle upload image & video (SATUKAN LOGIKANYA)
        // Handle upload image & video (SATUKAN LOGIKANYA)
        if (in_array($setting->type, ['image', 'video', 'audio']) && $request->hasFile('value')) {
            // Hapus file lama jika ada
            if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                Storage::disk('public')->delete($setting->value);
            }

            if ($setting->type === 'image') {
                // Kirim key dari setting yang sedang diedit
                $validated['value'] = $this->processImage($request->file('value'), $setting->key);
            } else {
                $validated['value'] = $request->file('value')->store('settings', 'public');
            }
        }

        $setting->update($validated);

        return redirect()
            ->route('settings.index', ['group' => $setting->group])
            ->with('success', 'Value berhasil diperbarui.');
    }
    /**
     * Delete setting.
     */
    public function destroy(Setting $setting)
    {
        // Hapus file image jika ada
        if ($setting->type === 'image' && $setting->value) {
            Storage::disk('public')->delete($setting->value);
        }

        $setting->delete();

        return back()->with('success', 'Setting berhasil dihapus.');
    }

    /**
     * Validasi.
     */
    protected function validateSetting(Request $request, ?int $ignoreId = null): array
    {
        $rules = [
            'group'       => ['required', 'string', 'max:50'],
            'key'         => [
                'required', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/',
                Rule::unique('settings', 'key')->ignore($ignoreId),
            ],
            'type'        => ['required', Rule::in($this->types())],
            'label'       => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'default'     => ['nullable', 'string'],
            'is_public'   => ['boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
            'value'       => ['nullable'],
            
        ];

        // Validasi khusus berdasarkan type
        $type = $request->input('type');
        $valueRules = match ($type) {
            'email'    => ['nullable', 'email'],
            'url'      => ['nullable', 'url'],
            'number'   => ['nullable', 'numeric'],
            'time'     => ['nullable', 'string', 'max:50'],
            'boolean'  => ['nullable', 'boolean'],
            'json'     => ['nullable', 'string'],
            'image'    => ['nullable'],                                // handle upload manual
            'video'    => ['nullable', 'file', 'mimes:mp4,webm', 'max:20480'], // ← TAMBAH
            'audio'    => ['nullable', 'file', 'mimes:mp3,wav,ogg', 'max:5120'], // Max 5MB
            default    => ['nullable', 'string'],
        };

        $rules['value'] = $valueRules;

        $validated = $request->validate($rules);

        // Handle upload image / video
        if (in_array($type, ['image', 'video', 'audio']) && $request->hasFile('value')) {
            // hapus file lama jika ada
            if ($ignoreId) {
                $old = Setting::find($ignoreId);
                if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                    Storage::disk('public')->delete($old->value);
                }
            }

            if ($type === 'image') {
                // Kirim ID setting (jika edit) atau key dari request
                $currentKey = $ignoreId ? Setting::find($ignoreId)->key : $request->input('key');
                $validated['value'] = $this->processImage($request->file('value'), $currentKey);
            } else {
                $validated['value'] = $request->file('value')->store('settings', 'public');
            }

        } elseif (in_array($type, ['image', 'video', 'audio']) && is_string($request->input('value'))) {
            // kalau value adalah path lama, tetap simpan
            $validated['value'] = $request->input('value');
        }

        $validated['is_public']  = $request->boolean('is_public');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
    /**
     * Helper: Process image (Resize & Compress)
     */
    protected function processImage($file, $key = null): string
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());

        // Resize agar lebar maksimal 1200px
        $image->scaleDown(width: 1200);

        $storagePath = storage_path('app/public/settings');
        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0755, true);
        }

        // Cek jika ini adalah Logo, simpan sebagai PNG agar transparan
        if ($key === 'site_logo') {
            $filename = Str::random(20) . '.png';
            $image->toPng()->save($storagePath . '/' . $filename);
        } else {
            // Untuk gambar lain (OG Image, Hero Image), simpan sebagai JPEG agar kecil
            $filename = Str::random(20) . '.jpg';
            $image->toJpeg(80)->save($storagePath . '/' . $filename);
        }

        return 'settings/' . $filename;
    }
}
