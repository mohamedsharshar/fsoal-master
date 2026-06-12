<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\Referrals;
use App\Models\User;
use Illuminate\Support\Facades\Request;
use Livewire\Component;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class Referlink extends Component
{





  public function mount($code=0) {


    //dd($code);
         if(Auth::check()) {
            return redirect()->route('not_found');
        }

          if($code) {
            $ownerlink = User::where(['referral_code'=> $code,'status'=>'active',
            'deleted_at'=>null])->first();
//dd($ownerlink);
            if($ownerlink) { // الكود صح ياباشا
                $check_auth_user = $this->check_auth_user($ownerlink->id);

                if($check_auth_user){// الكود صح و المستخدم مسجل
                    return redirect()->route('not_found');
                }
            }else{
              // الكود غلط ياباشا
                return redirect()->route('not_found');
            }

          }

            $this->dispatch('share-code', code: $code);

  }






public function render()
  {
    return view('site::livewire.site.home.home')
      ->layout('site::livewire.site.layouts.app');
  }





    public function check_auth_user($ownerlink_id) {
          $ipAddress = Request::ip();
          $userAgent = Request::header('User-Agent');

          $link = Referrals::where([
              'referrer_id' => $ownerlink_id,
              'ip_address' => $ipAddress
          ])->first();

          if ($link) {
              return true;
          } else {
              return false;
          }
    }



}
