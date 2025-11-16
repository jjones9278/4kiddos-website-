<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

class EventsList extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'tailwind';
    
    // Filter properties
    public $search = '';
    public $category = '';
    public $startDate = '';
    public $endDate = '';
    public $view = 'grid'; // Default view type (grid or list)
    
    // QueryString parameters for shareable URLs with current filters
    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'startDate' => ['except' => ''],
        'endDate' => ['except' => ''],
        'view' => ['except' => 'grid'],
    ];

    // Reset pagination when filters change
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function updatingStartDate()
    {
        $this->resetPage();
    }

    public function updatingEndDate()
    {
        $this->resetPage();
    }

    // Reset all filters
    public function resetFilters()
    {
        $this->reset(['search', 'category', 'startDate', 'endDate']);
        $this->resetPage();
    }

    // Apply filters (primarily used for button click, though filters are live)
    public function applyFilters()
    {
        $this->resetPage();
    }

    // Toggle between grid and list view
    public function setView($viewType)
    {
        $this->view = $viewType;
    }

    public function render()
    {
        // Get all categories for the filter dropdown
        $categories = Category::orderBy('name')->take(6)->get();
        
        // Build the query with filters
        $eventsQuery = Event::query()
            ->where('status', 'published')
            ->orderBy('start_date', 'asc')
            ->when($this->search, function ($query) {
                return $query->where(function (Builder $query) {
                    $query->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhere('venue', 'like', '%' . $this->search . '%')
                        ->orWhere('age_range', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->category, function ($query) {
                return $query->where('category_id', $this->category);
            })
            ->when($this->startDate, function ($query) {
                return $query->whereDate('start_date', '>=', $this->startDate);
            })
            ->when($this->endDate, function ($query) {
                return $query->whereDate('start_date', '<=', $this->endDate);
            });
        
        // Get events with pagination
        $events = $eventsQuery->with(['category'])->paginate(9);
        
        return view('livewire.events-list', [
            'events' => $events,
            'categories' => $categories
        ]);
    }
}