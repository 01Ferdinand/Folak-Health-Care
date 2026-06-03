<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Program;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Display admin dashboard.
     */
    public function dashboard()
    {
        $stats = [
            'total_enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::new()->count(),
            'contacted_enquiries' => Enquiry::contacted()->count(),
            'resolved_enquiries' => Enquiry::resolved()->count(),
            'total_programs' => Program::count(),
            'active_programs' => Program::active()->count(),
            'total_blog_posts' => BlogPost::count(),
            'published_posts' => BlogPost::published()->count(),
        ];

        $recent_enquiries = Enquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_enquiries'));
    }

    /**
     * Display all enquiries.
     */
    public function enquiries(Request $request)
    {
        $status = $request->get('status');
        
        $enquiries = Enquiry::query()
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(20);

        return view('admin.enquiries.index', compact('enquiries', 'status'));
    }

    /**
     * Update enquiry status.
     */
    public function updateEnquiryStatus(Request $request, Enquiry $enquiry)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,resolved',
            'admin_notes' => 'nullable|string',
        ]);

        $enquiry->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        if ($request->status === 'contacted' && !$enquiry->contacted_at) {
            $enquiry->markAsContacted();
        } elseif ($request->status === 'resolved' && !$enquiry->resolved_at) {
            $enquiry->markAsResolved();
        }

        return redirect()->back()->with('success', 'Enquiry status updated successfully.');
    }

    /**
     * Delete an enquiry.
     */
    public function deleteEnquiry(Enquiry $enquiry)
    {
        $enquiry->delete();
        return redirect()->back()->with('success', 'Enquiry deleted successfully.');
    }

    /**
     * Display all programs.
     */
    public function programs()
    {
        $programs = Program::ordered()->paginate(20);
        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Show form to create program.
     */
    public function createProgram()
    {
        return view('admin.programs.create');
    }

    /**
     * Store a new program.
     */
    public function storeProgram(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'benefits' => 'required|array',
            'benefits.*' => 'required|string',
            'target_audience' => 'required|string',
            'category' => 'required|in:life-skills,community,therapy,social,wellness',
            'icon' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ]);

        Program::create($validated);

        return redirect()->route('admin.programs')->with('success', 'Program created successfully.');
    }

    /**
     * Show form to edit program.
     */
    public function editProgram(Program $program)
    {
        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update a program.
     */
    public function updateProgram(Request $request, Program $program)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'benefits' => 'required|array',
            'benefits.*' => 'required|string',
            'target_audience' => 'required|string',
            'category' => 'required|in:life-skills,community,therapy,social,wellness',
            'icon' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ]);

        $program->update($validated);

        return redirect()->route('admin.programs')->with('success', 'Program updated successfully.');
    }

    /**
     * Delete a program.
     */
    public function deleteProgram(Program $program)
    {
        $program->delete();
        return redirect()->back()->with('success', 'Program deleted successfully.');
    }

    /**
     * API: Get enquiry statistics.
     */
    public function apiEnquiries(Request $request)
    {
        $status = $request->get('status');
        
        $enquiries = Enquiry::query()
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $enquiries
        ]);
    }

    /**
     * API: Update enquiry status.
     */
    public function apiUpdateEnquiryStatus(Request $request, Enquiry $enquiry)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,resolved',
        ]);

        if ($request->status === 'contacted') {
            $enquiry->markAsContacted();
        } elseif ($request->status === 'resolved') {
            $enquiry->markAsResolved();
        } else {
            $enquiry->update(['status' => $request->status]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $enquiry->fresh()
        ]);
    }

    /**
     * API: Delete enquiry.
     */
    public function apiDeleteEnquiry(Enquiry $enquiry)
    {
        $enquiry->delete();

        return response()->json([
            'success' => true,
            'message' => 'Enquiry deleted successfully'
        ]);
    }
}
