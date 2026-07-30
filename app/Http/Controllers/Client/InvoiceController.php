<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $client = Auth::guard('client')->user();

        $query = Invoice::with('user')
            ->where('client_id', $client->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->latest()->paginate(10);
        $vendor = $client->user;

        return view('client.invoices.index', compact('client', 'invoices', 'vendor'));
    }
}
