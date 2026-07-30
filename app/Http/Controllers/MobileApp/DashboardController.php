<?php

namespace App\Http\Controllers\MobileApp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use App\Models\Addon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $stats = [
            'total_clients' => Client::where('user_id', $userId)->count(),
            'total_invoices' => Invoice::where('user_id', $userId)->count(),
            'paid_invoices' => Invoice::where('user_id', $userId)->where('status', 'paid')->count(),
            'pending_invoices' => Invoice::where('user_id', $userId)->where('status', 'pending')->count(),
            'total_revenue' => Invoice::where('user_id', $userId)->where('status', 'paid')->sum('total'),
            'pending_amount' => Invoice::where('user_id', $userId)->where('status', 'pending')->sum('total'),
        ];

        $recentInvoices = Invoice::with('client')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        $user = auth()->user();
        $photoExists = $user->profile_photo && file_exists(public_path('uploads/avatars/' . $user->profile_photo));
        
        $user->profile_photo_url = $photoExists 
            ? asset('uploads/avatars/' . $user->profile_photo) . '?t=' . time()
            : asset('assets/images/default-profile.png');
            
        if ($photoExists) {
            $photoPath = public_path('uploads/avatars/' . $user->profile_photo);
            $type = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));
            if ($type === 'jpg') $type = 'jpeg';
            $data = file_get_contents($photoPath);
            $user->base64_image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $user->base64_image = null;
            $user->profile_photo_url = asset('assets/images/default-profile.png');
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'stats' => $stats,
                'recent_invoices' => $recentInvoices,
                'digital_product_active' => Addon::where('name', 'DigitalProduct')->where('is_active', true)->exists(),
            ]
        ]);
    }
}
