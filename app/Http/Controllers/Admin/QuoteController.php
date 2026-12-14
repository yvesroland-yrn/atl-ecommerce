<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $quotes = QuoteRequest::with('product', 'project')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.quotes.index', compact('quotes'));
    }

    public function show(QuoteRequest $quote)
    {
        $quote->load('product', 'project', 'user');

        return view('admin.quotes.show', compact('quote'));
    }

    public function updateStatus(Request $request, QuoteRequest $quote)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))]]);
        $quote->update($data);

        return back()->with('success', 'Statut de la demande mis à jour.');
    }
}
