<?php

namespace App\Http\Controllers;

use App\Models\StudyPaper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ElimuController extends Controller
{
    public function index(Request $request)
    {
        $query = StudyPaper::with('uploader')
            ->where('is_active', true)
            ->where('is_approved', true);

        // Filter by year
        if ($request->filled('year')) {
            $query->where('year_of_study', $request->year);
        }

        // Filter by course
        if ($request->filled('course')) {
            $query->where('course', 'like', "%{$request->course}%");
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('paper_type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('course', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $papers = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get unique courses for filter
        $courses = StudyPaper::where('is_active', true)
            ->where('is_approved', true)
            ->whereNotNull('course')
            ->distinct()
            ->pluck('course');

        // Stats
        $totalPapers = StudyPaper::where('is_active', true)->where('is_approved', true)->count();
        $totalDownloads = StudyPaper::where('is_active', true)->where('is_approved', true)->sum('downloads');

        return view('panel.elimu.index', compact('papers', 'courses', 'totalPapers', 'totalDownloads'));
    }

    public function create()
    {
        return view('panel.elimu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'course' => 'nullable|string|max:255',
            'year_of_study' => 'nullable|integer|in:1,2,3,4',
            'subject' => 'nullable|string|max:255',
            'paper_type' => 'required|in:exam,test,assignment,notes,other',
            'academic_year' => 'nullable|string|max:20',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:20480', // 20MB max
        ], [
            'title.required' => 'Tafadhali ingiza kichwa cha nyaraka',
            'file.required' => 'Tafadhali pakia faili',
            'file.mimes' => 'Faili lazima iwe PDF, Word, PowerPoint au Excel',
            'file.max' => 'Faili ni kubwa sana (max 20MB)',
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $fileExtension = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();

        // Generate unique file name
        $storedFileName = Str::slug($validated['title']) . '-' . time() . '.' . $fileExtension;

        // Store file
        $filePath = $file->storeAs('study_papers', $storedFileName, 'public');

        // Create record
        StudyPaper::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'course' => $validated['course'],
            'year_of_study' => $validated['year_of_study'],
            'subject' => $validated['subject'],
            'paper_type' => $validated['paper_type'],
            'academic_year' => $validated['academic_year'],
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => strtoupper($fileExtension),
            'file_size' => $fileSize,
            'uploaded_by' => Auth::id(),
            'is_approved' => Auth::user()->isMwenyekiti() || Auth::user()->isKatibu(), // Auto-approve for admins
            'is_active' => true,
        ]);

        return redirect()->route('elimu.index')
            ->with('success', 'Nyaraka imepakiwa kikamilifu!' . (Auth::user()->isMwanachama() ? ' Itaonekana baada ya kuidhinishwa.' : ''));
    }

    public function show(string $id)
    {
        $paper = StudyPaper::with('uploader')->findOrFail($id);
        $paper->incrementViews();

        return view('panel.elimu.show', compact('paper'));
    }

    public function download(string $id)
    {
        $paper = StudyPaper::findOrFail($id);

        if (!$paper->file_path || !Storage::disk('public')->exists($paper->file_path)) {
            return back()->with('error', 'Faili haipatikani');
        }

        $paper->incrementDownloads();

        return Storage::disk('public')->download($paper->file_path, $paper->file_name);
    }

    public function preview(string $id)
    {
        $paper = StudyPaper::findOrFail($id);

        if (!$paper->file_path || !Storage::disk('public')->exists($paper->file_path)) {
            return response()->json(['error' => 'File not found', 'path' => $paper->file_path], 404);
        }

        // Get the file content using Storage facade
        $fileContent = Storage::disk('public')->get($paper->file_path);

        return response($fileContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $paper->file_name . '"')
            ->header('Content-Length', strlen($fileContent))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function edit(string $id)
    {
        $paper = StudyPaper::findOrFail($id);
        return view('panel.elimu.edit', compact('paper'));
    }

    public function update(Request $request, string $id)
    {
        $paper = StudyPaper::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'course' => 'nullable|string|max:255',
            'year_of_study' => 'nullable|integer|in:1,2,3,4',
            'subject' => 'nullable|string|max:255',
            'paper_type' => 'required|in:exam,test,assignment,notes,other',
            'academic_year' => 'nullable|string|max:20',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:20480',
        ]);

        // Handle file upload if new file provided
        if ($request->hasFile('file')) {
            // Delete old file
            if ($paper->file_path && Storage::disk('public')->exists($paper->file_path)) {
                Storage::disk('public')->delete($paper->file_path);
            }

            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fileExtension = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();

            $storedFileName = Str::slug($validated['title']) . '-' . time() . '.' . $fileExtension;
            $filePath = $file->storeAs('study_papers', $storedFileName, 'public');

            $paper->file_path = $filePath;
            $paper->file_name = $fileName;
            $paper->file_type = strtoupper($fileExtension);
            $paper->file_size = $fileSize;
        }

        $paper->title = $validated['title'];
        $paper->description = $validated['description'];
        $paper->course = $validated['course'];
        $paper->year_of_study = $validated['year_of_study'];
        $paper->subject = $validated['subject'];
        $paper->paper_type = $validated['paper_type'];
        $paper->academic_year = $validated['academic_year'];
        $paper->save();

        return redirect()->route('elimu.index')
            ->with('success', 'Nyaraka imebadilishwa kikamilifu!');
    }

    public function destroy(string $id)
    {
        $paper = StudyPaper::findOrFail($id);

        // Delete file
        if ($paper->file_path && Storage::disk('public')->exists($paper->file_path)) {
            Storage::disk('public')->delete($paper->file_path);
        }

        $paper->delete();

        return redirect()->route('elimu.index')
            ->with('success', 'Nyaraka imefutwa kikamilifu!');
    }

    // Admin: list pending papers for approval
    public function pending()
    {
        $papers = StudyPaper::with('uploader')
            ->where('is_approved', false)
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('panel.elimu.pending', compact('papers'));
    }

    // Admin: reject a paper
    public function reject(string $id)
    {
        $paper = StudyPaper::findOrFail($id);
        $paper->update(['is_active' => false]);

        return back()->with('success', 'Nyaraka imekataliwa!');
    }

    // AJAX: Get stats data
    public function getStats()
    {
        $totalPapers = StudyPaper::count();
        $totalDownloads = StudyPaper::sum('downloads');
        $examCount = StudyPaper::where('paper_type', 'exam')->count();
        $notesCount = StudyPaper::where('paper_type', 'notes')->count();

        return response()->json([
            'total_papers' => $totalPapers,
            'total_downloads' => $totalDownloads,
            'exam_count' => $examCount,
            'notes_count' => $notesCount
        ]);
    }

    // AJAX: Get papers data for table
    public function getPapers(Request $request)
    {
        $query = StudyPaper::with('uploader')
            ->where('is_approved', true)
            ->where('is_active', true);

        // Apply filters
        if ($request->year) {
            $query->where('year_of_study', $request->year);
        }
        if ($request->type) {
            $query->where('paper_type', $request->type);
        }
        if ($request->course) {
            $query->where('course', 'like', "%{$request->course}%");
        }
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $papers = $query->orderBy('created_at', 'desc')->paginate(12);

        return response()->json([
            'papers' => $papers->items(),
            'pagination' => [
                'current_page' => $papers->currentPage(),
                'last_page' => $papers->lastPage(),
                'per_page' => $papers->perPage(),
                'total' => $papers->total(),
                'from' => $papers->firstItem(),
                'to' => $papers->lastItem()
            ]
        ]);
    }
}
