<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SystemDiagnosticService;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DiagnosticController extends Controller
{
    protected $diagnosticService;
    protected $integrityService;

    public function __construct(SystemDiagnosticService $diagnosticService, \App\Services\DataIntegrityService $integrityService)
    {
        $this->diagnosticService = $diagnosticService;
        $this->integrityService = $integrityService;
    }

    public function index()
    {
        $provisionData = Setting::where('key', 'like', 'sys_%')->get()->pluck('value', 'key');
        $supportUrl = $this->diagnosticService->getMaintainerUrl();
        return view('admin.diagnostics.index', compact('provisionData', 'supportUrl'));
    }

    public function activate(Request $request)
    {
        if ($this->diagnosticService->activate()) {
            $this->integrityService->captureHashes();
            Cache::forget('sys_provision_status');
            return back()->with('success', 'System enabled successfully.');
        }

        return back()->with('error', 'Unable to activate system state for current domain.');
    }

    public function revalidate()
    {
        $this->diagnosticService->revalidate();
        $this->integrityService->captureHashes();
        Cache::forget('sys_provision_status');
        return back()->with('success', 'System diagnostics completed.');
    }
}
