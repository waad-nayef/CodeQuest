<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Project;
use App\Models\ProjectSubmission;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class InstructorController extends Controller
{
    public function home()
    {
        $user = Auth::user();

        $courses = Course::where('instructor_id', $user->id)
            ->with(['modules', 'enrollments'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('instructor.home', compact('user', 'courses'));
    }

    public function generateCourse()
    {
        return view('instructor.generate-course');
    }

    public function editCourse(Request $request)
    {
        $course = null;
        if ($request->has('id')) {
            $course = Course::with(['modules.topics.tasks'])->findOrFail($request->id);
            if ($course && $course->instructor_id !== Auth::id()) {
                return route('errors.404');
            }
        }

        $categories = Category::all();
        return view('instructor.edit-course', compact('course', 'categories'));
    }

    public function myCourseDetails(Request $request)
    {
        $id = $request->query('id');

        if (!$id) {
            return redirect()->route('instructor.home');
        }

        $course = Course::with([
            'modules.topics',
            'enrollments.user.student'
        ])
            ->findOrFail($id);

        if ($course->instructor_id !== Auth::id()) {
            route("errors.404");
        }

        $leaderboard = $course->enrollments->map(function ($enrollment) {
            return $enrollment->user;
        })->sortByDesc(function ($user) {
            return $user->student->total_xp;
        })->values()->take(10);

        return view('instructor.my-course-details', compact('course', 'leaderboard'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('instructor.profile', compact('user'));
    }

    public function editProject(Request $request)
    {
        $project = null;
        if ($request->has('id')) {
            $project = Project::with('course')->findOrFail($request->id);

            if ($project && $project->course->instructor_id !== Auth::id()) {
                return view('errors.404');
            }
        }

        $courseId = $request->query('course_id');

        return view('instructor.edit-project', compact('project', 'courseId'));
    }

    public function editTopic(Request $request)
    {
        $topic = null;
        if ($request->has('id')) {
            $topic = Topic::with(['module'])->find($request->id);
            $moduleId = $topic->module_id;
        } else {
            $moduleId = $request->query('module_id');
        }

        return view('instructor.edit-topic', compact('topic', 'moduleId'));
    }

    public function saveTopic(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'module_id' => 'required_without:topic_id|exists:modules,id',
            'topic_id' => 'nullable|exists:topics,id',
        ]);

        if ($request->topic_id) {
            $topic = Topic::findOrFail($request->topic_id);
            $topic->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);
        } else {
            $topic = Topic::create([
                'module_id' => $request->module_id,
                'title' => $request->title,
                'content' => $request->content,
                'xp_points' => 5,
                'order' => Topic::where('module_id', $request->module_id)->max('order') + 1,
            ]);
        }

        $courseId = $topic->module->course_id;

        return redirect()->route('instructor.edit-course', ['id' => $courseId])
            ->with('success', 'Topic saved successfully!');
    }

    public function storeCourse(Request $request)
    {
        $user = Auth::user();

        if (!$user->instructor) {
            return view('errors.404');
        }

        $request->validate([
            'courseTitle' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'pricing' => 'required|in:free,paid',
            'price' => 'nullable|numeric|min:0',
            'courseThumbnail' => 'nullable|image',
        ]);

        $course = Course::create([
            'instructor_id' => $user->id,
            'category_id' => $request->category_id,
            'title' => $request->courseTitle,
            'short_description' => $request->short_description,
            'full_description' => $request->full_description,
            'difficulty' => $request->difficulty,
            'pricing' => $request->pricing,
            'price' => $request->pricing === 'paid' ? $request->price : 0,
            'thumbnail' => $this->handleThumbnailUpload($request),
        ]);


        return redirect()
            ->route('instructor.edit-course', ['id' => $course->id])
            ->with('success', 'Course created successfully!');
    }


    public function updateCourse(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user || !$user->instructor) {
            return view('errors.404');
        }

        $course = Course::where('id', $id)
            ->where('instructor_id', $user->id)
            ->firstOrFail();


        $request->validate([
            'courseTitle' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'pricing' => 'required|in:free,paid',
            'price' => 'nullable|numeric|min:0',
            'courseThumbnail' => 'nullable|image',
        ]);

        $course->update([
            'title' => $request->courseTitle,
            'short_description' => $request->short_description,
            'full_description' => $request->full_description,
            'category_id' => $request->category_id,
            'difficulty' => $request->difficulty,
            'pricing' => $request->pricing,
            'price' => $request->pricing === 'paid' ? $request->price : 0,
            'thumbnail' => $request->hasFile('courseThumbnail')
                ? $this->handleThumbnailUpload($request)
                : $course->thumbnail,
        ]);

        return redirect()
            ->route('instructor.edit-course', ['id' => $course->id])
            ->with('success', 'Course updated successfully!');
    }


    public function storeModule(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $module = new Module();
        $module->course_id = $request->course_id;
        $module->title = $request->title;
        $module->description = $request->description;
        $module->order = Module::where('course_id', $request->course_id)->max('order') + 1;
        $module->save();

        return redirect()->back()->with('success', 'Module added successfully');
    }

    public function updateModule(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $module = Module::findOrFail($id);
        $module->title = $request->title;
        $module->description = $request->description;
        $module->save();

        return redirect()->back()->with('success', 'Module updated successfully');
    }

    public function deleteModule($id)
    {
        $module = Module::findOrFail($id);
        $module->delete();

        return redirect()->back()->with('success', 'Module deleted successfully');
    }

    public function deleteTopic($id)
    {
        $topic = Topic::findOrFail($id);
        $topic->delete();

        return redirect()->back()->with('success', 'Topic deleted successfully');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string',
            'profile_picture' => 'nullable|image',
        ]);

        $user->name = $request->name;
        $user->headline = $request->headline;

        if ($request->hasFile('profile_picture')) {

            $filename = time() . '.' . $request->file('profile_picture')->getClientOriginalExtension();

            $request->file('profile_picture')
                ->move(public_path('general/img/person/instructors'), $filename);

            $user->profile_picture = $filename;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }


    private function handleThumbnailUpload(Request $request)
    {
        if ($request->hasFile('courseThumbnail')) {
            $filename = time() . '_' . $request->file('courseThumbnail')->getClientOriginalName();
            $request->file('courseThumbnail')->move(public_path('general/img/education'), $filename);
            return $filename;
        }
        return null;
    }


    public function saveProject(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'course_id' => 'required_without:project_id|exists:courses,id',
            'project_id' => 'nullable|exists:projects,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1',
            'files.*' => 'nullable|file',
        ]);

        if ($request->project_id) {
            $project = Project::findOrFail($request->project_id);
            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'difficulty' => $request->difficulty,
                'estimated_hours' => $request->estimated_hours,
            ]);
        } else {
            $project = Project::create([
                'course_id' => $request->course_id,
                'title' => $request->title,
                'description' => $request->description,
                'difficulty' => $request->difficulty,
                'estimated_hours' => $request->estimated_hours,
                'xp_points' => 50,
                'order' => Project::where('course_id', $request->course_id)->max('order') + 1,
            ]);
        }

        $courseId = $project->course_id;

        return redirect()->route('instructor.edit-course', ['id' => $courseId])
            ->with('success', 'Project saved successfully!');
    }

}
