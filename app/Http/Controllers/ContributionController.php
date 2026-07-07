<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Member;
use Illuminate\Http\Request;

class ContributionController extends Controller
{
    public function index(Request $request)
    {
        $query = Contribution::with('member');

        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }
        if ($request->filled('month')) {
            $query->whereMonth('contribution_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('contribution_date', $request->year);
        }

        $contributions = $query->orderBy('contribution_date', 'desc')->paginate(15);
        $totalAmount = $query->sum('amount');
        $members = Member::active()->orderBy('first_name')->get();

        return view('panel.contributions.index', compact('contributions', 'totalAmount', 'members'));
    }

    public function create()
    {
        $members = Member::active()->orderBy('first_name')->get();
        return view('panel.contributions.create', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'contribution_date' => 'required|date',
            'month_for' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Contribution::create([
            ...$request->only('member_id', 'amount', 'contribution_date', 'month_for', 'description'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('contributions.index')
            ->with('success', 'Mchango umehifadhiwa kikamilifu.');
    }

    public function show($id)
    {
        $contribution = Contribution::with(['member', 'creator'])->findOrFail($id);
        return view('panel.contributions.show', compact('contribution'));
    }

    public function edit($id)
    {
        $contribution = Contribution::findOrFail($id);
        $members = Member::active()->orderBy('first_name')->get();
        return view('panel.contributions.edit', compact('contribution', 'members'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'contribution_date' => 'required|date',
        ]);

        $contribution = Contribution::findOrFail($id);
        $contribution->update($request->only('member_id', 'amount', 'contribution_date', 'month_for', 'description'));

        return redirect()->route('contributions.index')
            ->with('success', 'Mchango umebadilishwa kikamilifu.');
    }

    public function destroy($id)
    {
        Contribution::findOrFail($id)->delete();
        return redirect()->route('contributions.index')
            ->with('success', 'Mchango umefutwa.');
    }
}
