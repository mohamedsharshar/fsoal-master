@php
    $iconColors = [
        'warning' => [
            'badge' => '#FCD34D',
            'badgeStroke' => '#1E40AF',
            'icon' => '#1E40AF',
            'border' => null,
        ],
        'danger' => [
            'badge' => '#EF4444',
            'badgeStroke' => '#EF4444',
            'icon' => '#FFFFFF',
            'border' => '#60A5FA',
        ],
        'success' => [
            'badge' => '#10B981',
            'badgeStroke' => '#10B981',
            'icon' => '#FFFFFF',
            'border' => null,
        ],
        'info' => [
            'badge' => '#3B82F6',
            'badgeStroke' => '#3B82F6',
            'icon' => '#FFFFFF',
            'border' => null,
        ],
    ];

    $currentColors = $iconColors[$iconColor ?? 'warning'] ?? $iconColors['warning'];

    $buttonColors = [
        'warning' => '!bg-purple-600 hover:!bg-purple-700',
        'danger' => '!bg-purple-600 hover:!bg-purple-700',
        'success' => '!bg-purple-600 hover:!bg-purple-700',
        'primary' => '!bg-purple-600 hover:!bg-purple-700',
    ];

    $buttonClass = $buttonColors[$confirmColor ?? 'primary'] ?? $buttonColors['primary'];

    $showWarningTriangle = $iconColor === 'warning';
    $showDeleteX = $iconColor === 'danger';
    $showSuccessCheck = $iconColor === 'success';
    $showInfoI = $iconColor === 'info';
@endphp

<div class="bg-white rounded-lg p-8 max-w-md mx-auto text-center"
     dir="rtl">

    <div class="flex justify-center mb-6">
        <div class="relative">
            <svg class="w-32 h-32" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M35 20C35 16.6863 37.6863 14 41 14H65L85 34V100C85 103.314 82.3137 106 79 106H41C37.6863 106 35 103.314 35 100V20Z"
                      fill="white"
                      stroke="#1E40AF"
                      stroke-width="3"/>

                @if($showDeleteX)
                    <line x1="45" y1="55" x2="75" y2="55" stroke="#A5B4FC" stroke-width="3" stroke-linecap="round"/>
                    <line x1="45" y1="65" x2="75" y2="65" stroke="#A5B4FC" stroke-width="3" stroke-linecap="round"/>
                    <line x1="45" y1="75" x2="65" y2="75" stroke="#A5B4FC" stroke-width="3" stroke-linecap="round"/>
                    <path d="M 45 85 Q 50 83, 55 85 T 65 85" stroke="#818CF8" stroke-width="2" fill="none"/>
                @else
                    <path d="M65 14L85 34H69C66.7909 34 65 32.2091 65 30V14Z"
                          fill="#FCD34D"
                          stroke="#1E40AF"
                          stroke-width="2"/>

                    <text x="60" y="65"
                          font-family="Arial, sans-serif"
                          font-size="16"
                          font-weight="bold"
                          fill="#EF4444"
                          text-anchor="middle">AUDIT</text>

                    <line x1="45" y1="75" x2="75" y2="75" stroke="#818CF8" stroke-width="3" stroke-linecap="round"/>
                    <line x1="45" y1="85" x2="70" y2="85" stroke="#818CF8" stroke-width="3" stroke-linecap="round"/>
                @endif

                @if($showWarningTriangle)
                    <path d="M95 85L105 100L85 100Z"
                          fill="{{ $currentColors['badge'] }}"
                          stroke="{{ $currentColors['badgeStroke'] }}"
                          stroke-width="2.5"/>
                    <text x="95" y="97"
                          font-family="Arial, sans-serif"
                          font-size="14"
                          font-weight="bold"
                          fill="{{ $currentColors['icon'] }}"
                          text-anchor="middle">!</text>
                @elseif($showDeleteX)
                    <circle cx="85" cy="65" r="18" fill="{{ $currentColors['badge'] }}" opacity="0.9"/>
                    <line x1="78" y1="58" x2="92" y2="72"
                          stroke="{{ $currentColors['icon'] }}"
                          stroke-width="4"
                          stroke-linecap="round"/>
                    <line x1="92" y1="58" x2="78" y2="72"
                          stroke="{{ $currentColors['icon'] }}"
                          stroke-width="4"
                          stroke-linecap="round"/>
                @elseif($showSuccessCheck)
                    <circle cx="95" cy="90" r="15" fill="{{ $currentColors['badge'] }}" opacity="0.9"/>
                    <path d="M88 90 L93 95 L102 85"
                          stroke="{{ $currentColors['icon'] }}"
                          stroke-width="3"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          fill="none"/>
                @elseif($showInfoI)
                    <circle cx="95" cy="90" r="15" fill="{{ $currentColors['badge'] }}" opacity="0.9"/>
                    <circle cx="95" cy="84" r="2" fill="{{ $currentColors['icon'] }}"/>
                    <line x1="95" y1="88" x2="95" y2="96"
                            stroke="{{ $currentColors['icon'] }}"
                            stroke-width="3"
                            stroke-linecap="round"/>
                @endif
            </svg>
        </div>
    </div>

    <div class="space-y-4 mb-8">
        <h3 class="text-xl font-semibold text-gray-800">
            {{ $heading }}
        </h3>

        <p class="text-gray-600 text-sm leading-relaxed">
            {{ $message }}
        </p>
    </div>

    <div class="flex gap-3 justify-center">
        <x-filament::button
            wire:click="callMountedTableAction"
            color="primary"
            class="!px-8 !py-2.5 font-medium {{ $buttonClass }}"
        >
            {{ $confirmText ?? 'تأكيد' }}
        </x-filament::button>

        {{-- <x-filament::button
            x-on:click="$dispatch('close-modal', { id: '{{ $getId() }}' })"
            color="gray"
            class="!px-8 !py-2 font-medium transition-all duration-300 hover:scale-105"
        >
            {{ $cancelText ?? 'إلغاء' }}
        </x-filament::button> --}}

        <x-filament::button
            x-data
            x-on:click="$wire.dispatch('close-modal')"
            color="gray"
            class="!px-8 !py-2 font-medium transition-all duration-300 hover:scale-105"
        >
            {{ $cancelText ?? 'إلغاء' }}
        </x-filament::button>
    </div>
</div>

<style>
    [dir="rtl"] {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
</style>
