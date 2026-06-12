<?php

namespace Modules\Site\Livewire\Site\Layouts;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Livewire\Component;

class Navbar extends Component
{


  protected $listeners = ['share-code' => 'handleSharedCode'];

  public $code, $currentRoutex;


  public function mount()
  {
    $this->currentRoutex = Route::currentRouteName();
  }
  public function handleSharedCode($code = 0)
  {
    if ($code) {
      $this->code = $code;
      Cookie::queue('referral_code', $code, 60 * 60);
      $this->dispatch('openModal_referrallink');
    } else {
      $this->code = 0;
      Cookie::queue('referral_code', 0, 0);
    }
  }




  public function render()
  {

    return view('site::livewire.site.layouts.navbar');
  }
}
