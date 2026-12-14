<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function create(Request $request)
    {
        $product = $request->produit ? Product::where('slug', $request->produit)->first() : null;
        $project = $request->projet ? Project::where('slug', $request->projet)->first() : null;
        $subject = $product ? "Devis : {$product->title}" : ($project ? "Projet similaire à : {$project->title}" : '');

        if (! $subject && $request->filled('sujet')) {
            $subject = mb_substr((string) $request->sujet, 0, 150);
        }

        return view('quotes.create', [
            'prefill' => mb_substr((string) $request->input('besoin', ''), 0, 2000),
            'product' => $product,
            'project' => $project,
            'subject' => $subject,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'email' => ['nullable', 'email', 'max:150'],
            'city' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
            'product_id' => ['nullable', 'exists:products,id'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'website' => ['prohibited'], // pot de miel anti-robots
        ]);

        $quote = QuoteRequest::create($data + [
            'number' => QuoteRequest::nextNumber(),
            'user_id' => $request->user()?->id,
            'status' => 'nouveau',
        ]);

        return redirect()->route('quotes.thanks')->with('quote_number', $quote->number);
    }

    public function thanks()
    {
        abort_unless(session('quote_number'), 404);

        return view('quotes.thanks', ['number' => session('quote_number')]);
    }
}
