<?php

namespace Modules\Site\Livewire\Site\Classes;

use App\Models\CountryCity;
use App\Models\Stage;
use App\Models\Subject;
use Illuminate\Support\Carbon;
use Livewire\Component;

class Filters extends Component
{

    public $filters = [];
    public $fromDate = null;
    protected $listeners = ['updateFromDate' => 'setFromDate'];

    public function setFromDate($data)
    {
        
        $this->fromDate = $data['date'];
    }
    public function render()
    {

        return view('site::livewire.site.classes.filters', [
            'subjects' => Subject::orderBy('name')->get(),
            'grades' => Stage::orderBy('name')->get(),
            'langs' => CountryCity::select('lang')->distinct()->orderBy('lang')->get(),
            // 'daysInMonth' => $daysInMonth,
            // 'startDay' => $startDay,
            // 'monthName' => $date->format('F Y'),
        ]);
    }



    public function resetfilterRATE()
    {
        $this->dispatch('resetfilterRATE2');
    }
}
