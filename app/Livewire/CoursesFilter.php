<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;
use App\Models\Category;

class CoursesFilter extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $selectedCategories = [];
    public $selectedLevels = [];
    public $selectedPricing = [];
    public $sortBy = 'popular';

    public function clearFilters()
    {
        $this->reset([
            'search',
            'selectedCategories',
            'selectedLevels',
            'selectedPricing',
            'sortBy',
        ]);
    }

    public function render()
    {
        $categories = Category::orderBy('name')->get();

        $courses = Course::with(['instructor'])
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->selectedCategories, function ($q) {
                $q->whereIn('category_id', $this->selectedCategories);
            })
            ->when($this->selectedLevels, function ($q) {
                $q->whereIn('difficulty', $this->selectedLevels);
            })
            ->when($this->selectedPricing, function ($q) {
                $q->whereIn('pricing', $this->selectedPricing);
            })
            ->when($this->sortBy === 'newest', fn ($q) => $q->latest())
            ->when($this->sortBy === 'price_low', fn ($q) => $q->orderBy('price'))
            ->when($this->sortBy === 'price_high', fn ($q) => $q->orderByDesc('price'))
            ->paginate(6);

        return view('livewire.courses-filter', [
            'courses' => $courses,
            'categories' => $categories,
        ]);
    }
}
