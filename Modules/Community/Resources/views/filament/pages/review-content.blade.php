
<x-filament-panels::page>
<style>
    .custom-grid-layout {
        grid-template-columns: 1fr;
    }
    @media (min-width: 1024px) {
        .custom-grid-layout {
            grid-template-columns: 70% 30%;
        }
    }
</style>
<div class="grid custom-grid-layout gap-6 w-full">

        <div class="lg:w-[70%] w-full">
            <div class="bg-white rounded-xl shadow border border-gray-200 p-6 h-full">
                <div class="mb-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">{{ __('ms_lang.content_preview') }}</h2>
                    <div class="mb-2">
                        <span class="font-bold text-gray-600">{{ __('ms_lang.title') }}:</span>
                        <span class="text-gray-900">{{ $record->title }}</span>
                    </div>
                    <div class="mb-2">
                        <span class="font-bold text-gray-600">{{ __('ms_lang.description') }}:</span>
                        <span class="text-gray-900">{{ $record->description }}</span>
                    </div>
                </div>
                
                @if($record->type == \App\Models\Content::TYPE_QUIZ)
                    @foreach($record->content_data['questions'] ?? [] as $index => $question)
                        @php
                            $questionKey = 'question_' . ($index + 1);
                            $isQuestionFlagged = $this->isItemFlagged($questionKey);
                            $flaggedDetails = $this->getFlaggedItemDetails($questionKey);
                        @endphp
                        <div class="rounded-lg p-4 mb-6 border @if($isQuestionFlagged) border-red-400 bg-red-50 @else border-gray-200 bg-gray-50 @endif">
                            <div class="flex items-center mb-2">
                                <span class="font-bold text-gray-800">{{ __('ms_lang.question') }} {{ __('ms_lang.number') ?? '' }} {{ $index+1 }}</span>
                                @if($isQuestionFlagged)
                                    <span class="ml-2 px-2 py-1 rounded bg-red-200 text-red-800 text-xs font-bold">{{ __('ms_lang.flagged') }}</span>
                                @endif
                            </div>
                            <div class="mb-2">
                                <span class="font-bold">{{ __('ms_lang.question') }}:</span>
                                <span>{{ $question['text'] }}</span>
                            </div>
                            @if(isset($question['image']))
                                @php
                                    $imageKey = 'question_' . ($index + 1) . '_image';
                                    $isImageFlagged = $this->isItemFlagged($imageKey);
                                @endphp
                                <div class="mb-2 flex items-center">
                                    <img src="{{ asset('storage/' . $question['image']) }}" alt="{{ __('ms_lang.image') }}" class="max-w-[120px] rounded border-2 @if($isImageFlagged) border-red-500 @else border-gray-300 @endif">
                                    @if($isImageFlagged)
                                        <span class="ml-3 text-red-700 font-bold">[{{ __('ms_lang.flagged_image') }}]</span>
                                    @endif
                                </div>
                            @endif
                            @if(isset($question['options']) && is_array($question['options']))
                                <div class="mb-2">
                                    <span class="font-bold">{{ __('ms_lang.options') }}:</span>
                                    <ul class="list-disc list-inside mt-1">
                                        @foreach($question['options'] as $optionIndex => $option)
                                            <li class="@if($question['correct_answer'] == $optionIndex) text-green-700 font-bold @endif">{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @elseif($record->type == \App\Models\Content::TYPE_POST)
                    <div class="rounded-lg p-4 mb-6 border border-gray-200 bg-gray-50">
                        {!! $record->content_data['body'] ?? '' !!}
                    </div>
                @endif
            </div>
        </div>

        <!-- الجزء الأيمن (30%) - تقرير الذكاء الاصطناعي -->
        <div class="lg:w-[30%] w-full">
            <div class="flex flex-col gap-6 h-full">
                <!-- تقرير الذكاء الاصطناعي -->
                <div class="bg-white rounded-xl shadow border border-gray-200 p-6 h-full">
                    <div class="flex items-center mb-3">
                        <span class="text-lg font-bold text-red-600 mr-2">{{ __('ms_lang.ai_analysis_report') }}</span>
                        <span class="text-2xl">🤖</span>
                    </div>
                    @if($record->aiReports->count())
                        @foreach($record->aiReports as $report)
                            <div class="mb-4">
                                <div class="flex items-center mb-2">
                                    <span class="text-red-700 text-base font-bold mr-1">🎯 {{ __('ms_lang.flagged_content') }}</span>
                                </div>
                                <div class="text-gray-800 mb-2">{{ $report->flagged_items ? collect(json_decode($report->flagged_items,true))->keys()->first() : '-' }}</div>
                                <div class="flex items-center mb-2">
                                    <span class="text-yellow-600 text-base font-bold mr-1">⚠️ {{ __('ms_lang.reason') ?? 'سبب الإبلاغ' }}</span>
                                </div>
                                <div class="text-gray-800 mb-2">{{ $report->reason }}</div>
                                <div class="flex items-center mb-2">
                                    <span class="text-blue-700 text-base font-bold mr-1">📊 {{ __('ms_lang.confidence') }}</span>
                                </div>
                                <div class="mb-2">
                                    <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-700 font-bold text-xs">
                                        {{ __('ms_lang.low') ?? 'منخفض' }} ({{ number_format($report->confidence * 100) }}%)
                                    </span>
                                </div>
                                @if($report->details)
                                    <div class="flex items-center mb-2">
                                        <span class="text-yellow-700 text-base font-bold mr-1">💡 {{ __('ms_lang.additional_notes') ?? 'ملاحظات إضافية' }}</span>
                                    </div>
                                    <div class="text-gray-800">{{ $report->details }}</div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="text-gray-500 text-center py-6">{{ __('ms_lang.no_ai_reports_found') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>