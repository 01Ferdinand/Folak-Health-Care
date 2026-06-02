<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Display a listing of programs (Web view).
     */
    public function index(Request $request)
    {
        $category = $request->get('category');
        
        $programs = Program::active()
            ->ordered()
            ->when($category, function ($query, $category) {
                return $query->category($category);
            })
            ->get();

        return view('pages.programs', compact('programs', 'category'));
    }

    /**
     * Display the specified program.
     */
    public function show(Program $program)
    {
        if (!$program->is_active) {
            abort(404);
        }

        return view('pages.program-detail', compact('program'));
    }

    /**
     * Get all programs (API).
     */
    public function apiIndex(Request $request)
    {
        $category = $request->get('category');
        
        $programs = Program::active()
            ->ordered()
            ->when($category, function ($query, $category) {
                return $query->category($category);
            })
            ->get();

        return response()->json([
            'success' => true,
            'data' => $programs
        ]);
    }

    /**
     * Get a single program (API).
     */
    public function apiShow(Program $program)
    {
        if (!$program->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Program not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $program
        ]);
    }
}
