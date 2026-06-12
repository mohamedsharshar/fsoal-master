<div style="background-color: #f9fafb; padding: 20px; border-radius: 10px; border: 1px solid #e5e7eb;">
    <div style="display: flex; flex-direction: column; gap: 10px;">
        <div>
            <strong style="font-size: 16px;">معلومات الحساب</strong>
        </div>

        <div>
            <strong>البريد الإلكتروني:</strong>
            <span style="margin-right: 8px; color: #1f2937;">{{ Auth::user()->email }}</span>
        </div>

        <div>
            <strong>حالة البريد:</strong>
            @if(Auth::user()->status == 'active')
            <a style="color: #16a34a; font-weight: 600;">تم التحقق</a>
            @else
            <a style="color: #dc2626; font-weight: 600;">لم يتم التحقق<a href="{{ route('auth.google') }}"
                style=" text-decoration:underline;">
                <i class="fab fa-google"></i> قم بالتحقق
            </a></a>
            <br>
            
            @endif
        </div>
    </div>
</div>