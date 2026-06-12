    @php
        $questions = \App\Models\Question::with(['options'])
            ->whereIn('id', collect($quizQuestions)->pluck('question_id')->toArray())
            ->get();
        if ($sortRandom) {shuffle($quizQuestions);}
    @endphp
    @foreach ($quizQuestions as $quizQuestion)
        @php
            $question = $questions->find($quizQuestion['question_id']);
            if(!$question) {continue;}
        @endphp
        <x-filament::section class="p-4 border rounded-lg fi-quiz-take-preview">
            <x-slot name="heading">
                {{ $loop->index + 1 }} - {{ $question->question_text }}
                @if ($quizQuestion['marks'])
                    ({{ $quizQuestion['marks'] }} {{ __('ms_lang.mark_marks') }})
                @endif
            </x-slot>

            @if ($question->type === 'mcq')
                @foreach ($question->options as $option)
                    <div>
                        <x-filament::input.radio id="answers.{{ $question->id }}{{ $loop->iteration }}" name="answers.{{ $question->id }}"/>
                        <label for="answers.{{ $question->id }}{{ $loop->iteration }}" class="ml-2">{{ $option->option_text }}</label>
                    </div>
                @endforeach
            @elseif ($question->type === 'multi_choices')
                @foreach ($question->options as $option)
                    <div>
                        <x-filament::input.checkbox id="answers.{{ $question->id }}{{ $loop->iteration }}" class="answers.{{ $question->id }}"/>
                        <label for="answers.{{ $question->id }}{{ $loop->iteration }}" class="ml-2">{{ $option->option_text }}</label>
                    </div>
                @endforeach
            @elseif ($question->type === 't_f')
                <div>
                    <x-filament::input.radio id="answers.{{ $question->id }}t" class="answers.{{ $question->id }}"/>
                    <label for="answers.{{ $question->id }}t" class="ml-2">True</label>
                </div>

                <div>
                    <x-filament::input.radio id="answers.{{ $question->id }}f" class="answers.{{ $question->id }}"/>
                    <label for="answers.{{ $question->id }}f" class="ml-2">False</label>
                </div>
            @endif
        </x-filament::section>
    @endforeach
