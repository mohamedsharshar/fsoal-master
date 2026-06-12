<?php

namespace Modules\Auth\Livewire\Auth;

use Livewire\Component;

class Notfound extends Component
{

    public $meettingNOTfound=0;
    public $userExistINMeeting=0;
    public $maxStudents=0;
    public $userNotEnrolled=0;

    public function mount(){
          $this->meettingNOTfound = request()->query('meettingNOTfound');
          $this->userExistINMeeting = request()->query('userExistINMeeting');
          $this->maxStudents = request()->query('maxStudents');
          $this->userNotEnrolled = request()->query('userNotEnrolled');
    }
    public function render()
    {
        return view('auth::livewire.auth.notfound')->layout('auth::layouts.app');
    }
}
