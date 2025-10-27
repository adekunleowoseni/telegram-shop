<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modules = Module::all();
        return view('admin.modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Handle module ZIP upload, extraction, manifest parsing, version/dependency check, and migration.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'module_zip' => 'required|file|mimes:zip',
        ]);

        $zip = new ZipArchive;
        $file = $request->file('module_zip');
        $tmpPath = $file->getPathname();
        $extractPath = base_path('Modules/tmp_' . uniqid());

        if ($zip->open($tmpPath) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            return back()->withErrors(['module_zip' => 'Failed to open ZIP file.']);
        }

        // Look for manifest.json or module.json
        $manifestPath = $extractPath . '/module.json';
        if (!file_exists($manifestPath)) {
            $manifestPath = $extractPath . '/manifest.json';
        }
        if (!file_exists($manifestPath)) {
            // Clean up
            \File::deleteDirectory($extractPath);
            return back()->withErrors(['module_zip' => 'Module manifest (module.json or manifest.json) not found.']);
        }
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (!$manifest || !isset($manifest['name'], $manifest['version'])) {
            \File::deleteDirectory($extractPath);
            return back()->withErrors(['module_zip' => 'Invalid module manifest.']);
        }
        // Check for existing module/version
        $existing = Module::where('name', $manifest['name'])->first();
        if ($existing && version_compare($manifest['version'], $existing->version, '<=')) {
            \File::deleteDirectory($extractPath);
            return back()->withErrors(['module_zip' => 'A newer or same version of this module is already installed.']);
        }
        // Check dependencies
        $dependencies = $manifest['dependencies'] ?? [];
        $missingDeps = $this->checkDependencies($dependencies);
        if ($missingDeps) {
            \File::deleteDirectory($extractPath);
            return back()->withErrors(['module_zip' => 'Missing dependencies: ' . implode(", ", $missingDeps)]);
        }
        // Move to Modules/ directory
        $moduleDir = base_path('Modules/' . $manifest['name']);
        if (file_exists($moduleDir)) {
            \File::deleteDirectory($moduleDir);
        }
        \File::moveDirectory($extractPath, $moduleDir);
        // Run migrations if present
        $hasMigrations = file_exists($moduleDir . '/database/migrations');
        if ($hasMigrations) {
            Artisan::call('migrate', [
                '--path' => 'Modules/' . $manifest['name'] . '/database/migrations',
                '--force' => true
            ]);
        }
        // Save module record
        $module = Module::updateOrCreate(
            ['name' => $manifest['name']],
            [
                'display_name' => $manifest['display_name'] ?? $manifest['name'],
                'version' => $manifest['version'],
                'description' => $manifest['description'] ?? null,
                'author' => $manifest['author'] ?? null,
                'author_email' => $manifest['author_email'] ?? null,
                'author_url' => $manifest['author_url'] ?? null,
                'status' => 'inactive',
                'dependencies' => $dependencies,
                'module_path' => 'Modules/' . $manifest['name'],
                'has_migrations' => $hasMigrations,
                'has_seeds' => file_exists($moduleDir . '/database/seeders'),
                'installed_at' => now(),
            ]
        );
        return redirect()->route('admin.modules.index')->with('success', 'Module uploaded successfully.');
    }

    /**
     * Activate a module (with dependency check)
     */
    public function activate($id)
    {
        $module = Module::findOrFail($id);
        $missingDeps = $this->checkDependencies($module->dependencies);
        if ($missingDeps) {
            return back()->withErrors(['module' => 'Cannot activate. Missing dependencies: ' . implode(", ", $missingDeps)]);
        }
        $module->status = 'active';
        $module->save();
        return back()->with('success', 'Module activated.');
    }

    /**
     * Deactivate a module
     */
    public function deactivate($id)
    {
        $module = Module::findOrFail($id);
        $module->status = 'inactive';
        $module->save();
        return back()->with('success', 'Module deactivated.');
    }

    /**
     * Check for missing dependencies
     */
    protected function checkDependencies($dependencies)
    {
        if (!$dependencies || !is_array($dependencies)) return [];
        $missing = [];
        foreach ($dependencies as $dep) {
            if (!Module::where('name', $dep)->where('status', 'active')->exists()) {
                $missing[] = $dep;
            }
        }
        return $missing;
    }
}
