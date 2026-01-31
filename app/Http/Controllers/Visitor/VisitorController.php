<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function home()
    {
        $topCourses = Course::with(['instructor'])
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->limit(6)
            ->get();

        $totalStudents = User::where('role', 'student')->count();

        $totalCourses = Course::count();

        $topInstructors = User::where('role', 'instructor')
            ->withCount(['courses as total_students' => function ($query) {
                $query->join('enrollments', 'courses.id', '=', 'enrollments.course_id');
            }])
            ->get(['id', 'name']);

        return view('visitor.home', compact(
            'topCourses',
            'totalStudents',
            'totalCourses',
            'topInstructors'
        ));
    }

    public function courses()
    {
        return view('general.courses');
    }

    public function about()
    {
        return view('general.about');
    }

    public function login()
    {
        return view('livewire.pages.auth.login');
    }

    public function contact()
    {
        return view('visitor.contact');
    }
}
