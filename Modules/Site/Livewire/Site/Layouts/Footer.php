<?php

namespace Modules\Site\Livewire\Site\Layouts;

use App\Models\Maillist;
use Livewire\Component;


class Footer extends Component
{

    public $email;
    public function render()
    {
        return view('site::livewire.site.layouts.footer');
    }



    public function subscribe()
    {
        $this->validate([
            'email' => 'required|email|unique:maillists,email',
        ]);

          $subscribe=  Maillist::create([
                'email' => $this->email,
                'is_active' => 1,
                'is_subscribed' => 1,
            ]);


          if(!$subscribe){
            
            $this->dispatch('subscribe', [
                'title' => 'حدث خطأ ما!',
                'text' => 'يرجى المحاولة مرة أخرى 😊',
                'icon' => 'error',
            ]);

          }else{
            
            $this->reset('email');
            $this->dispatch('subscribe', [
                'title' => 'تم الاشتراك بنجاح!',
                'text' => 'شكراً لانضمامك إلى قائمتنا البريدية 😊',
                'icon' => 'success',
            ]);
          }
    }





}
