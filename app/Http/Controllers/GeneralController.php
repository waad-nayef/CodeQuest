<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Project;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GeneralController extends Controller
{

    public function index()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'instructor') {
                return redirect()->route('instructor.home');
            } elseif ($user->role === 'student') {
                return redirect()->route('student.home');
            }
        }

        return redirect()->route('visitor.home');
    }


    public function about()
    {
        $coursesCount = Course::count();
        $studentsCount = User::where('role', 'student')->count();

        return view('general.about', compact('coursesCount', 'studentsCount'));
    }

    public function coursesVisitor()
    {
        return view('general.courses');
    }

    public function courses()
    {
        $user = Auth::user();

        $enrolledCourseIds = $user
            ? $user->enrollments()->pluck('course_id')->toArray()
            : [];

        $courses = Course::with(['instructor'])
            ->latest()
            ->paginate(12);

        return view('general.courses', compact('user', 'courses', 'enrolledCourseIds'));
    }


    public function courseDetails(Course $course)
    {

        $course->load([
            'modules.topics',
            'projects',
            'instructor',
        ]);


        $studentCount = $course->enrollments()->count();

        return view('general.course-details', compact(
            'course',
            'studentCount'
        ));
    }
}
