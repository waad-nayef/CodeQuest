<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Project;
use App\Models\ProjectSubmission;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class InstructorController extends Controller
{
    public function home()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $courses = $user->courses()
            ->with(['modules', 'enrollments'])
            ->orderBy('created_at', 'desc')
            ->get();

        $publishedCourses = $courses->where('is_private', false);
        $draftCourses = $courses->where('is_private', true);

        return view('instructor.home', compact('user', 'courses', 'publishedCourses', 'draftCourses'));
    }

    public function generateCourse()
    {
        return view('instructor.generate-course');
    }

    public function editCourse(Request $request)
    {
        $course = null;
        if ($request->has('id')) {
            $course = Course::with(['modules.topics.tasks'])->find($request->id);

            if ($course && $course->instructor_id !== Auth::id()) {
                abort(403);
            }
        }

        $categories = \App\Models\Category::all();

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
            'projects.submissions.user',
            'enrollments.user.student'
        ])
            ->findOrFail($id);

        if ($course->instructor_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        $leaderboard = $course->enrollments->map(function ($enrollment) {
            return $enrollment->user;
        })->filter(function ($user) {
            return $user && $user->student;
        })->sortByDesc(function ($user) {
            return $user->student->total_xp;
        })->values()->take(10);

        $submissions = $course->projects->flatMap(function ($project) {
            return $project->submissions->map(function ($submission) use ($project) {
                $submission->project_title = $project->title;
                return $submission;
            });
        })->sortByDesc('created_at');

        return view('instructor.my-course-details', compact('course', 'leaderboard', 'submissions'));
    }

    public function profile()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $courses = $user->courses()
            ->orderBy('created_at', 'desc')
            ->get();

        $publishedCourses = $courses->where('is_private', false);
        $pendingCourses = $courses->where('is_private', true);

        $totalStudents = $courses->sum('enrollments_count');

        $totalRating = 0;
        $ratedCourses = 0;
        foreach ($courses as $c) {
            if ($c->reviews_avg_rating) {
                $totalRating += $c->reviews_avg_rating;
                $ratedCourses++;
            }
        }
        $instructorRating = $ratedCourses > 0 ? $totalRating / $ratedCourses : 0;


        return view('instructor.profile', compact('user', 'courses', 'publishedCourses', 'pendingCourses', 'totalStudents', 'instructorRating'));
    }

    public function editProject(Request $request)
    {
        $project = null;
        if ($request->has('id')) {
            $project = Project::with('course')->find($request->id);

            if ($project && $project->course->instructor_id !== \Illuminate\Support\Facades\Auth::id()) {
                abort(403);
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
            $topic = \App\Models\Topic::findOrFail($request->topic_id);
            $topic->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);
        } else {
            $topic = \App\Models\Topic::create([
                'module_id' => $request->module_id,
                'title' => $request->title,
                'content' => $request->content,
                'xp_points' => 10,
                'order' => \App\Models\Topic::where('module_id', $request->module_id)->max('order') + 1,
            ]);
        }

        $courseId = $topic->module->course_id;

        return redirect()->route('instructor.edit-course', ['id' => $courseId])
            ->with('success', 'Topic saved successfully!');
    }

    public function previewProject()
    {
        return view('student.project');
    }
    public function previewTopic(Request $request)
    {
        $topic = null;
        if ($request->has('id')) {
            $topic = \App\Models\Topic::with(['questions.options'])->find($request->id);
        }
        return view('student.topic', compact('topic'));
    }

    public function storeCourse(Request $request)
    {
        $user = auth()->user();

        if (!$user->instructor) {
            abort(403, 'You are not registered as an instructor.');
        }

        $request->validate([
            'courseTitle' => 'required|min:10',
            'short_description' => 'required|max:160',
            'full_description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'pricing' => 'required|in:free,paid',
            'price' => 'nullable|numeric|min:0',
            'courseThumbnail' => 'nullable|image|max:2048',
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
        $user = auth()->user();

        if (!$user || !$user->instructor) {
            abort(403, 'You are not registered as an instructor.');
        }

       $course = Course::where('id', $id)
    ->where('instructor_id', $user->id)
    ->firstOrFail();


        $request->validate([
            'courseTitle' => 'required|min:10',
            'short_description' => 'required|max:160',
            'full_description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'pricing' => 'required|in:free,paid',
            'price' => 'nullable|numeric|min:0',
            'courseThumbnail' => 'nullable|image|max:2048',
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $module = new \App\Models\Module();
        $module->course_id = $request->course_id;
        $module->title = $request->title;
        $module->description = $request->description;
        $module->order = \App\Models\Module::where('course_id', $request->course_id)->max('order') + 1;
        $module->save();

        return redirect()->back()->with('success', 'Module added successfully');
    }

    public function updateModule(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $module = \App\Models\Module::findOrFail($id);
        $module->title = $request->title;
        $module->description = $request->description;
        $module->save();

        return redirect()->back()->with('success', 'Module updated successfully');
    }

    public function deleteModule($id)
    {
        $module = \App\Models\Module::findOrFail($id);
        $module->delete();

        return redirect()->back()->with('success', 'Module deleted successfully');
    }

    public function deleteTopic($id)
    {
        $topic = \App\Models\Topic::findOrFail($id);
        $topic->delete();

        return redirect()->back()->with('success', 'Topic deleted successfully');
    }

    public function saveSettings(Request $request, $id)
    {
        $course = \App\Models\Course::where('id', $id)->where('instructor_id', \Illuminate\Support\Facades\Auth::id())->firstOrFail();

        $course->is_private = $request->has('is_private');
        $course->invitation_url = $request->invitation_url;
        $course->save();

        return redirect()->back()->with('success', 'Settings updated successfully');
    }

    public function updateProfile(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'profile_picture' => 'nullable|image|max:5120',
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


    public function approveProject(ProjectSubmission $submission)
    {

        if ($submission->status === 'approved') {
            return back();
        }

        $submission->status = 'approved';
        $submission->save();

        $user = $submission->user;
        $project = $submission->project;

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $project->course_id)
            ->first();

        if (! $enrollment) {
            return back();
        }

        if ($enrollment->last_project_id === $project->id) {
            return back();
        }

        if ($user->student) {
            $user->student->increment('total_xp', $project->xp_points ?? 0);
        }

        $enrollment->increment('completed_projects');
        $enrollment->increment('xp_earned', $project->xp_points ?? 0);
        $enrollment->last_project_id = $project->id;

        $this->recalculateEnrollmentProgress($enrollment);

        return back()->with('success', 'Project approved successfully.');
    }


    private function recalculateEnrollmentProgress($enrollment)
    {
        $course = $enrollment->course;

        $totalTopics = $course->modules()
            ->withCount('topics')
            ->get()
            ->sum('topics_count');

        $totalProjects = $course->projects()->count();

        $totalItems = $totalTopics + $totalProjects;

        if ($totalItems === 0) {
            $enrollment->progress_percentage = 0;
            return;
        }

        $completedItems =
            $enrollment->completed_topics +
            $enrollment->completed_projects;

        $percentage = round(($completedItems / $totalItems) * 100);

        $enrollment->progress_percentage = min($percentage, 100);

        if ($enrollment->progress_percentage === 100 && !$enrollment->is_completed) {
            $enrollment->is_completed = true;
            $enrollment->completed_at = now();
        }

        $enrollment->save();
    }

    public function submitForReview($id)
    {
        $course = Course::where('id', $id)
            ->where('instructor_id', \Illuminate\Support\Facades\Auth::id())
            ->with('modules.topics')
            ->firstOrFail();

        if ($course->modules->isEmpty()) {
            return back()->withErrors(['curriculum' => 'You must add at least one module before submitting for review.']);
        }

        $hasTopics = $course->modules->some(function ($module) {
            return $module->topics->isNotEmpty();
        });

        if (!$hasTopics) {
            return back()->withErrors(['curriculum' => 'You must add at least one topic to a module before submitting for review.']);
        }

        $course->update(['status' => 'draft']);

        return redirect()->route('instructor.home')
            ->with('success', 'Course submitted for review! It will be published once approved by admin.');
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'course_id' => 'required_without:project_id|exists:courses,id',
            'project_id' => 'nullable|exists:projects,id',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1',
            'files.*' => 'nullable|file|max:10240', 
        ]);

        if ($request->project_id) {
            $project = \App\Models\Project::findOrFail($request->project_id);
            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'difficulty' => $request->difficulty,
                'estimated_hours' => $request->estimated_hours,
            ]);
        } else {
            $project = \App\Models\Project::create([
                'course_id' => $request->course_id,
                'title' => $request->title,
                'description' => $request->description,
                'difficulty' => $request->difficulty,
                'estimated_hours' => $request->estimated_hours,
                'xp_points' => 50,
                'order' => \App\Models\Project::where('course_id', $request->course_id)->max('order') + 1,
            ]);
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('projects/resources'), $filename);

            }
        }

        $courseId = $project->course_id;

        return redirect()->route('instructor.edit-course', ['id' => $courseId])
            ->with('success', 'Project saved successfully!');
    }



    public function generateCourseSubmit(Request $request)
    {
        $request->validate([
            'course_data' => 'required|string',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        try {
            $course = $this->createCourseFromText($request->course_data, $request);

            return redirect()->route('instructor.edit-course', ['id' => $course->id])
                ->with('success', 'Course generated successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['course_data' => 'Error parsing course data: ' . $e->getMessage()]);
        }
    }


    private function createCourseFromText($text, $request)
    {
        $lines = explode("\n", $text);
        $courseData = [
            'title' => '',
            'short_description' => '',
            'full_description' => '',
            'category_id' => 1,
            'difficulty' => 'beginner',
            'pricing' => 'free',
            'price' => 0,
        ];

        $modules = [];
        $projects = [];
        $currentModuleIndex = -1;
        $currentTopicIndex = -1;
        $currentProjectIndex = -1;
        $content = '';

        foreach ($lines as $line) {
            $line = trim($line);

            if (empty($line)) continue;

            if (str_starts_with($line, 'COURSE:')) {
                $courseData['title'] = trim(substr($line, 7));
            } elseif (str_starts_with($line, 'CATEGORY:')) {
                $courseData['category_id'] = (int) trim(substr($line, 9));
            } elseif (str_starts_with($line, 'DIFFICULTY:')) {
                $courseData['difficulty'] = trim(substr($line, 11));
            } elseif (str_starts_with($line, 'PRICING:')) {
                $courseData['pricing'] = trim(substr($line, 8));
            } elseif (str_starts_with($line, 'PRICE:')) {
                $courseData['price'] = (float) trim(substr($line, 6));
            } elseif (str_starts_with($line, 'SHORT:')) {
                $courseData['short_description'] = trim(substr($line, 6));
            } elseif (str_starts_with($line, 'DESCRIPTION:')) {
                $courseData['full_description'] = trim(substr($line, 12));
            } elseif (str_starts_with($line, 'MODULE:')) {
                if ($currentTopicIndex >= 0 && $currentModuleIndex >= 0) {
                    $modules[$currentModuleIndex]['topics'][$currentTopicIndex]['content'] = trim($content);
                    $content = '';
                }

                $modules[] = [
                    'title' => trim(substr($line, 7)),
                    'description' => '',
                    'topics' => []
                ];
                $currentModuleIndex = count($modules) - 1;
                $currentTopicIndex = -1;
            } elseif (str_starts_with($line, 'MODULE_DESC:')) {
                if ($currentModuleIndex >= 0) {
                    $modules[$currentModuleIndex]['description'] = trim(substr($line, 12));
                }
            } elseif (str_starts_with($line, 'TOPIC:')) {
                if ($currentTopicIndex >= 0 && $currentModuleIndex >= 0) {
                    $modules[$currentModuleIndex]['topics'][$currentTopicIndex]['content'] = trim($content);
                    $content = '';
                }

                if ($currentModuleIndex >= 0) {
                    $modules[$currentModuleIndex]['topics'][] = [
                        'title' => trim(substr($line, 6)),
                        'content' => ''
                    ];
                    $currentTopicIndex = count($modules[$currentModuleIndex]['topics']) - 1;
                }
            } elseif (str_starts_with($line, 'PROJECT:')) {
                if ($currentTopicIndex >= 0 && $currentModuleIndex >= 0) {
                    $modules[$currentModuleIndex]['topics'][$currentTopicIndex]['content'] = trim($content);
                    $content = '';
                }

                if ($currentProjectIndex >= 0) {
                    $projects[$currentProjectIndex]['description'] = trim($content);
                    $content = '';
                }

                $projects[] = [
                    'title' => trim(substr($line, 8)),
                    'difficulty' => 'beginner',
                    'estimated_hours' => 1,
                    'description' => ''
                ];
                $currentProjectIndex = count($projects) - 1;
                $currentTopicIndex = -1; 
            } elseif (str_starts_with($line, 'HOURS:')) {
                if ($currentProjectIndex >= 0) {
                    $projects[$currentProjectIndex]['estimated_hours'] = (int) trim(substr($line, 6));
                }
            } else {
                $content .= $line . "\n";
            }
        }

        if ($currentTopicIndex >= 0 && $currentModuleIndex >= 0) {
            $modules[$currentModuleIndex]['topics'][$currentTopicIndex]['content'] = trim($content);
        } elseif ($currentProjectIndex >= 0) {
            $projects[$currentProjectIndex]['description'] = trim($content);
        }

        if (empty($courseData['title'])) {
            throw new \Exception('Course title is required');
        }
        if (empty($courseData['short_description'])) {
            throw new \Exception('Short description is required');
        }
        if (empty($courseData['full_description'])) {
            throw new \Exception('Full description is required');
        }

        $course = Course::create([
            'instructor_id' => \Illuminate\Support\Facades\Auth::id(),
            'title' => $courseData['title'],
            'short_description' => $courseData['short_description'],
            'full_description' => $courseData['full_description'],
            'category_id' => $courseData['category_id'],
            'difficulty' => $courseData['difficulty'],
            'pricing' => $courseData['pricing'],
            'price' => $courseData['price'],
            'status' => 'draft',
            'thumbnail' => $this->handleThumbnailUpload($request),
        ]);

        foreach ($modules as $index => $moduleData) {
            $module = $course->modules()->create([
                'title' => $moduleData['title'],
                'description' => $moduleData['description'] ?? '',
                'order' => $index + 1,
            ]);

            foreach ($moduleData['topics'] as $topicIndex => $topicData) {
                $module->topics()->create([
                    'title' => $topicData['title'],
                    'content' => $topicData['content'] ?? '',
                    'xp_points' => 10,
                    'order' => $topicIndex + 1,
                ]);
            }
        }

        foreach ($projects as $index => $projectData) {
            $course->projects()->create([
                'title' => $projectData['title'],
                'description' => $projectData['description'] ?? '',
                'difficulty' => $projectData['difficulty'],
                'estimated_hours' => $projectData['estimated_hours'],
                'xp_points' => 50,
                'order' => $index + 1,
            ]);
        }

        return $course;
    }
}
