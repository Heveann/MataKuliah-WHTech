<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses.
     */
    public function index()
    {
        $courses = Course::paginate(10);
        
        return view('courses.index', compact('courses'));
    }

    /**
     * Search courses via API with pagination
     */
    public function search(Request $request)
    {
        $searchTerm = $request->query('q', '');
        $page = $request->query('page', 1);
        $perPage = 10;

        if (empty($searchTerm)) {
            $courses = Course::paginate($perPage, ['*'], 'page', $page);
        } else {
            $courses = Course::where('course_code', 'LIKE', "%{$searchTerm}%")
                ->orWhere('name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('lecturer', 'LIKE', "%{$searchTerm}%")
                ->paginate($perPage, ['*'], 'page', $page);
        }

        return response()->json([
            'success' => true,
            'data' => $courses->items(),
            'pagination' => [
                'current_page' => $courses->currentPage(),
                'total' => $courses->total(),
                'per_page' => $courses->perPage(),
                'last_page' => $courses->lastPage(),
                'from' => $courses->firstItem(),
                'to' => $courses->lastItem(),
            ]
        ]);
    }
}
