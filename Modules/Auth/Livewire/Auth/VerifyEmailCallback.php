<?php

namespace Modules\Auth\Livewire\Auth;

use App\Models\User;
use App\Models\Verification;
use Livewire\Component;

class VerifyEmailCallback extends Component
{




    public function mount($token=null,$email=null){
          $this->deleteOldRequests();

          if(!$token || !$email){
                return redirect()->route('notfound');
          }

         //هيختار صف واحد وهو اخر لينك فقط
        $this->checkVerifyLink($token,$email);
         



    }


    public function checkVerifyLink($token,$email){
          $verification = Verification::where('token', $token)
                          ->where('email', $email)
                          ->where('created_at', '>=', now()->subHour())
                          ->first();
          if (!$verification) {
                return redirect()->route('notfound'); 
          }
//dd($verification);
          $user = User::find($verification->user_id);
          if (!$user) {
                return redirect()->route('notfound');
          }

          $user->email_verified_at = now();
          $user->status = 'active';
          $user->save();

          if ($user->email_verified_at) {
                return redirect()->route('home');
          }

    }
public function deleteOldRequests(){

  $requests_old = Verification::where('created_at', '<=', now()->subHour())->get(); 
  if($requests_old){
      foreach ($requests_old as $request_old) {
          $request_old->delete();
      }
  }
}
    public function render()
    {
        return view('auth::livewire.auth.verify-email-callback')->layout('auth::layouts.app');
    }
}
