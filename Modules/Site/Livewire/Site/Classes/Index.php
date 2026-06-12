<?php

namespace Modules\Site\Livewire\Site\Classes;

use App\Models\TeacherGroup;
use Illuminate\Support\Facades\App;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterSubjects = [];
    public $filterGrades = [];
    public $filterLangs = [];
    public $fromPrice = 10;
    public $toPrice = 10000;
    public $rateInput = 0;
    public $fromDate = null;

    public $startDate = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterSubjects' => ['except' => []],
        'filterGrades' => ['except' => []],
        'filterLangs' => ['except' => []],
        'fromPrice' => ['except' => 10],
        'toPrice' => ['except' => 10000],
        'rateInput' => ['except' => 0],
        // 'startDate' => ['except' =>''],
    ];

    protected $listeners = ['dateSelected', 'resetfilterRATE2'];

    public function resetfilterRATE2()
    {
        $this->rateInput = 0;
    }

    public function mount()
    {
        // Initialize default values if needed
    }

    public function updatedRateInput($value)
    {
        $this->resetPage();
    }
    public function updatingStartDate()
    {
        $this->resetPage();
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSubjects()
    {
        $this->resetPage();
    }

    public function updatingFilterGrades()
    {
        $this->resetPage();
    }

    public function updatingFilterLangs()
    {
        $this->resetPage();
    }

    public function updatingFromPrice()
    {
        $this->resetPage();
    }

    public function updatingToPrice()
    {
        $this->resetPage();
    }

    public function updatingRateInput()
    {
        $this->resetPage();
    }

    public function dateSelected($date)
    {
        $this->fromDate = $date;
        // dd($this->fromDate);
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'search',
            'filterSubjects',
            'filterGrades',
            'filterLangs',
            'fromPrice',
            'toPrice',
            'rateInput',
            'fromDate',
        ]);
        $this->fromPrice = 10;
        $this->toPrice = 10000;
        $this->dispatch('filtersCleared');
    }

    public function render()
    {
        $classes = TeacherGroup::query()
            ->with(['teacher', 'subject', 'gradeLevel', 'curriculum'])
            ->published()
            ->latest()
            ->whereIn('type', ['class', 'package'])
            ->filters(
                search: $this->search,
                subjects: $this->filterSubjects,
                grades: $this->filterGrades,
                langs: $this->filterLangs,
                fromPrice: $this->fromPrice,
                toPrice: $this->toPrice,
                rate: $this->rateInput,
                fromDate: $this->fromDate,
            )
            ->orderBy('created_at', 'desc')
            ->paginate(6);

            debugbar()->info($classes->path());


        return view('site::livewire.site.classes.index', [
            'classes' => $classes,
        ])->layout('site::livewire.site.layouts.app');
    }
}
