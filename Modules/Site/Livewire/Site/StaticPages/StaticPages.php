<?php

namespace Modules\Site\Livewire\Site\StaticPages;

use App\Models\Faq;
use App\Models\StaticPage;
use Livewire\Component;

class StaticPages extends Component
{



   public $faqs=[];

    public function mount($type)
    {


          $data = Faq::where('status',1)->where('type',$type)
                  ->orderBy('ord','desc')->get();
          if($data){
             $this->faqs = $data;
          }

    }



    public function render()
    {
        return view('site::livewire.site.static-pages.static-pages')
         ->layout('site::livewire.site.layouts.app');
    }

    
}
