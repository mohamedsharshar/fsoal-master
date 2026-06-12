<?php

namespace Modules\Site\Livewire\Site\Home;

use App\Models\Maillist;
use App\Models\Referrals;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Illuminate\Support\Facades\Request;

class Home extends Component
{
  public function render()
  {
    return view('site::livewire.site.home.home')
      ->layout('site::livewire.site.layouts.app');
  }

  public function newsletter(Request $request)
  {
    $data = $request->validate([
      'email' => 'required|email|unique:maillists,email',
    ], params: [
      'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل في القائمة البريدية.',
    ]);

    Maillist::create([
      'email' => $data['email'],
    ]);

    return redirect()->back()->with('success', 'تم الاشتراك في القائمة البريدية بنجاح.');
  }

}
