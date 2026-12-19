<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OpportunityController extends Controller
{
    public function home()
    {
        $opportunities = Opportunity::where('status', 'published')
            ->where(fn($q) => $q->whereNull('application_deadline')->orWhereDate('application_deadline', '>=', today()))
            ->latest('published_at')->take(6)->get();

        return view('welcome', compact('opportunities'));
    }

    public function index(Request $request)
    {
        $query = Opportunity::where('status', 'published')
            ->where(fn($q) => $q->whereNull('application_deadline')->orWhereDate('application_deadline', '>=', today()));

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(fn($q) => $q->where('title', 'like', "%{$term}%")
                ->orWhere('organization', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%"));
        }
        if ($request->filled('category')) $query->where('category', $request->category);

        $opportunities = $query->latest('published_at')->paginate(10)->withQueryString();
        return view('opportunities.index', compact('opportunities'));
    }

    public function show(Opportunity $opportunity)
    {
        abort_unless($opportunity->status === 'published', 404);
        return view('opportunities.show', compact('opportunity'));
    }

    public function toggleSave(Request $request, Opportunity $opportunity)
    {
        $request->user()->savedOpportunities()->toggle($opportunity->id);
        return back()->with('status', 'Your saved opportunities have been updated.');
    }

    public function apply(Request $request, Opportunity $opportunity)
    {
        $request->user()->applications()->firstOrCreate(
            ['opportunity_id' => $opportunity->id],
            ['status' => 'interested', 'applied_at' => now()]
        );
        return back()->with('status', 'Added to your application tracker. Follow the official application instructions.');
    }
}
