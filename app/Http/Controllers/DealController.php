<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index()
    {
        // Get deals grouped by stage for Kanban board view
        $stages = ['Lead', 'Contacted', 'Proposal Made', 'Negotiation', 'Won', 'Lost'];
        $user = auth()->user();

        $deals = Deal::with('contact.company')
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('stage');

        return view('deals.index', compact('stages', 'deals'));
    }

    public function create()
    {
        $contacts = \App\Models\Contact::all();
        $companies = \App\Models\Company::all();
        return view('deals.create', compact('contacts', 'companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'expected_revenue' => 'numeric|nullable',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        $deal = Deal::create($request->all() + ['user_id' => auth()->id()]);
        return redirect()->route('deals.index')->with('success', 'Deal created.');
    }

    // Simplistic update for moving stages
    public function update(Request $request, Deal $deal)
    {
        $request->validate(['stage' => 'required|string']);
        $deal->update(['stage' => $request->stage]);

        // Mock Email Notification
        if ($request->stage === 'Won') {
            \Illuminate\Support\Facades\Log::info("EMAIL SENT: Congratulations on winning the deal: {$deal->name}!");
        }

        return redirect()->back()->with('success', 'Deal stage updated!');
    }
}
