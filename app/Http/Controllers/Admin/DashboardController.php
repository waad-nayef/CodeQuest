<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $liveCoursesCount = Course::count();
        $enrollmentsCount = Enrollment::count();
        $latestUsers = User::latest()->take(4)->get();
        $studentsCount    = User::where('role', 'student')->count();
        $instructorsCount = User::where('role', 'instructor')->count();
        $adminsCount      = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'usersCount',
            'liveCoursesCount',
            'enrollmentsCount',
            'latestUsers',
            'studentsCount',
            'instructorsCount',
            'adminsCount'
        ));
    }

    public function users()
    {
        $users = User::select('id', 'name', 'email', 'role', 'profile_picture', 'created_at')->get();
        return view('admin.users', compact('users'));
    }

    public function student()
    {
        return view('admin.student');
    }

    public function instructor()
    {
        return view('admin.instructor');
    }

    public function courses()
    {
        $courses = Course::with(['instructor'])
            ->withCount(['enrollments', 'modules', 'projects'])
            ->get();
        return view('admin.courses', compact('courses'));
    }
    public function enrollments()
    {
        $enrollments = Enrollment::with(['user', 'course'])->get();
        return view('admin.enrollments', compact('enrollments'));
    }

    public function destroyCourse(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses');
    }
    public function showInstructor($id)
    {
        $instructor = User::where('role', 'instructor')->findOrFail($id);

        $courses = Course::where('instructor_id', $id)
            ->withCount('enrollments')
            ->get();

        return view('admin.instructor', compact('instructor', 'courses'));
    }

    public function showStudent($id)
    {
        $student = User::where('role', 'student')->findOrFail($id);

        $enrollments = Enrollment::with('course')
            ->where('user_id', $student->id)
            ->get();

        return view('admin.student', compact('student', 'enrollments'));
    }
}
