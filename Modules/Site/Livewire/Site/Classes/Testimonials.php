<?php

namespace Modules\Site\Livewire\Site\Classes;

use Livewire\Component;

class Testimonials extends Component
{

    public $reviews = [];
    public function render()
    {
        return view('site::livewire.site.classes.testimonials');
    }
}
