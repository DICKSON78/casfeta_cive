<?php

namespace App\Http\Controllers;

use App\Models\Jumuiya;
use App\Models\Member;
use Illuminate\Http\Request;

class JumuiyaController extends Controller
{
    public function index()
    {
        $jumuiyas = Jumuiya::with('leader')
            ->withCount('members')
            ->orderBy('name')
            ->paginate(12);

        return view('panel.jumuiyas.index', compact('jumuiyas'));
    }

    public function create()
    {
        $members = Member::where('is_active', true)
            ->orderBy('first_name')
            ->get();

        return view('panel.jumuiyas.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:jumuiyas,name',
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'leader_id' => 'nullable|exists:members,id',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Tafadhali ingiza jina la jumuiya',
            'name.unique' => 'Jumuiya hii tayari ipo',
            'name.max' => 'Jina la jumuiya ni refu mno',
            'description.max' => 'Maelezo ni marefu mno',
            'leader_id.exists' => 'Kiongozi aliyechaguliwa hapatikani',
        ]);

        $validated['is_active'] = $request->has('is_active') || $request->input('is_active') ? true : false;

        if (!empty($validated['leader_id'])) {
            $leader = Member::find($validated['leader_id']);
            if ($leader) {
                $validated['leader_phone'] = $leader->phone;
            }
        }

        Jumuiya::create($validated);

        return redirect()->route('jumuiyas.index')
            ->with('success', 'Seli imeongezwa kikamilifu');
    }

    public function show(string $id)
    {
        $jumuiya = Jumuiya::with('leader')
            ->withCount('members')
            ->findOrFail($id);

        $members = $jumuiya->members()
            ->orderBy('first_name')
            ->paginate(15);

        return view('panel.jumuiyas.show', compact('jumuiya', 'members'));
    }

    public function edit(string $id)
    {
        $jumuiya = Jumuiya::with('leader')->findOrFail($id);
        $members = Member::where('is_active', true)
            ->orderBy('first_name')
            ->get();

        return view('panel.jumuiyas.edit', compact('jumuiya', 'members'));
    }

    public function update(Request $request, string $id)
    {
        $jumuiya = Jumuiya::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:jumuiyas,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'leader_id' => 'nullable|exists:members,id',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Tafadhali ingiza jina la jumuiya',
            'name.unique' => 'Jumuiya hii tayari ipo',
            'name.max' => 'Jina la jumuiya ni refu mno',
            'description.max' => 'Maelezo ni marefu mno',
            'leader_id.exists' => 'Kiongozi aliyechaguliwa hapatikani',
        ]);

        $validated['is_active'] = $request->has('is_active') || $request->input('is_active') ? true : false;

        if (!empty($validated['leader_id'])) {
            $leader = Member::find($validated['leader_id']);
            if ($leader) {
                $validated['leader_phone'] = $leader->phone;
            }
        } else {
            $validated['leader_phone'] = null;
        }

        $jumuiya->update($validated);

        return redirect()->route('jumuiyas.index')
            ->with('success', 'Seli imebadilishwa kikamilifu');
    }

    public function destroy(Request $request, string $id)
    {
        $jumuiya = Jumuiya::findOrFail($id);

        if ($jumuiya->members()->count() > 0) {
            return redirect()->route('jumuiyas.index')
                ->with('error', 'Seli hii haiwezi kufutwa kwa sababu ina wanachama');
        }

        $jumuiya->delete();

        return redirect()->route('jumuiyas.index')
            ->with('success', 'Seli imefutwa kikamilifu');
    }

    public function assignMembers(Request $request, string $id)
    {
        $jumuiya = Jumuiya::findOrFail($id);

        $validated = $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
        ]);

        Member::whereIn('id', $validated['member_ids'])
            ->update(['jumuiya_id' => $jumuiya->id]);

        return redirect()->route('jumuiyas.show', $id)
            ->with('success', 'Wanachama wameongezwa kwenye seli kikamilifu');
    }

    public function removeMember(Request $request, string $id, string $memberId)
    {
        $jumuiya = Jumuiya::findOrFail($id);
        $member = Member::findOrFail($memberId);

        if ($member->jumuiya_id == $jumuiya->id) {
            $member->update(['jumuiya_id' => null]);
        }

        return redirect()->route('jumuiyas.show', $id)
            ->with('success', 'Mwanachama ameondolewa kwenye seli');
    }

    public function getJumuiyasApi()
    {
        $jumuiyas = Jumuiya::with('leader')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($jumuiya) {
                return [
                    'id' => $jumuiya->id,
                    'name' => $jumuiya->name,
                    'display_name' => $jumuiya->display_name,
                    'leader_name' => $jumuiya->leader ? $jumuiya->leader->full_name : null,
                    'location' => $jumuiya->location,
                ];
            });

        return response()->json($jumuiyas);
    }
}
