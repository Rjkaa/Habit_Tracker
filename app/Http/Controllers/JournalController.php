<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJournalRequest;
use App\Models\Journal;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $journals = auth()->user()->journals()->recent()->paginate(10);

        return view('journals.index', compact('journals'));
    }

    public function store(StoreJournalRequest $request): RedirectResponse
    {
        auth()->user()->journals()->updateOrCreate(
            ['date' => $request->date],
            $request->validated()
        );

        return redirect()->route('journals.index')->with('success', 'Journal saved.');
    }
}


