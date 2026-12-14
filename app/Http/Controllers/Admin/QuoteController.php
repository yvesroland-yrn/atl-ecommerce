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

    public function edit(QuoteRequest $quote)
    {
        return view('admin.quotes.edit', compact('quote'));
    }

    public function update(Request $request, QuoteRequest $quote)
    {
        $quote->update($request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
            'status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))],
        ]));

        return redirect()->route('admin.quotes.show', $quote)->with('success', 'Demande de devis modifiée.');
    }

    public function destroy(QuoteRequest $quote)
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', "Demande {$quote->number} supprimée.");
    }

    public function updateStatus(Request $request, QuoteRequest $quote)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))]]);
        $quote->update($data);

        return back()->with('success', 'Statut de la demande mis à jour.');
    }
}
