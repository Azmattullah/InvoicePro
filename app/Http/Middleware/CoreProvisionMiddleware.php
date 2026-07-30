<?php

namespace App\Http\Middleware;

use App\Services\SystemDiagnosticService;
use App\Services\DataIntegrityService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CoreProvisionMiddleware
{
    protected $diagnosticService;
    protected $integrityService;

    public function __construct(SystemDiagnosticService $diagnosticService, DataIntegrityService $integrityService)
    {
        $this->diagnosticService = $diagnosticService;
        $this->integrityService = $integrityService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip for installer and system diagnostic page itself
        if ($request->is('install*') || $request->is('admin/diagnostics*') || $request->is('logout') || $request->is('login')) {
            return $next($request);
        }

        // 1. Run diagnostic status first (which can auto-heal/activate/revalidate via Firebase!)
        $isRestricted = $this->diagnosticService->isRestricted();

        // 2. Then check integrity
        $integrityOk = $this->integrityService->checkIntegrity();

        $sysStatusFlag = $isRestricted || !$integrityOk;

        // Share with all views
        view()->share('sysStatusFlag', $sysStatusFlag);

        if ($sysStatusFlag) {
            return response()->view('errors.sys_halt');
        }

        return $next($request);
    }
}
