<?php

namespace App\Livewire\Instructor;

use Livewire\Component;
use App\Models\Course;
use App\Models\Module;
use App\Models\Topic;
use App\Models\Project;

class CourseCurriculum extends Component
{
    public $courseId;
    public $moduleTitle;
    public $moduleDescription;
    public $editingModuleId;

    protected $rules = [
        'moduleTitle' => 'required|min:3|max:255',
        'moduleDescription' => 'nullable|string',
    ];

    public function mount(Course $course)
    {
        $this->courseId = $course->id;
    }

    public function openAddModuleModal()
    {
        $this->reset(['moduleTitle', 'moduleDescription', 'editingModuleId']);
        $this->dispatch('open-add-module-modal');
    }

    public function saveModule()
    {
        $this->validate();

        $order = Module::where('course_id', $this->courseId)->max('order') + 1;

        Module::create([
            'course_id' => $this->courseId,
            'title' => $this->moduleTitle,
            'description' => $this->moduleDescription,
            'order' => $order
        ]);

        $this->reset(['moduleTitle', 'moduleDescription']);
        $this->dispatch('close-modal');
        $this->dispatch('show-toast', type: 'success', message: 'Module added successfully!');
    }

    public function editModule($id)
    {
        $module = Module::findOrFail($id);
        $this->editingModuleId = $module->id;
        $this->moduleTitle = $module->title;
        $this->moduleDescription = $module->description;
        $this->dispatch('open-edit-module-modal');
    }

    public function updateModule()
    {
        $this->validate();

        $module = Module::findOrFail($this->editingModuleId);
        $module->update([
            'title' => $this->moduleTitle,
            'description' => $this->moduleDescription,
        ]);

        $this->reset(['moduleTitle', 'moduleDescription', 'editingModuleId']);
        $this->dispatch('close-modal');
        $this->dispatch('show-toast', type: 'success', message: 'Module updated successfully!');
    }

    public function deleteModule($id)
    {
        Module::findOrFail($id)->delete();
        $this->dispatch('show-toast', type: 'success', message: 'Module deleted successfully!');
    }

    public function deleteTopic($id)
    {
        Topic::findOrFail($id)->delete();
        $this->dispatch('show-toast', type: 'success', message: 'Topic deleted successfully!');
    }

    public function deleteProject($id)
    {
        $project = Project::findOrFail($id);

        // Delete related submissions first
        $project->submissions()->delete();

        $project->delete();

        $this->dispatch('show-toast', type: 'success', message: 'Project deleted successfully!');
    }

    public function render()
    {
        $course = Course::with(['modules.topics', 'projects'])->findOrFail($this->courseId);

        return view('livewire.instructor.course-curriculum', [
            'course' => $course
        ]);
    }
}
