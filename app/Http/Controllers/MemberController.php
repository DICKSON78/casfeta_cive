<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use App\Models\Role;
use App\Models\Jumuiya;
use App\Exports\MemberTemplateExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    /**
     * Display a listing of members with search and filters
     */
    public function index(Request $request)
    {
        $query = Member::query();

        // Search by name, email, or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('member_number', 'like', '%' . $search . '%');
            });
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Filter by year of study
        if ($request->filled('year_of_study')) {
            $query->where('year_of_study', $request->year_of_study);
        }

        // Filter by active status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }

        // Filter by pending status (for notification link)
        if ($request->get('status') === 'pending') {
            $query->where('is_active', false);
        }

        // Order by latest
        $members = $query->orderBy('created_at', 'desc')->paginate(7);

        // Get statistics
        $stats = [
            'total' => Member::count(),
            'active' => Member::active()->count(),
            'inactive' => Member::where('is_active', false)->count(),
            'pending' => User::where('is_active', false)->count(),
            'male' => Member::where('gender', 'Mme')->count(),
            'female' => Member::where('gender', 'Mke')->count(),
        ];

        // Get all distinct genders
        $genders = Member::whereNotNull('gender')
            ->distinct()
            ->pluck('gender')
            ->filter()
            ->values();

        // Handle AJAX request for table only
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('panel.members._table', compact('members'));
        }

        return view('panel.members.index', compact('members', 'stats', 'genders'));
    }

    /**
     * Show the form for creating a new member
     */
    public function create()
    {
        // Generate next member number for display - Format: CASFETA-YYYY-NNNN
        $fullYear = date('Y');
        $lastMember = Member::where('member_number', 'like', "CASFETA-{$fullYear}-%")
            ->orderBy('id', 'desc')
            ->first();

        $sequence = 1;
        if ($lastMember) {
            $parts = explode('-', $lastMember->member_number);
            $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        }

        $nextMemberNumber = 'CASFETA-' . $fullYear . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

        // Get all roles, departments, and jumuiyas for selection
        $roles = \App\Models\Role::all();
        $departments = \App\Models\Department::active()->get();
        $jumuiyas = \App\Models\Jumuiya::with('leader')->where('is_active', true)->orderBy('name')->get();

        return view('panel.members.create', compact('nextMemberNumber', 'roles', 'departments', 'jumuiyas'));
    }

    /**
     * Store a newly created member in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'required|in:Mme,Mke',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255|unique:members,email',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'id_number' => 'nullable|string|max:50',
            'year_of_study' => 'required|integer|in:1,2,3,4',
            'course_program' => 'nullable|string|max:255',
            'university' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'room_number' => 'nullable|string|max:100',
            'membership_year' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'notes' => 'nullable|string|max:1000',
            'role_id' => 'nullable|exists:roles,id',
            'department_id' => 'nullable|exists:departments,id',
            'jumuiya_id' => 'nullable|exists:jumuiyas,id',
            'create_user_account' => 'nullable|boolean',
        ], [
            'first_name.required' => 'Tafadhali ingiza jina la kwanza',
            'last_name.required' => 'Tafadhali ingiza jina la ukoo',
            'gender.required' => 'Tafadhali chagua jinsia',
            'phone.required' => 'Tafadhali ingiza nambari ya simu',
            'email.unique' => 'Barua pepe tayari imetumika',
            'year_of_study.required' => 'Tafadhali chagua mwaka wa masomo',
            'role_id.exists' => 'Jukumu liliochaguliwa halipo',
            'department_id.exists' => 'Idara iliyochaguliwa haipo',
            'jumuiya_id.exists' => 'Jumuiya iliyochaguliwa haipo',
        ]);

        // Auto-generate CASFETA member number - Format: CASFETA-YYYY-NNNN (Primary identifier and login)
        $fullYear = date('Y');
        $lastMember = Member::where('member_number', 'like', "CASFETA-{$fullYear}-%")
            ->orderBy('id', 'desc')
            ->first();

        $sequence = 1;
        if ($lastMember) {
            $parts = explode('-', $lastMember->member_number);
            $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
        }

        $validated['member_number'] = 'CASFETA-' . $fullYear . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
        $validated['is_active'] = true;

        // Create user account if requested or if role/department is assigned
        $user = null;
        if ($request->has('create_user_account') || $request->filled('role_id') || $request->filled('department_id')) {
            // Default to Mwanachama role if no role specified
            $roleId = $request->filled('role_id') ? $request->role_id : \App\Models\Role::where('slug', 'mwanachama')->orWhere('slug', 'mwanafunzi')->first()->id;

            $user = \App\Models\User::create([
                'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
                'email' => $validated['member_number'] . '@casfeta.org',
                'password' => \Hash::make($validated['last_name']),
                'role_id' => $roleId,
                'department_id' => $request->department_id,
                'is_active' => true,
            ]);

            $validated['user_id'] = $user->id;
        }

        $member = Member::create($validated);

        $message = 'Mwanafunzi ameongezwa kikamilifu';
        if ($user) {
            $message .= '. Akaunti ya mtumiaji imetengenezwa. Username: ' . $validated['member_number'] . ', Password: ' . $validated['last_name'];
        }

        return redirect()->route('members.index')
            ->with('success', $message);
    }

    /**
     * Display the specified member with their contributions
     */
    public function show($id)
    {
        $member = Member::with(['contributions', 'attendanceRecords.attendance'])->findOrFail($id);

        $totalContributions = $member->contributions()->sum('amount');

        return view('panel.members.show', compact('member', 'totalContributions'));
    }

    /**
     * Show the form for editing the specified member
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);

        return view('panel.members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage
     */
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'required|in:Mme,Mke',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255|unique:members,email,' . $id,
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'id_number' => 'nullable|string|max:50',
            'year_of_study' => 'required|integer|in:1,2,3,4',
            'course_program' => 'nullable|string|max:255',
            'university' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'room_number' => 'nullable|string|max:100',
            'membership_year' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string|max:1000',
        ], [
            'first_name.required' => 'Tafadhali ingiza jina la kwanza',
            'last_name.required' => 'Tafadhali ingiza jina la ukoo',
            'gender.required' => 'Tafadhali chagua jinsia',
            'phone.required' => 'Tafadhali ingiza nambari ya simu',
            'email.unique' => 'Barua pepe tayari imetumika',
            'year_of_study.required' => 'Tafadhali chagua mwaka wa masomo',
        ]);

        // Handle is_active checkbox
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Taarifa za mwanafunzi zimesasishwa kikamilifu');
    }

    /**
     * Remove the specified member from storage (soft delete)
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Mwanafunzi amefutwa kikamilifu',
            ]);
        }

        return redirect()->route('members.index')
            ->with('success', 'Mwanafunzi amefutwa kikamilifu');
    }

    /**
     * Show member's contribution history
     */
    public function contributions($id)
    {
        $member = Member::findOrFail($id);

        $contributions = $member->contributions()
            ->orderBy('contribution_date', 'desc')
            ->paginate(7);

        $totalContributions = $member->contributions()->sum('amount');

        $yearlyContributions = $member->contributions()
            ->selectRaw('YEAR(contribution_date) as year, SUM(amount) as total')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();

        // Get unique contribution types from descriptions
        $contributionTypes = $member->contributions()
            ->selectRaw('SUBSTRING_INDEX(description, " - ", 1) as type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('panel.members.contributions', compact(
            'member',
            'contributions',
            'totalContributions',
            'yearlyContributions',
            'contributionTypes'
        ));
    }

    /**
     * Show bulk import form
     */
    public function importForm()
    {
        return view('panel.members.import');
    }

    /**
     * Process bulk import of members
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ], [
            'file.required' => 'Tafadhali chagua faili la kuingiza',
            'file.mimes' => 'Faili lazima liwe aina ya Excel au CSV',
            'file.max' => 'Ukubwa wa faili usizidi 10MB',
        ]);

        try {
            $file = $request->file('file');
            $data = Excel::toArray([], $file)[0];

            // Skip first 6 header rows (church info, title, instructions, etc.)
            // Data starts from row 7 (index 6) in the Excel template
            $data = array_slice($data, 6);

            $imported = 0;
            $errors = [];
            $currentYear = date('y'); // Get last 2 digits for TYY format

            // Get default Mwanachama role for user accounts
            $defaultRole = Role::where('slug', 'mwanachama')->first();

            foreach ($data as $index => $row) {
                $rowNumber = $index + 7; // +7 because we skipped 6 header rows and Excel rows start at 1

                // Skip empty rows or rows that look like notes/instructions
                if (empty($row[0]) && empty($row[2])) {
                    continue;
                }

                // Skip if first cell contains instruction text (like the sample note row)
                $firstCell = trim($row[0] ?? '');
                if (strpos($firstCell, '↑') !== false || strpos($firstCell, 'Mfano') !== false) {
                    continue;
                }

                // Look up jumuiya by name
                $jumuiyaId = null;
                $jumuiyaName = $row[13] ?? null;
                if ($jumuiyaName) {
                    $jumuiya = Jumuiya::where('name', 'like', '%' . trim($jumuiyaName) . '%')->first();
                    $jumuiyaId = $jumuiya ? $jumuiya->id : null;
                }

                // Map Excel columns to database fields (new order matching template)
                $memberData = [
                    'first_name' => trim($row[0] ?? ''),
                    'middle_name' => trim($row[1] ?? ''),
                    'last_name' => trim($row[2] ?? ''),
                    'date_of_birth' => $row[3] ?? null,
                    'gender' => trim($row[4] ?? ''),
                    'id_number' => trim($row[5] ?? ''),
                    'phone' => trim($row[6] ?? ''),
                    'email' => trim($row[7] ?? '') ?: null,
                    'address' => trim($row[8] ?? ''),
                    'house_number' => trim($row[9] ?? ''),
                    'block_number' => trim($row[10] ?? ''),
                    'city' => trim($row[11] ?? ''),
                    'region' => trim($row[12] ?? ''),
                    'jumuiya_id' => $jumuiyaId,
                    'baptism_date' => $row[14] ?? null,
                    'confirmation_date' => $row[15] ?? null,
                    'marital_status' => trim($row[16] ?? ''),
                    'special_group' => trim($row[17] ?? ''),
                    'occupation' => trim($row[18] ?? ''),
                    'church_elder' => trim($row[19] ?? ''),
                    'spouse_name' => trim($row[20] ?? ''),
                    'spouse_phone' => trim($row[21] ?? ''),
                    'neighbor_name' => trim($row[22] ?? ''),
                    'neighbor_phone' => trim($row[23] ?? ''),
                ];

                // Validate row data
                $validator = Validator::make($memberData, [
                    'first_name' => 'required|string|max:100',
                    'last_name' => 'required|string|max:100',
                    'date_of_birth' => 'required|date',
                    'gender' => 'required|in:Mme,Mke',
                    'phone' => 'required|string|max:20',
                    'email' => 'nullable|email|max:255|unique:members,email',
                    'marital_status' => 'required|in:Hajaoa/Hajaolewa,Ameoa/Ameolewa,Mjane/Mgane,Talaka',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Mstari {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Auto-generate member number - Format: TYY-03-NNNN (4 digits)
                $lastMember = Member::where('member_number', 'like', "T{$currentYear}-03-%")
                    ->orderBy('id', 'desc')
                    ->first();

                $sequence = 1;
                if ($lastMember) {
                    // Extract sequence number from format TYY-03-NNNN
                    $parts = explode('-', $lastMember->member_number);
                    $sequence = isset($parts[2]) ? intval($parts[2]) + 1 : 1;
                }

                $memberNumber = 'T' . $currentYear . '-03-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
                $memberData['member_number'] = $memberNumber;

                // Set envelope number same as member number
                $memberData['envelope_number'] = $memberNumber;

                $memberData['is_active'] = true;

                // Create User account with password = last name
                $user = User::create([
                    'name' => trim($memberData['first_name'] . ' ' . $memberData['last_name']),
                    'email' => $memberNumber . '@casfeta.org',
                    'password' => Hash::make($memberData['last_name']),
                    'role_id' => $defaultRole ? $defaultRole->id : null,
                    'is_active' => true,
                ]);

                $memberData['user_id'] = $user->id;

                Member::create($memberData);
                $imported++;
            }

            if ($imported > 0) {
                $message = "Wanachama {$imported} wameongezwa kikamilifu. Kila mwanafunzi ana akaunti ya mtumiaji - Username: Namba ya Muumini, Password: Jina la Ukoo";
                if (count($errors) > 0) {
                    $message .= ". Kuna makosa " . count($errors) . " katika baadhi ya mistari.";
                }
                return redirect()->route('members.index')
                    ->with('success', $message)
                    ->with('import_errors', $errors);
            } else {
                return redirect()->back()
                    ->with('error', 'Hakuna mwanafunzi aliyeongezwa. Angalia makosa.')
                    ->with('import_errors', $errors);
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Kuna tatizo katika kusoma faili: ' . $e->getMessage());
        }
    }

    /**
     * Download sample import template (Excel format with green headers)
     */
    public function downloadTemplate()
    {
        return Excel::download(new MemberTemplateExport, 'template_waumini_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Generate QR code for a member
     */
    public function generateQrCode($id)
    {
        $member = Member::findOrFail($id);

        // Generate URL that will be encoded in QR code
        $url = route('members.scan.show', ['member_number' => $member->member_number]);

        // Generate QR code as SVG
        $qrCode = QrCode::size(200)
            ->margin(2)
            ->generate($url);

        return response($qrCode)->header('Content-Type', 'image/svg+xml');
    }

    /**
     * Show QR scanner page
     */
    public function scanner()
    {
        return view('panel.members.scanner');
    }

    /**
     * Get member info by scanning QR code (via member number)
     */
    public function getMemberByNumber($memberNumber)
    {
        $member = Member::where('member_number', $memberNumber)->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Mwanafunzi hajapatikana'
            ], 404);
        }

        $totalContributions = $member->contributions()->sum('amount');

        return response()->json([
            'success' => true,
            'member' => [
                'id' => $member->id,
                'member_number' => $member->member_number,
                'full_name' => $member->full_name,
                'gender' => $member->gender,
                'phone' => $member->phone,
                'email' => $member->email,
                'address' => $member->address,
                'city' => $member->city,
                'region' => $member->region,
                'year_of_study' => $member->year_of_study,
                'course_program' => $member->course_program,
                'university' => $member->university,
                'registration_number' => $member->registration_number,
                'room_number' => $member->room_number,
                'membership_year' => $member->membership_year,
                'is_active' => $member->is_active,
                'total_contributions' => number_format($totalContributions, 2),
            ]
        ]);
    }

    /**
     * Activate a member account
     */
    public function activate($id)
    {
        $member = Member::findOrFail($id);
        $member->update(['is_active' => true]);

        // Also activate associated user if exists
        if ($member->user) {
            $member->user->update(['is_active' => true]);
        }

        $message = 'Mwanafunzi ' . $member->full_name . ' ameanzishwa kikamilifu';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Deactivate a member account
     */
    public function deactivate($id)
    {
        $member = Member::findOrFail($id);
        $member->update(['is_active' => false]);

        // Also deactivate associated user if exists
        if ($member->user) {
            $member->user->update(['is_active' => false]);
        }

        $message = 'Mwanafunzi ' . $member->full_name . ' amesimamishwa';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Bulk activate members
     */
    public function bulkActivate(Request $request)
    {
        $validated = $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id',
            'action' => 'required|in:activate,deactivate',
        ]);

        $isActive = $validated['action'] === 'activate';

        $members = Member::whereIn('id', $validated['member_ids'])->get();

        foreach ($members as $member) {
            $member->update(['is_active' => $isActive]);

            // Also update associated user
            if ($member->user) {
                $member->user->update(['is_active' => $isActive]);
            }
        }

        $action = $isActive ? 'wameanzishwa' : 'wamesimamishwa';
        return redirect()->back()
            ->with('success', 'Wanachama ' . count($validated['member_ids']) . ' ' . $action . ' kikamilifu');
    }

    /**
     * Search members for AJAX
     */
    public function search(Request $request)
    {
        $search = $request->input('q', '');

        $members = Member::where(function($q) use ($search) {
                $q->where('first_name', 'like', '%' . $search . '%')
                  ->orWhere('last_name', 'like', '%' . $search . '%')
                  ->orWhere('member_number', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            })
            ->where('is_active', true)
            ->limit(20)
            ->get(['id', 'first_name', 'middle_name', 'last_name', 'member_number', 'phone']);

        return response()->json($members->map(function($member) {
            return [
                'id' => $member->id,
                'text' => $member->full_name . ' (' . $member->member_number . ')',
                'full_name' => $member->full_name,
                'member_number' => $member->member_number,
                'phone' => $member->phone,
            ];
        }));
    }
}