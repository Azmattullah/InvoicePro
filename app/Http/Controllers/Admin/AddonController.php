<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class AddonController extends Controller
{
    public function index()
    {
        $addons = Addon::all();
        return view('admin.addons.index', compact('addons'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'addon_zip' => 'required|mimes:zip|max:10240',
        ]);

        $file = $request->file('addon_zip');
        $zip = new ZipArchive;
        if ($zip->open($file->getRealPath()) === TRUE) {
            $manifest = $zip->getFromName('module.json') ?: $zip->getFromName('addon.json');
            if (!$manifest) {
                return back()->with('error', 'Invalid module: missing module.json');
            }

            $addonData = json_decode($manifest, true);
            $addonName = $addonData['name'] ?? null;
            if (!$addonName) {
                return back()->with('error', 'Invalid module: name missing in module.json');
            }

            $extractPath = base_path('app/Modules/' . $addonName);
            if (File::exists($extractPath)) {
                return back()->with('error', 'Addon already exists.');
            }

            $zip->extractTo($extractPath);
            $zip->close();

            Addon::create([
                'name' => $addonName,
                'version' => $addonData['version'] ?? '1.0.0',
                'description' => $addonData['description'] ?? '',
                'path' => 'app/Modules/' . $addonName,
                'is_active' => false,
            ]);

            return back()->with('success', 'Addon imported successfully.');
        }

        return back()->with('error', 'Failed to open zip file.');
    }

    public function toggle(Addon $addon)
    {
        $addon->is_active = !$addon->is_active;
        $addon->save();

        $status = $addon->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Addon $status successfully.");
    }

    public function destroy(Addon $addon)
    {
        $extractPath = base_path($addon->path);
        if (File::exists($extractPath)) {
            File::deleteDirectory($extractPath);
        }
        $addon->delete();

        return back()->with('success', 'Addon deleted successfully.');
    }
}
