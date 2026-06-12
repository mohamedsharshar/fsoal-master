<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('ms_lang.status_update') }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; }
        .content { background-color: status_needs_review#fff; padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; }
        .status-box {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
        }
        .status-active { background-color: #d4edda; color: #155724; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-suspended { background-color: #f8d7da; color: #721c24; }
        .status-banned { background-color: #f8d7da; color: #721c24; }
        .status-needs_review { background-color: #e2e3e5; color: #383d41; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ __('ms_lang.status_update') }}</h1>
        </div>

        <div class="content">
            <p>{{ __('ms_lang.dear_user', ['name' => $data['user']->name]) }},</p>

            <p>{{ __('ms_lang.status_changed_from_to', [
                'oldStatus' => __("ms_lang.status_{$data['oldStatus']}"),
                'newStatus' => __("ms_lang.status_{$data['newStatus']}")
            ]) }}</p>





@if(isset($data['verification']))


           <div class="button-container">
                <a href="{{ env('APP_URL').'/register/teacher/'.$data['verification']?->token}}" class="button">
                Edit your profile
                </a>
            </div>




@endif
@if($data['newStatus'] == 'active')


           <div class="button-container">
                <a href="{{ env('APP_URL') }}" class="button">
                @lang('ms_lang.start_teaching')
                </a>
            </div>




@endif






            <div class="status-box status-{{ $data['newStatus'] }}">
                {{ __("ms_lang.status_{$data['newStatus']}") }}
            </div>

            <p>{{ $data['statusMessage'] }}</p>

            @if(!empty($data['customMessage']))
            <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;">
                <strong>{{ __('ms_lang.additional_message') }}:</strong><br>
                {{ $data['customMessage'] }}
            </div>
            @endif

            <p>{{ __('ms_lang.contact_admin_for_questions') }}</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('ms_lang.all_rights_reserved') }}.</p>
        </div>
    </div>
</body>
</html>
