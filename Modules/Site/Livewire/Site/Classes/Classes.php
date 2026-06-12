<?php

namespace Modules\Site\Livewire\Site\Classes;

use Livewire\Component;
use Livewire\WithPagination;

class Classes extends Component
{

    use WithPagination;

    public $classes;

    public function render()
    {
        
        return view('site::livewire.site.classes.classes', [
            'packages' => $this->classes->paginate(6),
        ]);
    }
}
