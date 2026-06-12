<?php

namespace Modules\Auth\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TeacherRegisterController extends Controller
{

    public function teacher_register()
    {
        


    }



public function teacher_register_site(Request $request)
    {

    
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:20',
            'agree'    => 'accepted'
        ], [
            'email.required'    => 'البريد الإلكتروني مطلوب',
            'email.email'       => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique'      => 'البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min'      => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
            'password.max'      => 'كلمة المرور لا تزيد عن 20 حرف',
            'agree.accepted'    => 'يجب الموافقة على الشروط'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // حفظ المستخدم (مثال)
        // User::create([
        //     'email'    => $request->email,
        //     'password' => bcrypt($request->password),
        //     'role'     => 'teacher'
        // ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'تم تسجيل المعلم بنجاح 🎉',
        ]);
    }



}
