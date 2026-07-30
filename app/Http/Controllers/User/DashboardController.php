<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('user.dashboard', [
            'invoiceCount' => auth()->user()->invoices()->count(),
            'totalSpent' => auth()->user()->invoices()->where('status', 'paid')->sum('total')
        ]);
    }
}
