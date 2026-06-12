<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserDocumentResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserDetail;
use App\Models\UserDocument;
use App\Models\Verification;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Modules\Auth\Emails\VerifyUserMail;
use Modules\Auth\Emails\WelcomeUserMail;
use Modules\Auth\Emails\PasswordChangeNotification;

class ExperienceController extends Controller
{
    use ApiResponse;

    public function index(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $user = User::findOrFail($id);

        if($user->role_id != User::TEACHER) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        $query = UserDocument::query();

        $where = [
            'user_id' => $id
        ];

        if ($request->search && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->sort_by && $request->sort_by == 'asc') {
            $query->orderBy('created_at', 'ASC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $results = $query->get();

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(UserDocumentResource::collection($results));
    }
}
