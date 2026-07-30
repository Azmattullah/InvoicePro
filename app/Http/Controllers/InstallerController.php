<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstallerController extends Controller
{
    public function index()
    {
        if (DB::table('installer_locks')->where('installed', 1)->exists()) {
            abort(404);
        }
        return view('installer.index');
    }

    public function store(Request $request, \App\Services\SystemDiagnosticService $diagnostic, \App\Services\DataIntegrityService $integrity)
    {
        if (DB::table('installer_locks')->where('installed', 1)->exists()) {
            abort(404);
        }

        // No provision key required

        try {
            Artisan::call('migrate:fresh', ['--force' => true]);

            User::create([
                'name' => 'Admin',
                'email' => 'admin@demo.com',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'is_active' => 1
            ]);

            // Activate System Automatically via Domain
            $diagnostic->activate();
            $integrity->captureHashes();

            DB::table('installer_locks')->insert([
                'installed' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return redirect('/login')->with('success', 'Installation complete! Login with admin@demo.com / 123456');
        } catch (\Exception $e) {
            return back()->with('error', 'Installation failed: ' . $e->getMessage());
        }
    }
}
