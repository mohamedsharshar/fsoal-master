@php
    $strength = $getState();
    $width = '0%';
    $color = 'bg-gray-200';
    $text = '';

    if ($strength === 'weak') {
        $width = '33%';
        $color = 'bg-danger-500';
        $text = __('ms_lang.password_weak');
    } elseif ($strength === 'medium') {
        $width = '66%';
        $color = 'bg-warning-500';
        $text = __('ms_lang.password_medium');
    } elseif ($strength === 'strong') {
        $width = '100%';
        $color = 'bg-success-500';
        $text = __('ms_lang.password_strong');
    }
@endphp

<div style="display: flex; flex-direction: column; gap: 8px; width: 50%;">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <span style="font-size: 12px; color: #4b5563;">{{ __('ms_lang.password_strength') }}:</span>
        <span style="font-size: 12px; font-weight: 500;
                        {{ $color === 'bg-danger-500' ? 'color: #dc2626;' :
                        ($color === 'bg-warning-500' ? 'color: #f59e0b;' : 'color: #16a34a;') }}">
            {{ $text }}
        </span>
    </div>
    <div style="width: 100%; background-color: #e5e7eb; border-radius: 9999px; height: 8px;">
        <div style="height: 8px; border-radius: 9999px;
                    {{ $color === 'bg-danger-500' ? 'background-color: #ef4444;' :
                        ($color === 'bg-warning-500' ? 'background-color: #f59e0b;' : 'background-color: #22c55e;') }}
                    transition: all 0.3s; width: {{ $width }}"></div>
    </div>

    <div style="font-size: 12px; color: #6b7280; margin-top: 8px;">
        <div style="font-weight: 600; margin-bottom: 4px; color: #374151;">
            {{ __('ms_lang.password_requirements') }}:
        </div>
        <ul style="list-style-type: disc; margin: 0; padding-right: 16px; color: #6b7280;">
            <li>{{ __('ms_lang.password_min_length') }}</li>
            <li>{{ __('ms_lang.password_uppercase') }}</li>
            <li>{{ __('ms_lang.password_lowercase') }}</li>
            <li>{{ __('ms_lang.password_number') }}</li>
            <li>{{ __('ms_lang.password_special_char') }}</li>
        </ul>
    </div>
</div>
