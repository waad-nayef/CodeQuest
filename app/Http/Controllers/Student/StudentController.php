<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\CompletedProject;
use App\Models\CompletedTopic;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Project;
use App\Models\ProjectSubmission;
use App\Models\Topic;
use App\Models\User;
use App\Services\Cart\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
    ) {}

    public function home()
    {
        $topCourses = Course::with(['instructor'])
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->limit(6)
            ->get();

        $user = Auth::user();
        $enrollments = Enrollment::where('user_id', $user->id)->with('course')->latest('created_at')->take(3)->get();
        $lastEnrollment = Enrollment::where('user_id', $user->id)->with('course')->latest('created_at')->first();

        return view('student.home', compact('user', 'enrollments', 'topCourses', 'lastEnrollment'));
    }

    public function enrolledCourseDetails($courseId)
    {
        $user = Auth::user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->firstOrFail();

        $course = Course::with([
            'modules.topics',
            'projects',
            'instructor'
        ])->findOrFail($courseId);

        $completedTopicIds = CompletedTopic::where('user_id', $user->id)
            ->pluck('topic_id')
            ->toArray();

        $completedProjectIds = ProjectSubmission::where('user_id', $user->id)
            ->where('status', 'approved')
            ->pluck('project_id')
            ->toArray();

        $nextTopic = null;
        foreach ($course->modules as $module) {
            foreach ($module->topics as $topic) {
                if (!in_array($topic->id, $completedTopicIds)) {
                    $nextTopic = $topic;
                    break 2;
                }
            }
        }

        $totalTopics = $course->modules->sum(fn($m) => $m->topics->count());

        $leaderboard = User::whereHas('enrollments', function ($q) use ($courseId) {
            $q->where('course_id', $courseId);
        })
            ->with('student')
            ->get()
            ->sortByDesc(fn($u) => $u->student->total_xp ?? 0)
            ->take(10);

        return view('student.enrolled-course-details', compact(
            'course',
            'enrollment',
            'completedTopicIds',
            'completedProjectIds',
            'nextTopic',
            'totalTopics',
            'leaderboard',
            'user'
        ));
    }

    public function myCourses()
    {
        $user = Auth::user();
        $enrollments = $user->enrollments()->with('course')->get();
        return view('student.my-courses', compact('enrollments', 'user'));
    }

    public function profile()
    {
        $user = Auth::user();
        $student = $user->student;

        $enrollments = $user->enrollments()
            ->with(['course.modules', 'course.instructor'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('student.profile', compact('user', 'student', 'enrollments'));
    }

    public function project(Project $project)
    {
        $user = Auth::user();

        if (! $user->enrollments()->where('course_id', $project->course_id)->exists()) {
            abort(403);
        }

        $userSubmission = ProjectSubmission::where('user_id', $user->id)
            ->where('project_id', $project->id)
            ->first();

        $isCompleted = $userSubmission && $userSubmission->status === 'approved';
        $course = $project->course;

        $instructions = $project->instructions ?? collect();
        $resources = $project->resources ?? collect();

        return view('student.project', compact(
            'project',
            'userSubmission',
            'isCompleted',
            'course',
            'instructions',
            'resources'
        ));
    }

    public function topic(Topic $topic, Request $request)
    {
        $user = Auth::user();

        if (! $user->enrollments()->where('course_id', $topic->module->course_id)->exists()) {
            return view('errors.404');
        }

        $course = $topic->module->course;

        $alreadyCompleted = CompletedTopic::where('user_id', $user->id)
            ->where('topic_id', $topic->id)
            ->exists();

        if ($request->query('complete') == 1 && ! $alreadyCompleted) {
            CompletedTopic::create([
                'user_id' => $user->id,
                'topic_id' => $topic->id,
            ]);

            if ($user->student) {
                $user->student->increment('total_xp', $topic->xp_points ?? 0);
            }

            $enrollment = $user->enrollments()
                ->where('course_id', $course->id)
                ->first();

            if ($enrollment) {
                $totalTopics = $course->modules->sum(fn($m) => $m->topics->count());

                $completedCount = CompletedTopic::where('user_id', $user->id)
                    ->whereIn(
                        'topic_id',
                        $course->modules->flatMap->topics->pluck('id')
                    )
                    ->count();

                $enrollment->progress_percentage = round(
                    ($completedCount / max($totalTopics, 1)) * 100
                );

                $enrollment->save();
            }
        }

        $allTopics = collect();
        foreach ($course->modules()->orderBy('order')->get() as $module) {
            foreach ($module->topics()->orderBy('order')->get() as $t) {
                $allTopics->push($t);
            }
        }

        $currentIndex = $allTopics->search(fn($t) => $t->id === $topic->id);
        $previousTopic = $currentIndex > 0 ? $allTopics[$currentIndex - 1] : null;
        $nextTopic = $currentIndex < $allTopics->count() - 1 ? $allTopics[$currentIndex + 1] : null;

        return view('student.topic', compact(
            'topic',
            'previousTopic',
            'nextTopic',
            'course',
            'alreadyCompleted'
        ));
    }

    public function enroll($id)
    {
        $user = Auth::user();

        if ($user->enrollments()->where('course_id', $id)->exists()) {
            return redirect()->route('student.enrolled-course-details', $id);
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $id,
            'progress_percentage' => 0,
            'enrolled_at' => now(),
        ]);

        return redirect()->route('student.enrolled-course-details', $id);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|max:5120',
        ]);

        $user->name = $request->name;

        if ($request->hasFile('profile_picture')) {
            $filename = time() . '.' . $request->file('profile_picture')->getClientOriginalExtension();
            $request->file('profile_picture')->move(public_path('general/img/person/students'), $filename);
            $user->profile_picture = $filename;
        }

        $user->save();
        return back()->with('success', 'Profile updated successfully.');
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $this->cart->addCourse(Auth::id(), (int) $request->course_id);

        return back()->with('success', 'Course added to cart!');
    }


    public function removeFromCart($id)
    {
        CartItem::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Course removed from cart.');
    }

    public function completeTopic(Topic $topic)
    {
        $user = auth()->user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $topic->module->course_id)
            ->firstOrFail();

        if (!CompletedTopic::where('user_id', $user->id)->where('topic_id', $topic->id)->exists()) {

            CompletedTopic::create([
                'user_id' => $user->id,
                'topic_id' => $topic->id,
            ]);

            $enrollment->increment('completed_topics');
            $enrollment->increment('xp_earned', $topic->xp_points ?? 10);
            $enrollment->last_topic_id = $topic->id;

            $this->recalculateEnrollmentProgress($enrollment);
        }

        return redirect()->route('student.topic', $topic);
    }

    public function submitProject(Request $request, Project $project)
    {
        $user = Auth::user();

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $project->course_id)
            ->firstOrFail();

        if (!CompletedProject::where('user_id', $user->id)->where('project_id', $project->id)->exists()) {

            CompletedProject::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'repo_url' => $request->project_url,
            ]);

            $enrollment->increment('completed_projects');
            $enrollment->increment('xp_earned', $project->xp_points);
            $enrollment->last_project_id = $project->id;

            $this->recalculateEnrollmentProgress($enrollment);
        }

        return back()->with('success', 'Project submitted successfully!');
    }
    public function remove(CartItem $cartItem)
    {
        $this->cart->removeCartItem(Auth::id(), $cartItem);

        return back()->with('success', 'Course removed from cart');
    }
}
